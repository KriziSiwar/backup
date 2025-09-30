<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\TyreAIService;
use App\Models\Tyre;
use Illuminate\Support\Facades\DB;

class TyreAIController extends Controller
{
    protected $aiService;

    public function __construct(TyreAIService $aiService)
    {
        $this->aiService = $aiService;
    }

    /**
     * Dashboard IA principal
     */
    public function dashboard()
    {
        $aiInsights = $this->getAIInsights();
        
        return view('tyres.ai-dashboard', compact('aiInsights'));
    }

    /**
     * Analyse des tendances de demande
     */
    public function demandTrends()
    {
        $trends = $this->aiService->analyzeDemandTrends();
        
        return response()->json([
            'success' => true,
            'data' => $trends
        ]);
    }

    /**
     * Prédiction de demande pour un pneu spécifique
     */
    public function predictDemand(Request $request, $tyreId)
    {
        $months = $request->get('months', 3);
        $prediction = $this->aiService->predictDemand($tyreId, $months);
        
        return response()->json([
            'success' => true,
            'data' => [
                'tyre_id' => $tyreId,
                'prediction' => $prediction,
                'months' => $months
            ]
        ]);
    }

    /**
     * Calcul de la quantité optimale de commande
     */
    public function optimalOrderQuantity($tyreId)
    {
        $eoq = $this->aiService->calculateOptimalOrderQuantity($tyreId);
        
        return response()->json([
            'success' => true,
            'data' => [
                'tyre_id' => $tyreId,
                'optimal_quantity' => $eoq
            ]
        ]);
    }

    /**
     * Recommandations IA pour un pneu
     */
    public function getRecommendations($tyreId)
    {
        $recommendations = $this->aiService->getAIRecommendations($tyreId);
        
        return response()->json([
            'success' => true,
            'data' => [
                'tyre_id' => $tyreId,
                'recommendations' => $recommendations
            ]
        ]);
    }

    /**
     * Analyse des performances d'un pneu
     */
    public function analyzePerformance($tyreId)
    {
        $performance = $this->aiService->analyzeTyrePerformance($tyreId);
        
        return response()->json([
            'success' => true,
            'data' => [
                'tyre_id' => $tyreId,
                'performance' => $performance
            ]
        ]);
    }

    /**
     * Analyse complète IA de tous les pneus
     */
    public function comprehensiveAnalysis()
    {
        $tyres = Tyre::with(['brand', 'stockMovements'])->get();
        $analysis = [];
        
        foreach ($tyres as $tyre) {
            $analysis[] = [
                'tyre' => $tyre,
                'demand_prediction' => $this->aiService->predictDemand($tyre->id),
                'optimal_order_quantity' => $this->aiService->calculateOptimalOrderQuantity($tyre->id),
                'recommendations' => $this->aiService->getAIRecommendations($tyre->id),
                'performance' => $this->aiService->analyzeTyrePerformance($tyre->id)
            ];
        }
        
        return response()->json([
            'success' => true,
            'data' => $analysis
        ]);
    }

    /**
     * Alertes IA en temps réel
     */
    public function getAlerts()
    {
        $alerts = [];
        
        // Pneus en stock critique
        $criticalStock = Tyre::where('quantity', '<=', DB::raw('min_stock_level'))
            ->with('brand')
            ->get();
            
        foreach ($criticalStock as $tyre) {
            $alerts[] = [
                'type' => 'critical_stock',
                'tyre_id' => $tyre->id,
                'tyre_name' => $tyre->name,
                'current_stock' => $tyre->quantity,
                'min_stock' => $tyre->min_stock_level,
                'message' => "Stock critique pour {$tyre->name}",
                'priority' => 'high'
            ];
        }
        
        // Pneus à commander
        $reorderNeeded = Tyre::where('quantity', '<=', DB::raw('reorder_point'))
            ->where('quantity', '>', DB::raw('min_stock_level'))
            ->with('brand')
            ->get();
            
        foreach ($reorderNeeded as $tyre) {
            $alerts[] = [
                'type' => 'reorder_needed',
                'tyre_id' => $tyre->id,
                'tyre_name' => $tyre->name,
                'current_stock' => $tyre->quantity,
                'reorder_point' => $tyre->reorder_point,
                'message' => "Commander {$tyre->name}",
                'priority' => 'medium'
            ];
        }
        
        return response()->json([
            'success' => true,
            'data' => $alerts
        ]);
    }

    /**
     * Statistiques IA avancées
     */
    public function getAIStats()
    {
        $stats = [
            'total_tyres' => Tyre::count(),
            'critical_stock_count' => Tyre::where('quantity', '<=', DB::raw('min_stock_level'))->count(),
            'reorder_needed_count' => Tyre::where('quantity', '<=', DB::raw('reorder_point'))
                ->where('quantity', '>', DB::raw('min_stock_level'))
                ->count(),
            'premium_tyres' => Tyre::where('brand_category', 'premium')->count(),
            'summer_tyres' => Tyre::where('season', 'summer')->count(),
            'winter_tyres' => Tyre::where('season', 'winter')->count(),
            'all_season_tyres' => Tyre::where('season', 'all-season')->count(),
        ];
        
        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }

    /**
     * Insights IA généraux
     */
    private function getAIInsights()
    {
        $insights = [];
        
        // Analyse des tendances
        $trends = $this->aiService->analyzeDemandTrends();
        $recentDemand = array_slice($trends, -3);
        $demandIncrease = 0;
        
        if (count($recentDemand) >= 2) {
            $demandIncrease = (($recentDemand[count($recentDemand)-1]['demand'] - $recentDemand[0]['demand']) / max($recentDemand[0]['demand'], 1)) * 100;
        }
        
        $insights['demand_trend'] = [
            'current' => $recentDemand[count($recentDemand)-1]['demand'] ?? 0,
            'change_percentage' => round($demandIncrease, 2),
            'trend' => $demandIncrease > 0 ? 'increasing' : ($demandIncrease < 0 ? 'decreasing' : 'stable')
        ];
        
        // Recommandations globales
        $insights['global_recommendations'] = [
            'stock_optimization' => 'Optimiser les niveaux de stock selon la saison',
            'pricing_strategy' => 'Réviser les prix des pneus premium',
            'seasonal_planning' => 'Planifier les commandes saisonnières'
        ];
        
        return $insights;
    }
}
