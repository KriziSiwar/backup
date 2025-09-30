@extends('layouts.app')

@section('title', 'Consultation rapide - Bureau')

@section('content_header', 'Consultation rapide')

@section('content')
<div class="row">
    <!-- Statistiques de consultation -->
    <div class="col-md-3 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stats-number">{{ $todayConsultations ?? 0 }}</div>
                    <div class="stats-label">Consultations aujourd'hui</div>
                </div>
                <div class="stats-icon">
                    <i class="fas fa-search"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stats-number">{{ $totalVehicles ?? 0 }}</div>
                    <div class="stats-label">Véhicules en stock</div>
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
                    <div class="stats-number">{{ $recentSearches ?? 0 }}</div>
                    <div class="stats-label">Recherches récentes</div>
                </div>
                <div class="stats-icon">
                    <i class="fas fa-history"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stats-number">{{ $qrScans ?? 0 }}</div>
                    <div class="stats-label">Scans QR aujourd'hui</div>
                </div>
                <div class="stats-icon">
                    <i class="fas fa-qrcode"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recherche rapide -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-search me-2"></i>Recherche rapide</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <form id="searchForm" method="GET">
                            <div class="input-group">
                                <input type="text" class="form-control" id="searchInput" name="search" 
                                       placeholder="Numéro de châssis, véhicule..." 
                                       value="{{ request('search') }}">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-search me-2"></i>Rechercher
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-6">
                        <button class="btn btn-success w-100" id="scanQRBtn">
                            <i class="fas fa-qrcode me-2"></i>Scanner QR Code
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Résultats de recherche -->
@if(isset($searchResults) && count($searchResults) > 0)
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-list me-2"></i>Résultats de recherche</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Véhicule</th>
                                <th>Propriétaire</th>
                                <th>Pneus</th>
                                <th>Casier</th>
                                <th>Date stockage</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($searchResults as $result)
                            <tr>
                                <td>
                                    <strong>{{ $result->vehicle->chassis_number ?? 'N/A' }}</strong><br>
                                    <small class="text-muted">{{ $result->vehicle->marque ?? '' }} {{ $result->vehicle->modele ?? '' }}</small>
                                </td>
                                <td>{{ $result->vehicle->owner_name ?? 'N/A' }}</td>
                                <td>{{ $result->dimension }}</td>
                                <td>{{ $result->locker->code ?? 'Hors casier' }}</td>
                                <td>{{ $result->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" onclick="showDetails({{ $result->id }})">
                                        <i class="fas fa-eye"></i> Détails
                                    </button>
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

<!-- Historique des consultations -->
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-history me-2"></i>Historique des consultations</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Recherche</th>
                                <th>Résultats</th>
                                <th>Type</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentConsultations ?? [] as $consultation)
                            <tr>
                                <td>{{ $consultation->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $consultation->search_term }}</td>
                                <td>{{ $consultation->results_count }}</td>
                                <td>
                                    <span class="badge bg-{{ $consultation->type === 'qr' ? 'success' : 'info' }}">
                                        {{ $consultation->type === 'qr' ? 'QR Scan' : 'Recherche' }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">Aucune consultation récente</td>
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
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Aide</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <h6><i class="fas fa-lightbulb me-2"></i>Comment utiliser :</h6>
                    <ul class="mb-0">
                        <li>Saisissez le numéro de châssis</li>
                        <li>Ou scannez le QR code sur le casier</li>
                        <li>Consultez les détails du véhicule</li>
                        <li>Vérifiez l'historique des mouvements</li>
                    </ul>
                </div>
                
                <div class="alert alert-warning">
                    <h6><i class="fas fa-phone me-2"></i>Contact client :</h6>
                    <p class="mb-0">Utilisez cette fonction pour vérifier rapidement les informations lors d'un appel client.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal pour les détails -->
<div class="modal fade" id="detailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Détails du stockage</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detailsContent">
                <!-- Contenu dynamique -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <button type="button" class="btn btn-primary" onclick="printDetails()">
                    <i class="fas fa-print me-2"></i>Imprimer
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
$(document).ready(function() {
    // Recherche en temps réel
    $('#searchInput').on('keyup', function() {
        let query = $(this).val();
        if (query.length >= 3) {
            // Ici on pourrait ajouter une recherche AJAX en temps réel
        }
    });
    
    // Scanner QR
    $('#scanQRBtn').click(function() {
        // Ici on pourrait intégrer un scanner QR
        alert('Scanner QR - Fonctionnalité à implémenter');
    });
});

function showDetails(tyreId) {
    // Charger les détails via AJAX
    $.get(`/consultation/details/${tyreId}`, function(data) {
        $('#detailsContent').html(data);
        $('#detailsModal').modal('show');
    });
}

function printDetails() {
    // Imprimer les détails
    window.print();
}
</script>
@endsection 