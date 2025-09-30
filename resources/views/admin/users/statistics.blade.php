@extends('adminlte::page')

@section('title', 'Statistiques Utilisateurs')

@section('content_header')
    <h1><i class="fas fa-chart-bar"></i> Statistiques Utilisateurs</h1>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Statistiques générales -->
        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{ $stats['total'] }}</h3>
                        <p>Total Utilisateurs</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3>{{ $stats['active'] }}</h3>
                        <p>Utilisateurs Actifs</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-user-check"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>{{ $stats['inactive'] }}</h3>
                        <p>Utilisateurs Inactifs</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-user-times"></i>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3>{{ count($stats['recent']) }}</h3>
                        <p>Nouveaux (7 jours)</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Répartition par rôle -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-pie-chart"></i> Répartition par Rôle
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-box bg-warning">
                                    <span class="info-box-icon">
                                        <i class="fas fa-crown"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Direction</span>
                                        <span class="info-box-number">{{ $stats['by_role']['direction'] ?? 0 }}</span>
                                        <div class="progress">
                                            <div class="progress-bar" style="width: {{ $stats['total'] > 0 ? (($stats['by_role']['direction'] ?? 0) / $stats['total']) * 100 : 0 }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-box bg-primary">
                                    <span class="info-box-icon">
                                        <i class="fas fa-truck"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Logistique</span>
                                        <span class="info-box-number">{{ $stats['by_role']['logistique'] ?? 0 }}</span>
                                        <div class="progress">
                                            <div class="progress-bar" style="width: {{ $stats['total'] > 0 ? (($stats['by_role']['logistique'] ?? 0) / $stats['total']) * 100 : 0 }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-box bg-info">
                                    <span class="info-box-icon">
                                        <i class="fas fa-desktop"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Bureau</span>
                                        <span class="info-box-number">{{ $stats['by_role']['bureau'] ?? 0 }}</span>
                                        <div class="progress">
                                            <div class="progress-bar" style="width: {{ $stats['total'] > 0 ? (($stats['by_role']['bureau'] ?? 0) / $stats['total']) * 100 : 0 }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="info-box bg-secondary">
                                    <span class="info-box-icon">
                                        <i class="fas fa-user"></i>
                                    </span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Utilisateur</span>
                                        <span class="info-box-number">{{ $stats['by_role']['utilisateur'] ?? 0 }}</span>
                                        <div class="progress">
                                            <div class="progress-bar" style="width: {{ $stats['total'] > 0 ? (($stats['by_role']['utilisateur'] ?? 0) / $stats['total']) * 100 : 0 }}%"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Utilisateurs récents -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-clock"></i> Utilisateurs Récents
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Nom</th>
                                        <th>Rôle</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($stats['recent'] as $user)
                                        <tr>
                                            <td>
                                                <strong>{{ $user->name }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $user->email }}</small>
                                            </td>
                                            <td>
                                                @switch($user->role)
                                                    @case('direction')
                                                        <span class="badge badge-warning">
                                                            <i class="fas fa-crown"></i> Direction
                                                        </span>
                                                        @break
                                                    @case('logistique')
                                                        <span class="badge badge-primary">
                                                            <i class="fas fa-truck"></i> Logistique
                                                        </span>
                                                        @break
                                                    @case('bureau')
                                                        <span class="badge badge-info">
                                                            <i class="fas fa-desktop"></i> Bureau
                                                        </span>
                                                        @break
                                                    @default
                                                        <span class="badge badge-secondary">
                                                            <i class="fas fa-user"></i> Utilisateur
                                                        </span>
                                                @endswitch
                                            </td>
                                            <td>
                                                <small>{{ $user->created_at->format('d/m/Y H:i') }}</small>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="text-center">
                                                <i class="fas fa-info-circle text-muted"></i>
                                                Aucun utilisateur récent
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Graphique d'évolution -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-chart-line"></i> Évolution des Inscriptions
                        </h3>
                    </div>
                    <div class="card-body">
                        <div class="chart">
                            <canvas id="userEvolutionChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-tools"></i> Actions
                        </h3>
                    </div>
                    <div class="card-body text-center">
                        <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-user-plus"></i> Créer un Utilisateur
                        </a>
                        
                        <a href="{{ route('admin.users.index') }}" class="btn btn-info btn-lg">
                            <i class="fas fa-list"></i> Voir Tous les Utilisateurs
                        </a>
                        
                        <a href="{{ route('accueil') }}" class="btn btn-secondary btn-lg">
                            <i class="fas fa-arrow-left"></i> Retour au Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('css')
<style>
.info-box {
    margin-bottom: 20px;
}
.progress {
    height: 3px;
    margin-top: 5px;
}
.chart {
    position: relative;
    height: 300px;
}
</style>
@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(document).ready(function() {
    // Graphique d'évolution des utilisateurs
    var ctx = document.getElementById('userEvolutionChart').getContext('2d');
    var userChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Jun', 'Jul', 'Aoû', 'Sep', 'Oct', 'Nov', 'Déc'],
            datasets: [{
                label: 'Nouveaux Utilisateurs',
                data: [12, 19, 3, 5, 2, 3, 7, 8, 9, 10, 11, 12],
                borderColor: '#667eea',
                backgroundColor: 'rgba(102, 126, 234, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            }
        }
    });
});
</script>
@endsection 