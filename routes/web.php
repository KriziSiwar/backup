<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\LogistiqueController;
use App\Http\Controllers\BureauController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\FrontController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Route principale
Route::get('/', [App\Http\Controllers\FrontController::class, 'index'])->name('front.index');

// Routes Frontend
Route::prefix('front')->name('front.')->group(function () {
    Route::get('/services', [FrontController::class, 'services'])->name('services');
    Route::get('/about', [FrontController::class, 'about'])->name('about');
    Route::get('/team', [FrontController::class, 'team'])->name('team');
    Route::get('/contact', [FrontController::class, 'contact'])->name('contact');
    Route::get('/faq', [FrontController::class, 'faq'])->name('faq');
    Route::get('/blog', [FrontController::class, 'blog'])->name('blog');
    Route::get('/blog/{slug}', [FrontController::class, 'article'])->name('article');
    Route::get('/testimonials', [FrontController::class, 'testimonials'])->name('testimonials');
    Route::get('/statistics', [FrontController::class, 'statistics'])->name('statistics');
    Route::get('/legal', [FrontController::class, 'legal'])->name('legal');
    Route::get('/thankyou', [FrontController::class, 'thankyou'])->name('thankyou');
});

// Documentation API
Route::get('/api-docs', function () {
    return view('api-docs');
})->name('api.docs');

// Routes d'authentification avec désactivation du cache et sans vérification d'e-mail
Route::middleware(['nocache'])->group(function () {
    Auth::routes(['verify' => false]);
}); 


// Route de déconnexion personnalisée (sans CSRF)
Route::post('/logout', [LoginController::class, 'logoutCustom'])->name('logout');

/*
|--------------------------------------------------------------------------
| Routes protégées par authentification
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    // Route de tableau de bord par défaut (redirige vers le bon tableau de bord selon le rôle)
    Route::get('/dashboard', function () {
        $user = auth()->user();
        
        // Journalisation pour le débogage
        \Log::info('Accès au tableau de bord', [
            'user_id' => $user->id,
            'email' => $user->email,
            'role' => $user->role,
            'is_active' => $user->is_active,
            'ip' => request()->ip()
        ]);

        // Vérification de l'état du compte
        if (!$user->is_active) {
            auth()->logout();
            return redirect()->route('login')
                ->with('error', 'Votre compte a été désactivé. Veuillez contacter l\'administrateur.');
        }

        // Redirection basée sur le rôle via le RouteServiceProvider
        return redirect(RouteServiceProvider::getHomeRoute($user));
    })->name('dashboard');
    
    // Routes profil utilisateur (accessibles à tous les utilisateurs connectés)
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'index'])->name('index');
        Route::put('/', [ProfileController::class, 'update'])->name('update');
        Route::put('/password', [ProfileController::class, 'changePassword'])->name('password');
    });

        /*
    |--------------------------------------------------------------------------
    | ROUTES ADMINISTRATEUR
    | Accès: Administrateur uniquement
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:admin'])
         ->prefix('admin')
         ->name('admin.')
         ->group(function () {
        // Dashboard admin
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        
        // Gestion des utilisateurs
        Route::resource('users', 'Admin\UserManagementController');
        Route::post('users/{user}/toggle-status', [UserManagementController::class, 'toggleStatus'])->name('users.toggle-status');
        
        // Paramètres
        Route::get('/settings', [AdminDashboardController::class, 'settings'])->name('settings');
        Route::put('/settings', [AdminDashboardController::class, 'updateSettings'])->name('settings.update');
        
        // Statistiques
        Route::get('/statistics', [AdminDashboardController::class, 'statistics'])->name('statistics');
        
        // Sauvegardes
        Route::get('/backups', [AdminDashboardController::class, 'backups'])->name('backups');
        Route::post('/backups/create', [AdminDashboardController::class, 'createBackup'])->name('backups.create');
        Route::delete('/backups/delete/{filename}', [AdminDashboardController::class, 'deleteBackup'])->name('backups.delete');
    });
    
    /*
    |--------------------------------------------------------------------------
    | ROUTES DIRECTION
    | Accès: Direction uniquement
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:direction'])
         ->prefix('direction')
         ->name('direction.')
         ->group(function () {
        // Tableau de bord direction
        Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'direction'])->name('dashboard');
        
        // Vue d'ensemble
        Route::get('/overview', [App\Http\Controllers\Admin\DashboardController::class, 'overview'])->name('overview');
        
        // Gestion des pneus
        Route::get('/tyres', [App\Http\Controllers\Admin\DashboardController::class, 'tyres'])->name('tyres');
        Route::get('/tyres/{id}', [App\Http\Controllers\Admin\DashboardController::class, 'showTyre'])->name('tyres.show');
        
        // Gestion des véhicules
        Route::get('/vehicles', [App\Http\Controllers\Admin\DashboardController::class, 'vehicles'])->name('vehicles');
        
        // Rapports
        Route::get('/reports', [App\Http\Controllers\Admin\DashboardController::class, 'reports'])->name('reports');
        
        // Gestion des utilisateurs
        Route::get('/users', [AdminDashboardController::class, 'users'])->name('admin.users.index');
        Route::get('/users/create', [AdminDashboardController::class, 'createUser'])->name('admin.users.create');
        Route::post('/users', [AdminDashboardController::class, 'storeUser'])->name('admin.users.store');
        Route::get('/users/{user}/edit', [AdminDashboardController::class, 'editUser'])->name('admin.users.edit');
        Route::put('/users/{user}', [AdminDashboardController::class, 'updateUser'])->name('admin.users.update');
        Route::delete('/users/{user}', [AdminDashboardController::class, 'deleteUser'])->name('admin.users.destroy');
        Route::get('/users/{user}/toggle-status', [AdminDashboardController::class, 'toggleUserStatus'])->name('admin.users.toggle-status');
        
        // Statistiques
        Route::get('/statistics', [App\Http\Controllers\Admin\StatisticController::class, 'index'])->name('admin.statistics');
        Route::get('/statistics/users', [App\Http\Controllers\Admin\StatisticController::class, 'users'])->name('admin.statistics.users');
        Route::get('/statistics/tyres', [App\Http\Controllers\Admin\StatisticController::class, 'tyres'])->name('admin.statistics.tyres');
        Route::get('/statistics/vehicles', [App\Http\Controllers\Admin\StatisticController::class, 'vehicles'])->name('admin.statistics.vehicles');
        Route::get('/statistics/movements', [App\Http\Controllers\Admin\StatisticController::class, 'movements'])->name('admin.statistics.movements');
        Route::get('/statistics/export', [App\Http\Controllers\Admin\StatisticController::class, 'export'])->name('admin.statistics.export');
        
        // Gestion des messages de contact
        Route::resource('contact-messages', 'Admin\ContactMessageController')
            ->names([
                'index' => 'admin.contact-messages.index',
                'show' => 'admin.contact-messages.show',
                'destroy' => 'admin.contact-messages.destroy',
            ])
            ->only(['index', 'show', 'destroy']);
        
        Route::get('contact-messages/export', 'Admin\ContactMessageController@export')
            ->name('admin.contact-messages.export');
        
        // Gestion de la FAQ
        Route::resource('faq', App\Http\Controllers\Admin\FAQController::class)->names([
            'index' => 'admin.faq.index',
            'create' => 'admin.faq.create',
            'store' => 'admin.faq.store',
            'show' => 'admin.faq.show',
            'edit' => 'admin.faq.edit',
            'update' => 'admin.faq.update',
            'destroy' => 'admin.faq.destroy',
        ]);
    });

    /*
    |--------------------------------------------------------------------------
    | ROUTES BUREAU
    | Accès: Bureau uniquement
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:bureau'])
         ->prefix('bureau')
         ->name('bureau.')
         ->group(function () {
        // Tableau de bord bureau
        Route::get('/dashboard', [App\Http\Controllers\BureauController::class, 'dashboard'])->name('dashboard');
        
        // Consultation
        Route::get('/consultation', [BureauController::class, 'consultation'])->name('consultation');
        
        // Recherche
        Route::get('/search', [BureauController::class, 'search'])->name('search');
        Route::post('/search-vehicle', [BureauController::class, 'searchVehicle'])->name('search.vehicle');
        
        // Rapports
        Route::get('/reports', [BureauController::class, 'reports'])->name('reports');
        Route::get('/export', [BureauController::class, 'export'])->name('export');
    });

    /*
    |--------------------------------------------------------------------------
    | ROUTES LOGISTIQUE
    | Accès: Service logistique uniquement
    |--------------------------------------------------------------------------
    */
    Route::middleware(['role:logistique'])
         ->prefix('logistique')
         ->name('logistique.')
         ->group(function () {
        // Dashboard logistique
        Route::get('/dashboard', [LogistiqueController::class, 'index'])->name('dashboard');
        
        // Gestion des entrées/sorties
        Route::get('/stock/entry', [LogistiqueController::class, 'showEntryForm'])->name('stock.entry.form');
        Route::post('/stock/entry', [LogistiqueController::class, 'processEntry'])->name('stock.entry.process');
        Route::get('/stock/exit', [LogistiqueController::class, 'showExitForm'])->name('stock.exit.form');
        Route::post('/stock/exit', [LogistiqueController::class, 'processExit'])->name('stock.exit.process');
        
        // Gestion des pneus
        Route::resource('tyres', 'TyreController');
        Route::post('tyres/{tyre}/qr', [TyreController::class, 'generateQR'])->name('tyres.qr');
        
        // Gestion des véhicules
        Route::resource('vehicles', 'VehicleController');
        
        // Gestion des casiers
        Route::resource('lockers', 'LockerController');
        
        // Historique des mouvements
        Route::get('/movements', [LogistiqueController::class, 'movements'])->name('movements');
        Route::get('/movements/export', [LogistiqueController::class, 'exportMovements'])->name('movements.export');
        
        // Recherche
        Route::get('/search', [LogistiqueController::class, 'search'])->name('search');
        Route::post('/search-vehicle', [LogistiqueController::class, 'searchVehicle'])->name('search.vehicle');
        
        // QR Code
        Route::get('/qr/scan', [LogistiqueController::class, 'showQRScanner'])->name('qr.scan');
        Route::post('/qr/process', [LogistiqueController::class, 'processQRCode'])->name('qr.process');
    });

    // ===== ROUTES BUREAU =====
    Route::middleware(['role:bureau,direction,admin'])->prefix('bureau')->name('bureau.')->group(function () {
        // Dashboard bureau
        Route::get('/dashboard', [BureauController::class, 'dashboard'])->name('dashboard');
        
        // Consultation
        Route::get('/consultation', [BureauController::class, 'consultation'])->name('consultation');
        
        // Routes de recherche
        Route::post('/search-vehicle', [BureauController::class, 'searchVehicle'])->name('search.vehicle');
        Route::post('/search-qr', [BureauController::class, 'searchByQR'])->name('search.qr');
        Route::post('/advanced-search', [BureauController::class, 'advancedSearch'])->name('advanced.search');
        
        // Route pour les filtres rapides
        Route::post('/filter-by-status', [BureauController::class, 'filterByStatus'])->name('filter.by.status');
        
        // Détails et historique
        Route::get('/vehicle/{id}/details', [BureauController::class, 'vehicleDetails'])->name('vehicle.details');
        Route::get('/vehicle/{id}/history', [BureauController::class, 'vehicleHistory'])->name('vehicle.history');
        
        // Statistiques et export
        Route::get('/statistics', [BureauController::class, 'statistics'])->name('statistics');
        Route::get('/export', [BureauController::class, 'export'])->name('export');
    });

    // ===== ROUTES COMMUNES (accès limité par rôle) =====
    Route::middleware(['role:direction,logistique,admin'])->group(function () {
        // Routes pour les pneus (Direction + Logistique)
        Route::resource('tyres', App\Http\Controllers\TyreController::class);
        Route::get('tyres/{tyre}/qr', [App\Http\Controllers\TyreController::class, 'generateQR'])->name('tyres.qr');

        // Routes pour les véhicules (Direction + Logistique)
        Route::resource('vehicles', App\Http\Controllers\VehicleController::class);

        // Routes pour les casiers (Direction + Logistique)
        Route::resource('lockers', App\Http\Controllers\LockerController::class);
        Route::get('lockers/{locker}/qr', [App\Http\Controllers\LockerController::class, 'generateQR'])->name('lockers.qr');

        // Routes pour les mouvements de stock (Direction + Logistique)
        Route::resource('stock-movements', App\Http\Controllers\StockMovementController::class);
        Route::get('stock-movements/tyre/{tyreId}', [App\Http\Controllers\StockMovementController::class, 'tyre'])->name('stock-movements.tyre');

        // Routes IA supprimées - fonctionnalité non nécessaire
    });

    // ===== ROUTES RAPPORTS (accès limité par rôle) =====
    Route::middleware(['role:direction,logistique,admin,bureau'])->group(function () {
        // Rapports détaillés (Direction + Logistique)
        Route::resource('reports', App\Http\Controllers\ReportController::class)->except(['show', 'create', 'store', 'edit', 'update', 'destroy']);
        Route::get('reports/export/{type}', [App\Http\Controllers\ReportController::class, 'export'])->name('reports.export');
        Route::get('reports/stock-summary', [App\Http\Controllers\ReportController::class, 'stockSummary'])->name('reports.stock-summary');
        Route::get('reports/movement-report', [App\Http\Controllers\ReportController::class, 'movementReport'])->name('reports.movement-report');
        Route::get('reports/vehicle-report', [App\Http\Controllers\ReportController::class, 'vehicleReport'])->name('reports.vehicle-report');
        Route::get('reports/export-stock', [App\Http\Controllers\ReportController::class, 'exportStock'])->name('reports.export-stock');
        Route::get('reports/dashboard', [App\Http\Controllers\ReportController::class, 'dashboard'])->name('reports.dashboard');
    });

    // ===== ROUTES IA ANALYSE PNEUS =====
    Route::middleware(['role:direction,logistique,admin'])->prefix('ai')->name('ai.')->group(function () {
        Route::get('/tyre-scan', [App\Http\Controllers\AI\TyreAnalysisController::class, 'scanInterface'])->name('tyre-scan');
        Route::post('/analyze-tyre', [App\Http\Controllers\AI\TyreAnalysisController::class, 'analyzeTyre'])->name('analyze-tyre');
        Route::get('/inspection/{id}', [App\Http\Controllers\AI\TyreAnalysisController::class, 'showInspection'])->name('inspection.show');
        Route::get('/inspections', [App\Http\Controllers\AI\TyreAnalysisController::class, 'inspectionHistory'])->name('inspections');
        Route::get('/dashboard', [App\Http\Controllers\AI\TyreAnalysisController::class, 'aiDashboard'])->name('dashboard');
    });

    // ===== ROUTES BUREAU (accès limité) =====
    Route::middleware(['role:bureau,direction,admin'])->group(function () {
        // Consultation rapide (Bureau + Direction)
        Route::get('/consultation-rapide', [BureauController::class, 'consultationRapide'])->name('consultation-rapide');
    });
});

// Test route for debugging
Route::get('/test-auth', function () {
    if (!auth()->check()) {
        return 'Not authenticated';
    }
    
    return [
        'user' => auth()->user()->only(['id', 'name', 'email', 'role']),
        'is_authenticated' => auth()->check(),
        'session' => session()->all(),
        'routes' => [
            'admin.dashboard' => route('admin.dashboard'),
            'logistique.dashboard' => route('logistique.dashboard'),
            'bureau.dashboard' => route('bureau.dashboard'),
        ]
    ];
})->name('test.auth');

// Routes API
Route::prefix('api')->group(function () {
    Route::get('/statistics/dashboard', [App\Http\Controllers\Api\StatisticsController::class, 'dashboard']);
    Route::get('/statistics/users', [App\Http\Controllers\Api\StatisticsController::class, 'users']);
    Route::get('/statistics/tyres', [App\Http\Controllers\Api\StatisticsController::class, 'tyres']);
    Route::get('/statistics/vehicles', [App\Http\Controllers\Api\StatisticsController::class, 'vehicles']);
    Route::get('/statistics/movements', [App\Http\Controllers\Api\StatisticsController::class, 'movements']);
});

// Routes de test et santé
Route::get('/test-api', function () {
    return response()->json([
        'message' => 'API fonctionne !',
        'timestamp' => now(),
        'endpoints' => [
            'login' => '/api/auth/login',
            'stats' => '/api/statistics/dashboard',
            'users' => '/api/admin/users',
            'docs' => '/api-docs'
        ]
    ]);
})->name('test.api');

Route::get('/test-routes', function () {
    $routes = [
        'admin.dashboard' => route('admin.dashboard'),
        'logistique.dashboard' => route('logistique.dashboard'),
        'bureau.dashboard' => route('bureau.dashboard'),
        'front.index' => route('front.index'),
        'api.docs' => route('api.docs'),
        'logout.custom' => route('logout.custom'),
    ];
    
    return response()->json($routes);
})->name('test.routes');

Route::get('/test-database', function () {
    try {
        \DB::connection()->getPdo();
        return response()->json([
            'status' => 'success',
            'message' => 'Connexion à la base de données réussie',
            'database' => \DB::connection()->getDatabaseName()
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'error',
            'message' => 'Erreur de connexion à la base de données',
            'error' => $e->getMessage()
        ], 500);
    }
})->name('test.database');

Route::get('/health', function () {
    return response()->json([
        'status' => 'healthy',
        'timestamp' => now(),
        'version' => '1.0.0',
        'environment' => app()->environment()
    ]);
})->name('health');

// Routes de test (à supprimer en production)
Route::middleware(['auth'])->group(function () {
    Route::get('/test/permissions', [App\Http\Controllers\TestController::class, 'testPermissions'])->name('test.permissions');
    Route::get('/test/redirect', [App\Http\Controllers\TestController::class, 'testRedirect'])->name('test.redirect');
    Route::get('/test-permissions', function () {
        return view('test-permissions');
    })->name('test.permissions.page');
});
