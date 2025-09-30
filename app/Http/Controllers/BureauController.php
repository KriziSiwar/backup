<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;
use App\Models\Tyre;
use App\Models\StockMovement;
use App\Models\Locker;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class BureauController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:bureau,direction,admin']);
        
        // Vérifier les autorisations pour chaque méthode
        $this->middleware(function ($request, $next) {
            if (!auth()->check()) {
                return redirect()->route('login');
            }
            
            $user = auth()->user();
            
            // Vérifier si l'utilisateur a un rôle valide
            if (!$user->isBureau() && !$user->isDirection() && !$user->isAdmin()) {
                return redirect()->route('home')->with('error', 'Accès non autorisé.');
            }
            
            return $next($request);
        });
    }

    /**
     * Tableau de bord du bureau
     * Affiche les statistiques et alertes pour le personnel du bureau
     */
    public function dashboard()
    {
        try {
            $user = auth()->user();
            
            // Récupérer les statistiques pour le tableau de bord
            $stats = $this->getBureauStats();
            
            // Récupérer les véhicules récemment ajoutés ou modifiés
            $recentVehicles = $this->getRecentVehicles(5);
            
            // Récupérer les alertes de stock
            $stockAlerts = $this->getStockAlerts(5);
            
            // Récupérer les derniers mouvements de stock (si l'utilisateur a les droits)
            $recentMovements = [];
            if ($user->isAdmin() || $user->isDirection()) {
                $recentMovements = StockMovement::with(['user', 'tyre', 'vehicle'])
                    ->latest()
                    ->take(5)
                    ->get();
            }
            
            // Préparer les données pour la vue
            $data = [
                'stats' => $stats,
                'recentVehicles' => $recentVehicles,
                'stockAlerts' => $stockAlerts,
                'recentMovements' => $recentMovements,
                'user' => $user
            ];
            
            return view('bureau.dashboard', $data);
            
        } catch (\Exception $e) {
            \Log::error('Erreur dans BureauController@dashboard: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Une erreur est survenue lors du chargement du tableau de bord.');
        }
    }

    /**
     * Consultation des pneus et véhicules
     * Permet de rechercher des pneus et des véhicules selon différents critères
     */
    public function consultation()
    {
        try {
            $user = auth()->user();
            
            // Récupérer les filtres de recherche s'ils existent
            $filters = [
                'status' => request('status'),
                'type' => request('type'),
                'query' => request('q')
            ];
            
            // Initialiser les résultats de recherche
            $tyres = collect();
            $vehicles = collect();
            
            // Si une recherche est effectuée
            if (request()->has('q') && !empty(request('q'))) {
                $searchTerm = trim(request('q'));
                
                // Recherche de pneus
                if (empty(request('type')) || request('type') === 'tyres') {
                    $tyres = Tyre::where(function($query) use ($searchTerm) {
                            $query->where('serial_number', 'LIKE', '%' . $searchTerm . '%')
                                  ->orWhere('brand', 'LIKE', '%' . $searchTerm . '%')
                                  ->orWhere('model', 'LIKE', '%' . $searchTerm . '%')
                                  ->orWhere('dimensions', 'LIKE', '%' . $searchTerm . '%');
                        })
                        ->when(!empty(request('status')), function($query) {
                            $query->where('status', request('status'));
                        })
                        ->with(['vehicle', 'currentLocker'])
                        ->orderBy('created_at', 'desc')
                        ->paginate(10, ['*'], 'tyres_page')
                        ->withQueryString();
                }
                
                // Recherche de véhicules
                if (empty(request('type')) || request('type') === 'vehicles') {
                    $vehicles = Vehicle::where(function($query) use ($searchTerm) {
                            $query->where('registration_number', 'LIKE', '%' . $searchTerm . '%')
                                  ->orWhere('chassis_number', 'LIKE', '%' . $searchTerm . '%')
                                  ->orWhere('brand', 'LIKE', '%' . $searchTerm . '%')
                                  ->orWhere('model', 'LIKE', '%' . $searchTerm . '%')
                                  ->orWhere('owner_name', 'LIKE', '%' . $searchTerm . '%');
                        })
                        ->when(!empty(request('status')), function($query) {
                            $query->where('status', request('status'));
                        })
                        ->with(['tyres'])
                        ->orderBy('created_at', 'desc')
                        ->paginate(10, ['*'], 'vehicles_page')
                        ->withQueryString();
                }
            }
            
            // Préparer les données pour la vue
            $data = [
                'tyres' => $tyres,
                'vehicles' => $vehicles,
                'filters' => $filters,
                'user' => $user
            ];
            
            return view('bureau.consultation', $data);
            
        } catch (\Exception $e) {
            \Log::error('Erreur dans BureauController@consultation: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Une erreur est survenue lors de la recherche.');
        }
    }

    /**
     * Recherche de véhicule
     */
    public function searchVehicle(Request $request)
    {
        // Log de débogage
        \Log::info('Requête de recherche reçue', [
            'url' => $request->fullUrl(),
            'method' => $request->method(),
            'data' => $request->all(),
            'json' => $request->json()->all(),
            'headers' => $request->headers->all()
        ]);
        
        // Récupérer les données de la requête
        $data = $request->json()->all() ?: $request->all();
        \Log::debug('Données de recherche traitées', ['data' => $data]);
        
        // Construire la requête de base
        $vehiclesQuery = Vehicle::query();
        
        // Filtre par statut si spécifié
        if (!empty($data['status'])) {
            $vehiclesQuery->where('status', $data['status']);
        }
        
        // Recherche par terme de recherche si spécifié
        if (!empty($data['query'])) {
            $query = trim($data['query']);
            
            // Nettoyer le numéro de châssis (supprimer les espaces et tirets)
            $cleanChassis = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $query));
            
            // Nettoyer l'immatriculation (mettre en majuscules et supprimer les espaces)
            $cleanRegistration = strtoupper(preg_replace('/\s+/', '', $query));
            
            $vehiclesQuery->where(function($q) use ($query, $cleanChassis, $cleanRegistration) {
                // Recherche exacte sur les 6 derniers chiffres du châssis
                if (preg_match('/[A-HJ-NPR-Z0-9]{17}$/i', $query) || is_numeric($query)) {
                    $lastSix = substr($cleanChassis, -6);
                    $q->orWhere('chassis_number', 'LIKE', '%' . $lastSix);
                }
                
                // Recherche sur l'ensemble du numéro de châssis
                $q->orWhere('chassis_number', 'LIKE', '%' . $cleanChassis . '%');
                
                // Recherche sur l'immatriculation (format standard français)
                if (preg_match('/^[A-Z]{2}[-\s]?\d{3}[-\s]?[A-Z]{2}$/i', $query)) {
                    $q->orWhere('registration_number', $cleanRegistration);
                } else {
                    // Recherche partielle sur l'immatriculation
                    $q->orWhere('registration_number', 'LIKE', '%' . $cleanRegistration . '%');
                }
                
                // Recherche sur le nom/prénom du propriétaire (seulement si plus de 2 caractères)
                if (strlen($query) > 2) {
                    $q->orWhere('owner_first_name', 'LIKE', '%' . $query . '%')
                      ->orWhere('owner_last_name', 'LIKE', '%' . $query . '%');
                }
                
                // Recherche sur le modèle et la marque (seulement si plus de 2 caractères)
                if (strlen($query) > 2) {
                    $q->orWhere('model', 'LIKE', '%' . $query . '%')
                      ->orWhere('brand', 'LIKE', '%' . $query . '%');
                }
            });
        }
        
        // Autres filtres de recherche avancée
        $filters = ['brand', 'model', 'class', 'year_from', 'year_to'];
        foreach ($filters as $filter) {
            if (!empty($data[$filter])) {
                if (str_ends_with($filter, '_from')) {
                    $field = str_replace('_from', '', $filter);
                    $vehiclesQuery->where($field, '>=', $data[$filter]);
                } elseif (str_ends_with($filter, '_to')) {
                    $field = str_replace('_to', '', $filter);
                    $vehiclesQuery->where($field, '<=', $data[$filter]);
                } else {
                    $vehiclesQuery->where($filter, 'like', '%' . $data[$filter] . '%');
                }
            }
        }

        // Exécuter la requête avec les relations
        $vehicles = $vehiclesQuery->with([
            'tyres' => function($q) {
                $q->with('locker');
            },
            'stockMovements' => function($q) {
                $q->with('user')->orderBy('created_at', 'desc');
            }
        ])->get();

        return response()->json([
            'success' => true,
            'message' => count($vehicles) . ' véhicule(s) trouvé(s)',
            'vehicles' => $vehicles,
            'count' => $vehicles->count()
        ]);
    }

    /**
     * Détails d'un véhicule
     */
    public function vehicleDetails($id)
    {
        $vehicle = Vehicle::with([
            'tyres' => function($q) {
                $q->with('locker');
            },
            'stockMovements' => function($q) {
                $q->with(['user', 'locker'])->orderBy('created_at', 'desc');
            }
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'vehicle' => $vehicle
        ]);
    }

    /**
     * Historique d'un véhicule
     */
    public function vehicleHistory($id)
    {
        $movements = StockMovement::where('vehicle_id', $id)
            ->with(['user', 'locker', 'tyre'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'movements' => $movements
        ]);
    }

    /**
     * Recherche par QR code
     */
    public function searchByQR(Request $request)
    {
        $qrData = $request->get('qr_data');
        
        try {
            $data = json_decode($qrData, true);
            
            if (!$data || !isset($data['tyre_id'])) {
                return response()->json(['error' => 'QR code invalide'], 400);
            }

            $tyre = Tyre::with(['vehicle', 'locker', 'stockMovements' => function($q) {
                $q->with('user')->orderBy('created_at', 'desc');
            }])->find($data['tyre_id']);
            
            if (!$tyre) {
                return response()->json(['error' => 'Pneu non trouvé'], 404);
            }

            return response()->json([
                'success' => true,
                'tyre' => $tyre,
                'vehicle' => $tyre->vehicle,
                'locker' => $tyre->locker,
                'movements' => $tyre->stockMovements
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Erreur lors du scan'], 500);
        }
    }

    /**
     * Recherche avancée
     */
    public function advancedSearch(Request $request)
    {
        $query = Vehicle::with(['tyres' => function($q) {
            $q->with('locker');
        }, 'stockMovements' => function($q) {
            $q->with('user');
        }]);

        // Filtres
        if ($request->filled('chassis')) {
            $query->where('chassis_number', 'like', '%' . $request->chassis . '%');
        }

        if ($request->filled('registration')) {
            $query->where('registration_number', 'like', '%' . $request->registration . '%');
        }

        if ($request->filled('owner')) {
            $query->where(function($q) use ($request) {
                $q->where('owner_first_name', 'like', '%' . $request->owner . '%')
                  ->orWhere('owner_last_name', 'like', '%' . $request->owner . '%');
            });
        }

        if ($request->filled('model')) {
            $query->where('model', 'like', '%' . $request->model . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('class')) {
            $query->where('class', 'like', '%' . $request->class . '%');
        }

        $vehicles = $query->orderBy('created_at', 'desc')->paginate(20);

        return response()->json([
            'success' => true,
            'vehicles' => $vehicles
        ]);
    }

    /**
     * Statistiques du bureau
     */
    public function statistics()
    {
        $stats = $this->getBureauStats();
        $monthlyStats = $this->getMonthlyStats();
        $topModels = $this->getTopModels();
        $stockDistribution = $this->getStockDistribution();

        return view('bureau.statistics', compact('stats', 'monthlyStats', 'topModels', 'stockDistribution'));
    }

    /**
     * Export des données
     */
    public function export(Request $request)
    {
        $type = $request->get('type', 'vehicles');
        
        switch ($type) {
            case 'vehicles':
                return $this->exportVehicles($request);
            case 'movements':
                return $this->exportMovements($request);
            case 'tyres':
                return $this->exportTyres($request);
            default:
                return response()->json(['error' => 'Type d\'export non supporté'], 400);
        }
    }

    /**
     * Filtrage par statut
     */
    public function filterByStatus(Request $request)
    {
        $status = $request->get('status');
        
        $vehicles = Vehicle::with(['tyres' => function($q) {
            $q->with('locker');
        }, 'stockMovements' => function($q) {
            $q->with('user');
        }])
        ->where('status', $status)
        ->orderBy('created_at', 'desc')
        ->get();

        return response()->json([
            'success' => true,
            'vehicles' => $vehicles,
            'count' => $vehicles->count(),
            'message' => count($vehicles) . ' véhicule(s) trouvé(s) avec le statut: ' . $status
        ]);
    }

    /**
     * Export des véhicules
     */
    private function exportVehicles($request)
    {
        $vehicles = Vehicle::with(['tyres', 'stockMovements'])->get();
        
        $filename = 'vehicules_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($vehicles) {
            $file = fopen('php://output', 'w');
            
            // En-têtes
            fputcsv($file, [
                'ID', 'Châssis', 'Immatriculation', 'Marque', 'Modèle', 'Classe',
                'Propriétaire', 'Téléphone', 'Email', 'Statut', 'Pneus en stock',
                'Date création'
            ]);

            // Données
            foreach ($vehicles as $vehicle) {
                fputcsv($file, [
                    $vehicle->id,
                    $vehicle->chassis_number,
                    $vehicle->registration_number,
                    $vehicle->brand,
                    $vehicle->model,
                    $vehicle->class,
                    $vehicle->full_owner_name,
                    $vehicle->owner_phone,
                    $vehicle->owner_email,
                    $vehicle->status,
                    $vehicle->tyres->where('status', 'en_stock')->count(),
                    $vehicle->created_at->format('d/m/Y H:i')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export des mouvements
     */
    private function exportMovements($request)
    {
        $movements = StockMovement::with(['vehicle', 'user', 'locker'])->get();
        
        $filename = 'mouvements_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($movements) {
            $file = fopen('php://output', 'w');
            
            // En-têtes
            fputcsv($file, [
                'ID', 'Véhicule', 'Châssis', 'Type', 'Statut', 'Date',
                'Utilisateur', 'Casier', 'Notes'
            ]);

            // Données
            foreach ($movements as $movement) {
                fputcsv($file, [
                    $movement->id,
                    $movement->vehicle->full_vehicle_name ?? '',
                    $movement->vehicle->chassis_number ?? '',
                    $movement->type_label,
                    $movement->status_label,
                    $movement->movement_date->format('d/m/Y'),
                    $movement->user->name ?? '',
                    $movement->locker->number ?? '',
                    $movement->notes
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export des pneus
     */
    private function exportTyres($request)
    {
        $tyres = Tyre::with(['vehicle', 'locker'])->get();
        
        $filename = 'pneus_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($tyres) {
            $file = fopen('php://output', 'w');
            
            // En-têtes
            fputcsv($file, [
                'ID', 'Véhicule', 'Châssis', 'Équipement', 'Pneus avant',
                'Pneus arrière', 'Jantes', 'Casier', 'Usure moyenne',
                'Statut', 'Date stockage'
            ]);

            // Données
            foreach ($tyres as $tyre) {
                fputcsv($file, [
                    $tyre->id,
                    $tyre->vehicle->full_vehicle_name ?? '',
                    $tyre->vehicle->chassis_number ?? '',
                    $tyre->equipment_type,
                    $tyre->front_tyres_dimension,
                    $tyre->rear_tyres_dimension,
                    $tyre->wheels_type,
                    $tyre->locker->number ?? '',
                    $tyre->average_wear,
                    $tyre->status,
                    $tyre->stored_at ? $tyre->stored_at->format('d/m/Y') : ''
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Statistiques bureau
     */
    private function getBureauStats()
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();

        return [
            'total_vehicles' => Vehicle::count(),
            'vehicles_in_stock' => Vehicle::where('status', 'en_stock')->count(),
            'vehicles_destocked' => Vehicle::where('status', 'destocke')->count(),
            'total_tyres' => Tyre::count(),
            'tyres_in_stock' => Tyre::where('status', 'en_stock')->count(),
            'total_movements' => StockMovement::count(),
            'movements_today' => StockMovement::whereDate('movement_date', $today)->count(),
            'movements_month' => StockMovement::where('movement_date', '>=', $thisMonth)->count(),
        ];
    }

    /**
     * Véhicules récents
     */
    private function getRecentVehicles()
    {
        return Vehicle::with(['tyres' => function($q) {
            $q->where('status', 'en_stock');
        }])->orderBy('created_at', 'desc')->limit(10)->get();
    }

    /**
     * Alertes de stock
     */
    private function getStockAlerts()
    {
        // Véhicules avec des pneus usés (usure moyenne < 3)
        return Tyre::with('vehicle')
            ->where('status', 'en_stock')
            ->get()
            ->filter(function($tyre) {
                return $tyre->average_wear < 3;
            })
            ->take(5);
    }

    /**
     * Statistiques mensuelles
     */
    private function getMonthlyStats()
    {
        $months = collect();
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months->push([
                'month' => $date->format('M Y'),
                'entries' => StockMovement::where('type', 'entree')
                    ->whereYear('movement_date', $date->year)
                    ->whereMonth('movement_date', $date->month)
                    ->count(),
                'exits' => StockMovement::where('type', 'sortie')
                    ->whereYear('movement_date', $date->year)
                    ->whereMonth('movement_date', $date->month)
                    ->count(),
            ]);
        }
        
        return $months;
    }

    /**
     * Top modèles
     */
    private function getTopModels()
    {
        return Vehicle::select('model', DB::raw('COUNT(*) as count'))
            ->groupBy('model')
            ->orderBy('count', 'desc')
            ->limit(10)
            ->get();
    }

    /**
     * Distribution du stock
     */
    private function getStockDistribution()
    {
        return [
            'en_stock' => Tyre::where('status', 'en_stock')->count(),
            'destocke' => Tyre::where('status', 'destocke')->count(),
            'archive' => Tyre::where('status', 'archive')->count(),
        ];
    }
}
