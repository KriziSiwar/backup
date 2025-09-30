<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Tyre;
use App\Models\Vehicle;
use App\Models\ContactMessage;
use App\Models\Audit;

class StatisticsController extends Controller
{
    /**
     * Statistiques générales du dashboard
     */
    public function dashboard()
    {
        try {
            $stats = [
                'users' => [
                    'total' => User::count(),
                    'by_role' => [
                        'direction' => User::where('role', 'direction')->count(),
                        'logistique' => User::where('role', 'logistique')->count(),
                        'bureau' => User::where('role', 'bureau')->count(),
                        'utilisateur' => User::where('role', 'utilisateur')->count(),
                    ]
                ],
                'tyres' => [
                    'total' => Tyre::count(),
                    'in_stock' => Tyre::where('status', 'en_stock')->count(),
                    'in_use' => Tyre::where('status', 'en_utilisation')->count(),
                    'maintenance' => Tyre::where('status', 'maintenance')->count(),
                ],
                'vehicles' => [
                    'total' => Vehicle::count(),
                    'active' => Vehicle::where('status', 'actif')->count(),
                    'maintenance' => Vehicle::where('status', 'maintenance')->count(),
                ],
                'messages' => [
                    'total' => ContactMessage::count(),
                    'unread' => ContactMessage::where('read', false)->count(),
                    'read' => ContactMessage::where('read', true)->count(),
                ],
                'system' => [
                    'last_activity' => Audit::latest()->first() ? Audit::latest()->first()->created_at : null,
                    'total_audits' => Audit::count(),
                ]
            ];

            return response()->json([
                'success' => true,
                'data' => $stats,
                'timestamp' => now()->toISOString()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des statistiques',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Statistiques des utilisateurs
     */
    public function users()
    {
        try {
            $users = User::select('id', 'name', 'email', 'role', 'created_at')
                        ->orderBy('created_at', 'desc')
                        ->get();

            $stats = [
                'total' => $users->count(),
                'by_role' => $users->groupBy('role')->map->count(),
                'recent' => $users->take(5),
                'roles_distribution' => [
                    'direction' => $users->where('role', 'direction')->count(),
                    'logistique' => $users->where('role', 'logistique')->count(),
                    'bureau' => $users->where('role', 'bureau')->count(),
                    'utilisateur' => $users->where('role', 'utilisateur')->count(),
                ]
            ];

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des statistiques utilisateurs',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Statistiques des pneus
     */
    public function tyres()
    {
        try {
            $tyres = Tyre::all();

            $stats = [
                'total' => $tyres->count(),
                'by_status' => $tyres->groupBy('status')->map->count(),
                'by_brand' => $tyres->groupBy('brand')->map->count(),
                'by_size' => $tyres->groupBy('size')->map->count(),
                'recent_additions' => Tyre::latest()->take(5)->get(),
                'low_stock' => Tyre::where('quantity', '<=', 5)->count(),
            ];

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des statistiques pneus',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Statistiques des véhicules
     */
    public function vehicles()
    {
        try {
            $vehicles = Vehicle::all();

            $stats = [
                'total' => $vehicles->count(),
                'by_status' => $vehicles->groupBy('status')->map->count(),
                'by_type' => $vehicles->groupBy('type')->map->count(),
                'by_brand' => $vehicles->groupBy('brand')->map->count(),
                'recent_additions' => Vehicle::latest()->take(5)->get(),
                'in_maintenance' => $vehicles->where('status', 'maintenance')->count(),
            ];

            return response()->json([
                'success' => true,
                'data' => $stats
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des statistiques véhicules',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Statistiques en temps réel
     */
    public function realtime()
    {
        try {
            $stats = [
                'online_users' => User::where('last_activity', '>=', now()->subMinutes(5))->count(),
                'recent_activities' => Audit::latest()->take(10)->get(),
                'system_status' => [
                    'database' => 'online',
                    'api' => 'online',
                    'last_check' => now()->toISOString()
                ]
            ];

            return response()->json([
                'success' => true,
                'data' => $stats,
                'timestamp' => now()->toISOString()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des statistiques temps réel',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
