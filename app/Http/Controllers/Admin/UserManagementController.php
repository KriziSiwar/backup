<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:direction']);
    }

    /**
     * Liste des utilisateurs
     */
    public function index(Request $request)
    {
        $query = User::query();
        
        // Récupération des paramètres de requête
        $search = $request->input('search');
        $role = $request->input('role');
        $status = $request->input('status');
        $filterApplied = false;

        // Filtre par recherche
        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('role', 'LIKE', "%{$search}%");
            });
            $filterApplied = true;
        }

        // Filtre par rôle
        if (!empty($role)) {
            $query->where('role', $role);
            $filterApplied = true;
        }

        // Filtre par statut
        if ($status !== null && $status !== '') {
            $query->where('is_active', (int)$status);
            $filterApplied = true;
        }

        // Récupération des utilisateurs avec pagination
        $users = $query->orderBy('created_at', 'desc')->paginate(15);
        
        // Statistiques pour le dashboard
        $stats = [
            'total' => User::count(),
            'active' => User::where('is_active', 1)->count(),
            'inactive' => User::where('is_active', 0)->count(),
            'byRole' => [
                'direction' => User::where('role', 'direction')->count(),
                'logistique' => User::where('role', 'logistique')->count(),
                'bureau' => User::where('role', 'bureau')->count(),
                'admin' => User::where('role', 'admin')->count(),
            ]
        ];
        
        return view('admin.users.index', compact('users', 'stats'));
    }

    /**
     * Formulaire de création
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Créer un utilisateur
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'string', 'in:direction,logistique,bureau,utilisateur'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "Utilisateur {$user->name} créé avec succès !");
    }

    /**
     * Afficher un utilisateur
     * Redirige vers la page d'édition de l'utilisateur
     */
    public function show(User $user)
    {
        return redirect()->route('admin.users.edit', $user);
    }

    /**
     * Formulaire de modification
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Mettre à jour un utilisateur
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role' => ['required', 'string', 'in:direction,logistique,bureau,utilisateur'],
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "Utilisateur {$user->name} mis à jour avec succès !");
    }

    /**
     * Supprimer un utilisateur
     */
    public function destroy(User $user)
    {
        // Empêcher la suppression de son propre compte
        if ($user->id === auth()->id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Vous ne pouvez pas supprimer votre propre compte !');
        }

        $userName = $user->name;
        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', "Utilisateur {$userName} supprimé avec succès !");
    }

    /**
     * Activer/Désactiver un utilisateur
     */
    public function toggleStatus(User $user)
    {
        $user->update([
            'is_active' => !$user->is_active
        ]);

        $status = $user->is_active ? 'activé' : 'désactivé';
        
        return redirect()->route('admin.users.index')
            ->with('success', "Utilisateur {$user->name} {$status} avec succès !");
    }

    /**
     * Statistiques des utilisateurs
     */
    public function statistics()
    {
        $stats = [
            'total' => User::count(),
            'by_role' => [
                'direction' => User::where('role', 'direction')->count(),
                'logistique' => User::where('role', 'logistique')->count(),
                'bureau' => User::where('role', 'bureau')->count(),
                'utilisateur' => User::where('role', 'utilisateur')->count(),
            ],
            'recent' => User::latest()->take(5)->get(),
            'active' => User::where('is_active', true)->count(),
            'inactive' => User::where('is_active', false)->count(),
        ];

        return view('admin.users.statistics', compact('stats'));
    }
} 