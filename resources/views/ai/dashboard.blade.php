@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-robot me-2"></i>Dashboard IA - Analyse des Pneus
    </h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Tableau de bord</a></li>
            <li class="breadcrumb-item active">Dashboard IA</li>
        </ol>
    </nav>
</div>

<div class="row mb-4">
    <div class="col-md-8">
        <div class="d-flex gap-2">
            <a href="{{ route('ai.tyre-scan') }}" class="btn btn-primary">
                <i class="fas fa-qrcode me-2"></i>Nouvelle Analyse
            </a>
            <a href="{{ route('ai.inspections') }}" class="btn btn-outline-secondary">
                <i class="fas fa-history me-2"></i>Historique
            </a>
        </div>
    </div>
</div>

<!-- Statistiques globales -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-danger text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="mb-1">{{ $stats['replace_immediately'] ?? 0 }}</h3>
                        <p class="mb-0">Remplacer immédiatement</p>
                    </div>
                    <i class="fas fa-exclamation-triangle fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="mb-1">{{ $stats['replace_soon'] ?? 0 }}</h3>
                        <p class="mb-0">Remplacer bientôt</p>
                    </div>
                    <i class="fas fa-clock fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="mb-1">{{ $stats['monitor_closely'] ?? 0 }}</h3>
                        <p class="mb-0">À surveiller</p>
                    </div>
                    <i class="fas fa-eye fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="mb-1">{{ $stats['good_condition'] ?? 0 }}</h3>
                        <p class="mb-0">Bon état</p>
                    </div>
                    <i class="fas fa-check-circle fa-2x opacity-75"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Graphique d'évolution -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-line me-2"></i>Évolution des Analyses IA
                </h5>
            </div>
            <div class="card-body">
                <canvas id="analysisChart" height="300"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Répartition par statut -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-pie me-2"></i>Répartition par Statut
                </h5>
            </div>
            <div class="card-body">
                <canvas id="statusChart" height="300"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Inspections critiques -->
@if($criticalInspections->count() > 0)
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>Pneus Critiques - Action Immédiate Requise
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>QR Code</th>
                                <th>Véhicule</th>
                                <th>Usure</th>
                                <th>Score</th>
                                <th>Km Restants</th>
                                <th>Dernière Inspection</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($criticalInspections as $inspection)
                            <tr>
                                <td>
                                    <strong>{{ $inspection->tyre->qr_code ?? 'N/A' }}</strong>
                                </td>
                                <td>
                                    {{ $inspection->tyre->vehicle->license_plate ?? 'N/A' }}
                                </td>
                                <td>
                                    <span class="badge bg-danger">{{ $inspection->wear_percentage }}%</span>
                                </td>
                                <td>
                                    {{ $inspection->condition_score }}/10
                                </td>
                                <td>
                                    <strong class="text-danger">{{ number_format($inspection->km_remaining) }} km</strong>
                                </td>
                                <td>
                                    {{ $inspection->inspection_date->format('d/m/Y') }}
                                </td>
                                <td>
                                    <a href="{{ route('ai.inspection.show', $inspection->id) }}" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Inspections récentes -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-clock me-2"></i>Inspections Récentes
                </h5>
            </div>
            <div class="card-body">
                @if($recentInspections->count() > 0)
                    <div class="row">
                        @foreach($recentInspections as $inspection)
                            <div class="col-md-6 col-lg-4 mb-3">
                                <div class="card border-left-{{ $inspection->status_color }}">
                                    <div class="card-body p-3">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h6 class="mb-0">{{ $inspection->tyre->qr_code ?? 'QR N/A' }}</h6>
                                            <span class="badge bg-{{ $inspection->status_color }} badge-sm">
                                                {{ $inspection->status_label }}
                                            </span>
                                        </div>
                                        <p class="text-muted mb-1 small">
                                            {{ $inspection->tyre->vehicle->license_plate ?? 'Véhicule N/A' }}
                                        </p>
                                        <div class="row text-center">
                                            <div class="col-4">
                                                <div class="text-muted small">Usure</div>
                                                <div class="fw-bold">{{ $inspection->wear_percentage }}%</div>
                                            </div>
                                            <div class="col-4">
                                                <div class="text-muted small">Score</div>
                                                <div class="fw-bold">{{ $inspection->condition_score }}/10</div>
                                            </div>
                                            <div class="col-4">
                                                <div class="text-muted small">Km</div>
                                                <div class="fw-bold">{{ number_format($inspection->km_remaining, 0, ',', ' ') }}</div>
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <small class="text-muted">
                                                {{ $inspection->inspection_date->diffForHumans() }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <div class="text-center">
                        <a href="{{ route('ai.inspections') }}" class="btn btn-outline-primary">
                            <i class="fas fa-history me-2"></i>Voir tout l'historique
                        </a>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-robot fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Aucune inspection IA</h5>
                        <p class="text-muted">Commencez par effectuer votre première analyse.</p>
                        <a href="{{ route('ai.tyre-scan') }}" class="btn btn-primary">
                            <i class="fas fa-qrcode me-2"></i>Première Analyse
                        </a>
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
    // Graphique d'évolution des analyses
    const analysisCtx = document.getElementById('analysisChart').getContext('2d');
    new Chart(analysisCtx, {
        type: 'line',
        data: {
            labels: @json($chartData['dates'] ?? []),
            datasets: [{
                label: 'Analyses IA',
                data: @json($chartData['counts'] ?? []),
                borderColor: '#007bff',
                backgroundColor: 'rgba(0, 123, 255, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });

    // Graphique de répartition par statut
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Remplacer immédiatement', 'Remplacer bientôt', 'Surveiller', 'Rotation', 'Bon état'],
            datasets: [{
                data: [
                    {{ $stats['replace_immediately'] ?? 0 }},
                    {{ $stats['replace_soon'] ?? 0 }},
                    {{ $stats['monitor_closely'] ?? 0 }},
                    {{ $stats['rotation_recommended'] ?? 0 }},
                    {{ $stats['good_condition'] ?? 0 }}
                ],
                backgroundColor: [
                    '#dc3545',
                    '#ffc107',
                    '#17a2b8',
                    '#007bff',
                    '#28a745'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
});
</script>
@endpush

@push('styles')
<style>
.border-left-danger {
    border-left: 4px solid #dc3545 !important;
}
.border-left-warning {
    border-left: 4px solid #ffc107 !important;
}
.border-left-info {
    border-left: 4px solid #17a2b8 !important;
}
.border-left-primary {
    border-left: 4px solid #007bff !important;
}
.border-left-success {
    border-left: 4px solid #28a745 !important;
}
.border-left-secondary {
    border-left: 4px solid #6c757d !important;
}
</style>
@endpush

@endsection
