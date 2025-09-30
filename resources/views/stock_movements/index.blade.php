@extends('layouts.app')

@section('title', 'Mouvements de Stock - Gestion du Stock')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-exchange-alt me-2"></i>Historique des Mouvements de Stock
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <input type="text" class="form-control" placeholder="Rechercher..." id="searchInput" value="{{ $search ?? '' }}">
        </div>
        <div class="btn-group">
            <button type="button" class="btn btn-outline-primary" onclick="exportData()">
                <i class="fas fa-download me-1"></i>Exporter
            </button>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Véhicule</th>
                        <th>Casier</th>
                        <th>Utilisateur</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($movements as $movement)
                        <tr>
                            <td>{{ $movement->movement_date ? $movement->movement_date->format('d/m/Y H:i') : 'N/A' }}</td>
                            <td>
                                @if($movement->type === 'entree')
                                    <span class="badge bg-success">
                                        <i class="fas fa-arrow-down me-1"></i>Entrée
                                    </span>
                                @else
                                    <span class="badge bg-warning">
                                        <i class="fas fa-arrow-up me-1"></i>Sortie
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if($movement->vehicle)
                                    <strong>{{ $movement->vehicle->chassis_number }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $movement->vehicle->full_vehicle_name }}</small>
                                @else
                                    <span class="text-muted">N/A</span>
                                @endif
                            </td>
                            <td>
                                @if($movement->locker)
                                    <span class="badge bg-info">{{ $movement->locker->number }}</span>
                                @else
                                    <span class="text-muted">Hors casier</span>
                                @endif
                            </td>
                            <td>{{ $movement->user ? $movement->user->name : 'N/A' }}</td>
                            <td>
                                @if($movement->status === 'termine')
                                    <span class="badge bg-success">Terminé</span>
                                @elseif($movement->status === 'en_cours')
                                    <span class="badge bg-warning">En cours</span>
                                @else
                                    <span class="badge bg-secondary">En attente</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm btn-outline-info" onclick="viewDetails({{ $movement->id }})">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    @if($movement->qr_code)
                                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="showQR('{{ $movement->qr_code }}')">
                                            <i class="fas fa-qrcode"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Aucun mouvement trouvé.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function exportData() {
        // Logique d'export
        alert('Fonctionnalité d\'export en cours de développement');
    }
    
    function viewDetails(id) {
        // Logique de visualisation des détails
        alert('Détails du mouvement #' + id);
    }
    
    function showQR(qrCode) {
        // Logique d'affichage du QR code
        alert('QR Code: ' + qrCode);
    }
    
    // Recherche en temps réel
    document.getElementById('searchInput').addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase();
        const rows = document.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(searchTerm) ? '' : 'none';
        });
    });
</script>
@endsection