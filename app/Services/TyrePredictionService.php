<?php

namespace App\Services;

use App\Models\Tyre;
use App\Models\TyreInspection;
use Illuminate\Support\Facades\DB;

class TyrePredictionService
{
    /**
     * Calculer les prédictions basées sur l'analyse IA et l'historique
     */
    public function calculatePredictions(Tyre $tyre, array $aiAnalysis): array
    {
        $wearPercentage = $aiAnalysis['wear_percentage'] ?? 50;
        $conditionScore = $aiAnalysis['condition_score'] ?? 5;
        $safetyLevel = $aiAnalysis['safety_level'] ?? 'moyen';

        // Calculer les km restants basés sur l'usure
        $kmRemaining = $this->calculateRemainingKilometers($tyre, $wearPercentage);

        // Déterminer le statut global
        $status = $this->determineStatus($wearPercentage, $conditionScore, $safetyLevel);

        // Générer les recommandations
        $recommendations = $this->generateRecommendations($tyre, $aiAnalysis, $status);

        // Prédire la prochaine inspection
        $nextInspectionDate = $this->predictNextInspection($kmRemaining, $status);

        return [
            'km_remaining' => $kmRemaining,
            'status' => $status,
            'status_label' => $this->getStatusLabel($status),
            'status_color' => $this->getStatusColor($status),
            'priority_level' => $this->getPriorityLevel($status),
            'recommendations' => $recommendations,
            'next_inspection_date' => $nextInspectionDate,
            'replacement_urgency' => $this->getReplacementUrgency($wearPercentage, $safetyLevel),
            'estimated_replacement_date' => $this->estimateReplacementDate($kmRemaining),
            'cost_estimation' => $this->estimateReplacementCost($tyre),
            'performance_impact' => $this->assessPerformanceImpact($wearPercentage, $conditionScore)
        ];
    }

    /**
     * Calculer les kilomètres restants
     */
    private function calculateRemainingKilometers(Tyre $tyre, int $wearPercentage): int
    {
        // Récupérer l'historique des inspections pour ce pneu
        $previousInspections = TyreInspection::where('tyre_id', $tyre->id)
            ->orderBy('inspection_date', 'desc')
            ->take(3)
            ->get();

        // Si on a un historique, calculer le taux d'usure
        if ($previousInspections->count() >= 2) {
            $wearRate = $this->calculateWearRate($previousInspections);
            $remainingWear = 100 - $wearPercentage;
            return max(0, round($remainingWear / $wearRate * 1000)); // Estimation en km
        }

        // Calcul basique basé sur l'usure actuelle
        $remainingWearPercentage = 100 - $wearPercentage;
        $estimatedTotalLife = 60000; // Durée de vie moyenne d'un pneu Mercedes

        // Ajustements selon le type de pneu
        if (str_contains(strtolower($tyre->model ?? ''), 'sport')) {
            $estimatedTotalLife = 40000;
        } elseif (str_contains(strtolower($tyre->model ?? ''), 'eco')) {
            $estimatedTotalLife = 80000;
        }

        return max(0, round($estimatedTotalLife * ($remainingWearPercentage / 100)));
    }

    /**
     * Calculer le taux d'usure basé sur l'historique
     */
    private function calculateWearRate($inspections): float
    {
        if ($inspections->count() < 2) return 0.05; // Taux par défaut

        $first = $inspections->last();
        $latest = $inspections->first();
        
        $wearDifference = $latest->wear_percentage - $first->wear_percentage;
        $daysDifference = $latest->inspection_date->diffInDays($first->inspection_date);
        
        return $daysDifference > 0 ? $wearDifference / $daysDifference : 0.05;
    }

    /**
     * Déterminer le statut global du pneu
     */
    private function determineStatus(int $wearPercentage, int $conditionScore, string $safetyLevel): string
    {
        // Statut critique basé sur la sécurité
        if ($safetyLevel === 'dangereux' || $wearPercentage >= 90) {
            return 'replace_immediately';
        }

        // Remplacement bientôt nécessaire
        if ($safetyLevel === 'faible' || $wearPercentage >= 75 || $conditionScore <= 3) {
            return 'replace_soon';
        }

        // Surveillance recommandée
        if ($wearPercentage >= 60 || $conditionScore <= 5) {
            return 'monitor_closely';
        }

        // Rotation recommandée
        if ($wearPercentage >= 40) {
            return 'rotation_recommended';
        }

        // Bon état
        return 'good_condition';
    }

    /**
     * Générer les recommandations
     */
    private function generateRecommendations(Tyre $tyre, array $aiAnalysis, string $status): array
    {
        $recommendations = [];

        switch ($status) {
            case 'replace_immediately':
                $recommendations[] = '🚨 URGENT: Remplacer immédiatement ce pneu';
                $recommendations[] = '⛔ Ne pas rouler avec ce pneu';
                $recommendations[] = '📞 Contacter le service technique';
                break;

            case 'replace_soon':
                $recommendations[] = '⚠️ Planifier le remplacement dans les 2-4 semaines';
                $recommendations[] = '🚗 Éviter les longs trajets';
                $recommendations[] = '📋 Préparer la commande du pneu de remplacement';
                break;

            case 'monitor_closely':
                $recommendations[] = '👀 Surveiller l\'évolution de l\'usure';
                $recommendations[] = '📅 Inspection recommandée dans 1 mois';
                $recommendations[] = '🔄 Envisager une rotation des pneus';
                break;

            case 'rotation_recommended':
                $recommendations[] = '🔄 Rotation des pneus recommandée';
                $recommendations[] = '⚖️ Vérifier l\'équilibrage des roues';
                $recommendations[] = '📐 Contrôler la géométrie du véhicule';
                break;

            default:
                $recommendations[] = '✅ Pneu en bon état';
                $recommendations[] = '📅 Prochaine inspection dans 3 mois';
                break;
        }

        // Recommandations basées sur les défauts détectés
        if (!empty($aiAnalysis['defects'])) {
            foreach ($aiAnalysis['defects'] as $defect) {
                if (str_contains(strtolower($defect), 'fissure')) {
                    $recommendations[] = '🔍 Surveiller l\'évolution des fissures';
                }
                if (str_contains(strtolower($defect), 'objet')) {
                    $recommendations[] = '🔧 Retirer l\'objet incrusté si possible';
                }
            }
        }

        return $recommendations;
    }

    /**
     * Prédire la prochaine inspection
     */
    private function predictNextInspection(int $kmRemaining, string $status): string
    {
        switch($status) {
            case 'replace_immediately':
                $days = 0;
                break;
            case 'replace_soon':
                $days = 14;
                break;
            case 'monitor_closely':
                $days = 30;
                break;
            case 'rotation_recommended':
                $days = 60;
                break;
            default:
                $days = 90;
                break;
        }

        return now()->addDays($days)->format('d/m/Y');
    }

    /**
     * Obtenir le label du statut
     */
    private function getStatusLabel(string $status): string
    {
        switch($status) {
            case 'replace_immediately':
                return 'Remplacer immédiatement';
            case 'replace_soon':
                return 'Remplacer bientôt';
            case 'monitor_closely':
                return 'Surveiller de près';
            case 'rotation_recommended':
                return 'Rotation recommandée';
            case 'good_condition':
                return 'Bon état';
            default:
                return 'État inconnu';
        }
    }

    /**
     * Obtenir la couleur du statut
     */
    private function getStatusColor(string $status): string
    {
        switch($status) {
            case 'replace_immediately':
                return 'danger';
            case 'replace_soon':
                return 'warning';
            case 'monitor_closely':
                return 'info';
            case 'rotation_recommended':
                return 'primary';
            case 'good_condition':
                return 'success';
            default:
                return 'secondary';
        }
    }

    /**
     * Obtenir le niveau de priorité
     */
    private function getPriorityLevel(string $status): int
    {
        switch($status) {
            case 'replace_immediately':
                return 5;
            case 'replace_soon':
                return 4;
            case 'monitor_closely':
                return 3;
            case 'rotation_recommended':
                return 2;
            case 'good_condition':
                return 1;
            default:
                return 0;
        }
    }

    /**
     * Évaluer l'urgence de remplacement
     */
    private function getReplacementUrgency(int $wearPercentage, string $safetyLevel): string
    {
        if ($safetyLevel === 'dangereux' || $wearPercentage >= 90) {
            return 'Immédiate';
        } elseif ($wearPercentage >= 75) {
            return 'Élevée';
        } elseif ($wearPercentage >= 60) {
            return 'Modérée';
        } else {
            return 'Faible';
        }
    }

    /**
     * Estimer la date de remplacement
     */
    private function estimateReplacementDate(int $kmRemaining): string
    {
        // Estimation basée sur 1500 km/mois en moyenne
        $monthsRemaining = max(1, round($kmRemaining / 1500));
        return now()->addMonths($monthsRemaining)->format('M Y');
    }

    /**
     * Estimer le coût de remplacement
     */
    private function estimateReplacementCost(Tyre $tyre): array
    {
        // Coûts estimés selon la taille du pneu
        $baseCost = 180; // Coût par défaut
        if (str_contains($tyre->size ?? '', '17')) {
            $baseCost = 150;
        } elseif (str_contains($tyre->size ?? '', '18')) {
            $baseCost = 200;
        } elseif (str_contains($tyre->size ?? '', '19')) {
            $baseCost = 250;
        } elseif (str_contains($tyre->size ?? '', '20')) {
            $baseCost = 300;
        }

        return [
            'min' => $baseCost * 0.8,
            'max' => $baseCost * 1.2,
            'currency' => '€'
        ];
    }

    /**
     * Évaluer l'impact sur les performances
     */
    private function assessPerformanceImpact(int $wearPercentage, int $conditionScore): array
    {
        $gripReduction = min(30, $wearPercentage * 0.3);
        $brakeDistance = min(15, $wearPercentage * 0.15);
        
        return [
            'grip_reduction' => round($gripReduction) . '%',
            'brake_distance_increase' => round($brakeDistance) . '%',
            'fuel_consumption_impact' => $wearPercentage > 70 ? '+2-5%' : 'Négligeable'
        ];
    }
}
