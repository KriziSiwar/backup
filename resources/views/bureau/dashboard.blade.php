@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">
                <i class="fas fa-desktop me-2"></i>Dashboard Bureau
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('bureau.dashboard') }}">Bureau</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('bureau.consultation') }}" class="btn btn-primary">
                <i class="fas fa-search me-2"></i>Consultation Véhicules
            </a>
            <a href="{{ route('bureau.statistics') }}" class="btn btn-outline-secondary">
                <i class="fas fa-chart-bar me-2"></i>Statistiques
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
                            Total Véhicules
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalVehicles ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-truck fa-2x text-gray-300"></i>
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
                        <i class="fas fa-check-circle fa-2x text-gray-300"></i>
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
                            Consultations Aujourd'hui
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $todayConsultations ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-search fa-2x text-gray-300"></i>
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
                            Rapports Générés
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $reportsGenerated ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-file-alt fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Consultation rapide -->
    <div class="col-lg-8 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-search me-2"></i>Consultation Rapide
                </h6>
            </div>
            <div class="card-body">
                <form action="{{ route('bureau.search.vehicle') }}" method="POST" class="mb-4">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="search_type" class="form-label">Type de recherche</label>
                            <select class="form-select" id="search_type" name="search_type" required>
                                <option value="">Choisir...</option>
                                <option value="chassis">Numéro de châssis</option>
                                <option value="registration">Plaque d'immatriculation</option>
                                <option value="owner">Nom du propriétaire</option>
                                <option value="brand">Marque du véhicule</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="search_query" class="form-label">Terme de recherche</label>
                            <input type="text" class="form-control" id="search_query" name="search_query" 
                                   placeholder="Saisir le terme..." required>
                        </div>
                    </div>
                    <div class="text-center">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-2"></i>Rechercher
                        </button>
                        <button type="button" class="btn btn-outline-secondary ms-2" data-bs-toggle="modal" data-bs-target="#qrModal">
                            <i class="fas fa-qrcode me-2"></i>Scanner QR
                        </button>
                    </div>
                </form>

                <!-- Résultats de recherche -->
                <div id="searchResults" class="mt-4"></div>
            </div>
        </div>
    </div>

    <!-- Actions rapides -->
    <div class="col-lg-4 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-bolt me-2"></i>Actions Rapides
                </h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-3">
                    <a href="{{ route('bureau.consultation') }}" class="btn btn-primary">
                        <i class="fas fa-search me-2"></i>Consultation Complète
                    </a>
                    <a href="{{ route('bureau.statistics') }}" class="btn btn-success">
                        <i class="fas fa-chart-bar me-2"></i>Statistiques
                    </a>
                    <a href="{{ route('bureau.export') }}" class="btn btn-info">
                        <i class="fas fa-download me-2"></i>Export Données
                    </a>
                    <a href="{{ route('consultation-rapide') }}" class="btn btn-warning">
                        <i class="fas fa-external-link-alt me-2"></i>Consultation Rapide
                    </a>
                </div>
            </div>
        </div>

        <!-- Dernières consultations -->
        <div class="card shadow mt-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-history me-2"></i>Dernières Consultations
                </h6>
            </div>
            <div class="card-body">
                @if(isset($recentConsultations) && $recentConsultations->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentConsultations->take(5) as $consultation)
                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <small class="text-muted">{{ $consultation->created_at->format('d/m/Y H:i') }}</small>
                                    <div class="fw-bold">{{ $consultation->vehicle->chassis_number ?? 'N/A' }}</div>
                                </div>
                                <span class="badge bg-primary rounded-pill">{{ $consultation->user->name ?? 'N/A' }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center text-muted py-3">
                        <i class="fas fa-inbox fa-2x mb-2"></i>
                        <p>Aucune consultation récente</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal Scanner QR -->
<div class="modal fade" id="qrModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-qrcode me-2"></i>Scanner QR Code
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="qrData" class="form-label">Données QR Code</label>
                    <textarea class="form-control" id="qrData" rows="3" 
                              placeholder="Collez ici les données du QR code scanné..."></textarea>
                </div>
                <div id="qrResult" class="mt-3"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <button type="button" class="btn btn-primary" onclick="scanQR()">
                    <i class="fas fa-search me-1"></i>Scanner
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function scanQR() {
    const qrData = document.getElementById('qrData').value;
    const resultDiv = document.getElementById('qrResult');
    
    if (!qrData) {
        resultDiv.innerHTML = '<div class="alert alert-warning">Veuillez saisir les données du QR code.</div>';
        return;
    }
    
    fetch('{{ route("bureau.search.qr") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        },
        body: JSON.stringify({ qr_data: qrData })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            resultDiv.innerHTML = `
                <div class="alert alert-success">
                    <h6>Véhicule trouvé !</h6>
                    <p><strong>Châssis:</strong> ${data.vehicle.chassis_number}</p>
                    <p><strong>Marque:</strong> ${data.vehicle.brand}</p>
                    <p><strong>Modèle:</strong> ${data.vehicle.model}</p>
                    <p><strong>Propriétaire:</strong> ${data.vehicle.owner_first_name} ${data.vehicle.owner_last_name}</p>
                </div>
            `;
        } else {
            resultDiv.innerHTML = `<div class="alert alert-danger">${data.error}</div>`;
        }
    })
    .catch(error => {
        resultDiv.innerHTML = '<div class="alert alert-danger">Erreur lors du scan.</div>';
    });
}

// Gestion de la recherche
document.querySelector('form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const searchResults = document.getElementById('searchResults');
    
    searchResults.innerHTML = '<div class="text-center"><i class="fas fa-spinner fa-spin fa-2x"></i><p>Recherche en cours...</p></div>';
    
    fetch(this.action, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success && data.vehicles.length > 0) {
            let html = '<div class="alert alert-success mb-3"><i class="fas fa-check-circle me-2"></i>' + data.vehicles.length + ' véhicule(s) trouvé(s)</div>';
            html += '<div class="table-responsive"><table class="table table-hover">';
            html += '<thead><tr><th>Châssis</th><th>Marque/Modèle</th><th>Propriétaire</th><th>Actions</th></tr></thead><tbody>';
            
            data.vehicles.forEach(vehicle => {
                html += `<tr>
                    <td>${vehicle.chassis_number}</td>
                    <td>${vehicle.brand} ${vehicle.model}</td>
                    <td>${vehicle.owner_first_name} ${vehicle.owner_last_name}</td>
                    <td>
                        <a href="{{ route('bureau.vehicle.details', '') }}/${vehicle.id}" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>`;
            });
            
            html += '</tbody></table></div>';
            searchResults.innerHTML = html;
        } else {
            searchResults.innerHTML = '<div class="alert alert-warning"><i class="fas fa-exclamation-triangle me-2"></i>Aucun véhicule trouvé</div>';
        }
    })
    .catch(error => {
        searchResults.innerHTML = '<div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i>Erreur lors de la recherche</div>';
    });
});
</script>
@endpush 