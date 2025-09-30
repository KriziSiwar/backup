@extends('layouts.app')

@section('title', 'Gestion des Véhicules - Gestion du Stock')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-car me-2"></i>Gestion des Véhicules
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <input type="text" class="form-control" placeholder="Rechercher un véhicule..." id="searchInput">
        </div>
        <div class="btn-group">
            <a href="{{ route('vehicles.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Nouveau Véhicule
            </a>
        </div>
    </div>
</div>

<!-- Statistiques rapides -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between">
                <div>
                    <h3>{{ \App\Models\Vehicle::count() }}</h3>
                    <p>Total Véhicules</p>
                </div>
                <div class="align-self-center">
                    <i class="fas fa-car fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between">
                <div>
                    <h3>{{ \App\Models\Vehicle::where('status', 'en_stock')->count() }}</h3>
                    <p>En Stock</p>
                </div>
                <div class="align-self-center">
                    <i class="fas fa-check fa-2x text-success"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between">
                <div>
                    <h3>{{ \App\Models\Vehicle::where('status', 'destocke')->count() }}</h3>
                    <p>Destockés</p>
                </div>
                <div class="align-self-center">
                    <i class="fas fa-arrow-up fa-2x text-warning"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between">
                <div>
                    <h3>{{ \App\Models\Vehicle::where('status', 'archive')->count() }}</h3>
                    <p>Archivés</p>
                </div>
                <div class="align-self-center">
                    <i class="fas fa-archive fa-2x text-secondary"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filtres -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-filter me-2"></i>Filtres
        </h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3">
                <label for="filterStatus" class="form-label">Statut</label>
                <select class="form-select" id="filterStatus">
                    <option value="">Tous les statuts</option>
                    <option value="en_stock">En stock</option>
                    <option value="destocke">Destocké</option>
                    <option value="archive">Archivé</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="filterBrand" class="form-label">Marque</label>
                <select class="form-select" id="filterBrand">
                    <option value="">Toutes les marques</option>
                    @foreach(\App\Models\Vehicle::distinct('brand')->pluck('brand') as $brand)
                        <option value="{{ $brand }}">{{ $brand }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="filterClass" class="form-label">Classe</label>
                <select class="form-select" id="filterClass">
                    <option value="">Toutes les classes</option>
                    @foreach(\App\Models\Vehicle::distinct('class')->pluck('class') as $class)
                        <option value="{{ $class }}">{{ $class }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="filterOwner" class="form-label">Propriétaire</label>
                <input type="text" class="form-control" id="filterOwner" placeholder="Nom du propriétaire">
            </div>
        </div>
        <div class="mt-3">
            <button type="button" class="btn btn-primary" onclick="applyFilters()">
                <i class="fas fa-search me-1"></i>Appliquer
            </button>
            <button type="button" class="btn btn-outline-secondary" onclick="resetFilters()">
                <i class="fas fa-undo me-1"></i>Réinitialiser
            </button>
        </div>
    </div>
</div>

<!-- Liste des véhicules -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-list me-2"></i>Liste des Véhicules
        </h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="vehiclesTable">
                <thead>
                    <tr>
                        <th>Châssis</th>
                        <th>Véhicule</th>
                        <th>Immatriculation</th>
                        <th>Propriétaire</th>
                        <th>Classe</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vehicles ?? [] as $vehicle)
                        <tr>
                            <td>
                                <strong>{{ $vehicle->chassis_number }}</strong>
                            </td>
                            <td>
                                <div>
                                    <strong>{{ $vehicle->brand }} {{ $vehicle->model }}</strong>
                                    @if($vehicle->full_vehicle_name)
                                        <br><small class="text-muted">{{ $vehicle->full_vehicle_name }}</small>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if($vehicle->registration_number)
                                    <span class="badge bg-info">{{ $vehicle->registration_number }}</span>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>
                                @if($vehicle->full_owner_name)
                                    {{ $vehicle->full_owner_name }}
                                    @if($vehicle->owner_email)
                                        <br><small class="text-muted">{{ $vehicle->owner_email }}</small>
                                    @endif
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>
                                @if($vehicle->class)
                                    <span class="badge bg-secondary">{{ $vehicle->class }}</span>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>
                                @switch($vehicle->status)
                                    @case('en_stock')
                                        <span class="badge bg-success">En stock</span>
                                        @break
                                    @case('destocke')
                                        <span class="badge bg-warning">Destocké</span>
                                        @break
                                    @case('archive')
                                        <span class="badge bg-secondary">Archivé</span>
                                        @break
                                    @default
                                        <span class="badge bg-light text-dark">{{ $vehicle->status ?? 'N/A' }}</span>
                                @endswitch
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm btn-outline-info" onclick="viewVehicle({{ $vehicle->id }})" title="Voir détails">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="viewHistory({{ $vehicle->id }})" title="Historique">
                                        <i class="fas fa-history"></i>
                                    </button>
                                    
                                    @if(Auth::user()->hasAnyRole(['direction', 'admin', 'logistique']))
                                        <a href="{{ route('vehicles.edit', $vehicle->id) }}" class="btn btn-sm btn-outline-warning" title="Modifier">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    @endif
                                    
                                    @if(Auth::user()->hasAnyRole(['direction', 'admin']))
                                        <form action="{{ route('vehicles.destroy', $vehicle->id) }}" 
                                              method="POST" 
                                              style="display: inline;"
                                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce véhicule ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-car fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Aucun véhicule trouvé</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal pour les détails du véhicule -->
<div class="modal fade" id="vehicleDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-car me-2"></i>Détails du Véhicule
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="vehicleDetailsContent">
                <!-- Contenu chargé via AJAX -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function applyFilters() {
        const status = document.getElementById('filterStatus').value;
        const brand = document.getElementById('filterBrand').value;
        const vehicleClass = document.getElementById('filterClass').value;
        const owner = document.getElementById('filterOwner').value.toLowerCase();
        const search = document.getElementById('searchInput').value.toLowerCase();
        
        const rows = document.querySelectorAll('#vehiclesTable tbody tr');
        
        rows.forEach(row => {
            if (row.cells.length === 1) return; // Skip empty row
            
            const rowStatus = row.cells[5].textContent.trim().toLowerCase();
            const rowBrand = row.cells[1].textContent.trim().toLowerCase();
            const rowClass = row.cells[4].textContent.trim().toLowerCase();
            const rowOwner = row.cells[3].textContent.trim().toLowerCase();
            const rowText = row.textContent.toLowerCase();
            
            const statusMatch = !status || rowStatus.includes(status.toLowerCase());
            const brandMatch = !brand || rowBrand.includes(brand.toLowerCase());
            const classMatch = !vehicleClass || rowClass.includes(vehicleClass.toLowerCase());
            const ownerMatch = !owner || rowOwner.includes(owner);
            const searchMatch = !search || rowText.includes(search);
            
            row.style.display = (statusMatch && brandMatch && classMatch && ownerMatch && searchMatch) ? '' : 'none';
        });
    }
    
    function resetFilters() {
        document.getElementById('filterStatus').value = '';
        document.getElementById('filterBrand').value = '';
        document.getElementById('filterClass').value = '';
        document.getElementById('filterOwner').value = '';
        document.getElementById('searchInput').value = '';
        
        const rows = document.querySelectorAll('#vehiclesTable tbody tr');
        rows.forEach(row => {
            row.style.display = '';
        });
    }
    
    function viewVehicle(vehicleId) {
        fetch(`/vehicles/${vehicleId}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('vehicleDetailsContent').innerHTML = data.html;
                new bootstrap.Modal(document.getElementById('vehicleDetailsModal')).show();
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors du chargement des détails du véhicule');
        });
    }
    
    function viewHistory(vehicleId) {
        window.open(`{{ url('/') }}/bureau/vehicle/${vehicleId}/history`, '_blank');
    }
    
    // Recherche en temps réel
    document.getElementById('searchInput').addEventListener('input', function() {
        applyFilters();
    });
    
    // Event listeners pour les filtres
    document.getElementById('filterStatus').addEventListener('change', applyFilters);
    document.getElementById('filterBrand').addEventListener('change', applyFilters);
    document.getElementById('filterClass').addEventListener('change', applyFilters);
    document.getElementById('filterOwner').addEventListener('input', applyFilters);
</script>
@endsection