<?php

namespace App\Http\Controllers\AI;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tyre;
use App\Models\TyreInspection;
use App\Services\OpenAIVisionService;
use App\Services\TyrePredictionService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class TyreAnalysisController extends Controller
{
    protected $openAIService;
    protected $predictionService;

    public function __construct(OpenAIVisionService $openAIService, TyrePredictionService $predictionService)
    {
        $this->openAIService = $openAIService;
        $this->predictionService = $predictionService;
    }

    /**
     * Afficher l'interface de scan QR + photo
     */
    public function scanInterface()
    {
        return view('ai.tyre-scan');
    }

    /**
     * Analyser un pneu via QR + photo
     */
    public function analyzeTyre(Request $request)
    {
        $request->validate([
            'qr_code' => 'required|string',

            'notes' => 'nullable|string|max:1000'
        ]);

        try {
            // Trouver le pneu par QR code
            $tyre = Tyre::where('qr_code', $request->qr_code)->first();
            if (!$tyre) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pneu non trouvé avec ce QR code'
                ], 404);
            }

            // Sauvegarder la photo
            $photoPath = $request->file('photo')->store('tyre-inspections', 'public');

            // Analyser avec OpenAI Vision
            $openAIService = new OpenAIVisionService();
            $aiAnalysis = $openAIService->analyzeTyreImage(
                storage_path('app/public/' . $photoPath),
                $tyre,
                $request->notes
            );

            // Calculer les prédictions
            $predictionService = new TyrePredictionService();
            $predictions = $predictionService->calculatePredictions($tyre, $aiAnalysis);

            // Sauvegarder l'inspection
            $inspection = TyreInspection::create([
                'tyre_id' => $tyre->id,
                'user_id' => auth()->id(),
                'photo_path' => $photoPath,
                'ai_analysis' => $aiAnalysis,
                'predictions' => $predictions,
                'wear_percentage' => $aiAnalysis['wear_percentage'] ?? 0,
                'condition_score' => $aiAnalysis['condition_score'] ?? 0,
                'km_remaining' => $predictions['km_remaining'] ?? 0,
                'status' => $predictions['status'] ?? 'unknown',
                'notes' => $request->notes,
                'inspection_date' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Analyse terminée avec succès',
                'inspection_id' => $inspection->id,
                'analysis' => $aiAnalysis,
                'predictions' => $predictions
            ]);

        } catch (\Exception $e) {
            \Log::error('Erreur analyse IA pneu: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de l\'analyse. Veuillez réessayer.'
            ], 500);
        }
    }

    /**
     * Afficher les résultats d'une inspection
     */
    public function showInspection($id)
    {
        $inspection = TyreInspection::with(['tyre.vehicle', 'user'])
            ->findOrFail($id);

        return view('ai.inspection-detail', compact('inspection'));
    }

    /**
     * Historique des inspections
     */
    public function inspectionHistory(Request $request)
    {
        $query = TyreInspection::with(['tyre.vehicle', 'user'])
            ->orderBy('inspection_date', 'desc');

        // Filtrer par statut si demandé
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $inspections = $query->paginate(12);

        // Statistiques rapides
        $stats = [
            'total' => TyreInspection::count(),
            'critical' => TyreInspection::whereIn('status', ['replace_immediately', 'replace_soon'])->count(),
            'warning' => TyreInspection::where('status', 'monitor_closely')->count(),
            'good' => TyreInspection::where('status', 'good_condition')->count(),
        ];

        return view('ai.inspections', compact('inspections', 'stats'));
    }

    /**
     * Dashboard IA avec statistiques
     */
    public function aiDashboard()
    {
        // Statistiques par statut
        $stats = [
            'replace_immediately' => TyreInspection::where('status', 'replace_immediately')->count(),
            'replace_soon' => TyreInspection::where('status', 'replace_soon')->count(),
            'monitor_closely' => TyreInspection::where('status', 'monitor_closely')->count(),
            'rotation_recommended' => TyreInspection::where('status', 'rotation_recommended')->count(),
            'good_condition' => TyreInspection::where('status', 'good_condition')->count(),
            'total_inspections' => TyreInspection::count(),
            'inspections_today' => TyreInspection::whereDate('inspection_date', today())->count()
        ];

        // Inspections critiques (à remplacer immédiatement)
        $criticalInspections = TyreInspection::with(['tyre.vehicle', 'user'])
            ->where('status', 'replace_immediately')
            ->orderBy('inspection_date', 'desc')
            ->take(10)
            ->get();

        // Inspections récentes
        $recentInspections = TyreInspection::with(['tyre.vehicle', 'user'])
            ->orderBy('inspection_date', 'desc')
            ->take(6)
            ->get();

        // Données pour graphiques (30 derniers jours)
        $chartData = $this->getChartData();

        return view('ai.dashboard', compact(
            'stats',
            'criticalInspections', 
            'recentInspections',
            'chartData'
        ));
    }

    /**
     * Générer les données pour les graphiques
     */
    private function getChartData()
    {
        $dates = [];
        $counts = [];
        
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dates[] = $date->format('d/m');
            $counts[] = TyreInspection::whereDate('inspection_date', $date->format('Y-m-d'))->count();
        }
        
        return [
            'dates' => $dates,
            'counts' => $counts
        ];
    }
}
