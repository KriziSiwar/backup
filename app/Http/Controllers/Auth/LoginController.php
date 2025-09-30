<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * The user has been authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return \Illuminate\Http\RedirectResponse
     */
    protected function authenticated($request, $user)
    {
        try {
            // Mettre à jour la dernière connexion
            if (method_exists($user, 'updateLastLogin')) {
                $user->updateLastLogin();
            }

            // Journalisation pour le débogage
            \Log::info('Tentative de connexion utilisateur', [
                'user_id' => $user->id,
                'email' => $user->email,
                'role' => $user->role,
                'is_active' => $user->is_active,
                'ip' => $request->ip()
            ]);

            // Vérification de l'état du compte
            if (!$user->is_active) {
                auth()->logout();
                $error = 'Votre compte a été désactivé. Veuillez contacter l\'administrateur.';
                
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => $error
                    ], 403);
                }
                
                return redirect()->route('login')
                    ->withInput($request->only('email', 'remember'))
                    ->withErrors(['email' => $error]);
            }

            // Déterminer la route de redirection
            $redirectTo = RouteServiceProvider::getHomeRoute($user);
            
            // Journalisation de la redirection
            \Log::info('Redirection après authentification', [
                'user_id' => $user->id,
                'email' => $user->email,
                'role' => $user->role,
                'redirect_to' => $redirectTo
            ]);

            // Réponse pour les requêtes AJAX
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'redirect' => $redirectTo,
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'role' => $user->role,
                        'email' => $user->email
                    ]
                ]);
            }

            // Redirection standard
            return redirect()->intended($redirectTo);
            
        } catch (\Exception $e) {
            \Log::error('Erreur lors de l\'authentification', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            auth()->logout();
            $error = 'Une erreur est survenue lors de la connexion. Veuillez réessayer.';
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $error
                ], 500);
            }
            
            return redirect()->route('login')
                ->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => $error]);
        }
    }
    
    /**
     * Get the dashboard route based on user role
     *
     * @param string $role
     * @return string
     */
    protected function getDashboardRoute($role)
    {
        // Convert role to lowercase for case-insensitive comparison
        $role = strtolower($role);
        
        // Debug log
        \Log::info('Getting dashboard route for role: ' . $role);
        
        switch ($role) {
            case 'admin':
                return 'admin.dashboard';
            case 'direction':
                return 'admin.dashboard';
            case 'logistique':
                return 'logistique.dashboard';
            case 'bureau':
                return 'bureau.dashboard';
            default:
                \Log::warning('Unknown role for dashboard routing: ' . $role);
                return 'login';
        }
    }

    /**
     * Get the redirect path based on user role
     *
     * @param  mixed  $user
     * @return string
     */
    protected function getRedirectPath($user)
    {
        // Convert role to lowercase for case-insensitive comparison
        $role = strtolower($user->role);
        
        // Debug log
        \Log::info('Getting redirect path for user', [
            'user_id' => $user->id,
            'email' => $user->email,
            'role' => $role,
            'original_role' => $user->role
        ]);
        
        switch ($role) {
            case 'admin':
            case 'direction':
                return route('admin.dashboard');
            case 'logistique':
                return route('logistique.dashboard');
            case 'bureau':
                return route('bureau.dashboard');
            default:
                \Log::warning('Unknown role for redirect path: ' . $role, [
                    'user_id' => $user->id,
                    'email' => $user->email
                ]);
                return route('login');
        }
    }

    /**
     * Where to redirect users after login.
     *
     * @return string
     */
    public function redirectTo()
    {
        // Journalisation pour le débogage
        \Log::info('Méthode redirectTo appelée');
        
        if (!auth()->check()) {
            \Log::warning('Aucun utilisateur connecté dans redirectTo');
            return '/login';
        }
        
        $user = auth()->user();
        
        // Vérifier si l'utilisateur est actif
        if (!$user->is_active) {
            auth()->logout();
            return '/login';
        }
        
        // Journalisation des informations utilisateur
        \Log::info('Utilisateur connecté', [
            'id' => $user->id,
            'email' => $user->email,
            'role' => $user->role,
            'is_active' => $user->is_active ?? 'N/A'
        ]);

        // Redirection en fonction du rôle
        $redirectPath = '/dashboard';
        
        // Journalisation du chemin de redirection
        \Log::info('Redirection vers le tableau de bord');
        
        return $redirectPath;
    }

    /**
     * Log the user out of the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logout(Request $request)
    {
        // Déconnexion immédiate sans CSRF
        Auth::logout();
        
        // Nettoyer complètement la session
        Session::flush();
        Session::regenerate();
        
        // Invalider et régénérer la session
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        // Redirection directe sans message
        return redirect('/login');
    }

    /**
     * Log the user out of the application (route personnalisée).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logoutCustom(Request $request)
    {
        // Déconnexion immédiate
        Auth::logout();
        
        // Nettoyer complètement la session
        Session::flush();
        Session::regenerate();
        
        // Invalider et régénérer la session
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        // Redirection directe sans message
        return redirect('/login');
    }

    /**
     * Show the application's login form.
     *
     * @return \Illuminate\Http\Response
     */
    public function showLoginForm()
    {
        // Régénérer le token CSRF pour éviter les erreurs 419
        if (request()->isMethod('get')) {
            Session::regenerateToken();
        }
        
        return view('auth.login');
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout', 'logoutCustom');
    }
}
