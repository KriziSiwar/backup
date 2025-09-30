<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Gestion Pneus') }}</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    
    <style>
        .sidebar {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            min-height: 100vh;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            margin: 2px 0;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .sidebar .nav-link:hover {
            color: white;
            background: rgba(255,255,255,0.1);
            transform: translateX(5px);
        }
        
        .sidebar .nav-link.active {
            color: white;
            background: rgba(255,255,255,0.2);
            border-left: 4px solid #00d4ff;
        }
        
        .sidebar .nav-header {
            color: rgba(255,255,255,0.6);
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 20px 20px 8px;
            margin: 0;
        }
        
        .sidebar .nav-item {
            margin: 2px 0;
        }
        
        .main-content {
            background: #f8f9fa;
            min-height: 100vh;
        }
        
        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .user-info {
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
            padding: 15px;
            margin: 20px 10px;
            text-align: center;
        }
        
        .user-info .user-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
            font-size: 24px;
            color: white;
        }
        
        .user-info .user-name {
            color: white;
            font-weight: 600;
            margin-bottom: 5px;
        }
        
        .user-info .user-role {
            color: rgba(255,255,255,0.8);
            font-size: 0.9rem;
            padding: 4px 12px;
            background: rgba(255,255,255,0.2);
            border-radius: 20px;
            display: inline-block;
        }
        
        .content-wrapper {
            padding: 30px;
        }
        
        .page-header {
            background: white;
            padding: 25px 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        
        .page-title {
            margin: 0;
            color: #2a5298;
            font-weight: 600;
        }
        
        .breadcrumb {
            background: transparent;
            padding: 0;
            margin: 10px 0 0;
        }
        
        .breadcrumb-item + .breadcrumb-item::before {
            content: ">";
            color: #6c757d;
        }
    </style>
</head>
<body>
    <!-- Navigation principale -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ url('/') }}">
                <img src="{{ asset('img/mercedes-benz-logo.png.webp') }}" alt="Mercedes-Benz" height="40">
                <span class="ms-2 fw-bold text-primary">Gestion Pneus</span>
            </a>
            
            <div class="navbar-nav ms-auto">
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle me-2"></i>{{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('profile.index') }}">
                            <i class="fas fa-user-cog me-2"></i>Mon Profil
                        </a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a href="#" class="dropdown-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar">
                <div class="position-sticky pt-3">
                    <!-- Informations utilisateur -->
                    <div class="user-info">
                        <div class="user-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="user-name">{{ Auth::user()->name }}</div>
                        <div class="user-role">{{ ucfirst(Auth::user()->role) }}</div>
                    </div>

                    <ul class="nav flex-column">
                        <!-- ===== TABLEAU DE BORD ===== -->
                        @php
                            $dashboardRoute = '';
                            if (Auth::user()->hasRole('admin') || Auth::user()->hasRole('direction')) {
                                $dashboardRoute = 'admin.dashboard';
                            } elseif (Auth::user()->hasRole('logistique')) {
                                $dashboardRoute = 'logistique.dashboard';
                            } elseif (Auth::user()->hasRole('bureau')) {
                                $dashboardRoute = 'bureau.dashboard';
                            }
                        @endphp
                        
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs($dashboardRoute) ? 'active' : '' }}" href="{{ route($dashboardRoute) }}">
                                <i class="fas fa-tachometer-alt me-2"></i>Tableau de bord
                            </a>
                        </li>
                        
                        @if(Auth::user()->hasRole('admin'))
                        <!-- ===== ADMINISTRATION ===== -->
                        <h6 class="nav-header mt-3">ADMINISTRATION</h6>
                        
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                                <i class="fas fa-users-cog me-2"></i>Gestion des utilisateurs
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">
                                <i class="fas fa-cog me-2"></i>Paramètres
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.statistics') ? 'active' : '' }}" href="{{ route('admin.statistics') }}">
                                <i class="fas fa-chart-line me-2"></i>Statistiques Globales
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.contact-messages.*') ? 'active' : '' }}" href="{{ route('admin.contact-messages.index') }}">
                                <i class="fas fa-envelope me-2"></i>Messages Contact
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.faq.*') ? 'active' : '' }}" href="{{ route('admin.faq.index') }}">
                                <i class="fas fa-question-circle me-2"></i>FAQ
                            </a>
                        </li>
                        @endif
                        
                        @if(Auth::user()->hasRole('logistique') || Auth::user()->hasRole('admin'))
                        <!-- ===== GESTION STOCK ===== -->
                        <h6 class="nav-header mt-3">GESTION STOCK</h6>
                        
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('logistique.dashboard') ? 'active' : '' }}" href="{{ route('logistique.dashboard') }}">
                                <i class="fas fa-warehouse me-2"></i>Tableau de bord
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('logistique.stock-form') ? 'active' : '' }}" href="{{ route('logistique.stock-form') }}">
                                <i class="fas fa-exchange-alt me-2"></i>Mouvements de stock
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('logistique.history') ? 'active' : '' }}" href="{{ route('logistique.history') }}">
                                <i class="fas fa-history me-2"></i>Historique
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('tyres.*') ? 'active' : '' }}" href="{{ route('tyres.index') }}">
                                <i class="fas fa-tire me-2"></i>Pneus
                            </a>
                        </li>
                        
                        @if(Auth::user()->hasRole('admin'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('vehicles.*') ? 'active' : '' }}" href="{{ route('vehicles.index') }}">
                                <i class="fas fa-truck me-2"></i>Gestion Véhicules
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('lockers.*') ? 'active' : '' }}" href="{{ route('lockers.index') }}">
                                <i class="fas fa-warehouse me-2"></i>Gestion Casiers
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('stock-movements.*') ? 'active' : '' }}" href="{{ route('stock-movements.index') }}">
                                <i class="fas fa-exchange-alt me-2"></i>Mouvements de Stock
                            </a>
                        </li>
                        @endif
                        @endif

                        @if(Auth::user()->hasRole('direction') || Auth::user()->hasRole('admin'))
                        <!-- ===== DIRECTION ===== -->
                        <h6 class="nav-header mt-3">DIRECTION</h6>
                        
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                                <i class="fas fa-chart-bar me-2"></i>Rapports
                            </a>
                        </li>
                        
                        @if(Auth::user()->hasRole('admin'))
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.statistics') ? 'active' : '' }}" href="{{ route('admin.statistics') }}">
                                <i class="fas fa-chart-line me-2"></i>Statistiques Globales
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('vehicles.*') ? 'active' : '' }}" href="{{ route('vehicles.index') }}">
                                <i class="fas fa-truck me-2"></i>Gestion Véhicules
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('stock-movements.*') ? 'active' : '' }}" href="{{ route('stock-movements.index') }}">
                                <i class="fas fa-exchange-alt me-2"></i>Mouvements de Stock
                            </a>
                        </li>
                        @endif
                        @endif
                        
                        @if(Auth::user()->hasRole('bureau') || Auth::user()->hasRole('admin'))
                        <!-- ===== BUREAU ===== -->
                        <h6 class="nav-header mt-3">CONSULTATION</h6>
                        
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('bureau.dashboard') ? 'active' : '' }}" href="{{ route('bureau.dashboard') }}">
                                <i class="fas fa-desktop me-2"></i>Tableau de bord
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('bureau.consultation') ? 'active' : '' }}" href="{{ route('bureau.consultation') }}">
                                    <i class="fas fa-search me-2"></i>Consultation Véhicules
                                </a>
                            </li>

                            <h6 class="nav-header">SYSTÈME</h6>
                            
                            <li class="nav-item">
                                <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-chart-bar"></i>
                                    <p>Rapports</p>
                                </a>
                            </li>
                            
                            <li class="nav-item">
                                <a href="{{ route('ai.tyre-scan') }}" class="nav-link {{ request()->routeIs('ai.*') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-robot"></i>
                                    <p>Analyse IA</p>
                                </a>
                            </li>
                        @endif
                        
                        @if(Auth::user()->hasRole('logistique') || Auth::user()->hasRole('admin'))
                        <!-- ===== GESTION STOCK ===== -->
                        <h6 class="nav-header mt-3">GESTION STOCK</h6>
                        
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('logistique.dashboard') ? 'active' : '' }}" href="{{ route('logistique.dashboard') }}">
                                <i class="fas fa-warehouse me-2"></i>Tableau de bord
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('logistique.stock-form') ? 'active' : '' }}" href="{{ route('logistique.stock-form') }}">
                                <i class="fas fa-exchange-alt me-2"></i>Mouvements de stock
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('logistique.history') ? 'active' : '' }}" href="{{ route('logistique.history') }}">
                                <i class="fas fa-history me-2"></i>Historique
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('tyres.*') ? 'active' : '' }}" href="{{ route('tyres.index') }}">
                                <i class="fas fa-tire me-2"></i>Pneus
                                </a>
                            </li>
                            
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('vehicles.*') ? 'active' : '' }}" href="{{ route('vehicles.index') }}">
                                    <i class="fas fa-truck me-2"></i>Gestion Véhicules
                                </a>
                            </li>
                            
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('lockers.*') ? 'active' : '' }}" href="{{ route('lockers.index') }}">
                                    <i class="fas fa-warehouse me-2"></i>Gestion Casiers
                                </a>
                            </li>
                            
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('stock-movements.*') ? 'active' : '' }}" href="{{ route('stock-movements.index') }}">
                                    <i class="fas fa-exchange-alt me-2"></i>Mouvements de Stock
                                </a>
                            </li>

                            <h6 class="nav-header">SYSTÈME</h6>
                            
                            <li class="nav-item">
                                <a href="{{ route('ai.tyre-scan') }}" class="nav-link {{ request()->routeIs('ai.*') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-robot"></i>
                                    <p>Analyse IA</p>
                                </a>
                            </li>
                        @endif
                        
                        @if(Auth::user()->hasRole('bureau') || Auth::user()->hasRole('admin'))
                        <!-- ===== CONSULTATION ===== -->
                        <h6 class="nav-header mt-3">CONSULTATION</h6>
                        
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('bureau.dashboard') ? 'active' : '' }}" href="{{ route('bureau.dashboard') }}">
                                <i class="fas fa-desktop me-2"></i>Tableau de bord
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('bureau.consultation') ? 'active' : '' }}" href="{{ route('bureau.consultation') }}">
                                <i class="fas fa-search me-2"></i>Véhicules
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                                <i class="fas fa-file-alt me-2"></i>Rapports
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('bureau.statistics') ? 'active' : '' }}" href="{{ route('bureau.statistics') }}">
                                <i class="fas fa-chart-pie me-2"></i>Statistiques
                            </a>
                        </li>
                        @endif
                        
                        @if(Auth::user()->hasRole('admin'))
                        <h6 class="nav-header mt-3">SYSTÈME</h6>
                            
                            <li class="nav-item">
                                <a href="{{ route('reports.index') }}" class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                                    <i class="nav-icon fas fa-chart-bar"></i>
                                    <p>Rapports</p>
                                </a>
                            </li>
                        @endif

                        <!-- ===== PROFIL (Tous les rôles) ===== -->
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.index') }}">
                                <i class="fas fa-user-cog me-2"></i>Mon Profil
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            <!-- Contenu principal -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <div class="content-wrapper">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('warning'))
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('warning') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script src="{{ asset('js/app.js') }}"></script>
    
    @stack('scripts')
</body>
</html>
