<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;
use App\Models\Tyre;
use App\Models\StockMovement;
use App\Models\Locker;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class LogistiqueController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:logistique,direction,admin']);
        
        // Vérifier les autorisations pour chaque méthode
        $this->middleware(function ($request, $next) {
            if (!auth()->check()) {
                return redirect()->route('login');
            }
            
            $user = auth()->user();
            
            // Vérifier si l'utilisateur a un rôle valide
            if (!$user->isLogistique() && !$user->isDirection() && !$user->isAdmin()) {
                return redirect()->route('home')->with('error', 'Accès non autorisé.');
            }
            
            return $next($request);
        });
    }

    /**
     * Tableau de bord logistique
     * Affiche les statistiques et les alertes pour le personnel logistique
     */
    /**
     * Affiche le tableau de bord de la logistique
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        try {
            // Récupérer les statistiques
            $stats = $this->getLogistiqueStats();
            
            // Récupérer les mouvements récents avec les relations nécessaires
            $recentMovements = StockMovement::with(['tyre', 'user'])
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get();
                
            // Alertes de stock bas (moins de 5 unités)
            $lowStockAlerts = Tyre::where('quantity', '<=', 5)
                ->where('quantity', '>', 0) // Seulement les pneus en stock
                ->with(['locker']) // Charger la relation locker
                ->orderBy('quantity')
                ->get();
                
            // Casiers disponibles
            $availableLockers = Locker::where('status', 'disponible')
                ->orderBy('location')
                ->get();
            
            // Préparer les données pour la vue
            $data = [
                // Statistiques principales
                'tyresInStock' => $stats['total_tyres'],
                'activeVehicles' => $stats['active_vehicles'],
                'usedLockers' => $stats['used_lockers'],
                'todayMovements' => $stats['today_movements'],
                'availableLockers' => $availableLockers,
                'recentMovements' => $recentMovements,
                'lowStockAlerts' => $lowStockAlerts,
                'user' => auth()->user(),
                
                // Données supplémentaires pour les graphiques et tableaux
                'tyresByStatus' => $stats['tyres_by_status'],
                'vehiclesByStatus' => $stats['vehicles_by_status'],
                'movementsByType' => $stats['movements_by_type'],
                'lockersByLocation' => $stats['lockers_by_location'],
                'entriesThisMonth' => $stats['entries_month'],
                'exitsThisMonth' => $stats['exits_month'],
                'exitsToday' => $stats['exits_today'],
                'totalAvailableLockers' => $stats['available_lockers'],
                'totalLockers' => $stats['total_lockers']
            ];
            
            return view('logistique.dashboard', $data);
            
        } catch (\Exception $e) {
            \Log::error('Erreur dans LogistiqueController@index: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Une erreur est survenue lors du chargement du tableau de bord.');
        }
    }

    /**
     * Formulaire d'entrée/sortie de stock
     * Permet d'enregistrer les entrées et sorties de pneus
     */
    public function stockForm()
    {
        try {
            // Vérifier les autorisations
            if (!auth()->user()->can('manage_stock')) {
                return redirect()->route('logistique.dashboard')
                    ->with('error', 'Vous n\'êtes pas autorisé à accéder à cette page.');
            }
            
            // Récupérer les casiers disponibles
            $lockers = Locker::available()
                ->orderBy('location')
                ->get();
            
            // Récupérer les utilisateurs actifs
            $users = User::where('is_active', true)
                ->orderBy('name')
                ->get();
            
            // Récupérer les véhicules récemment utilisés
            $recentVehicles = Vehicle::with(['tyres'])
                ->latest()
                ->take(10)
                ->get();
            
            // Préparer les données pour la vue
            $data = [
                'lockers' => $lockers,
                'users' => $users,
                'recentVehicles' => $recentVehicles,
                'movementTypes' => [
                    'in' => 'Entrée en stock',
                    'out' => 'Sortie de stock',
                    'transfer' => 'Transfert entre casiers'
                ],
                'tyreConditions' => [
                    'new' => 'Neuf',
                    'used' => 'Usagé',
                    'retreaded' => 'Rechapé',
                    'damaged' => 'Endommagé'
                ]
            ];
            
            return view('logistique.stock-form', $data);
            
        } catch (\Exception $e) {
            \Log::error('Erreur dans LogistiqueController@stockForm: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Une erreur est survenue lors du chargement du formulaire.');
        }
    }

    /**
     * Rechercher un véhicule
     */
    public function searchVehicle(Request $request)
    {
        $query = $request->get('query');
        
        // Log pour débogage
        \Log::info('Recherche véhicule avec query: ' . $query);
        
        $vehicles = Vehicle::where(function($q) use ($query) {
            $q->where('chassis_number', 'like', '%' . $query . '%')
              ->orWhere('registration_number', 'like', '%' . $query . '%')
              ->orWhere('owner_first_name', 'like', '%' . $query . '%')
              ->orWhere('owner_last_name', 'like', '%' . $query . '%')
              ->orWhere('brand', 'like', '%' . $query . '%')
              ->orWhere('model', 'like', '%' . $query . '%');
        })->get();
        
        // Log pour débogage
        \Log::info('Véhicules trouvés: ' . $vehicles->count());
        
        return response()->json($vehicles);
    }

    /**
     * Enregistrer une entrée de stock
     */
    public function storeEntry(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'locker_id' => 'nullable|exists:lockers,id',
            'equipment_type' => 'required|string',
            'front_tyres_dimension' => 'nullable|string',
            'rear_tyres_dimension' => 'nullable|string',
            'wheels_type' => 'nullable|string',
            'front_dr_int' => 'required|integer|min:1|max:10',
            'front_dr_ext' => 'required|integer|min:1|max:10',
            'front_g_int' => 'required|integer|min:1|max:10',
            'front_g_ext' => 'required|integer|min:1|max:10',
            'rear_dr_int' => 'required|integer|min:1|max:10',
            'rear_dr_ext' => 'required|integer|min:1|max:10',
            'rear_g_int' => 'required|integer|min:1|max:10',
            'rear_g_ext' => 'required|integer|min:1|max:10',
            'movement_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            // Créer le pneu
            $tyre = Tyre::create([
                'vehicle_id' => $request->vehicle_id,
                'locker_id' => $request->locker_id,
                'equipment_type' => $request->equipment_type,
                'front_tyres_dimension' => $request->front_tyres_dimension,
                'rear_tyres_dimension' => $request->rear_tyres_dimension,
                'wheels_type' => $request->wheels_type,
                'front_dr_int' => $request->front_dr_int,
                'front_dr_ext' => $request->front_dr_ext,
                'front_g_int' => $request->front_g_int,
                'front_g_ext' => $request->front_g_ext,
                'rear_dr_int' => $request->rear_dr_int,
                'rear_dr_ext' => $request->rear_dr_ext,
                'rear_g_int' => $request->rear_g_int,
                'rear_g_ext' => $request->rear_g_ext,
                'status' => 'en_stock',
                'stored_at' => now(),
            ]);

            // Générer QR code
            $qrData = json_encode([
                'tyre_id' => $tyre->id,
                'vehicle_id' => $tyre->vehicle_id,
                'chassis' => $tyre->vehicle->chassis_number,
                'equipment_type' => $tyre->equipment_type,
                'stored_at' => $tyre->stored_at->format('Y-m-d H:i:s')
            ]);

            $tyre->update(['qr_code' => $qrData]);

            // Créer le mouvement de stock
            $movement = StockMovement::create([
                'vehicle_id' => $request->vehicle_id,
                'tyre_id' => $tyre->id,
                'locker_id' => $request->locker_id,
                'user_id' => auth()->id(),
                'type' => 'entree',
                'status' => 'en_stock',
                'movement_date' => $request->movement_date,
                'notes' => $request->notes,
                'qr_code' => $qrData,
            ]);

            // Mettre à jour le statut du casier si spécifié
            if ($request->locker_id) {
                Locker::find($request->locker_id)->update(['status' => 'occupe']);
            }

            // Mettre à jour le statut du véhicule
            Vehicle::find($request->vehicle_id)->update(['status' => 'en_stock']);

            DB::commit();

            return redirect()->route('logistique.stock-form')
                ->with('success', 'Entrée de stock enregistrée avec succès.')
                ->with('qr_code', $qrData);

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('logistique.stock-form')
                ->with('error', 'Erreur lors de l\'enregistrement: ' . $e->getMessage());
        }
    }

    /**
     * Enregistrer une sortie de stock
     */
    public function storeExit(Request $request)
    {
        $request->validate([
            'tyre_id' => 'required|exists:tyres,id',
            'movement_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $tyre = Tyre::findOrFail($request->tyre_id);
            
            // Vérifier que le pneu est en stock
            if ($tyre->status !== 'en_stock') {
                throw new \Exception('Ce pneu n\'est pas en stock.');
            }

            // Créer le mouvement de sortie
            $movement = StockMovement::create([
                'vehicle_id' => $tyre->vehicle_id,
                'tyre_id' => $tyre->id,
                'locker_id' => $tyre->locker_id,
                'user_id' => auth()->id(),
                'type' => 'sortie',
                'status' => 'destocke',
                'movement_date' => $request->movement_date,
                'notes' => $request->notes,
            ]);

            // Mettre à jour le statut du pneu
            $tyre->update([
                'status' => 'destocke',
                'removed_at' => now(),
            ]);

            // Libérer le casier si il était occupé
            if ($tyre->locker_id) {
                Locker::find($tyre->locker_id)->update(['status' => 'disponible']);
            }

            // Vérifier si le véhicule a encore des pneus en stock
            $remainingTyres = Tyre::where('vehicle_id', $tyre->vehicle_id)
                ->where('status', 'en_stock')
                ->count();

            if ($remainingTyres === 0) {
                Vehicle::find($tyre->vehicle_id)->update(['status' => 'destocke']);
            }

            DB::commit();

            return redirect()->route('logistique.stock-form')
                ->with('success', 'Sortie de stock enregistrée avec succès.');

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('logistique.stock-form')
                ->with('error', 'Erreur lors de la sortie: ' . $e->getMessage());
        }
    }

    /**
     * Historique des mouvements
     */
    public function history(Request $request)
    {
        $query = StockMovement::with(['vehicle', 'tyre', 'user', 'locker']);

        // Filtres
        if ($request->filled('chassis')) {
            $query->whereHas('vehicle', function($q) use ($request) {
                $q->where('chassis_number', 'like', '%' . $request->chassis . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('date_from')) {
            $query->where('movement_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('movement_date', '<=', $request->date_to);
        }

        $movements = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('logistique.history', compact('movements'));
    }

    /**
     * Scanner QR code
     */
    public function scanQR(Request $request)
    {
        $qrData = $request->get('qr_data');
        
        try {
            $data = json_decode($qrData, true);
            
            if (!$data || !isset($data['tyre_id'])) {
                return response()->json(['error' => 'QR code invalide'], 400);
            }

            $tyre = Tyre::with(['vehicle', 'locker'])->find($data['tyre_id']);
            
            if (!$tyre) {
                return response()->json(['error' => 'Pneu non trouvé'], 404);
            }

            return response()->json([
                'success' => true,
                'tyre' => $tyre,
                'vehicle' => $tyre->vehicle,
                'locker' => $tyre->locker,
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Erreur lors du scan'], 500);
        }
    }

    /**
     * Générer QR code pour un pneu
     * 
     * @param int $tyreId
     * @return \Illuminate\Http\JsonResponse
     */
    public function generateQR($tyreId)
    {
        try {
            $tyre = Tyre::with('vehicle')->findOrFail($tyreId);
            
            $qrData = json_encode([
                'tyre_id' => $tyre->id,
                'vehicle_id' => $tyre->vehicle_id,
                'chassis' => $tyre->vehicle ? $tyre->vehicle->chassis_number : null,
                'equipment_type' => $tyre->equipment_type,
                'stored_at' => $tyre->stored_at ? $tyre->stored_at->format('Y-m-d H:i:s') : null
            ]);

            $qrCode = QrCode::size(300)->generate($qrData);

            return response()->json([
                'success' => true,
                'qr_code' => $qrCode,
                'tyre' => [
                    'id' => $tyre->id,
                    'reference' => $tyre->reference,
                    'status' => $tyre->status
                ]
            ]);
        } catch (\Exception $e) {
            \Log::error('Erreur lors de la génération du QR code: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la génération du QR code: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Récupère les statistiques pour le tableau de bord logistique
     * 
     * @return array
     */
    private function getLogistiqueStats()
    {
        try {
            $today = now()->startOfDay();
            $thisMonth = now()->startOfMonth();
            
            return [
                // Statistiques de base
                'total_tyres' => Tyre::count(),
                'active_vehicles' => Vehicle::where('status', 'actif')->count(),
                'used_lockers' => Locker::where('status', 'occupied')->count(),
                'total_lockers' => Locker::count(),
                'recent_movements' => StockMovement::where('created_at', '>=', now()->subDays(7))->count(),
                'today_movements' => StockMovement::whereDate('created_at', today())->count(),
                'available_lockers' => Locker::where('status', 'disponible')->count(),
                
                // Détails des pneus par état
                'tyres_by_status' => Tyre::select('status', DB::raw('count(*) as total'))
                    ->groupBy('status')
                    ->pluck('total', 'status'),
                    
                // Détails des véhicules par statut
                'vehicles_by_status' => Vehicle::select('status', DB::raw('count(*) as total'))
                    ->groupBy('status')
                    ->pluck('total', 'status'),
                    
                // Détails des mouvements par type
                'movements_by_type' => StockMovement::select('type', DB::raw('count(*) as total'))
                    ->where('created_at', '>=', now()->subDays(30))
                    ->groupBy('type')
                    ->pluck('total', 'type'),
                    
                // Détails des casiers par emplacement
                'lockers_by_location' => Locker::select('location', DB::raw('count(*) as total'))
                    ->groupBy('location')
                    ->pluck('total', 'location'),
                    
                // Statistiques de mouvement
                'exits_today' => StockMovement::where('type', 'sortie')
                    ->whereDate('movement_date', $today)
                    ->count(),
                    
                'entries_month' => StockMovement::where('type', 'entree')
                    ->where('movement_date', '>=', $thisMonth)
                    ->count(),
                    
                'exits_month' => StockMovement::where('type', 'sortie')
                    ->where('movement_date', '>=', $thisMonth)
                    ->count(),
                
                // Statistiques supplémentaires
                'entries_month' => $this->getMonthlyEntries($thisMonth),
                'exits_month' => $this->getMonthlyExits($thisMonth),
                'exits_today' => $this->getTodaysExits($today)
            ];
        } catch (\Exception $e) {
            \Log::error('Erreur dans getLogistiqueStats: ' . $e->getMessage());
            return $this->getDefaultStats();
        }
    }
    
    /**
     * Récupère le nombre d'entrées du mois
     * 
     * @param \Carbon\Carbon $monthStart
     * @return int
     */
    private function getMonthlyEntries($monthStart)
    {
        return StockMovement::where('type', 'entree')
            ->where('movement_date', '>=', $monthStart)
            ->count();
    }
    
    /**
     * Récupère le nombre de sorties du mois
     * 
     * @param \Carbon\Carbon $monthStart
     * @return int
     */
    private function getMonthlyExits($monthStart)
    {
        return StockMovement::where('type', 'sortie')
            ->where('movement_date', '>=', $monthStart)
            ->count();
    }
    
    /**
     * Récupère le nombre de sorties du jour
     * 
     * @param \Carbon\Carbon $today
     * @return int
     */
    private function getTodaysExits($today)
    {
        return StockMovement::where('type', 'sortie')
            ->whereDate('movement_date', $today)
            ->count();
    }
    
    /**
     * Retourne des statistiques par défaut en cas d'erreur
     * 
     * @return array
     */
    private function getDefaultStats()
    {
        return [
            'total_tyres' => 0,
            'active_vehicles' => 0,
            'used_lockers' => 0,
            'total_lockers' => 0,
            'recent_movements' => 0,
            'today_movements' => 0,
            'available_lockers' => 0,
            'tyres_by_status' => collect(),
            'vehicles_by_status' => collect(),
            'movements_by_type' => collect(),
            'lockers_by_location' => collect(),
            'entries_month' => 0,
            'exits_month' => 0,
            'exits_today' => 0
        ];
    }

    /**
     * Récupère les mouvements récents
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    private function getRecentMovements()
    {
        try {
            return StockMovement::with(['vehicle', 'user', 'locker'])
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();
        } catch (\Exception $e) {
            \Log::error('Erreur dans getRecentMovements: ' . $e->getMessage());
            return collect();
        }
    }

    /**
     * Récupère les casiers disponibles
     * 
     * @return \Illuminate\Database\Eloquent\Collection
     */
    private function getAvailableLockers()
    {
        try {
            return Locker::where('status', 'disponible')
                ->orderBy('location')
                ->get();
        } catch (\Exception $e) {
            \Log::error('Erreur dans getAvailableLockers: ' . $e->getMessage());
            return collect();
        }
    }
}
