@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-search-plus me-2"></i>Détail de l'Inspection IA
    </h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Tableau de bord</a></li>
            <li class="breadcrumb-item"><a href="{{ route('ai.inspections') }}">Inspections IA</a></li>
            <li class="breadcrumb-item active">Inspection #{{ $inspection->id }}</li>
        </ol>
    </nav>
</div>

<div class="row mb-4">
    <div class="col-md-8">
        <div class="d-flex gap-2">
            <a href="{{ route('ai.inspections') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Retour à l'historique
            </a>
            <a href="{{ route('ai.tyre-scan') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Nouvelle Analyse
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Photo et informations principales -->
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-camera me-2"></i>Photo d'Analyse
                </h5>
            </div>
            <div class="card-body p-0">
                @if($inspection->photo_path)
                    <img src="{{ $inspection->photo_url }}" 
                         class="img-fluid w-100" 
                         alt="Photo du pneu analysé"
                         style="max-height: 400px; object-fit: cover;">
                @else
                    <div class="text-center p-5">
                        <i class="fas fa-image fa-3x text-muted"></i>
                        <p class="text-muted mt-2">Aucune photo disponible</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Informations du pneu -->
        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-tire me-2"></i>Informations du Pneu
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6">
                        <strong>QR Code:</strong>
                    </div>
                    <div class="col-6">
                        {{ $inspection->tyre->qr_code ?? 'N/A' }}
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-6">
                        <strong>Véhicule:</strong>
                    </div>
                    <div class="col-6">
                        {{ $inspection->tyre->vehicle->license_plate ?? 'N/A' }}
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-6">
                        <strong>Position:</strong>
                    </div>
                    <div class="col-6">
                        {{ $inspection->tyre->position ?? 'N/A' }}
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-6">
                        <strong>Taille:</strong>
                    </div>
                    <div class="col-6">
                        {{ $inspection->tyre->size ?? 'N/A' }}
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col-6">
                        <strong>Marque:</strong>
                    </div>
                    <div class="col-6">
                        {{ $inspection->tyre->brand ?? 'N/A' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Résultats de l'analyse -->
    <div class="col-lg-7">
        <!-- Statut global -->
        <div class="card mb-3">
            <div class="card-header bg-{{ $inspection->status_color }} text-white">
                <h5 class="mb-0">
                    <i class="fas fa-clipboard-check me-2"></i>Statut Global
                </h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3">
                        <div class="mb-2">
                            <h3 class="text-{{ $inspection->wear_percentage > 75 ? 'danger' : ($inspection->wear_percentage > 50 ? 'warning' : 'success') }}">
                                {{ $inspection->wear_percentage }}%
                            </h3>
                            <small class="text-muted">Usure</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-2">
                            <h3>{{ $inspection->condition_score }}/10</h3>
                            <small class="text-muted">Score Condition</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-2">
                            <h3 class="text-info">{{ number_format($inspection->km_remaining) }}</h3>
                            <small class="text-muted">Km Restants</small>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-2">
                            <span class="badge bg-{{ $inspection->status_color }} fs-6 px-3 py-2">
                                {{ $inspection->status_label }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Analyse IA détaillée -->
        @if($inspection->ai_analysis)
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-robot me-2"></i>Analyse IA Détaillée
                </h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Niveau de sécurité:</strong>
                        <span class="badge bg-{{ $inspection->ai_analysis['safety_level'] === 'excellent' ? 'success' : ($inspection->ai_analysis['safety_level'] === 'bon' ? 'primary' : ($inspection->ai_analysis['safety_level'] === 'moyen' ? 'warning' : 'danger')) }} ms-2">
                            {{ ucfirst($inspection->ai_analysis['safety_level'] ?? 'N/A') }}
                        </span>
                    </div>
                    <div class="col-md-6">
                        <strong>Confiance IA:</strong>
                        <span class="ms-2">{{ $inspection->ai_analysis['confidence'] ?? 'N/A' }}%</span>
                    </div>
                </div>

                @if(isset($inspection->ai_analysis['defects']) && count($inspection->ai_analysis['defects']) > 0)
                <div class="mb-3">
                    <strong>Défauts détectés:</strong>
                    <ul class="mt-2">
                        @foreach($inspection->ai_analysis['defects'] as $defect)
                            <li>{{ $defect }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                @if(isset($inspection->ai_analysis['analysis_summary']))
                <div class="bg-light p-3 rounded">
                    <strong>Résumé de l'analyse:</strong>
                    <p class="mb-0 mt-2">{{ $inspection->ai_analysis['analysis_summary'] }}</p>
                </div>
                @endif
            </div>
        </div>
        @endif

        <!-- Prédictions et recommandations -->
        @if($inspection->predictions)
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-crystal-ball me-2"></i>Prédictions et Recommandations
                </h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Prochaine inspection:</strong>
                        <div class="mt-1">{{ $inspection->predictions['next_inspection_date'] ?? 'N/A' }}</div>
                    </div>
                    <div class="col-md-6">
                        <strong>Remplacement estimé:</strong>
                        <div class="mt-1">{{ $inspection->predictions['estimated_replacement_date'] ?? 'N/A' }}</div>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Urgence de remplacement:</strong>
                        <div class="mt-1">
                            <span class="badge bg-{{ $inspection->predictions['replacement_urgency'] === 'Immédiate' ? 'danger' : ($inspection->predictions['replacement_urgency'] === 'Élevée' ? 'warning' : 'info') }}">
                                {{ $inspection->predictions['replacement_urgency'] ?? 'N/A' }}
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <strong>Niveau de priorité:</strong>
                        <div class="mt-1">{{ $inspection->predictions['priority_level'] ?? 'N/A' }}/5</div>
                    </div>
                </div>

                @if(isset($inspection->predictions['recommendations']) && count($inspection->predictions['recommendations']) > 0)
                <div class="mb-3">
                    <strong>Recommandations:</strong>
                    <ul class="mt-2">
                        @foreach($inspection->predictions['recommendations'] as $recommendation)
                            <li>{{ $recommendation }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                @if(isset($inspection->predictions['cost_estimation']))
                <div class="bg-light p-3 rounded">
                    <strong>Estimation de coût de remplacement:</strong>
                    <div class="mt-2">
                        {{ number_format($inspection->predictions['cost_estimation']['min'], 0, ',', ' ') }}{{ $inspection->predictions['cost_estimation']['currency'] }} - 
                        {{ number_format($inspection->predictions['cost_estimation']['max'], 0, ',', ' ') }}{{ $inspection->predictions['cost_estimation']['currency'] }}
                    </div>
                </div>
                @endif
            </div>
        </div>
        @endif

        <!-- Impact sur les performances -->
        @if(isset($inspection->predictions['performance_impact']))
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-tachometer-alt me-2"></i>Impact sur les Performances
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="text-center">
                            <div class="text-muted small">Réduction d'adhérence</div>
                            <div class="fw-bold text-warning">{{ $inspection->predictions['performance_impact']['grip_reduction'] ?? 'N/A' }}</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center">
                            <div class="text-muted small">Distance de freinage</div>
                            <div class="fw-bold text-danger">+{{ $inspection->predictions['performance_impact']['brake_distance_increase'] ?? 'N/A' }}</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center">
                            <div class="text-muted small">Consommation</div>
                            <div class="fw-bold text-info">{{ $inspection->predictions['performance_impact']['fuel_consumption_impact'] ?? 'N/A' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Informations de l'inspection -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>Informations de l'Inspection
                </h5>
            </div>
            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-6">
                        <strong>Date d'inspection:</strong>
                    </div>
                    <div class="col-6">
                        {{ $inspection->inspection_date->format('d/m/Y à H:i') }}
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-6">
                        <strong>Inspecteur:</strong>
                    </div>
                    <div class="col-6">
                        {{ $inspection->user->name ?? 'Utilisateur inconnu' }}
                    </div>
                </div>
                @if($inspection->notes)
                <hr>
                <div>
                    <strong>Notes de l'inspecteur:</strong>
                    <div class="mt-2 p-3 bg-light rounded">
                        {{ $inspection->notes }}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
