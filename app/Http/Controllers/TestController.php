<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TestController extends Controller
{
    /**
     * Test des permissions par rôle
     */
    public function testPermissions()
    {
        $user = Auth::user();
        
        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'is_active' => $user->is_active,
            ],
            'permissions' => [
                'can_access_admin' => $user->hasRole('admin') || $user->hasRole('direction'),
                'can_access_logistique' => $user->hasRole('logistique') || $user->hasRole('direction') || $user->hasRole('admin'),
                'can_access_bureau' => $user->hasRole('bureau') || $user->hasRole('direction') || $user->hasRole('admin'),
                'can_manage_users' => $user->hasRole('admin') || $user->hasRole('direction'),
                'can_manage_stock' => $user->hasRole('logistique') || $user->hasRole('direction') || $user->hasRole('admin'),
                'can_view_reports' => true, // Tous les rôles peuvent voir les rapports
            ],
            'routes_available' => [
                'admin_dashboard' => route('admin.dashboard'),
                'logistique_dashboard' => route('logistique.dashboard'),
                'bureau_dashboard' => route('bureau.dashboard'),
                'profile' => route('profile.index'),
            ],
            'timestamp' => now()->toISOString(),
        ]);
    }

    /**
     * Test de redirection selon le rôle
     */
    public function testRedirect()
    {
        $user = Auth::user();
        
        if ($user->hasRole('admin') || $user->hasRole('direction')) {
            return redirect()->route('admin.dashboard')->with('success', 'Redirection vers Admin Dashboard');
        } elseif ($user->hasRole('logistique')) {
            return redirect()->route('logistique.dashboard')->with('success', 'Redirection vers Logistique Dashboard');
        } elseif ($user->hasRole('bureau')) {
            return redirect()->route('bureau.dashboard')->with('success', 'Redirection vers Bureau Dashboard');
        }
        
        return redirect()->route('login')->with('error', 'Rôle non reconnu');
    }
} 