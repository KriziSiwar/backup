<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;
use App\Models\Tyre;
use App\Models\StockMovement;
use App\Models\Locker;
use Illuminate\Support\Facades\DB;

class ConsultationController extends Controller
{
    /**
     * Afficher la page de consultation rapide
     */
    public function index(Request $request)
    {
        $vehicles = null;
        $searchPerformed = false;

        // Recherche par numéro de châssis
        if ($request->filled('chassis_number')) {
            $searchPerformed = true;
            $chassisNumber = $request->chassis_number;
            
            // Recherche par les 6 derniers chiffres ou immatriculation complète
            $vehicles = Vehicle::where(function($query) use ($chassisNumber) {
                $query->where('chassis_number', 'LIKE', '%' . $chassisNumber)
                      ->orWhere('chassis_number', 'LIKE', '%' . substr($chassisNumber, -6));
            })->with(['tyres.locker', 'tyres.stockMovements.user'])->get();
        }

        // Recherche par ID de mouvement (QR code)
        if ($request->filled('movement_id')) {
            $searchPerformed = true;
            $movement = StockMovement::with(['tyre.vehicle', 'tyre.locker', 'user'])->find($request->movement_id);
            
            if ($movement && $movement->tyre && $movement->tyre->vehicle) {
                $vehicles = collect([$movement->tyre->vehicle]);
            }
        }

        // Recherche par numéro de casier
        if ($request->filled('locker_number')) {
            $searchPerformed = true;
            $locker = Locker::where('number', $request->locker_number)
                           ->with(['tyres.vehicle', 'tyres.stockMovements.user'])
                           ->first();
            
            if ($locker && $locker->tyres->count() > 0) {
                $vehicles = $locker->tyres->map(function($tyre) {
                    return $tyre->vehicle;
                })->unique('id');
            }
        }

        return view('consultation-rapide', compact('vehicles', 'searchPerformed'));
    }

    /**
     * Recherche AJAX pour autocomplétion
     */
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        if (strlen($query) < 3) {
            return response()->json([]);
        }

        $vehicles = Vehicle::where('chassis_number', 'LIKE', '%' . $query . '%')
                          ->orWhere('owner_name', 'LIKE', '%' . $query . '%')
                          ->limit(10)
                          ->get(['id', 'chassis_number', 'owner_name', 'marque', 'modele']);

        return response()->json($vehicles);
    }

    /**
     * Obtenir les détails d'un véhicule
     */
    public function getVehicleDetails($id)
    {
        $vehicle = Vehicle::with(['tyres.locker', 'tyres.stockMovements.user'])
                         ->findOrFail($id);

        return response()->json([
            'vehicle' => $vehicle,
            'tyres_count' => $vehicle->tyres->count(),
            'total_movements' => $vehicle->tyres->flatMap->stockMovements->count()
        ]);
    }

    /**
     * Obtenir l'historique des mouvements d'un véhicule
     */
    public function getVehicleHistory($id)
    {
        $vehicle = Vehicle::with(['tyres.stockMovements.user'])->findOrFail($id);
        
        $movements = $vehicle->tyres->flatMap->stockMovements
            ->sortByDesc('date')
            ->values();

        return response()->json($movements);
    }

    /**
     * Recherche par QR code
     */
    public function searchByQR(Request $request)
    {
        $qrData = $request->get('qr_data');
        
        // Décoder le QR code (format: "tyre:123" ou "movement:456")
        $parts = explode(':', $qrData);
        
        if (count($parts) !== 2) {
            return response()->json(['error' => 'Format QR code invalide'], 400);
        }

        $type = $parts[0];
        $id = $parts[1];

        switch ($type) {
            case 'tyre':
                $tyre = Tyre::with(['vehicle', 'locker', 'stockMovements.user'])->find($id);
                if ($tyre) {
                    return response()->json([
                        'type' => 'tyre',
                        'data' => $tyre,
                        'vehicle' => $tyre->vehicle
                    ]);
                }
                break;

            case 'movement':
                $movement = StockMovement::with(['tyre.vehicle', 'tyre.locker', 'user'])->find($id);
                if ($movement) {
                    return response()->json([
                        'type' => 'movement',
                        'data' => $movement,
                        'vehicle' => $movement->tyre->vehicle
                    ]);
                }
                break;

            case 'locker':
                $locker = Locker::with(['tyres.vehicle', 'tyres.stockMovements.user'])->find($id);
                if ($locker) {
                    return response()->json([
                        'type' => 'locker',
                        'data' => $locker,
                        'vehicles' => $locker->tyres->map->vehicle->unique('id')
                    ]);
                }
                break;
        }

        return response()->json(['error' => 'Données non trouvées'], 404);
    }

    /**
     * Générer un QR code pour un pneu
     */
    public function generateQRCode($tyreId)
    {
        $tyre = Tyre::findOrFail($tyreId);
        $qrData = "tyre:{$tyre->id}";
        
        return response()->json([
            'qr_data' => $qrData,
            'tyre' => $tyre
        ]);
    }

    /**
     * Statistiques de consultation
     */
    public function getStats()
    {
        $stats = [
            'total_vehicles' => Vehicle::count(),
            'vehicles_with_tyres' => Vehicle::whereHas('tyres')->count(),
            'total_tyres_in_stock' => Tyre::whereNull('removed_at')->count(),
            'total_movements_today' => StockMovement::whereDate('date', today())->count(),
            'recent_searches' => session('recent_searches', [])
        ];

        return response()->json($stats);
    }

    /**
     * Enregistrer une recherche récente
     */
    public function logSearch(Request $request)
    {
        $searchTerm = $request->get('search_term');
        $searchType = $request->get('search_type', 'chassis');
        
        $recentSearches = session('recent_searches', []);
        $recentSearches[] = [
            'term' => $searchTerm,
            'type' => $searchType,
            'timestamp' => now()->toISOString()
        ];
        
        // Garder seulement les 10 dernières recherches
        $recentSearches = array_slice($recentSearches, -10);
        
        session(['recent_searches' => $recentSearches]);
        
        return response()->json(['success' => true]);
    }

    /**
     * Recherche avancée
     */
    public function advancedSearch(Request $request)
    {
        $query = Vehicle::with(['tyres.locker', 'tyres.stockMovements.user']);

        // Filtres
        if ($request->filled('owner_name')) {
            $query->where('owner_name', 'LIKE', '%' . $request->owner_name . '%');
        }

        if ($request->filled('marque')) {
            $query->where('marque', 'LIKE', '%' . $request->marque . '%');
        }

        if ($request->filled('date_from')) {
            $query->whereHas('tyres', function($q) use ($request) {
                $q->whereDate('created_at', '>=', $request->date_from);
            });
        }

        if ($request->filled('date_to')) {
            $query->whereHas('tyres', function($q) use ($request) {
                $q->whereDate('created_at', '<=', $request->date_to);
            });
        }

        $vehicles = $query->get();

        return response()->json($vehicles);
    }

    /**
     * Export des résultats de consultation
     */
    public function export(Request $request)
    {
        $vehicles = collect();
        
        if ($request->filled('vehicle_ids')) {
            $vehicleIds = explode(',', $request->vehicle_ids);
            $vehicles = Vehicle::with(['tyres.locker', 'tyres.stockMovements.user'])
                              ->whereIn('id', $vehicleIds)
                              ->get();
        }

        $filename = 'consultation_rapide_' . now()->format('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($vehicles) {
            $file = fopen('php://output', 'w');
            
            // En-têtes
            fputcsv($file, [
                'Véhicule', 'Châssis', 'Propriétaire', 'Téléphone',
                'Pneu', 'Dimension', 'Type', 'Usure', 'Casier', 'Date Stockage'
            ]);

            foreach ($vehicles as $vehicle) {
                if ($vehicle->tyres->count() > 0) {
                    foreach ($vehicle->tyres as $tyre) {
                        fputcsv($file, [
                            $vehicle->marque . ' ' . $vehicle->modele,
                            $vehicle->chassis_number,
                            $vehicle->owner_name,
                            $vehicle->owner_phone,
                            $tyre->id,
                            $tyre->dimension,
                            $tyre->type,
                            $tyre->wear . '%',
                            $tyre->locker ? $tyre->locker->number : 'Hors casier',
                            $tyre->created_at->format('d/m/Y')
                        ]);
                    }
                } else {
                    fputcsv($file, [
                        $vehicle->marque . ' ' . $vehicle->modele,
                        $vehicle->chassis_number,
                        $vehicle->owner_name,
                        $vehicle->owner_phone,
                        '', '', '', '', '', ''
                    ]);
                }
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
} 