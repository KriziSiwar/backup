@extends('layouts.app')

@section('content')
<div class="page-header">
    <h1 class="page-title">
        <i class="fas fa-file-alt me-2"></i>Rapports
    </h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Tableau de bord</a></li>
            <li class="breadcrumb-item active">Rapports</li>
        </ol>
    </nav>
</div>

<div class="mb-4">
    <h4 class="mb-1">Centre de Rapports</h4>
    <p class="text-muted mb-0">Accédez à tous les rapports et analyses de votre système de gestion</p>
</div>
<div class="row g-4">
    <!-- Rapports Principaux -->
    <div class="col-lg-4 col-md-6">
        <div class="card border-0 shadow-sm h-100 hover-card">
            <div class="card-body text-center p-4">
                <div class="mb-3">
                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <i class="fas fa-chart-bar text-primary fa-lg"></i>
                    </div>
                </div>
                <h5 class="card-title mb-2">Résumé du Stock</h5>
                <p class="card-text text-muted mb-3">Vue d'ensemble complète du stock actuel et des statistiques</p>
                <a href="{{ route('reports.stock-summary') }}" class="btn btn-primary">
                    <i class="fas fa-eye me-2"></i>Voir le rapport
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <div class="card border-0 shadow-sm h-100 hover-card">
            <div class="card-body text-center p-4">
                <div class="mb-3">
                    <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <i class="fas fa-exchange-alt text-success fa-lg"></i>
                    </div>
                </div>
                <h5 class="card-title mb-2">Mouvements de Stock</h5>
                <p class="card-text text-muted mb-3">Historique détaillé des entrées et sorties de stock</p>
                <a href="{{ route('reports.movement-report') }}" class="btn btn-success">
                    <i class="fas fa-eye me-2"></i>Voir le rapport
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-4 col-md-6">
        <div class="card border-0 shadow-sm h-100 hover-card">
            <div class="card-body text-center p-4">
                <div class="mb-3">
                    <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <i class="fas fa-car text-info fa-lg"></i>
                    </div>
                </div>
                <h5 class="card-title mb-2">Rapport Véhicules</h5>
                <p class="card-text text-muted mb-3">Analyse du stock par véhicule et équipement</p>
                <a href="{{ route('reports.vehicle-report') }}" class="btn btn-info">
                    <i class="fas fa-eye me-2"></i>Voir le rapport
                </a>
            </div>
        </div>
    </div>

    <!-- Outils d'Export -->
    <div class="col-lg-6 col-md-6">
        <div class="card border-0 shadow-sm h-100 hover-card">
            <div class="card-body text-center p-4">
                <div class="mb-3">
                    <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <i class="fas fa-download text-warning fa-lg"></i>
                    </div>
                </div>
                <h5 class="card-title mb-2">Export CSV</h5>
                <p class="card-text text-muted mb-3">Exporter toutes les données en format CSV pour analyse externe</p>
                <a href="{{ route('reports.export-stock') }}" class="btn btn-warning">
                    <i class="fas fa-download me-2"></i>Télécharger
                </a>
            </div>
        </div>
    </div>

    <div class="col-lg-6 col-md-6">
        <div class="card border-0 shadow-sm h-100 hover-card">
            <div class="card-body text-center p-4">
                <div class="mb-3">
                    <div class="bg-secondary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                        <i class="fas fa-tachometer-alt text-secondary fa-lg"></i>
                    </div>
                </div>
                <h5 class="card-title mb-2">Tableau de Bord</h5>
                <p class="card-text text-muted mb-3">Statistiques globales et indicateurs de performance</p>
                <a href="{{ route('reports.dashboard') }}" class="btn btn-secondary">
                    <i class="fas fa-chart-line me-2"></i>Voir le tableau
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.hover-card {
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}

.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}
</style>
@endsection 