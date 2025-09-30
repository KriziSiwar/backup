<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Tyre;
use App\Models\StockMovement;
use App\Models\Locker;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:direction,admin,logistique,bureau']);
    }

    /**
     * Dashboard principal avec affichage adapté au rôle
     */
    public function index()
    {
        $user = auth()->user();
        $data = [];
        
        // Données communes à tous les rôles
        $data['user'] = $user;
        
        // Données pour les rôles direction et admin
        if ($user->isAdmin() || $user->isDirection()) {
            $data['stats'] = $this->getDashboardStats();
            $data['recentMovements'] = $this->getRecentMovements(10);
            $data['topUsers'] = $this->getTopUsers(5);
            $data['stockStatus'] = $this->getStockStatus();
            
            // Données spécifiques admin
            if ($user->isAdmin()) {
                $data['userCount'] = User::count();
                $data['recentUsers'] = User::latest()->take(5)->get();
            }
            
            return view('admin.dashboard', $data);
        } 
        // Redirection pour les autres rôles
        elseif ($user->isLogistique()) {
            return redirect()->route('logistique.dashboard');
        } 
        elseif ($user->isBureau()) {
            return redirect()->route('bureau.dashboard');
        }
        
        // Par défaut, rediriger vers la page d'accueil
        return redirect('/home');
    }

    /**
     * Gestion des utilisateurs
     */
    public function users()
    {
        $users = User::withTrashed()
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Créer un nouvel utilisateur
     */
    public function createUser()
    {
        return view('admin.users.create');
    }

    /**
     * Stocker un nouvel utilisateur
     */
    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'username' => 'nullable|string|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:direction,logistique,bureau,admin',
            'phone' => 'nullable|string|max:20',
            'department' => 'nullable|string|max:255',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'username' => $request->username,
            'password' => bcrypt($request->password),
            'role' => $request->role,
            'phone' => $request->phone,
            'department' => $request->department,
            'is_active' => true,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur créé avec succès.');
    }

    /**
     * Éditer un utilisateur
     */
    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Mettre à jour un utilisateur
     */
    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'username' => 'nullable|string|max:255|unique:users,username,' . $user->id,
            'role' => 'required|in:direction,logistique,bureau,admin',
            'phone' => 'nullable|string|max:20',
            'department' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'username' => $request->username,
            'role' => $request->role,
            'phone' => $request->phone,
            'department' => $request->department,
            'is_active' => $request->has('is_active'),
        ]);

        if ($request->filled('password')) {
            $request->validate([
                'password' => 'required|string|min:8|confirmed',
            ]);
            $user->update(['password' => bcrypt($request->password)]);
        }

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur mis à jour avec succès.');
    }

    /**
     * Supprimer un utilisateur
     */
    public function deleteUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Vous ne pouvez pas supprimer votre propre compte.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur supprimé avec succès.');
    }

    /**
     * Activer/Désactiver un utilisateur
     */
    public function toggleUserStatus(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Vous ne pouvez pas modifier votre propre statut.');
        }

        $user->update(['is_active' => !$user->is_active]);

        $status = $user->is_active ? 'activé' : 'désactivé';
        return redirect()->route('admin.users.index')
            ->with('success', "Utilisateur {$status} avec succès.");
    }

    /**
     * Statistiques du dashboard
     */
    private function getDashboardStats()
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();

        return [
            'total_users' => User::count(),
            'active_users' => User::where('is_active', true)->count(),
            'total_vehicles' => Vehicle::count(),
            'vehicles_in_stock' => Vehicle::where('status', 'en_stock')->count(),
            'total_tyres' => Tyre::count(),
            'tyres_in_stock' => Tyre::where('status', 'en_stock')->count(),
            'total_movements' => StockMovement::count(),
            'movements_today' => StockMovement::whereDate('movement_date', $today)->count(),
            'movements_this_month' => StockMovement::where('movement_date', '>=', $thisMonth)->count(),
            'available_lockers' => Locker::where('status', 'disponible')->count(),
        ];
    }

    /**
     * Mouvements récents
     */
    private function getRecentMovements()
    {
        return StockMovement::with(['vehicle', 'user', 'locker'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
    }

    /**
     * Utilisateurs les plus actifs
     */
    private function getTopUsers()
    {
        return User::select('users.*', DB::raw('COUNT(stock_movements.id) as movements_count'))
            ->leftJoin('stock_movements', 'users.id', '=', 'stock_movements.user_id')
            ->groupBy('users.id')
            ->orderBy('movements_count', 'desc')
            ->limit(5)
            ->get();
    }

    /**
     * Statut du stock
     */
    private function getStockStatus()
    {
        return [
            'en_stock' => Tyre::where('status', 'en_stock')->count(),
            'destocke' => Tyre::where('status', 'destocke')->count(),
            'archive' => Tyre::where('status', 'archive')->count(),
        ];
    }
}
