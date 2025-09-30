@extends('layouts.app')

@section('title', 'Formulaire Entrée/Sortie - Logistique')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-plus-circle me-2"></i>Formulaire Entrées / Sorties
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="{{ route('logistique.dashboard') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Retour au Dashboard
            </a>
        </div>
    </div>
</div>

<!-- Onglets -->
<ul class="nav nav-tabs mb-4" id="stockTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="entry-tab" data-bs-toggle="tab" data-bs-target="#entry" type="button" role="tab">
            <i class="fas fa-arrow-down me-2"></i>Entrée de Stock
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="exit-tab" data-bs-toggle="tab" data-bs-target="#exit" type="button" role="tab">
            <i class="fas fa-arrow-up me-2"></i>Sortie de Stock
        </button>
    </li>
</ul>

<div class="tab-content" id="stockTabsContent">
    <!-- Onglet Entrée -->
    <div class="tab-pane fade show active" id="entry" role="tabpanel">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-arrow-down me-2"></i>Nouvelle Entrée de Stock
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('logistique.entry.store') }}" method="POST" id="entryForm">
                    @csrf
                    
                    <!-- Informations générales du véhicule et du client -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="border-bottom pb-2">
                                <i class="fas fa-car me-2"></i>Informations Générales du Véhicule et du Client
                            </h6>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="vehicle_search" class="form-label">
                                Rechercher Véhicule (6 derniers chiffres du châssis ou Immatriculation)
                            </label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="vehicle_search" 
                                       placeholder="Ex: 123456 ou VS123456">
                                <button class="btn btn-outline-primary" type="button" onclick="searchVehicle()">
                                    <i class="fas fa-search"></i> Rechercher
                                </button>
                            </div>
                            <small class="form-text text-muted">
                                Ou scannez un document (carte grise, Autoline, TEC) pour reconnaissance IA.
                            </small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="vehicle_id" class="form-label">Véhicule sélectionné</label>
                            <select class="form-select" id="vehicle_id" name="vehicle_id" required>
                                <option value="">Sélectionnez un véhicule...</option>
                            </select>
                        </div>
                    </div>

                    <!-- Informations de stockage -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="border-bottom pb-2">
                                <i class="fas fa-box me-2"></i>Informations de Stockage
                            </h6>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="locker_id" class="form-label">Numéro de Casier</label>
                            <select class="form-select" id="locker_id" name="locker_id">
                                <option value="">Sélectionnez un casier...</option>
                                @foreach($lockers as $locker)
                                    <option value="{{ $locker->id }}">{{ $locker->number }}</option>
                                @endforeach
                                <option value="3960">3960 - Hors casier</option>
                            </select>
                            <small class="form-text text-muted">
                                Saisir "3960" si les roues sont stockées hors casier.
                            </small>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="movement_date" class="form-label">Date d'Entrée</label>
                            <input type="date" class="form-control" id="movement_date" name="movement_date" 
                                   value="{{ date('Y-m-d') }}" required>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="collaborator" class="form-label">Collaborateur (Stockage)</label>
                            <input type="text" class="form-control" id="collaborator" name="collaborator" 
                                   value="{{ auth()->user()->name }}" readonly>
                        </div>
                    </div>

                    <!-- Informations des pneus -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="border-bottom pb-2">
                                <i class="fas fa-tire me-2"></i>Informations des Pneus
                            </h6>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="equipment_type" class="form-label">Type d'Équipement</label>
                            <select class="form-select" id="equipment_type" name="equipment_type" required>
                                <option value="">Sélectionnez...</option>
                                <option value="roues hiver">Roues Hiver</option>
                                <option value="roues été">Roues Été</option>
                                <option value="roues 4 saisons">Roues 4 Saisons</option>
                                <option value="roues sport">Roues Sport</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="wheels_type" class="form-label">Type de Jantes</label>
                            <select class="form-select" id="wheels_type" name="wheels_type">
                                <option value="">Sélectionnez...</option>
                                <option value="alu">Aluminium</option>
                                <option value="acier">Acier</option>
                                <option value="alliage">Alliage</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="front_tyres_dimension" class="form-label">Pneus Avant</label>
                            <input type="text" class="form-control" id="front_tyres_dimension" 
                                   name="front_tyres_dimension" placeholder="Ex: 215/65R17">
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="rear_tyres_dimension" class="form-label">Pneus Arrière</label>
                            <input type="text" class="form-control" id="rear_tyres_dimension" 
                                   name="rear_tyres_dimension" placeholder="Ex: 225/40R19">
                        </div>
                    </div>

                    <!-- Usure des pneus -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="border-bottom pb-2">
                                <i class="fas fa-tachometer-alt me-2"></i>Usure des Pneus (1-10)
                            </h6>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label for="front_dr_int" class="form-label">Avant Droit Intérieur</label>
                            <input type="number" class="form-control" id="front_dr_int" name="front_dr_int" 
                                   min="1" max="10" value="6" required>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label for="front_dr_ext" class="form-label">Avant Droit Extérieur</label>
                            <input type="number" class="form-control" id="front_dr_ext" name="front_dr_ext" 
                                   min="1" max="10" value="6" required>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label for="front_g_int" class="form-label">Avant Gauche Intérieur</label>
                            <input type="number" class="form-control" id="front_g_int" name="front_g_int" 
                                   min="1" max="10" value="6" required>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label for="front_g_ext" class="form-label">Avant Gauche Extérieur</label>
                            <input type="number" class="form-control" id="front_g_ext" name="front_g_ext" 
                                   min="1" max="10" value="6" required>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label for="rear_dr_int" class="form-label">Arrière Droit Intérieur</label>
                            <input type="number" class="form-control" id="rear_dr_int" name="rear_dr_int" 
                                   min="1" max="10" value="6" required>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label for="rear_dr_ext" class="form-label">Arrière Droit Extérieur</label>
                            <input type="number" class="form-control" id="rear_dr_ext" name="rear_dr_ext" 
                                   min="1" max="10" value="6" required>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label for="rear_g_int" class="form-label">Arrière Gauche Intérieur</label>
                            <input type="number" class="form-control" id="rear_g_int" name="rear_g_int" 
                                   min="1" max="10" value="6" required>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label for="rear_g_ext" class="form-label">Arrière Gauche Extérieur</label>
                            <input type="number" class="form-control" id="rear_g_ext" name="rear_g_ext" 
                                   min="1" max="10" value="6" required>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <label for="notes" class="form-label">Notes</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3" 
                                      placeholder="Informations supplémentaires..."></textarea>
                        </div>
                    </div>

                    <!-- Boutons d'action -->
                    <div class="row">
                        <div class="col-12">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-save me-2"></i>Enregistrer Nouveau Stockage
                            </button>
                            <a href="{{ route('logistique.dashboard') }}" class="btn btn-secondary btn-lg ms-2">
                                <i class="fas fa-times me-2"></i>Annuler
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Onglet Sortie -->
    <div class="tab-pane fade" id="exit" role="tabpanel">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-arrow-up me-2"></i>Nouvelle Sortie de Stock
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('logistique.exit.store') }}" method="POST" id="exitForm">
                    @csrf
                    
                    <!-- Recherche du pneu à sortir -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="border-bottom pb-2">
                                <i class="fas fa-search me-2"></i>Sélection du Pneu à Sortir
                            </h6>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="tyre_search" class="form-label">Rechercher par Châssis ou QR Code</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="tyre_search" 
                                       placeholder="Numéro de châssis ou scan QR...">
                                <button class="btn btn-outline-primary" type="button" onclick="searchTyre()">
                                    <i class="fas fa-search"></i> Rechercher
                                </button>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="tyre_id" class="form-label">Pneu sélectionné</label>
                            <select class="form-select" id="tyre_id" name="tyre_id" required>
                                <option value="">Sélectionnez un pneu...</option>
                            </select>
                        </div>
                    </div>

                    <!-- Informations de sortie -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="border-bottom pb-2">
                                <i class="fas fa-calendar me-2"></i>Informations de Sortie
                            </h6>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="exit_date" class="form-label">Date de Sortie</label>
                            <input type="date" class="form-control" id="exit_date" name="movement_date" 
                                   value="{{ date('Y-m-d') }}" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="exit_collaborator" class="form-label">Collaborateur</label>
                            <input type="text" class="form-control" id="exit_collaborator" 
                                   value="{{ auth()->user()->name }}" readonly>
                        </div>
                    </div>

                    <!-- Notes de sortie -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <label for="exit_notes" class="form-label">Notes de Sortie</label>
                            <textarea class="form-control" id="exit_notes" name="notes" rows="3" 
                                      placeholder="Raison de la sortie, destination..."></textarea>
                        </div>
                    </div>

                    <!-- Boutons d'action -->
                    <div class="row">
                        <div class="col-12">
                            <button type="submit" class="btn btn-warning btn-lg">
                                <i class="fas fa-minus-circle me-2"></i>Déstocker
                            </button>
                            <a href="{{ route('logistique.dashboard') }}" class="btn btn-secondary btn-lg ms-2">
                                <i class="fas fa-times me-2"></i>Annuler
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- QR Code généré -->
@if(session('qr_code'))
<div class="modal fade" id="qrModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-qrcode me-2"></i>QR Code Généré
                </h5>
            </div>
            <div class="modal-body text-center">
                <div id="qrCodeDisplay"></div>
                <p class="mt-3 text-muted">QR Code généré avec succès !</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="printQR()">
                    <i class="fas fa-print me-1"></i>Imprimer
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@section('scripts')
<script>
    function searchVehicle() {
        const query = document.getElementById('vehicle_search').value;
        const select = document.getElementById('vehicle_id');
        
        if (!query) {
            alert('Veuillez saisir un terme de recherche');
            return;
        }
        
        // Afficher un indicateur de chargement
        select.innerHTML = '<option value="">Recherche en cours...</option>';
        
        fetch('{{ route("logistique.search-vehicle") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            },
            body: JSON.stringify({ query: query })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Erreur réseau: ' + response.status);
            }
            return response.json();
        })
        .then(data => {
            select.innerHTML = '<option value="">Sélectionnez un véhicule...</option>';
            
            if (data && data.length > 0) {
                data.forEach(vehicle => {
                    const option = document.createElement('option');
                    option.value = vehicle.id;
                    option.textContent = `${vehicle.chassis_number} - ${vehicle.owner_first_name} ${vehicle.owner_last_name} (${vehicle.brand} ${vehicle.model})`;
                    select.appendChild(option);
                });
                
                // Afficher le nombre de résultats
                const resultCount = document.createElement('div');
                resultCount.className = 'alert alert-success mt-2';
                resultCount.innerHTML = `<i class="fas fa-check me-2"></i>${data.length} véhicule(s) trouvé(s)`;
                
                // Supprimer l'ancien message s'il existe
                const oldMessage = select.parentNode.querySelector('.alert');
                if (oldMessage) oldMessage.remove();
                
                select.parentNode.appendChild(resultCount);
            } else {
                select.innerHTML = '<option value="">Aucun véhicule trouvé</option>';
                
                const noResultMessage = document.createElement('div');
                noResultMessage.className = 'alert alert-warning mt-2';
                noResultMessage.innerHTML = '<i class="fas fa-exclamation-triangle me-2"></i>Aucun véhicule trouvé avec ce critère de recherche';
                
                // Supprimer l'ancien message s'il existe
                const oldMessage = select.parentNode.querySelector('.alert');
                if (oldMessage) oldMessage.remove();
                
                select.parentNode.appendChild(noResultMessage);
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            select.innerHTML = '<option value="">Erreur lors de la recherche</option>';
            
            const errorMessage = document.createElement('div');
            errorMessage.className = 'alert alert-danger mt-2';
            errorMessage.innerHTML = '<i class="fas fa-exclamation-circle me-2"></i>Erreur lors de la recherche: ' + error.message;
            
            // Supprimer l'ancien message s'il existe
            const oldMessage = select.parentNode.querySelector('.alert');
            if (oldMessage) oldMessage.remove();
            
            select.parentNode.appendChild(errorMessage);
        });
    }

    function searchTyre() {
        const query = document.getElementById('tyre_search').value;
        const select = document.getElementById('tyre_id');
        
        if (!query) {
            alert('Veuillez saisir un terme de recherche');
            return;
        }
        
        // Ici on pourrait implémenter la recherche de pneus
        // Pour l'instant, on simule
        alert('Fonctionnalité de recherche de pneus à implémenter');
    }

    function printQR() {
        const printWindow = window.open('', '_blank');
        printWindow.document.write(`
            <html>
                <head>
                    <title>QR Code - Stock Pneus</title>
                    <style>
                        body { font-family: Arial, sans-serif; text-align: center; }
                        .qr-container { margin: 20px; }
                    </style>
                </head>
                <body>
                    <div class="qr-container">
                        <h3>QR Code - Stock Pneus</h3>
                        <div id="qrCodePrint"></div>
                        <p>Scannez ce QR code pour consulter les informations du pneu</p>
                    </div>
                </body>
            </html>
        `);
        
        // Copier le QR code dans la nouvelle fenêtre
        const qrCode = document.getElementById('qrCodeDisplay').innerHTML;
        printWindow.document.getElementById('qrCodePrint').innerHTML = qrCode;
        
        printWindow.document.close();
        printWindow.print();
    }

    // Afficher le modal QR si il y a un QR code
    @if(session('qr_code'))
        document.addEventListener('DOMContentLoaded', function() {
            const qrModal = new bootstrap.Modal(document.getElementById('qrModal'));
            qrModal.show();
            
            // Générer le QR code
            const qrData = '{{ session("qr_code") }}';
            document.getElementById('qrCodeDisplay').innerHTML = `
                <div style="background: white; padding: 10px; display: inline-block;">
                    <img src="data:image/svg+xml;base64,${btoa(qrData)}" alt="QR Code" style="max-width: 200px;">
                </div>
            `;
        });
    @endif

    // Validation des formulaires
    document.getElementById('entryForm').addEventListener('submit', function(e) {
        const vehicleId = document.getElementById('vehicle_id').value;
        const equipmentType = document.getElementById('equipment_type').value;
        
        if (!vehicleId) {
            e.preventDefault();
            alert('Veuillez sélectionner un véhicule');
            return false;
        }
        
        if (!equipmentType) {
            e.preventDefault();
            alert('Veuillez sélectionner un type d\'équipement');
            return false;
        }
    });

    document.getElementById('exitForm').addEventListener('submit', function(e) {
        const tyreId = document.getElementById('tyre_id').value;
        
        if (!tyreId) {
            e.preventDefault();
            alert('Veuillez sélectionner un pneu');
            return false;
        }
    });
</script>
@endsection 