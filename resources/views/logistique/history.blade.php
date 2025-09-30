@extends('layouts.app')

@section('title', 'Historique Logistique - Gestion du Stock')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-history me-2"></i>Historique des Mouvements
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <select class="form-select" id="filterPeriod">
                <option value="today">Aujourd'hui</option>
                <option value="week" selected>Cette semaine</option>
                <option value="month">Ce mois</option>
                <option value="quarter">Ce trimestre</option>
                <option value="year">Cette année</option>
                <option value="all">Tout afficher</option>
            </select>
        </div>
        <div class="btn-group">
            <button type="button" class="btn btn-outline-primary" onclick="exportHistory()">
                <i class="fas fa-download me-1"></i>Exporter
            </button>
        </div>
    </div>
</div>

<!-- Filtres avancés -->
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-filter me-2"></i>Filtres
        </h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3">
                <label for="filterType" class="form-label">Type de mouvement</label>
                <select class="form-select" id="filterType">
                    <option value="">Tous les types</option>
                    <option value="entree">Entrée</option>
                    <option value="sortie">Sortie</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="filterStatus" class="form-label">Statut</label>
                <select class="form-select" id="filterStatus">
                    <option value="">Tous les statuts</option>
                    <option value="en_attente">En attente</option>
                    <option value="en_cours">En cours</option>
                    <option value="termine">Terminé</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="filterUser" class="form-label">Utilisateur</label>
                <select class="form-select" id="filterUser">
                    <option value="">Tous les utilisateurs</option>
                    @if(isset($users))
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    @endif
                </select>
            </div>
            <div class="col-md-3">
                <label for="searchHistory" class="form-label">Recherche</label>
                <input type="text" class="form-control" id="searchHistory" placeholder="Châssis, marque...">
            </div>
        </div>
        <div class="row mt-3">
            <div class="col-md-6">
                <label for="dateStart" class="form-label">Date de début</label>
                <input type="date" class="form-control" id="dateStart">
            </div>
            <div class="col-md-6">
                <label for="dateEnd" class="form-label">Date de fin</label>
                <input type="date" class="form-control" id="dateEnd">
            </div>
        </div>
        <div class="mt-3">
            <button type="button" class="btn btn-primary" onclick="applyFilters()">
                <i class="fas fa-search me-1"></i>Appliquer les filtres
            </button>
            <button type="button" class="btn btn-outline-secondary" onclick="resetFilters()">
                <i class="fas fa-undo me-1"></i>Réinitialiser
            </button>
        </div>
    </div>
</div>

<!-- Statistiques rapides -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between">
                <div>
                    <h3 id="totalMovements">0</h3>
                    <p>Mouvements totaux</p>
                </div>
                <div class="align-self-center">
                    <i class="fas fa-exchange-alt fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between">
                <div>
                    <h3 id="totalEntries">0</h3>
                    <p>Entrées</p>
                </div>
                <div class="align-self-center">
                    <i class="fas fa-arrow-down fa-2x text-success"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between">
                <div>
                    <h3 id="totalExits">0</h3>
                    <p>Sorties</p>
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
                    <h3 id="activeUsers">0</h3>
                    <p>Utilisateurs actifs</p>
                </div>
                <div class="align-self-center">
                    <i class="fas fa-users fa-2x text-info"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tableau des mouvements -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-list me-2"></i>Liste des Mouvements
        </h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="historyTable">
                <thead>
                    <tr>
                        <th>Date/Heure</th>
                        <th>Type</th>
                        <th>Véhicule</th>
                        <th>Casier</th>
                        <th>Utilisateur</th>
                        <th>Statut</th>
                        <th>QR Code</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="historyBody">
                    <!-- Les données seront chargées via AJAX -->
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Chargement...</span>
                            </div>
                            <p class="mt-2 text-muted">Chargement des données...</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let currentFilters = {};
    
    document.addEventListener('DOMContentLoaded', function() {
        loadHistoryData();
        
        // Auto-refresh toutes les 30 secondes
        setInterval(loadHistoryData, 30000);
    });
    
    function loadHistoryData() {
        fetch('{{ route("logistique.history") }}?ajax=1', {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json',
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateStatistics(data.stats);
                updateHistoryTable(data.movements);
            }
        })
        .catch(error => {
            console.error('Erreur lors du chargement des données:', error);
            document.getElementById('historyBody').innerHTML = `
                <tr>
                    <td colspan="8" class="text-center py-4">
                        <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                        <p class="text-muted">Erreur lors du chargement des données</p>
                    </td>
                </tr>
            `;
        });
    }
    
    function updateStatistics(stats) {
        document.getElementById('totalMovements').textContent = stats.total || 0;
        document.getElementById('totalEntries').textContent = stats.entries || 0;
        document.getElementById('totalExits').textContent = stats.exits || 0;
        document.getElementById('activeUsers').textContent = stats.users || 0;
    }
    
    function updateHistoryTable(movements) {
        const tbody = document.getElementById('historyBody');
        
        if (movements.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="8" class="text-center py-4">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Aucun mouvement trouvé</p>
                    </td>
                </tr>
            `;
            return;
        }
        
        tbody.innerHTML = movements.map(movement => `
            <tr>
                <td>${formatDate(movement.movement_date)}</td>
                <td>
                    <span class="badge bg-${movement.type === 'entree' ? 'success' : 'warning'}">
                        <i class="fas fa-arrow-${movement.type === 'entree' ? 'down' : 'up'} me-1"></i>
                        ${movement.type === 'entree' ? 'Entrée' : 'Sortie'}
                    </span>
                </td>
                <td>
                    ${movement.vehicle ? `
                        <strong>${movement.vehicle.chassis_number}</strong>
                        <br><small class="text-muted">${movement.vehicle.full_vehicle_name || ''}</small>
                    ` : '<span class="text-muted">N/A</span>'}
                </td>
                <td>
                    ${movement.locker ? `<span class="badge bg-info">${movement.locker.number}</span>` : '<span class="text-muted">Hors casier</span>'}
                </td>
                <td>${movement.user ? movement.user.name : 'N/A'}</td>
                <td>
                    <span class="badge bg-${getStatusColor(movement.status)}">
                        ${getStatusLabel(movement.status)}
                    </span>
                </td>
                <td>
                    ${movement.qr_code ? `
                        <button class="btn btn-sm btn-outline-secondary" onclick="showQRCode('${movement.qr_code}')">
                            <i class="fas fa-qrcode"></i>
                        </button>
                    ` : '<span class="text-muted">-</span>'}
                </td>
                <td>
                    <div class="btn-group" role="group">
                        <button class="btn btn-sm btn-outline-info" onclick="viewMovementDetails(${movement.id})">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-primary" onclick="printMovement(${movement.id})">
                            <i class="fas fa-print"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('');
    }
    
    function formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('fr-FR', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    }
    
    function getStatusColor(status) {
        switch(status) {
            case 'termine': return 'success';
            case 'en_cours': return 'warning';
            case 'en_attente': return 'secondary';
            default: return 'secondary';
        }
    }
    
    function getStatusLabel(status) {
        switch(status) {
            case 'termine': return 'Terminé';
            case 'en_cours': return 'En cours';
            case 'en_attente': return 'En attente';
            default: return 'Inconnu';
        }
    }
    
    function applyFilters() {
        currentFilters = {
            period: document.getElementById('filterPeriod').value,
            type: document.getElementById('filterType').value,
            status: document.getElementById('filterStatus').value,
            user: document.getElementById('filterUser').value,
            search: document.getElementById('searchHistory').value,
            dateStart: document.getElementById('dateStart').value,
            dateEnd: document.getElementById('dateEnd').value
        };
        
        loadHistoryData();
    }
    
    function resetFilters() {
        document.getElementById('filterPeriod').value = 'week';
        document.getElementById('filterType').value = '';
        document.getElementById('filterStatus').value = '';
        document.getElementById('filterUser').value = '';
        document.getElementById('searchHistory').value = '';
        document.getElementById('dateStart').value = '';
        document.getElementById('dateEnd').value = '';
        
        currentFilters = {};
        loadHistoryData();
    }
    
    function exportHistory() {
        const params = new URLSearchParams(currentFilters);
        window.open(`{{ route('logistique.history') }}?export=1&${params.toString()}`, '_blank');
    }
    
    function showQRCode(qrCode) {
        alert('QR Code: ' + qrCode);
        // Ici vous pouvez implémenter une modal pour afficher le QR code
    }
    
    function viewMovementDetails(id) {
        alert('Détails du mouvement #' + id);
        // Ici vous pouvez implémenter une modal pour afficher les détails
    }
    
    function printMovement(id) {
        window.open(`{{ url('/') }}/movements/${id}/print`, '_blank');
    }
</script>
@endsection