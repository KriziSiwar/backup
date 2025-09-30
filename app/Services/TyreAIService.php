<?php

namespace App\Services;

use App\Models\Tyre;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TyreAIService
{
    /**
     * Analyse IA des tendances de demande
     */
    public function analyzeDemandTrends()
    {
        $trends = [];
        
        // Analyse des 12 derniers mois
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $startDate = $date->copy()->startOfMonth();
            $endDate = $date->copy()->endOfMonth();
            
            $movements = StockMovement::whereBetween('created_at', [$startDate, $endDate])
                ->where('type', 'exit')
                ->count();
            
            $trends[] = [
                'month' => $date->format('M Y'),
                'demand' => $movements,
                'date' => $date->format('Y-m')
            ];
        }
        
        return $trends;
    }
    
    /**
     * Prédiction de demande basée sur l'historique
     */
    public function predictDemand($tyreId, $months = 3)
    {
        $tyre = Tyre::find($tyreId);
        if (!$tyre) return null;
        
        // Récupération de l'historique des sorties
        $historicalData = StockMovement::where('tyre_id', $tyreId)
            ->where('type', 'exit')
            ->where('created_at', '>=', Carbon::now()->subMonths(12))
            ->get()
            ->groupBy(function($item) {
                return $item->created_at->format('Y-m');
            })
            ->map(function($group) {
                return $group->count();
            });
        
        if ($historicalData->count() < 3) {
            return $this->getDefaultPrediction($tyre);
        }
        
        // Calcul de la moyenne mobile pondérée
        $weights = [0.5, 0.3, 0.2]; // Poids décroissants
        $values = array_values($historicalData->take(3)->toArray());
        
        $prediction = 0;
        for ($i = 0; $i < min(count($weights), count($values)); $i++) {
            $prediction += $values[$i] * $weights[$i];
        }
        
        // Ajustement saisonnier
        $seasonalFactor = $this->getSeasonalFactor($tyre->season ?? 'all-season');
        $prediction *= $seasonalFactor;
        
        return round($prediction, 2);
    }
    
    /**
     * Calcul de la quantité optimale de commande (EOQ - Economic Order Quantity)
     */
    public function calculateOptimalOrderQuantity($tyreId)
    {
        $tyre = Tyre::find($tyreId);
        if (!$tyre) return null;
        
        // Paramètres EOQ
        $annualDemand = $this->getAnnualDemand($tyreId);
        $orderCost = 50; // Coût fixe par commande (CHF)
        $holdingCost = ($tyre->purchase_price ?? 100) * 0.20; // 20% du prix d'achat
        
        if ($holdingCost <= 0) return null;
        
        // Formule EOQ: √((2 × D × S) / H)
        $eoq = sqrt((2 * $annualDemand * $orderCost) / $holdingCost);
        
        return round($eoq);
    }
    
    /**
     * Recommandations IA pour la gestion des stocks
     */
    public function getAIRecommendations($tyreId)
    {
        $tyre = Tyre::find($tyreId);
        if (!$tyre) return [];
        
        $recommendations = [];
        
        // Vérification du niveau de stock
        $currentStock = $tyre->quantity ?? 0;
        $minStock = $tyre->min_stock_level ?? 2;
        $reorderPoint = $tyre->reorder_point ?? 5;
        
        if ($currentStock <= $minStock) {
            $recommendations[] = [
                'type' => 'critical',
                'message' => 'Stock critique ! Commander immédiatement.',
                'action' => 'order_urgent',
                'priority' => 'high'
            ];
        } elseif ($currentStock <= $reorderPoint) {
            $recommendations[] = [
                'type' => 'warning',
                'message' => 'Niveau de stock bas. Planifier une commande.',
                'action' => 'order_planned',
                'priority' => 'medium'
            ];
        }
        
        // Recommandation de prix
        if ($tyre->purchase_price && $tyre->selling_price) {
            $margin = (($tyre->selling_price - $tyre->purchase_price) / $tyre->purchase_price) * 100;
            
            if ($margin < 20) {
                $recommendations[] = [
                    'type' => 'info',
                    'message' => 'Marge faible. Considérer une augmentation de prix.',
                    'action' => 'price_review',
                    'priority' => 'low'
                ];
            }
        }
        
        // Recommandation saisonnière
        $seasonalRecommendation = $this->getSeasonalRecommendation($tyre);
        if ($seasonalRecommendation) {
            $recommendations[] = $seasonalRecommendation;
        }
        
        return $recommendations;
    }
    
    /**
     * Analyse des performances des pneus
     */
    public function analyzeTyrePerformance($tyreId)
    {
        $tyre = Tyre::find($tyreId);
        if (!$tyre) return null;
        
        $performance = [
            'efficiency_score' => 0,
            'safety_score' => 0,
            'noise_score' => 0,
            'overall_score' => 0
        ];
        
        // Score d'efficacité énergétique
        if ($tyre->fuel_efficiency) {
            $efficiencyMap = ['A' => 100, 'B' => 85, 'C' => 70, 'D' => 55, 'E' => 40, 'F' => 25, 'G' => 10];
            $performance['efficiency_score'] = $efficiencyMap[$tyre->fuel_efficiency] ?? 0;
        }
        
        // Score de sécurité (adhérence sur sol mouillé)
        if ($tyre->wet_grip) {
            $gripMap = ['A' => 100, 'B' => 85, 'C' => 70, 'D' => 55, 'E' => 40, 'F' => 25, 'G' => 10];
            $performance['safety_score'] = $gripMap[$tyre->wet_grip] ?? 0;
        }
        
        // Score de bruit
        if ($tyre->noise_level) {
            $noiseMap = ['A' => 100, 'B' => 70, 'C' => 40];
            $performance['noise_score'] = $noiseMap[$tyre->noise_level] ?? 0;
        }
        
        // Score global
        $scores = array_filter([$performance['efficiency_score'], $performance['safety_score'], $performance['noise_score']]);
        if (!empty($scores)) {
            $performance['overall_score'] = round(array_sum($scores) / count($scores));
        }
        
        return $performance;
    }
    
    /**
     * Facteur saisonnier pour les prédictions
     */
    private function getSeasonalFactor($season)
    {
        $currentMonth = Carbon::now()->month;
        
        switch ($season) {
            case 'summer':
                return $currentMonth >= 4 && $currentMonth <= 9 ? 1.3 : 0.7;
            case 'winter':
                return $currentMonth >= 10 || $currentMonth <= 3 ? 1.4 : 0.6;
            default: // all-season
                return 1.0;
        }
    }
    
    /**
     * Demande annuelle estimée
     */
    private function getAnnualDemand($tyreId)
    {
        $monthlyAverage = StockMovement::where('tyre_id', $tyreId)
            ->where('type', 'exit')
            ->where('created_at', '>=', Carbon::now()->subMonths(6))
            ->count() / 6;
            
        return round($monthlyAverage * 12);
    }
    
    /**
     * Prédiction par défaut pour les nouveaux pneus
     */
    private function getDefaultPrediction($tyre)
    {
        $baseDemand = 5; // Demande de base mensuelle
        
        // Ajustement selon la catégorie de marque
        $brandMultiplier = [
            'premium' => 1.5,
            'brand' => 1.0,
            'budget' => 0.8
        ];
        
        $multiplier = $brandMultiplier[$tyre->brand_category ?? 'brand'] ?? 1.0;
        
        return round($baseDemand * $multiplier, 2);
    }
    
    /**
     * Recommandation saisonnière
     */
    private function getSeasonalRecommendation($tyre)
    {
        $currentMonth = Carbon::now()->month;
        $season = $tyre->season ?? 'all-season';
        
        if ($season === 'summer' && ($currentMonth < 4 || $currentMonth > 9)) {
            return [
                'type' => 'seasonal',
                'message' => 'Période hivernale. Réduire les stocks de pneus été.',
                'action' => 'reduce_summer_stock',
                'priority' => 'medium'
            ];
        }
        
        if ($season === 'winter' && ($currentMonth >= 4 && $currentMonth <= 9)) {
            return [
                'type' => 'seasonal',
                'message' => 'Période estivale. Réduire les stocks de pneus hiver.',
                'action' => 'reduce_winter_stock',
                'priority' => 'medium'
            ];
        }
        
        return null;
    }
} 