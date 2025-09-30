@extends('layouts.app')

@section('title', 'Gestion des Casiers - Gestion du Stock')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-box me-2"></i>Gestion des Casiers
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <input type="text" class="form-control" placeholder="Rechercher un casier..." id="searchInput">
        </div>
        <div class="btn-group">
            <a href="{{ route('lockers.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Nouveau Casier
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
                    <h3>{{ \App\Models\Locker::count() }}</h3>
                    <p>Total Casiers</p>
                </div>
                <div class="align-self-center">
                    <i class="fas fa-box fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between">
                <div>
                    <h3>{{ \App\Models\Locker::where('status', 'disponible')->count() }}</h3>
                    <p>Disponibles</p>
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
                    <h3>{{ \App\Models\Locker::where('status', 'occupe')->count() }}</h3>
                    <p>Occupés</p>
                </div>
                <div class="align-self-center">
                    <i class="fas fa-lock fa-2x text-warning"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between">
                <div>
                    <h3>{{ \App\Models\Locker::where('status', 'maintenance')->count() }}</h3>
                    <p>Maintenance</p>
                </div>
                <div class="align-self-center">
                    <i class="fas fa-tools fa-2x text-danger"></i>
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
                    <option value="disponible">Disponible</option>
                    <option value="occupe">Occupé</option>
                    <option value="maintenance">Maintenance</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="filterType" class="form-label">Type</label>
                <select class="form-select" id="filterType">
                    <option value="">Tous les types</option>
                    <option value="standard">Standard</option>
                    <option value="premium">Premium</option>
                    <option value="climatise">Climatisé</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="filterNumber" class="form-label">Numéro</label>
                <input type="text" class="form-control" id="filterNumber" placeholder="Numéro de casier">
            </div>
            <div class="col-md-3">
                <label for="searchLockers" class="form-label">Recherche</label>
                <input type="text" class="form-control" id="searchLockers" placeholder="Recherche générale">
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

<!-- Liste des casiers -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-list me-2"></i>Liste des Casiers
        </h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="lockersTable">
                <thead>
                    <tr>
                        <th>Numéro</th>
                        <th>Type</th>
                        <th>Statut</th>
                        <th>Occupation</th>
                        <th>Dernière MAJ</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lockers as $locker)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="locker-icon me-3">
                                        <i class="fas fa-{{ $locker->type === 'hors_casier' ? 'warehouse' : 'box' }} fa-2x text-primary"></i>
                                    </div>
                                    <div>
                                        <strong class="text-primary">{{ $locker->number }}</strong>
                                        @if($locker->type === 'hors_casier')
                                            <span class="badge bg-info ms-2">Hors Casier</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ ucfirst($locker->type) }}</span>
                            </td>
                            <td>
                                @switch($locker->status)
                                    @case('disponible')
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle me-1"></i>Disponible
                                        </span>
                                        @break
                                    @case('occupe')
                                        <span class="badge bg-danger">
                                            <i class="fas fa-lock me-1"></i>Occupé
                                        </span>
                                        @break
                                    @case('maintenance')
                                        <span class="badge bg-warning">
                                            <i class="fas fa-tools me-1"></i>Maintenance
                                        </span>
                                        @break
                                    @default
                                        <span class="badge bg-secondary">{{ $locker->status }}</span>
                                @endswitch
                            </td>
                            <td>
                                @if($locker->tyres->count() > 0)
                                    <span class="badge bg-info">{{ $locker->tyres->count() }} pneu(s)</span>
                                @else
                                    <span class="text-muted">Aucun pneu</span>
                                @endif
                            </td>
                            <td>
                                <small class="text-muted">
                                    {{ $locker->updated_at->format('d/m/Y H:i') }}
                                </small>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button type="button" 
                                            class="btn btn-sm btn-outline-info" 
                                            onclick="showLockerDetails({{ $locker->id }})"
                                            title="Voir les détails">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    
                                    <a href="{{ route('lockers.edit', $locker->id) }}" 
                                       class="btn btn-sm btn-outline-primary"
                                       title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    
                                    <a href="{{ route('lockers.qr', $locker->id) }}" 
                                       class="btn btn-sm btn-outline-secondary"
                                       title="Voir QR Code">
                                        <i class="fas fa-qrcode"></i>
                                    </a>
                                    
                                    @if(Auth::user()->hasAnyRole(['direction', 'admin']))
                                        <form action="{{ route('lockers.destroy', $locker->id) }}" 
                                              method="POST" 
                                              style="display: inline;"
                                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce casier ?')">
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
                            <td colspan="6" class="text-center py-4">
                                <i class="fas fa-box fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Aucun casier trouvé</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal pour les détails du casier -->
<div class="modal fade" id="lockerDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-box me-2"></i>Détails du Casier
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="lockerDetailsContent">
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
        const type = document.getElementById('filterType').value;
        const number = document.getElementById('filterNumber').value.toLowerCase();
        const search = document.getElementById('searchLockers').value.toLowerCase();
        
        const rows = document.querySelectorAll('#lockersTable tbody tr');
        
        rows.forEach(row => {
            if (row.cells.length === 1) return; // Skip empty row
            
            const rowStatus = row.cells[2].textContent.trim().toLowerCase();
            const rowType = row.cells[1].textContent.trim().toLowerCase();
            const rowNumber = row.cells[0].textContent.trim().toLowerCase();
            const rowText = row.textContent.toLowerCase();
            
            const statusMatch = !status || rowStatus.includes(status.toLowerCase());
            const typeMatch = !type || rowType.includes(type.toLowerCase());
            const numberMatch = !number || rowNumber.includes(number);
            const searchMatch = !search || rowText.includes(search);
            
            row.style.display = (statusMatch && typeMatch && numberMatch && searchMatch) ? '' : 'none';
        });
    }
    
    function resetFilters() {
        document.getElementById('filterStatus').value = '';
        document.getElementById('filterType').value = '';
        document.getElementById('filterNumber').value = '';
        document.getElementById('searchLockers').value = '';
        document.getElementById('searchInput').value = '';
        
        const rows = document.querySelectorAll('#lockersTable tbody tr');
        rows.forEach(row => {
            row.style.display = '';
        });
    }
    
    function showLockerDetails(lockerId) {
        fetch(`/lockers/${lockerId}`, {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                document.getElementById('lockerDetailsContent').innerHTML = data.html;
                new bootstrap.Modal(document.getElementById('lockerDetailsModal')).show();
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Erreur lors du chargement des détails du casier');
        });
    }
    
    // Recherche en temps réel
    document.getElementById('searchInput').addEventListener('input', function() {
        document.getElementById('searchLockers').value = this.value;
        applyFilters();
    });
    
    document.getElementById('searchLockers').addEventListener('input', function() {
        document.getElementById('searchInput').value = this.value;
        applyFilters();
    });
    
    // Event listeners pour les filtres
    document.getElementById('filterStatus').addEventListener('change', applyFilters);
    document.getElementById('filterType').addEventListener('change', applyFilters);
    document.getElementById('filterNumber').addEventListener('input', applyFilters);
</script>
@endsection