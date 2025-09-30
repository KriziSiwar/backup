@extends('layouts.app')

@section('title', 'Nouveau Stockage - Gestion Entrées/Sorties')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">
                <i class="fas fa-plus-circle text-primary"></i>
                Nouveau Stockage - Gestion Entrées/Sorties
            </h1>
            <p class="text-muted">Enregistrer un nouveau stockage de pneus avec QR code</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('tyres.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Retour
            </a>
            <button class="btn btn-outline-info" onclick="startScanner()">
                <i class="fas fa-qrcode"></i> Scanner Document
            </button>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-truck"></i>
                        Informations Générales du Véhicule et du Client
                    </h5>
                </div>
                <div class="card-body">
                    <form id="stockageForm" method="POST" action="{{ route('tyres.store') }}" enctype="multipart/form-data">
                        @csrf
                        
                        <!-- Recherche véhicule -->
                        <div class="row mb-4">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="vehicle_search" class="form-label">
                                        <i class="fas fa-search"></i>
                                        Rechercher Véhicule (6 derniers chiffres du châssis ou Immatriculation)
                                    </label>
                                    <div class="input-group">
                                        <input type="text" 
                                               class="form-control" 
                                               id="vehicle_search" 
                                               placeholder="Ex: 123456 ou VS123456"
                                               autocomplete="off">
                                        <button type="button" class="btn btn-primary" onclick="searchVehicle()">
                                            <i class="fas fa-search"></i> Rechercher
                                        </button>
                                    </div>
                                    <div class="form-text">
                                        Ou scannez un document (carte grise, Autoline, TEC) pour reconnaissance IA.
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label class="form-label">Scanner Document</label>
                                    <div class="d-grid">
                                        <button type="button" class="btn btn-outline-info" onclick="startDocumentScanner()">
                                            <i class="fas fa-camera"></i> Scanner IA
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Résultats de recherche véhicule -->
                        <div id="vehicle-results" class="mb-4" style="display: none;">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i>
                                <strong>Véhicule trouvé:</strong>
                                <span id="vehicle-info"></span>
                            </div>
                        </div>

                        <!-- Informations véhicule (cachées par défaut) -->
                        <div id="vehicle-form" class="mb-4" style="display: none;">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-truck"></i>
                                Informations du Véhicule
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="chassis_number" class="form-label">Numéro de Châssis *</label>
                                        <input type="text" class="form-control" id="chassis_number" name="chassis_number" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="owner_name" class="form-label">Nom du Propriétaire *</label>
                                        <input type="text" class="form-control" id="owner_name" name="owner_name" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="marque" class="form-label">Marque</label>
                                        <input type="text" class="form-control" id="marque" name="marque">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="modele" class="form-label">Modèle</label>
                                        <input type="text" class="form-control" id="modele" name="modele">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="year" class="form-label">Année</label>
                                        <input type="number" class="form-control" id="year" name="year" min="1900" max="2030">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="color" class="form-label">Couleur</label>
                                        <input type="text" class="form-control" id="color" name="color">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="owner_phone" class="form-label">Téléphone</label>
                                        <input type="tel" class="form-control" id="owner_phone" name="owner_phone">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informations de stockage -->
                        <div class="card mt-4">
                            <div class="card-header">
                                <h6 class="card-title mb-0">
                                    <i class="fas fa-warehouse"></i>
                                    Informations de Stockage
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="locker_number" class="form-label">
                                                <i class="fas fa-box"></i>
                                                Numéro de Casier
                                            </label>
                                            <input type="text" 
                                                   class="form-control" 
                                                   id="locker_number" 
                                                   name="locker_number" 
                                                   placeholder="Ex: A123 ou 3960 pour hors casier">
                                            <div class="form-text">
                                                Saisir "3960" si les roues sont stockées hors casier.
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="entry_date" class="form-label">
                                                <i class="fas fa-calendar-alt"></i>
                                                Date d'Entrée
                                            </label>
                                            <input type="date" 
                                                   class="form-control" 
                                                   id="entry_date" 
                                                   name="entry_date" 
                                                   value="{{ date('Y-m-d') }}" 
                                                   required>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="storage_user" class="form-label">
                                                <i class="fas fa-user"></i>
                                                Collaborateur (Stockage)
                                            </label>
                                            <input type="text" 
                                                   class="form-control" 
                                                   id="storage_user" 
                                                   name="storage_user" 
                                                   value="{{ Auth::user()->name }}" 
                                                   readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="storage_notes" class="form-label">
                                                <i class="fas fa-sticky-note"></i>
                                                Notes
                                            </label>
                                            <textarea class="form-control" 
                                                      id="storage_notes" 
                                                      name="storage_notes" 
                                                      rows="2" 
                                                      placeholder="Informations supplémentaires..."></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Détails des pneus -->
                        <div class="card mt-4">
                            <div class="card-header">
                                <h6 class="card-title mb-0">
                                    <i class="fas fa-tire"></i>
                                    Détails des Pneus
                                </h6>
                            </div>
                            <div class="card-body">
                                <div id="tyres-container">
                                    <div class="tyre-entry mb-3 p-3 border rounded">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label class="form-label">Dimension *</label>
                                                    <input type="text" 
                                                           class="form-control" 
                                                           name="tyres[0][dimension]" 
                                                           placeholder="Ex: 205/55R16" 
                                                           required>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label class="form-label">Type</label>
                                                    <select class="form-control" name="tyres[0][type]">
                                                        <option value="summer">Été</option>
                                                        <option value="winter">Hiver</option>
                                                        <option value="all-season">4 Saisons</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label class="form-label">Usure (%)</label>
                                                    <input type="number" 
                                                           class="form-control" 
                                                           name="tyres[0][wear]" 
                                                           min="0" 
                                                           max="100" 
                                                           value="0">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label class="form-label">Saison</label>
                                                    <select class="form-control" name="tyres[0][season]">
                                                        <option value="summer">Été</option>
                                                        <option value="winter">Hiver</option>
                                                        <option value="all-season">4 Saisons</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-outline-primary" onclick="addTyreEntry()">
                                    <i class="fas fa-plus"></i> Ajouter un Pneu
                                </button>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="card mt-4">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <button type="submit" class="btn btn-success btn-lg w-100">
                                            <i class="fas fa-save"></i>
                                            Enregistrer Nouveau Stockage
                                        </button>
                                    </div>
                                    <div class="col-md-6">
                                        <button type="button" class="btn btn-danger btn-lg w-100" onclick="confirmDestock()">
                                            <i class="fas fa-minus-circle"></i>
                                            Déstocker
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar avec scanner et QR -->
        <div class="col-xl-4">
            <!-- Scanner QR -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-qrcode"></i>
                        Scanner QR Code
                    </h6>
                </div>
                <div class="card-body text-center">
                    <div id="qr-scanner-container" class="mb-3" style="display: none;">
                        <video id="qr-scanner-video" width="100%" height="200" style="border: 1px solid #ddd; border-radius: 8px;"></video>
                        <div class="mt-2">
                            <button class="btn btn-sm btn-outline-secondary" onclick="stopQRScanner()">
                                <i class="fas fa-stop"></i> Arrêter
                            </button>
                        </div>
                    </div>
                    <button class="btn btn-info w-100" onclick="startQRScanner()">
                        <i class="fas fa-qrcode"></i> Scanner QR Code
                    </button>
                    <div class="mt-3">
                        <small class="text-muted">
                            Scannez le QR code pour récupérer les informations automatiquement
                        </small>
                    </div>
                </div>
            </div>

            <!-- Aperçu QR Code -->
            <div class="card mb-4">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-qrcode"></i>
                        Aperçu QR Code
                    </h6>
                </div>
                <div class="card-body text-center">
                    <div id="qr-preview" class="mb-3">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle"></i>
                            Le QR code sera généré après l'enregistrement
                        </div>
                    </div>
                    <button class="btn btn-outline-primary btn-sm" onclick="printQRCode()" disabled>
                        <i class="fas fa-print"></i> Imprimer QR
                    </button>
                </div>
            </div>

            <!-- Aide et raccourcis -->
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="fas fa-question-circle"></i>
                        Aide
                    </h6>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled small">
                        <li class="mb-2">
                            <i class="fas fa-check text-success"></i>
                            <strong>Raccourci:</strong> Ctrl+S pour sauvegarder
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success"></i>
                            <strong>Scanner:</strong> Utilisez la caméra pour scanner les documents
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success"></i>
                            <strong>QR Code:</strong> Généré automatiquement après enregistrement
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check text-success"></i>
                            <strong>Validation:</strong> Tous les champs obligatoires sont marqués *
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmation déstockage -->
<div class="modal fade" id="destockModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle text-warning"></i>
                    Confirmer le Déstockage
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Êtes-vous sûr de vouloir procéder au déstockage ?</p>
                <p class="text-muted">Cette action enregistrera une sortie de stock pour les pneus sélectionnés.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-danger" onclick="proceedDestock()">
                    <i class="fas fa-minus-circle"></i> Confirmer Déstockage
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
<script src="https://unpkg.com/html5-qrcode"></script>
<script>
let qrScanner = null;
let tyreEntryCount = 0;

// Recherche de véhicule
function searchVehicle() {
    const searchTerm = document.getElementById('vehicle_search').value;
    if (searchTerm.length < 3) {
        showNotification('Veuillez saisir au moins 3 caractères', 'warning');
        return;
    }

    $.get('/api/vehicles/search', { q: searchTerm }, function(data) {
        if (data.length > 0) {
            const vehicle = data[0];
            document.getElementById('vehicle-info').textContent = 
                `${vehicle.marque} ${vehicle.modele} - ${vehicle.chassis_number}`;
            document.getElementById('vehicle-results').style.display = 'block';
            
            // Remplir automatiquement les champs
            fillVehicleForm(vehicle);
        } else {
            showNotification('Aucun véhicule trouvé', 'warning');
        }
    });
}

function fillVehicleForm(vehicle) {
    document.getElementById('chassis_number').value = vehicle.chassis_number;
    document.getElementById('owner_name').value = vehicle.owner_name;
    document.getElementById('marque').value = vehicle.marque;
    document.getElementById('modele').value = vehicle.modele;
    document.getElementById('year').value = vehicle.year;
    document.getElementById('color').value = vehicle.color;
    document.getElementById('owner_phone').value = vehicle.owner_phone;
    
    document.getElementById('vehicle-form').style.display = 'block';
}

// Scanner QR
function startQRScanner() {
    const container = document.getElementById('qr-scanner-container');
    container.style.display = 'block';
    
    qrScanner = new Html5QrcodeScanner(
        "qr-scanner-container",
        { fps: 10, qrbox: 250 },
        false
    );
    
    qrScanner.render(onQRScanSuccess, onQRScanFailure);
}

function stopQRScanner() {
    if (qrScanner) {
        qrScanner.clear();
        qrScanner = null;
    }
    document.getElementById('qr-scanner-container').style.display = 'none';
}

function onQRScanSuccess(decodedText, decodedResult) {
    console.log('QR Code détecté:', decodedText);
    
    // Traiter le QR code selon le format
    const parts = decodedText.split(':');
    if (parts.length === 2) {
        const type = parts[0];
        const id = parts[1];
        
        switch (type) {
            case 'vehicle':
                loadVehicleFromQR(id);
                break;
            case 'tyre':
                loadTyreFromQR(id);
                break;
            case 'movement':
                loadMovementFromQR(id);
                break;
        }
    }
    
    stopQRScanner();
    showNotification('QR Code scanné avec succès!', 'success');
}

function onQRScanFailure(error) {
    console.warn('Erreur de scan QR:', error);
}

// Scanner de documents
function startDocumentScanner() {
    // Simuler la reconnaissance IA de documents
    showNotification('Scanner de documents en cours de développement', 'info');
}

// Ajouter une entrée de pneu
function addTyreEntry() {
    tyreEntryCount++;
    const container = document.getElementById('tyres-container');
    const newEntry = document.createElement('div');
    newEntry.className = 'tyre-entry mb-3 p-3 border rounded';
    newEntry.innerHTML = `
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="mb-0">Pneu ${tyreEntryCount + 1}</h6>
            <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeTyreEntry(this)">
                <i class="fas fa-trash"></i>
            </button>
        </div>
        <div class="row">
            <div class="col-md-3">
                <div class="form-group">
                    <label class="form-label">Dimension *</label>
                    <input type="text" 
                           class="form-control" 
                           name="tyres[${tyreEntryCount}][dimension]" 
                           placeholder="Ex: 205/55R16" 
                           required>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label class="form-label">Type</label>
                    <select class="form-control" name="tyres[${tyreEntryCount}][type]">
                        <option value="summer">Été</option>
                        <option value="winter">Hiver</option>
                        <option value="all-season">4 Saisons</option>
                    </select>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label class="form-label">Usure (%)</label>
                    <input type="number" 
                           class="form-control" 
                           name="tyres[${tyreEntryCount}][wear]" 
                           min="0" 
                           max="100" 
                           value="0">
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label class="form-label">Saison</label>
                    <select class="form-control" name="tyres[${tyreEntryCount}][season]">
                        <option value="summer">Été</option>
                        <option value="winter">Hiver</option>
                        <option value="all-season">4 Saisons</option>
                    </select>
                </div>
            </div>
        </div>
    `;
    container.appendChild(newEntry);
}

function removeTyreEntry(button) {
    button.closest('.tyre-entry').remove();
}

// Déstockage
function confirmDestock() {
    $('#destockModal').modal('show');
}

function proceedDestock() {
    // Logique de déstockage
    showNotification('Fonctionnalité de déstockage en cours de développement', 'info');
    $('#destockModal').modal('hide');
}

// Charger les données depuis QR
function loadVehicleFromQR(vehicleId) {
    $.get(`/api/vehicles/${vehicleId}`, function(data) {
        fillVehicleForm(data);
    });
}

function loadTyreFromQR(tyreId) {
    $.get(`/api/tyres/${tyreId}`, function(data) {
        // Remplir les informations du pneu
        console.log('Données pneu:', data);
    });
}

function loadMovementFromQR(movementId) {
    $.get(`/api/movements/${movementId}`, function(data) {
        // Remplir les informations du mouvement
        console.log('Données mouvement:', data);
    });
}

// Générer QR code après enregistrement
function generateQRCodeAfterSave(tyreId) {
    const qrData = `tyre:${tyreId}`;
    const qrPreview = document.getElementById('qr-preview');
    
    if (typeof QRCode !== 'undefined') {
        qrPreview.innerHTML = '';
        new QRCode(qrPreview, {
            text: qrData,
            width: 150,
            height: 150,
            colorDark: "#000000",
            colorLight: "#ffffff",
            correctLevel: QRCode.CorrectLevel.H
        });
        
        // Activer le bouton d'impression
        document.querySelector('button[onclick="printQRCode()"]').disabled = false;
    }
}

function printQRCode() {
    const qrPreview = document.getElementById('qr-preview');
    printElement('qr-preview');
}

// Soumission du formulaire
$(document).ready(function() {
    $('#stockageForm').on('submit', function(e) {
        e.preventDefault();
        
        // Validation
        if (!validateForm()) {
            return false;
        }
        
        // Soumettre le formulaire
        const formData = new FormData(this);
        
        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                showNotification('Stockage enregistré avec succès!', 'success');
                
                // Générer QR code
                if (response.tyre_id) {
                    generateQRCodeAfterSave(response.tyre_id);
                }
                
                // Rediriger après 2 secondes
                setTimeout(function() {
                    window.location.href = '{{ route("tyres.index") }}';
                }, 2000);
            },
            error: function(xhr) {
                showNotification('Erreur lors de l\'enregistrement', 'error');
            }
        });
    });
    
    // Raccourcis clavier
    $(document).on('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 's') {
            e.preventDefault();
            $('#stockageForm').submit();
        }
    });
});

function validateForm() {
    const chassisNumber = document.getElementById('chassis_number').value;
    const ownerName = document.getElementById('owner_name').value;
    
    if (!chassisNumber || !ownerName) {
        showNotification('Veuillez remplir tous les champs obligatoires', 'warning');
        return false;
    }
    
    return true;
}
</script>
@endsection 