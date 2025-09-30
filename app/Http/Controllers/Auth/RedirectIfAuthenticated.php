<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

class RedirectIfAuthenticated extends Controller
{
    public function handle($request, \Closure $next, ...$guards)
    {
        if (Auth::check()) {
            $user = Auth::user();
            
            // Vérifier si l'utilisateur est actif
            if (!$user->is_active) {
                Auth::logout();
                return redirect()->route('login')
                    ->with('error', 'Votre compte a été désactivé. Veuillez contacter l\'administrateur.');
            }
            
            // Redirection basée sur le rôle
            switch ($user->role) {
                case 'admin':
                    return redirect()->route('admin.dashboard');
                case 'direction':
                    return redirect()->route('direction.dashboard');
                case 'logistique':
                    return redirect()->route('logistique.dashboard');
                case 'bureau':
                    return redirect()->route('bureau.dashboard');
                default:
                    return redirect('/home');
            }
        }

        return $next($request);
    }
}
