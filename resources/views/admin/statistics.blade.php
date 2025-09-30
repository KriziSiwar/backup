@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-chart-line me-2"></i>Statistiques Globales
    </h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Tableau de bord</a></li>
            <li class="breadcrumb-item active">Statistiques</li>
        </ol>
    </nav>
</div>
<div class="row">
    <!-- Statistiques Pneus -->
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card bg-primary text-white h-100">
            <div class="card-body text-center">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="mb-0">{{ $stats['tyres']['total'] ?? 0 }}</h2>
                        <p class="mb-0">Pneus Totaux</p>
                    </div>
                    <i class="fas fa-tire fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques Véhicules -->
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card bg-success text-white h-100">
            <div class="card-body text-center">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="mb-0">{{ $stats['vehicles']['total'] ?? 0 }}</h2>
                        <p class="mb-0">Véhicules</p>
                    </div>
                    <i class="fas fa-car fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Mouvements -->
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card bg-warning text-white h-100">
            <div class="card-body text-center">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="mb-0">{{ $stats['movements']['total'] ?? 0 }}</h2>
                        <p class="mb-0">Mouvements Totaux</p>
                    </div>
                    <i class="fas fa-exchange-alt fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Messages -->
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card bg-danger text-white h-100">
            <div class="card-body text-center">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="mb-0">{{ $stats['messages']['unread'] ?? 0 }}</h2>
                        <p class="mb-0">Messages Non Lus</p>
                    </div>
                    <i class="fas fa-envelope fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Graphique des mouvements mensuels -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-bar mr-1"></i>
                    Mouvements ce Mois
                </h3>
            </div>
            <div class="card-body">
                <div class="chart">
                    <canvas id="movementsChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques détaillées -->
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-info-circle mr-1"></i>
                    Détails Statistiques
                </h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6">
                        <div class="description-block border-right">
                            <span class="description-percentage text-success">
                                <i class="fas fa-caret-up"></i> {{ $stats['movements']['this_week'] }}
                            </span>
                            <h5 class="description-header">{{ $stats['movements']['this_month'] }}</h5>
                            <span class="description-text">MOUVEMENTS CE MOIS</span>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="description-block">
                            <span class="description-percentage text-info">
                                <i class="fas fa-caret-up"></i> {{ $stats['vehicles']['with_tyres'] }}
                            </span>
                            <h5 class="description-header">{{ $stats['vehicles']['total'] }}</h5>
                            <span class="description-text">VÉHICULES ÉQUIPÉS</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Messages récents -->
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-envelope mr-1"></i>
                    Messages de Contact Récents
                </h3>
                <div class="card-tools">
                    <a href="{{ route('admin.contact-messages.index') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-eye"></i> Voir Tous
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if($stats['messages']['total'] > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Nom</th>
                                    <th>Email</th>
                                    <th>Sujet</th>
                                    <th>Date</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">
                                        <i class="fas fa-info-circle"></i> 
                                        Aucun message récent à afficher
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-3">
                        <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                        <p class="text-muted">Aucun message de contact</p>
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
    var ctx = document.getElementById('movementsChart');
    if (ctx) {
        var movementsChart = new Chart(ctx.getContext('2d'), {
            type: 'bar',
            data: {
                labels: ['Semaine 1', 'Semaine 2', 'Semaine 3', 'Semaine 4'],
                datasets: [{
                    label: 'Mouvements',
                    data: [12, 19, 8, 15],
                    backgroundColor: 'rgba(54, 162, 235, 0.2)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }
});
</script>
@endpush
