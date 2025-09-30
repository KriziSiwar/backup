<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to the "home" route for your application.
     *
     * This is used by Laravel authentication to redirect users after login.
     *
     * @var string
     */
    public const HOME = '/dashboard';
    
    /**
     * The path to redirect to after login based on user role.
     *
     * @var array
     */
    public static function getHomeRoute($user)
    {
        if (!$user) {
            return route('login');
        }

        // Vérifier si le compte est actif
        if (!$user->is_active) {
            auth()->logout();
            return route('login')->with('error', 'Votre compte a été désactivé. Veuillez contacter l\'administrateur.');
        }

        // Journalisation pour le débogage
        \Log::info('Redirection après connexion', [
            'user_id' => $user->id,
            'email' => $user->email,
            'role' => $user->role
        ]);

        // Redirection basée sur le rôle
        $role = strtolower($user->role);
        
        if ($role === 'admin') {
            return route('admin.dashboard');
        }
        
        if ($role === 'direction') {
            return route('direction.dashboard');
        }
        
        if ($role === 'logistique') {
            return route('logistique.dashboard');
        }
        
        if ($role === 'bureau') {
            return route('bureau.dashboard');
        }
        
        // Si le rôle n'est pas reconnu, déconnecter l'utilisateur
        auth()->logout();
        return route('login')->with('error', 'Rôle non reconnu. Veuillez contacter l\'administrateur.');
    }
    
    /**
     * The controller namespace for the application.
     *
     * When present, controller route declarations will automatically be prefixed with this namespace.
     *
     * @var string|null
     */
    protected $namespace = 'App\\Http\\Controllers';

    /**
     * The controller namespace for the application.
     *
     * When present, controller route declarations will automatically be prefixed with this namespace.
     *
     * @var string|null
     */
    // protected $namespace = 'App\\Http\\Controllers';

    /**
     * Define your route model bindings, pattern filters, etc.
     *
     * @return void
     */
    public function boot()
    {
        $this->configureRateLimiting();

        $this->routes(function () {
            Route::prefix('api')
                ->middleware('api')
                ->namespace($this->namespace)
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->namespace($this->namespace)
                ->group(base_path('routes/web.php'));
        });
    }

    /**
     * Configure the rate limiters for the application.
     *
     * @return void
     */
    protected function configureRateLimiting()
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by(optional($request->user())->id ?: $request->ip());
        });
    }
}
