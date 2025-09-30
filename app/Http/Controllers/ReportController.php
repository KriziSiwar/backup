<?php

namespace App\Http\Controllers;

use App\Models\Tyre;
use App\Models\Vehicle;
use App\Models\Locker;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function stockSummary()
    {
        $totalTyres = Tyre::count();
        $inStockTyres = Tyre::inStock()->count();
        $removedTyres = $totalTyres - $inStockTyres;
        
        $tyresBySeason = Tyre::inStock()
            ->select('season', DB::raw('count(*) as count'))
            ->groupBy('season')
            ->get();
        
        $recentMovements = StockMovement::with(['tyre', 'user'])
            ->latest('movement_date')
            ->take(10)
            ->get();
        
        return view('reports.stock-summary', compact(
            'totalTyres',
            'recentMovements'
        ));
    }

    /**
     * Rapport des mouvements de stock
     */
    public function movementReport()
    {
        $movements = StockMovement::with(['tyre.vehicle', 'user'])
            ->orderBy('movement_date', 'desc')
            ->paginate(20);
        
        return view('reports.movement-report', compact('movements'));
    }

    public function vehicleReport()
    {
        $vehicles = Vehicle::withCount(['tyres' => function($query) {
            $query->inStock();
        }])->orderBy('tyres_count', 'desc')->get();
        
        return view('reports.vehicle-report', compact('vehicles'));
    }

    public function exportStock(Request $request)
    {
        $tyres = Tyre::with(['vehicle', 'locker'])
            ->when($request->filled('season'), function($query) use ($request) {
                return $query->where('season', $request->season);
            })
            ->when($request->filled('wear'), function($query) use ($request) {
                return $query->where('wear', $request->wear);
            })
            ->when($request->filled('type'), function($query) use ($request) {
                return $query->where('type', $request->type);
            })
            ->get();
            
        $filename = 'stock_report_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($tyres) {
            $file = fopen('php://output', 'w');
            
            // Headers
            fputcsv($file, [
                'ID', 'Dimension', 'Type', 'Wear', 'Season', 
                'Vehicle', 'Chassis', 'Locker', 'Status', 'Created At'
            ]);
            
            foreach ($tyres as $tyre) {
                fputcsv($file, [
                    $tyre->id,
                    $tyre->dimension,
                    $tyre->type,
                    $tyre->wear,
                    $tyre->season,
                    $tyre->vehicle ? $tyre->vehicle->marque . ' ' . $tyre->vehicle->modele : '',
                    $tyre->vehicle ? $tyre->vehicle->chassis_number : '',
                    $tyre->locker ? $tyre->locker->code : '',
                    $tyre->removed_at ? 'Removed' : 'In Stock',
                    $tyre->created_at->format('Y-m-d H:i:s')
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }

    public function dashboard()
    {
        // Monthly statistics
        $currentMonth = Carbon::now()->startOfMonth();
        $lastMonth = Carbon::now()->subMonth()->startOfMonth();
        
        $monthlyStats = [
            'current' => [
                'entries' => StockMovement::where('type', 'entree')
                    ->whereMonth('movement_date', $currentMonth->month)
                    ->whereYear('movement_date', $currentMonth->year)
                    ->count(),
                'removals' => StockMovement::where('type', 'sortie')
                    ->whereMonth('movement_date', $currentMonth->month)
                    ->whereYear('movement_date', $currentMonth->year)
                    ->count(),
            ],
            'previous' => [
                'entries' => StockMovement::where('type', 'entree')
                    ->whereMonth('movement_date', $lastMonth->month)
                    ->whereYear('movement_date', $lastMonth->year)
                    ->count(),
                'removals' => StockMovement::where('type', 'sortie')
                    ->whereMonth('movement_date', $lastMonth->month)
                    ->whereYear('movement_date', $lastMonth->year)
                    ->count(),
            ]
        ];
        
        // Top users by activity
        $topUsers = User::withCount(['stockMovements' => function($query) {
            $query->where('movement_date', '>=', Carbon::now()->subDays(30));
        }])->orderBy('stock_movements_count', 'desc')->take(5)->get();
        
        // Low stock alerts (lockers with few tyres)
        $lowStockLockers = Locker::withCount(['tyres' => function($query) {
            $query->inStock();
        }])->having('tyres_count', '<', 5)->get();
        
        return view('reports.dashboard', compact('monthlyStats', 'topUsers', 'lowStockLockers'));
    }
} 