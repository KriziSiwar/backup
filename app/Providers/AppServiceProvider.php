<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use JeroenNoten\LaravelAdminLte\AdminLte;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);

        // Configuration AdminLTE
        $this->configureAdminLteMenu();
        
        // Configuration email avec Gmail (envoi réel)
        if (app()->environment('local')) {
            config([
                'mail.default' => 'smtp',
                'mail.mailers.smtp.host' => 'smtp.gmail.com',
                'mail.mailers.smtp.port' => 587,
                'mail.mailers.smtp.encryption' => 'tls',
                'mail.mailers.smtp.username' => 'siwarkrizi09@gmail.com', // REMPLACE PAR TON EMAIL GMAIL
                'mail.mailers.smtp.password' => 'oqyk weas nbal rhgw', // REMPLACE PAR LE MOT DE PASSE D'APP GÉNÉRÉ
                'mail.from.address' => 'siwarkrizi09@gmail.com', // REMPLACE PAR TON EMAIL GMAIL
                'mail.from.name' => 'Gestion Pneus'
            ]);
        }
    }

    /**
     * Configure le menu AdminLTE pour chaque rôle
     */
    protected function configureAdminLteMenu()
    {
        // Vérifier si l'utilisateur est connecté
        if (auth()->check()) {
            $user = auth()->user();
            
            if ($user->role === 'direction') {
                $this->app->make(AdminLte::class)->menu = [
                    // Dashboard
                    [
                        'text' => 'Dashboard',
                        'url'  => 'accueil',
                        'icon' => 'fas fa-tachometer-alt',
                    ],

                    ['header' => 'GESTION UTILISATEURS'],
                    
                    // Gestion des utilisateurs
                    [
                        'text' => 'Utilisateurs',
                        'url'  => 'admin/users',
                        'icon' => 'fas fa-users',
                        'submenu' => [
                            [
                                'text' => 'Liste des Utilisateurs',
                                'url'  => 'admin/users',
                                'icon' => 'fas fa-list',
                            ],
                            [
                                'text' => 'Nouvel Utilisateur',
                                'url'  => 'admin/users/create',
                                'icon' => 'fas fa-user-plus',
                            ],
                            [
                                'text' => 'Statistiques',
                                'url'  => 'admin/users-statistics',
                                'icon' => 'fas fa-chart-bar',
                            ],
                        ],
                    ],

                    ['header' => 'GESTION STOCK'],
                    
                    // Gestion des pneus
                    [
                        'text' => 'Pneus',
                        'url'  => 'tyres',
                        'icon' => 'fas fa-tire',
                        'submenu' => [
                            [
                                'text' => 'Liste des Pneus',
                                'url'  => 'tyres',
                                'icon' => 'fas fa-list',
                            ],
                            [
                                'text' => 'Ajouter un Pneu',
                                'url'  => 'tyres/create',
                                'icon' => 'fas fa-plus',
                            ],
                            [
                                'text' => 'Mouvements de Stock',
                                'url'  => 'stock-movements',
                                'icon' => 'fas fa-exchange-alt',
                            ],
                        ],
                    ],

                    // Gestion des véhicules
                    [
                        'text' => 'Véhicules',
                        'url'  => 'vehicles',
                        'icon' => 'fas fa-truck',
                        'submenu' => [
                            [
                                'text' => 'Liste des Véhicules',
                                'url'  => 'vehicles',
                                'icon' => 'fas fa-list',
                            ],
                            [
                                'text' => 'Ajouter un Véhicule',
                                'url'  => 'vehicles/create',
                                'icon' => 'fas fa-plus',
                            ],
                        ],
                    ],

                    ['header' => 'COMMUNICATION'],
                    
                    // Messages de contact
                    [
                        'text' => 'Messages Contact',
                        'url'  => 'admin/contact-messages',
                        'icon' => 'fas fa-envelope',
                        'label' => \App\Models\ContactMessage::where('is_read', false)->count(),
                        'label_color' => 'warning',
                    ],

                    ['header' => 'RAPPORTS'],
                    
                    // Rapports et statistiques
                    [
                        'text' => 'Rapports',
                        'url'  => 'reports',
                        'icon' => 'fas fa-chart-line',
                        'submenu' => [
                            [
                                'text' => 'Résumé Stock',
                                'url'  => 'reports/stock-summary',
                                'icon' => 'fas fa-boxes',
                            ],
                            [
                                'text' => 'Mouvements',
                                'url'  => 'reports/movement-report',
                                'icon' => 'fas fa-chart-bar',
                            ],
                            [
                                'text' => 'Véhicules',
                                'url'  => 'reports/vehicle-report',
                                'icon' => 'fas fa-truck',
                            ],
                        ],
                    ],

                    ['header' => 'SYSTÈME'],
                    
                    // Mon profil
                    [
                        'text' => 'Mon Profil',
                        'url'  => 'profile',
                        'icon' => 'fas fa-user-cog',
                    ],

                    // Documentation API
                    [
                        'text' => 'Documentation API',
                        'url'  => 'api-docs',
                        'icon' => 'fas fa-book',
                    ],

                    // Accueil public
                    [
                        'text' => 'Accueil Public',
                        'url'  => '/',
                        'icon' => 'fas fa-home',
                    ],
                ];
            } elseif ($user->role === 'logistique') {
                $this->app->make(AdminLte::class)->menu = [
                    // Dashboard
                    [
                        'text' => 'Dashboard',
                        'url'  => 'admin',
                        'icon' => 'fas fa-tachometer-alt',
                    ],

                    ['header' => 'GESTION STOCK'],
                    
                    // Gestion des pneus
                    [
                        'text' => 'Pneus',
                        'url'  => 'tyres',
                        'icon' => 'fas fa-tire',
                        'submenu' => [
                            [
                                'text' => 'Liste des Pneus',
                                'url'  => 'tyres',
                                'icon' => 'fas fa-list',
                            ],
                            [
                                'text' => 'Ajouter un Pneu',
                                'url'  => 'tyres/create',
                                'icon' => 'fas fa-plus',
                            ],
                            [
                                'text' => 'Mouvements de Stock',
                                'url'  => 'stock-movements',
                                'icon' => 'fas fa-exchange-alt',
                            ],
                        ],
                    ],

                    // Gestion des véhicules
                    [
                        'text' => 'Véhicules',
                        'url'  => 'vehicles',
                        'icon' => 'fas fa-truck',
                        'submenu' => [
                            [
                                'text' => 'Liste des Véhicules',
                                'url'  => 'vehicles',
                                'icon' => 'fas fa-list',
                            ],
                            [
                                'text' => 'Ajouter un Véhicule',
                                'url'  => 'vehicles/create',
                                'icon' => 'fas fa-plus',
                            ],
                        ],
                    ],

                    // Gestion des casiers
                    [
                        'text' => 'Casiers',
                        'url'  => 'lockers',
                        'icon' => 'fas fa-warehouse',
                        'submenu' => [
                            [
                                'text' => 'Liste des Casiers',
                                'url'  => 'lockers',
                                'icon' => 'fas fa-list',
                            ],
                            [
                                'text' => 'Ajouter un Casier',
                                'url'  => 'lockers/create',
                                'icon' => 'fas fa-plus',
                            ],
                        ],
                    ],

                    ['header' => 'RAPPORTS'],
                    
                    // Rapports
                    [
                        'text' => 'Rapports',
                        'url'  => 'reports',
                        'icon' => 'fas fa-chart-line',
                        'submenu' => [
                            [
                                'text' => 'Résumé Stock',
                                'url'  => 'reports/stock-summary',
                                'icon' => 'fas fa-boxes',
                            ],
                            [
                                'text' => 'Mouvements',
                                'url'  => 'reports/movement-report',
                                'icon' => 'fas fa-chart-bar',
                            ],
                            [
                                'text' => 'Véhicules',
                                'url'  => 'reports/vehicle-report',
                                'icon' => 'fas fa-truck',
                            ],
                            [
                                'text' => 'Export Stock',
                                'url'  => 'reports/export-stock',
                                'icon' => 'fas fa-file-csv',
                            ],
                        ],
                    ],

                    ['header' => 'SYSTÈME'],
                    
                    // Mon profil
                    [
                        'text' => 'Mon Profil',
                        'url'  => 'profile',
                        'icon' => 'fas fa-user-cog',
                    ],

                    // Accueil public
                    [
                        'text' => 'Accueil Public',
                        'url'  => '/',
                        'icon' => 'fas fa-home',
                    ],
                ];
            } elseif ($user->role === 'bureau') {
                $this->app->make(AdminLte::class)->menu = [
                    // Dashboard bureau
                    [
                        'text' => 'Consultation rapide',
                        'url'  => 'consultation-rapide',
                        'icon' => 'fas fa-search',
                    ],

                    ['header' => 'VÉHICULES'],
                    [
                        'text' => 'Véhicules',
                        'url'  => 'vehicles',
                        'icon' => 'fas fa-truck',
                        'submenu' => [
                            [
                                'text' => 'Liste des Véhicules',
                                'url'  => 'vehicles',
                                'icon' => 'fas fa-list',
                            ],
                            [
                                'text' => 'Ajouter un Véhicule',
                                'url'  => 'vehicles/create',
                                'icon' => 'fas fa-plus',
                            ],
                        ],
                    ],

                    ['header' => 'RAPPORTS'],
                    [
                        'text' => 'Rapports',
                        'url'  => 'reports',
                        'icon' => 'fas fa-chart-line',
                        'submenu' => [
                            [
                                'text' => 'Résumé Véhicules',
                                'url'  => 'reports/vehicle-report',
                                'icon' => 'fas fa-truck',
                            ],
                            [
                                'text' => 'Export Véhicules',
                                'url'  => 'reports/export-stock',
                                'icon' => 'fas fa-file-csv',
                            ],
                        ],
                    ],

                    ['header' => 'SYSTÈME'],
                    [
                        'text' => 'Mon Profil',
                        'url'  => 'profile',
                        'icon' => 'fas fa-user-cog',
                    ],
                    [
                        'text' => 'Accueil Public',
                        'url'  => '/',
                        'icon' => 'fas fa-home',
                    ],
                ];
            }
        }
    }
}
