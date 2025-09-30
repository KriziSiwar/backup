@extends('layouts.adminlte-app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">
                <i class="fas fa-warehouse me-2"></i>Dashboard Logistique
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('logistique.dashboard') }}">Logistique</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('logistique.stock-form') }}" class="btn btn-primary">
                <i class="fas fa-plus-circle me-2"></i>Nouveau Mouvement
            </a>
            <a href="{{ route('logistique.history') }}" class="btn btn-outline-secondary">
                <i class="fas fa-history me-2"></i>Historique
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Statistiques rapides -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Pneus en Stock
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $tyresInStock ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-tire fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Véhicules Actifs
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $activeVehicles ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-truck fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Casiers Utilisés
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $usedLockers ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-warehouse fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Mouvements Aujourd'hui
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $todayMovements ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-exchange-alt fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Actions rapides -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-bolt me-2"></i>Actions Rapides
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6 mb-3">
                        <a href="{{ route('logistique.stock-form') }}" class="btn btn-primary w-100 h-100 d-flex flex-column align-items-center justify-content-center">
                            <i class="fas fa-plus-circle fa-2x mb-2"></i>
                            <span>Entrée/Sortie</span>
                        </a>
                    </div>
                    <div class="col-6 mb-3">
                        <a href="{{ route('tyres.create') }}" class="btn btn-success w-100 h-100 d-flex flex-column align-items-center justify-content-center">
                            <i class="fas fa-tire fa-2x mb-2"></i>
                            <span>Nouveau Pneu</span>
                        </a>
                    </div>
                    <div class="col-6 mb-3">
                        <a href="{{ route('vehicles.create') }}" class="btn btn-info w-100 h-100 d-flex flex-column align-items-center justify-content-center">
                            <i class="fas fa-truck fa-2x mb-2"></i>
                            <span>Nouveau Véhicule</span>
                        </a>
                    </div>
                    <div class="col-6 mb-3">
                        <a href="{{ route('lockers.create') }}" class="btn btn-warning w-100 h-100 d-flex flex-column align-items-center justify-content-center">
                            <i class="fas fa-warehouse fa-2x mb-2"></i>
                            <span>Nouveau Casier</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Derniers mouvements -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-history me-2"></i>Derniers Mouvements
                </h6>
            </div>
            <div class="card-body">
                @if(isset($recentMovements) && $recentMovements->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>Pneu</th>
                                    <th>Date</th>
                                    <th>Utilisateur</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentMovements->take(5) as $movement)
                                    <tr>
                                        <td>
                                            @if($movement->type === 'entrée')
                                                <span class="badge bg-success">Entrée</span>
                                            @else
                                                <span class="badge bg-danger">Sortie</span>
                                            @endif
                                        </td>
                                        <td>{{ $movement->tyre->reference ?? 'N/A' }}</td>
                                        <td>{{ $movement->created_at->format('d/m/Y H:i') }}</td>
                                        <td>{{ $movement->user->name ?? 'N/A' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="text-center mt-3">
                        <a href="{{ route('logistique.history') }}" class="btn btn-outline-primary btn-sm">
                            Voir tout l'historique
                        </a>
                    </div>
                @else
                    <div class="text-center text-muted py-4">
                        <i class="fas fa-inbox fa-3x mb-3"></i>
                        <p>Aucun mouvement récent</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Graphique des mouvements -->
    <div class="col-lg-8 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-line me-2"></i>Évolution des Mouvements
                </h6>
            </div>
            <div class="card-body">
                <canvas id="movementsChart" width="400" height="200"></canvas>
            </div>
        </div>
    </div>

    <!-- Alertes et notifications -->
    <div class="col-lg-4 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-bell me-2"></i>Alertes
                </h6>
            </div>
            <div class="card-body">
                @if(isset($alerts) && count($alerts) > 0)
                    @foreach($alerts as $alert)
                        <div class="alert alert-{{ $alert['type'] }} alert-sm mb-2">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            {{ $alert['message'] }}
                        </div>
                    @endforeach
                @else
                    <div class="text-center text-muted py-3">
                        <i class="fas fa-check-circle fa-2x mb-2 text-success"></i>
                        <p>Aucune alerte</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Graphique des mouvements
    const ctx = document.getElementById('movementsChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Lun', 'Mar', 'Mer', 'Jeu', 'Ven', 'Sam', 'Dim'],
            datasets: [{
                label: 'Entrées',
                data: [12, 19, 3, 5, 2, 3, 7],
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.1
            }, {
                label: 'Sorties',
                data: [8, 15, 7, 12, 9, 5, 10],
                borderColor: 'rgb(255, 99, 132)',
                backgroundColor: 'rgba(255, 99, 132, 0.2)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                title: {
                    display: true,
                    text: 'Mouvements de la semaine'
                }
            },
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
});
</script>
@endpush 