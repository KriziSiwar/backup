<?php

return [
    'admin' => [
        'title' => 'ADMINISTRATION',
        'icon' => 'fas fa-cogs',
        'items' => [
            ['title' => 'Tableau de bord', 'route' => 'admin.dashboard', 'icon' => 'fas fa-tachometer-alt'],
            ['title' => 'Utilisateurs', 'route' => 'admin.users.index', 'icon' => 'fas fa-users'],
            ['title' => 'Statistiques', 'route' => 'admin.statistics', 'icon' => 'fas fa-chart-bar'],
        ],
        'roles' => ['admin', 'direction']
    ],
    'stock' => [
        'title' => 'GESTION STOCK',
        'icon' => 'fas fa-warehouse',
        'items' => [
            ['title' => 'Tableau de bord', 'route' => 'logistique.dashboard', 'icon' => 'fas fa-tachometer-alt'],
            ['title' => 'Pneus', 'route' => 'tyres.index', 'icon' => 'fas fa-tire'],
            ['title' => 'Véhicules', 'route' => 'vehicles.index', 'icon' => 'fas fa-truck'],
            ['title' => 'Casiers', 'route' => 'lockers.index', 'icon' => 'fas fa-box'],
            ['title' => 'Mouvements', 'route' => 'stock-movements.index', 'icon' => 'fas fa-exchange-alt'],
            ['title' => 'Historique', 'route' => 'logistique.history', 'icon' => 'fas fa-history'],
        ],
        'roles' => ['admin', 'logistique', 'direction']
    ],
    'ai' => [
        'title' => 'ANALYSE IA',
        'icon' => 'fas fa-robot',
        'items' => [
            ['title' => 'Analyse de pneus', 'route' => 'ai.tyre-scan', 'icon' => 'fas fa-search'],
        ],
        'roles' => ['admin', 'logistique', 'direction']
    ],
    'consultation' => [
        'title' => 'CONSULTATION',
        'icon' => 'fas fa-search',
        'items' => [
            ['title' => 'Tableau de bord', 'route' => 'bureau.dashboard', 'icon' => 'fas fa-tachometer-alt'],
            ['title' => 'Véhicules', 'route' => 'vehicles.index', 'icon' => 'fas fa-truck'],
            ['title' => 'Statistiques', 'route' => 'bureau.statistics', 'icon' => 'fas fa-chart-pie'],
        ],
        'roles' => ['admin', 'bureau', 'logistique', 'direction']
    ],
    'account' => [
        'title' => 'MON COMPTE',
        'icon' => 'fas fa-user',
        'items' => [
            ['title' => 'Mon profil', 'route' => 'profile.index', 'icon' => 'fas fa-user-circle'],
            [
                'title' => 'Déconnexion',
                'route' => 'logout',
                'icon' => 'fas fa-sign-out-alt',
                'attributes' => [
                    'onclick' => "event.preventDefault(); document.getElementById('logout-form').submit();"
                ]
            ]
        ],
        'roles' => ['admin', 'bureau', 'logistique', 'direction']
    ]
];
