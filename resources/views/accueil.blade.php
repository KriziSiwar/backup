@extends('layouts.app')

@section('title', 'Tableau de bord - Direction')

@section('content_header', 'Tableau de bord')

@section('content')
<div class="row">
    <!-- Statistiques principales -->
    <div class="col-md-3 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stats-number">{{ $totalTyres ?? 0 }}</div>
                    <div class="stats-label">Pneus en stock</div>
                </div>
                <div class="stats-icon">
                    <i class="fas fa-tire"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stats-number">{{ $totalVehicles ?? 0 }}</div>
                    <div class="stats-label">Véhicules</div>
                </div>
                <div class="stats-icon">
                    <i class="fas fa-truck"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stats-number">{{ $totalLockers ?? 0 }}</div>
                    <div class="stats-label">Casiers</div>
                </div>
                <div class="stats-icon">
                    <i class="fas fa-warehouse"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stats-number">{{ $totalUsers ?? 0 }}</div>
                    <div class="stats-label">Utilisateurs</div>
                </div>
                <div class="stats-icon">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Actions rapides -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Actions rapides</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('tyres.create') }}" class="btn btn-primary w-100">
                            <i class="fas fa-plus me-2"></i>Nouveau stockage
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('consultation-rapide') }}" class="btn btn-info w-100">
                            <i class="fas fa-search me-2"></i>Consultation rapide
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('tyres.index') }}" class="btn btn-success w-100">
                            <i class="fas fa-list me-2"></i>Gestion stock
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('stock-movements.index') }}" class="btn btn-warning w-100">
                            <i class="fas fa-history me-2"></i>Historique
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Derniers mouvements -->
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-history me-2"></i>Derniers mouvements</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Action</th>
                                <th>Véhicule</th>
                                <th>Utilisateur</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentMovements ?? [] as $movement)
                            <tr>
                                <td>{{ $movement->date->format('d/m/Y H:i') }}</td>
                                <td>
                                    <span class="badge bg-{{ $movement->action === 'entrée' ? 'success' : 'danger' }}">
                                        {{ ucfirst($movement->action) }}
                                    </span>
                                </td>
                                <td>{{ $movement->tyre->vehicle->chassis_number ?? 'N/A' }}</td>
                                <td>{{ $movement->user->name }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">Aucun mouvement récent</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-users me-2"></i>Utilisateurs actifs</h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    @forelse($activeUsers ?? [] as $user)
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <strong>{{ $user->name }}</strong>
                            <br>
                            <small class="text-muted">{{ ucfirst($user->role) }}</small>
                        </div>
                        <span class="badge bg-success">En ligne</span>
                    </div>
                    @empty
                    <div class="text-center text-muted">
                        <i class="fas fa-user-slash fa-2x mb-2"></i>
                        <p>Aucun utilisateur actif</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
$(document).ready(function() {
    // Auto-refresh des statistiques toutes les 30 secondes
    setInterval(function() {
        // Ici on pourrait ajouter un appel AJAX pour rafraîchir les stats
    }, 30000);
});
</script>
@endsection 