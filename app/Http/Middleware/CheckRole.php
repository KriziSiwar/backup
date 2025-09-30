<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Vérifier si l'utilisateur est actif
        if (!$user->is_active) {
            Auth::logout();
            return redirect()->route('login')->with('error', 'Votre compte a été désactivé.');
        }

        // Si l'utilisateur est admin, lui donner accès à tout
        if ($user->isAdmin()) {
            return $next($request);
        }

        // Si aucun rôle spécifié, refuser l'accès
        if (empty($roles)) {
            return $this->redirectBasedOnRole($user);
        }

        // Convertir les rôles en tableau plat si nécessaire
        $requiredRoles = [];
        foreach ($roles as $role) {
            if (str_contains($role, ',')) {
                $requiredRoles = array_merge($requiredRoles, explode(',', $role));
            } else {
                $requiredRoles[] = $role;
            }
        }
        $requiredRoles = array_map('trim', $requiredRoles);
        $requiredRoles = array_map('strtolower', $requiredRoles);

        // Vérifier si l'utilisateur a un des rôles requis
        foreach ($requiredRoles as $role) {
            if ($user->hasRole($role)) {
                return $next($request);
            }
        }

        // Rediriger vers la page appropriée selon le rôle de l'utilisateur
        return $this->redirectBasedOnRole($user);
    }

    /**
     * Rediriger l'utilisateur vers la page appropriée selon son rôle
     */
    private function redirectBasedOnRole($user)
    {
        // Journalisation pour le débogage
        \Log::warning('Redirection basée sur le rôle', [
            'user_id' => $user->id,
            'email' => $user->email,
            'role' => $user->role
        ]);
        
        // Rediriger vers le tableau de bord approprié selon le rôle
        switch ($user->role) {
            case 'admin':
                $route = 'admin.dashboard';
                break;
            case 'direction':
                $route = 'direction.dashboard';
                break;
            case 'logistique':
                $route = 'logistique.dashboard';
                break;
            case 'bureau':
                $route = 'bureau.dashboard';
                break;
            default:
                $route = 'home';
        }
        
        return redirect()->route($route)->with('error', 'Accès non autorisé à cette section.');
    }
}
