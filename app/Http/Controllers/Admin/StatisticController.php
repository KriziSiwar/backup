<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Tyre;
use App\Models\Vehicle;
use App\Models\StockMovement;
use App\Models\ContactMessage;
use Carbon\Carbon;

class StatisticController extends Controller
{
    /**
     * Afficher les statistiques générales
     */
    public function index()
    {
        $stats = [
            'users' => [
                'total' => User::count(),
                'by_role' => [
                    'direction' => User::where('role', 'direction')->count(),
                    'logistique' => User::where('role', 'logistique')->count(),
                    'bureau' => User::where('role', 'bureau')->count(),
                ]
            ],
            'tyres' => [
                'total' => Tyre::count(),
                'in_stock' => Tyre::whereNull('removed_at')->count(),
                'removed' => Tyre::whereNotNull('removed_at')->count(),
            ],
            'vehicles' => [
                'total' => Vehicle::count(),
                'with_tyres' => Vehicle::whereHas('tyres')->count(),
            ],
            'movements' => [
                'total' => StockMovement::count(),
                'this_month' => StockMovement::whereMonth('movement_date', now()->month)->count(),
                'this_week' => StockMovement::whereBetween('movement_date', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            ],
            'messages' => [
                'total' => ContactMessage::count(),
                'unread' => ContactMessage::where('is_read', false)->count(),
            ]
        ];

        return view('admin.statistics', compact('stats'));
    }

    /**
     * Statistiques des utilisateurs
     */
    public function users()
    {
        $users = User::withCount(['stockMovements', 'audits'])
                    ->orderBy('created_at', 'desc')
                    ->paginate(20);

        $roleStats = User::selectRaw('role, COUNT(*) as count')
                        ->groupBy('role')
                        ->get();

        return view('admin.statistics.users', compact('users', 'roleStats'));
    }

    /**
     * Statistiques des pneus
     */
    public function tyres()
    {
        $tyres = Tyre::with(['vehicle', 'locker'])
                    ->orderBy('created_at', 'desc')
                    ->paginate(20);

        $typeStats = Tyre::selectRaw('type, COUNT(*) as count')
                         ->groupBy('type')
                         ->get();

        $wearStats = [
            'excellent' => Tyre::where('wear', '<', 30)->count(),
            'good' => Tyre::whereBetween('wear', [30, 60])->count(),
            'fair' => Tyre::whereBetween('wear', [60, 80])->count(),
            'poor' => Tyre::where('wear', '>', 80)->count(),
        ];

        return view('admin.statistics.tyres', compact('tyres', 'typeStats', 'wearStats'));
    }

    /**
     * Statistiques des véhicules
     */
    public function vehicles()
    {
        $vehicles = Vehicle::withCount('tyres')
                          ->orderBy('created_at', 'desc')
                          ->paginate(20);

        $brandStats = Vehicle::selectRaw('marque, COUNT(*) as count')
                            ->groupBy('marque')
                            ->orderBy('count', 'desc')
                            ->get();

        return view('admin.statistics.vehicles', compact('vehicles', 'brandStats'));
    }

    /**
     * Statistiques des mouvements
     */
    public function movements()
    {
        $movements = StockMovement::with(['tyre.vehicle', 'user'])
                                 ->orderBy('movement_date', 'desc')
                                 ->paginate(20);

        $monthlyStats = StockMovement::selectRaw('MONTH(movement_date) as month, COUNT(*) as count')
                                   ->whereYear('movement_date', now()->year)
                                   ->groupBy('month')
                                   ->get();

        $actionStats = StockMovement::selectRaw('type, COUNT(*) as count')
                                  ->groupBy('type')
                                  ->get();

        return view('admin.statistics.movements', compact('movements', 'monthlyStats', 'actionStats'));
    }

    /**
     * Export des statistiques
     */
    public function export(Request $request)
    {
        $type = $request->get('type', 'general');
        
        switch ($type) {
            case 'users':
                return $this->exportUsers();
            case 'tyres':
                return $this->exportTyres();
            case 'vehicles':
                return $this->exportVehicles();
            case 'movements':
                return $this->exportMovements();
            default:
                return $this->exportGeneral();
        }
    }

    private function exportGeneral()
    {
        $filename = 'statistiques_generales_' . now()->format('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            
            fputcsv($file, ['Catégorie', 'Sous-catégorie', 'Valeur']);
            
            // Utilisateurs
            fputcsv($file, ['Utilisateurs', 'Total', User::count()]);
            fputcsv($file, ['Utilisateurs', 'Direction', User::where('role', 'direction')->count()]);
            fputcsv($file, ['Utilisateurs', 'Logistique', User::where('role', 'logistique')->count()]);
            fputcsv($file, ['Utilisateurs', 'Bureau', User::where('role', 'bureau')->count()]);
            
            // Pneus
            fputcsv($file, ['Pneus', 'Total', Tyre::count()]);
            fputcsv($file, ['Pneus', 'En stock', Tyre::whereNull('removed_at')->count()]);
            fputcsv($file, ['Pneus', 'Retirés', Tyre::whereNotNull('removed_at')->count()]);
            
            // Véhicules
            fputcsv($file, ['Véhicules', 'Total', Vehicle::count()]);
            fputcsv($file, ['Véhicules', 'Avec pneus', Vehicle::whereHas('tyres')->count()]);
            
            // Mouvements
            fputcsv($file, ['Mouvements', 'Total', StockMovement::count()]);
            fputcsv($file, ['Mouvements', 'Ce mois', StockMovement::whereMonth('date', now()->month)->count()]);
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportUsers()
    {
        $filename = 'statistiques_utilisateurs_' . now()->format('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            
            fputcsv($file, ['Nom', 'Email', 'Rôle', 'Date création', 'Dernière connexion']);
            
            User::chunk(100, function($users) use ($file) {
                foreach ($users as $user) {
                    fputcsv($file, [
                        $user->name,
                        $user->email,
                        $user->role,
                        $user->created_at->format('d/m/Y'),
                        $user->last_login_at ? Carbon::parse($user->last_login_at)->format('d/m/Y H:i') : 'Jamais'
                    ]);
                }
            });
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportTyres()
    {
        $filename = 'statistiques_pneus_' . now()->format('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            
            fputcsv($file, ['ID', 'Dimension', 'Type', 'Usure', 'Saison', 'Véhicule', 'Casier', 'Date création']);
            
            Tyre::with(['vehicle', 'locker'])->chunk(100, function($tyres) use ($file) {
                foreach ($tyres as $tyre) {
                    fputcsv($file, [
                        $tyre->id,
                        $tyre->dimension,
                        $tyre->type,
                        $tyre->wear . '%',
                        $tyre->season,
                        $tyre->vehicle ? $tyre->vehicle->chassis_number : 'N/A',
                        $tyre->locker ? $tyre->locker->number : 'Hors casier',
                        $tyre->created_at->format('d/m/Y')
                    ]);
                }
            });
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportVehicles()
    {
        $filename = 'statistiques_vehicules_' . now()->format('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            
            fputcsv($file, ['Châssis', 'Marque', 'Modèle', 'Année', 'Propriétaire', 'Téléphone', 'Pneus', 'Date création']);
            
            Vehicle::withCount('tyres')->chunk(100, function($vehicles) use ($file) {
                foreach ($vehicles as $vehicle) {
                    fputcsv($file, [
                        $vehicle->chassis_number,
                        $vehicle->marque,
                        $vehicle->modele,
                        $vehicle->year,
                        $vehicle->owner_name,
                        $vehicle->owner_phone,
                        $vehicle->tyres_count,
                        $vehicle->created_at->format('d/m/Y')
                    ]);
                }
            });
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportMovements()
    {
        $filename = 'statistiques_mouvements_' . now()->format('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() {
            $file = fopen('php://output', 'w');
            
            fputcsv($file, ['Date', 'Action', 'Pneu', 'Véhicule', 'Utilisateur', 'Notes']);
            
            StockMovement::with(['tyre.vehicle', 'user'])->chunk(100, function($movements) use ($file) {
                foreach ($movements as $movement) {
                    fputcsv($file, [
                        $movement->date,
                        $movement->action,
                        $movement->tyre ? $movement->tyre->dimension : 'N/A',
                        $movement->tyre && $movement->tyre->vehicle ? $movement->tyre->vehicle->chassis_number : 'N/A',
                        $movement->user ? $movement->user->name : 'N/A',
                        $movement->notes
                    ]);
                }
            });
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
