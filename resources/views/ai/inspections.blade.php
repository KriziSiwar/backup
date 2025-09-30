@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-history me-2"></i>Historique des Inspections IA
    </h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Tableau de bord</a></li>
            <li class="breadcrumb-item"><a href="{{ route('ai.tyre-scan') }}">Analyse IA</a></li>
            <li class="breadcrumb-item active">Historique</li>
        </ol>
    </nav>
</div>

<div class="row mb-4">
    <div class="col-md-8">
        <div class="d-flex gap-2">
            <a href="{{ route('ai.tyre-scan') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Nouvelle Analyse
            </a>
            <a href="{{ route('ai.dashboard') }}" class="btn btn-outline-info">
                <i class="fas fa-chart-pie me-2"></i>Dashboard IA
            </a>
        </div>
    </div>
    <div class="col-md-4">
        <form method="GET" class="d-flex">
            <select name="status" class="form-select me-2" onchange="this.form.submit()">
                <option value="">Tous les statuts</option>
                <option value="replace_immediately" {{ request('status') === 'replace_immediately' ? 'selected' : '' }}>
                    Remplacer immédiatement
                </option>
                <option value="replace_soon" {{ request('status') === 'replace_soon' ? 'selected' : '' }}>
                    Remplacer bientôt
                </option>
                <option value="monitor_closely" {{ request('status') === 'monitor_closely' ? 'selected' : '' }}>
                    Surveiller de près
                </option>
                <option value="rotation_recommended" {{ request('status') === 'rotation_recommended' ? 'selected' : '' }}>
                    Rotation recommandée
                </option>
                <option value="good_condition" {{ request('status') === 'good_condition' ? 'selected' : '' }}>
                    Bon état
                </option>
            </select>
        </form>
    </div>
</div>

@if($inspections->count() > 0)
    <div class="row">
        @foreach($inspections as $inspection)
            <div class="col-lg-6 col-xl-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">
                            <i class="fas fa-tire me-2"></i>
                            {{ $inspection->tyre->qr_code ?? 'QR N/A' }}
                        </h6>
                        <span class="badge bg-{{ $inspection->status_color }}">
                            {{ $inspection->status_label }}
                        </span>
                    </div>
                    
                    @if($inspection->photo_path)
                        <div class="card-img-container" style="height: 200px; overflow: hidden;">
                            <img src="{{ $inspection->photo_url }}" 
                                 class="card-img-top" 
                                 style="width: 100%; height: 100%; object-fit: cover;"
                                 alt="Photo du pneu">
                        </div>
                    @endif
                    
                    <div class="card-body">
                        <div class="row text-center mb-3">
                            <div class="col-4">
                                <div class="text-muted small">Usure</div>
                                <div class="fw-bold text-{{ $inspection->wear_percentage > 75 ? 'danger' : ($inspection->wear_percentage > 50 ? 'warning' : 'success') }}">
                                    {{ $inspection->wear_percentage }}%
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="text-muted small">Score</div>
                                <div class="fw-bold">{{ $inspection->condition_score }}/10</div>
                            </div>
                            <div class="col-4">
                                <div class="text-muted small">Km restants</div>
                                <div class="fw-bold">{{ number_format($inspection->km_remaining) }}</div>
                            </div>
                        </div>
                        
                        <div class="mb-2">
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>
                                {{ $inspection->inspection_date->format('d/m/Y H:i') }}
                            </small>
                        </div>
                        
                        <div class="mb-2">
                            <small class="text-muted">
                                <i class="fas fa-user me-1"></i>
                                {{ $inspection->user->name ?? 'Utilisateur inconnu' }}
                            </small>
                        </div>
                        
                        @if($inspection->tyre && $inspection->tyre->vehicle)
                            <div class="mb-2">
                                <small class="text-muted">
                                    <i class="fas fa-car me-1"></i>
                                    {{ $inspection->tyre->vehicle->license_plate ?? 'Véhicule N/A' }}
                                </small>
                            </div>
                        @endif
                        
                        @if($inspection->notes)
                            <div class="mb-3">
                                <small class="text-muted d-block">Notes:</small>
                                <small>{{ Str::limit($inspection->notes, 80) }}</small>
                            </div>
                        @endif
                    </div>
                    
                    <div class="card-footer bg-transparent">
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('ai.inspection.show', $inspection->id) }}" 
                               class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye me-1"></i>Détails
                            </a>
                            
                            @if($inspection->predictions && isset($inspection->predictions['next_inspection_date']))
                                <small class="text-muted">
                                    Prochaine: {{ $inspection->predictions['next_inspection_date'] }}
                                </small>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    
    <!-- Pagination -->
    <div class="d-flex justify-content-center">
        {{ $inspections->appends(request()->query())->links() }}
    </div>
@else
    <div class="text-center py-5">
        <div class="mb-4">
            <i class="fas fa-search fa-3x text-muted"></i>
        </div>
        <h4 class="text-muted">Aucune inspection trouvée</h4>
        <p class="text-muted mb-4">
            @if(request('status'))
                Aucune inspection avec le statut sélectionné.
            @else
                Commencez par effectuer votre première analyse IA.
            @endif
        </p>
        <a href="{{ route('ai.tyre-scan') }}" class="btn btn-primary">
            <i class="fas fa-robot me-2"></i>Première Analyse IA
        </a>
    </div>
@endif

<!-- Statistiques rapides -->
@if($stats ?? false)
    <div class="row mt-5">
        <div class="col-12">
            <h5 class="mb-3">Statistiques Rapides</h5>
        </div>
        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body text-center">
                    <h3 class="mb-1">{{ $stats['critical'] ?? 0 }}</h3>
                    <small>Remplacements urgents</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body text-center">
                    <h3 class="mb-1">{{ $stats['warning'] ?? 0 }}</h3>
                    <small>À surveiller</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h3 class="mb-1">{{ $stats['good'] ?? 0 }}</h3>
                    <small>Bon état</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center">
                    <h3 class="mb-1">{{ $stats['total'] ?? 0 }}</h3>
                    <small>Total inspections</small>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection
