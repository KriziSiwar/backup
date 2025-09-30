@extends('layouts.app')

@section('title', 'Modifier le Véhicule - Gestion du Stock')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-edit me-2"></i>Modifier le Véhicule
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Retour à la liste
            </a>
        </div>
    </div>
</div>

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <strong>Erreurs détectées :</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-car me-2"></i>Modifier le Véhicule {{ $vehicle->brand }} {{ $vehicle->model }}
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('vehicles.update', $vehicle->id) }}" method="POST" id="vehicleForm">
                    @csrf
                    @method('PUT')
                    
                    <!-- Informations du véhicule -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="border-bottom pb-2">
                                <i class="fas fa-cog me-2"></i>Caractéristiques Techniques
                            </h6>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="chassis_number" class="form-label">
                                <i class="fas fa-hashtag me-1"></i>Numéro de Châssis *
                            </label>
                            <input type="text" 
                                   class="form-control form-control-lg @error('chassis_number') is-invalid @enderror" 
                                   id="chassis_number" 
                                   name="chassis_number" 
                                   value="{{ old('chassis_number', $vehicle->chassis_number) }}" 
                                   placeholder="Ex: WDDNG7JB0FA123456"
                                   required>
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Numéro unique du châssis (17 caractères pour Mercedes-Benz)
                            </div>
                            @error('chassis_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="registration_number" class="form-label">
                                <i class="fas fa-id-card me-1"></i>Plaque d'Immatriculation
                            </label>
                            <input type="text" 
                                   class="form-control @error('registration_number') is-invalid @enderror" 
                                   id="registration_number" 
                                   name="registration_number" 
                                   value="{{ old('registration_number', $vehicle->registration_number) }}" 
                                   placeholder="Ex: VS-123-AB">
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Plaque d'immatriculation du véhicule (optionnel)
                            </div>
                            @error('registration_number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-4 mb-3">
                            <label for="brand" class="form-label">
                                <i class="fas fa-tag me-1"></i>Marque *
                            </label>
                            <select class="form-select @error('brand') is-invalid @enderror" 
                                    id="brand" 
                                    name="brand" 
                                    required>
                                <option value="">Sélectionnez une marque...</option>
                                <option value="Mercedes-Benz" {{ old('brand', $vehicle->brand) == 'Mercedes-Benz' ? 'selected' : '' }}>Mercedes-Benz</option>
                                <option value="BMW" {{ old('brand', $vehicle->brand) == 'BMW' ? 'selected' : '' }}>BMW</option>
                                <option value="Audi" {{ old('brand', $vehicle->brand) == 'Audi' ? 'selected' : '' }}>Audi</option>
                                <option value="Volkswagen" {{ old('brand', $vehicle->brand) == 'Volkswagen' ? 'selected' : '' }}>Volkswagen</option>
                                <option value="Porsche" {{ old('brand', $vehicle->brand) == 'Porsche' ? 'selected' : '' }}>Porsche</option>
                                <option value="Autre" {{ old('brand', $vehicle->brand) == 'Autre' ? 'selected' : '' }}>Autre</option>
                            </select>
                            @error('brand')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="model" class="form-label">
                                <i class="fas fa-car me-1"></i>Modèle *
                            </label>
                            <input type="text" 
                                   class="form-control @error('model') is-invalid @enderror" 
                                   id="model" 
                                   name="model" 
                                   value="{{ old('model', $vehicle->model) }}" 
                                   placeholder="Ex: Classe A, Classe C, GLA..."
                                   required>
                            @error('model')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="class" class="form-label">
                                <i class="fas fa-layer-group me-1"></i>Classe
                            </label>
                            <select class="form-select @error('class') is-invalid @enderror" 
                                    id="class" 
                                    name="class">
                                <option value="">Sélectionnez une classe...</option>
                                <option value="Classe A" {{ old('class', $vehicle->class) == 'Classe A' ? 'selected' : '' }}>Classe A</option>
                                <option value="Classe B" {{ old('class', $vehicle->class) == 'Classe B' ? 'selected' : '' }}>Classe B</option>
                                <option value="Classe C" {{ old('class', $vehicle->class) == 'Classe C' ? 'selected' : '' }}>Classe C</option>
                                <option value="Classe E" {{ old('class', $vehicle->class) == 'Classe E' ? 'selected' : '' }}>Classe E</option>
                                <option value="Classe S" {{ old('class', $vehicle->class) == 'Classe S' ? 'selected' : '' }}>Classe S</option>
                                <option value="GLA" {{ old('class', $vehicle->class) == 'GLA' ? 'selected' : '' }}>GLA</option>
                                <option value="GLB" {{ old('class', $vehicle->class) == 'GLB' ? 'selected' : '' }}>GLB</option>
                                <option value="GLC" {{ old('class', $vehicle->class) == 'GLC' ? 'selected' : '' }}>GLC</option>
                                <option value="GLE" {{ old('class', $vehicle->class) == 'GLE' ? 'selected' : '' }}>GLE</option>
                                <option value="GLS" {{ old('class', $vehicle->class) == 'GLS' ? 'selected' : '' }}>GLS</option>
                                <option value="Autre" {{ old('class', $vehicle->class) == 'Autre' ? 'selected' : '' }}>Autre</option>
                            </select>
                            @error('class')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-4 mb-3">
                            <label for="year" class="form-label">
                                <i class="fas fa-calendar me-1"></i>Année de Fabrication
                            </label>
                            <input type="number" 
                                   class="form-control @error('year') is-invalid @enderror" 
                                   id="year" 
                                   name="year" 
                                   value="{{ old('year', $vehicle->year) }}" 
                                   min="1990" 
                                   max="{{ date('Y') + 1 }}"
                                   placeholder="{{ date('Y') }}">
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Année de fabrication du véhicule
                            </div>
                            @error('year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="color" class="form-label">
                                <i class="fas fa-palette me-1"></i>Couleur
                            </label>
                            <input type="text" 
                                   class="form-control @error('color') is-invalid @enderror" 
                                   id="color" 
                                   name="color" 
                                   value="{{ old('color', $vehicle->color) }}" 
                                   placeholder="Ex: Blanc, Noir, Argent...">
                            @error('color')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="status" class="form-label">
                                <i class="fas fa-toggle-on me-1"></i>Statut *
                            </label>
                            <select class="form-select @error('status') is-invalid @enderror" 
                                    id="status" 
                                    name="status" 
                                    required>
                                <option value="">Sélectionnez un statut...</option>
                                <option value="en_stock" {{ old('status', $vehicle->status) == 'en_stock' ? 'selected' : '' }}>
                                    <i class="fas fa-check-circle"></i> En Stock
                                </option>
                                <option value="destocke" {{ old('status', $vehicle->status) == 'destocke' ? 'selected' : '' }}>
                                    <i class="fas fa-times-circle"></i> Destocké
                                </option>
                                <option value="archive" {{ old('status', $vehicle->status) == 'archive' ? 'selected' : '' }}>
                                    <i class="fas fa-archive"></i> Archivé
                                </option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Informations du propriétaire -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6 class="border-bottom pb-2">
                                <i class="fas fa-user me-2"></i>Informations du Propriétaire
                            </h6>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="owner_first_name" class="form-label">
                                <i class="fas fa-user me-1"></i>Prénom du Propriétaire *
                            </label>
                            <input type="text" 
                                   class="form-control @error('owner_first_name') is-invalid @enderror" 
                                   id="owner_first_name" 
                                   name="owner_first_name" 
                                   value="{{ old('owner_first_name', $vehicle->owner_first_name) }}" 
                                   placeholder="Ex: Jean"
                                   required>
                            @error('owner_first_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="owner_last_name" class="form-label">
                                <i class="fas fa-user me-1"></i>Nom de Famille *
                            </label>
                            <input type="text" 
                                   class="form-control @error('owner_last_name') is-invalid @enderror" 
                                   id="owner_last_name" 
                                   name="owner_last_name" 
                                   value="{{ old('owner_last_name', $vehicle->owner_last_name) }}" 
                                   placeholder="Ex: Dupont"
                                   required>
                            @error('owner_last_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6 mb-3">
                            <label for="owner_phone" class="form-label">
                                <i class="fas fa-phone me-1"></i>Téléphone
                            </label>
                            <input type="tel" 
                                   class="form-control @error('owner_phone') is-invalid @enderror" 
                                   id="owner_phone" 
                                   name="owner_phone" 
                                   value="{{ old('owner_phone', $vehicle->owner_phone) }}" 
                                   placeholder="Ex: +33 6 12 34 56 78">
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Numéro de téléphone du propriétaire (optionnel)
                            </div>
                            @error('owner_phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="owner_email" class="form-label">
                                <i class="fas fa-envelope me-1"></i>Email
                            </label>
                            <input type="email" 
                                   class="form-control @error('owner_email') is-invalid @enderror" 
                                   id="owner_email" 
                                   name="owner_email" 
                                   value="{{ old('owner_email', $vehicle->owner_email) }}" 
                                   placeholder="exemple@email.com">
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Adresse email du propriétaire (optionnel)
                            </div>
                            @error('owner_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Aperçu du véhicule -->
                    <div class="mb-4">
                        <label class="form-label">
                            <i class="fas fa-eye me-1"></i>Aperçu du Véhicule
                        </label>
                        <div class="card bg-light border-dashed">
                            <div class="card-body text-center py-4">
                                <div id="vehiclePreview">
                                    <i class="fas fa-car fa-3x text-muted mb-3"></i>
                                    <p class="text-muted mb-0">Aperçu en temps réel du véhicule</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('vehicles.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-1"></i>Annuler
                        </a>
                        
                        <div class="btn-group">
                            <button type="button" class="btn btn-outline-info" onclick="previewVehicle()">
                                <i class="fas fa-eye me-1"></i>Aperçu
                            </button>
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-1"></i>Mettre à Jour
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal d'aperçu -->
<div class="modal fade" id="previewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-eye me-2"></i>Aperçu du Véhicule
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="previewContent">
                <!-- Contenu de l'aperçu -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <button type="button" class="btn btn-primary" onclick="document.getElementById('vehicleForm').submit()">
                    <i class="fas fa-save me-1"></i>Confirmer la Modification
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Aperçu en temps réel
    function updatePreview() {
        const chassisNumber = document.getElementById('chassis_number').value;
        const brand = document.getElementById('brand').value;
        const model = document.getElementById('model').value;
        const class_ = document.getElementById('class').value;
        const year = document.getElementById('year').value;
        const color = document.getElementById('color').value;
        const ownerFirstName = document.getElementById('owner_first_name').value;
        const ownerLastName = document.getElementById('owner_last_name').value;
        const status = document.getElementById('status').value;
        
        const preview = document.getElementById('vehiclePreview');
        
        if (chassisNumber || brand || model || ownerFirstName || ownerLastName) {
            let statusIcon = '';
            let statusClass = '';
            
            switch(status) {
                case 'en_stock':
                    statusIcon = 'check-circle';
                    statusClass = 'text-success';
                    break;
                case 'destocke':
                    statusIcon = 'times-circle';
                    statusClass = 'text-danger';
                    break;
                case 'archive':
                    statusIcon = 'archive';
                    statusClass = 'text-warning';
                    break;
                default:
                    statusIcon = 'question-circle';
                    statusClass = 'text-muted';
            }
            
            preview.innerHTML = `
                <div class="text-center">
                    <div class="vehicle-icon mb-3">
                        <i class="fas fa-car fa-4x text-primary"></i>
                    </div>
                    <h4 class="text-primary mb-2">${brand || 'N/A'} ${model || ''}</h4>
                    <div class="row text-start">
                        <div class="col-6">
                            <p><strong>Châssis:</strong> ${chassisNumber || 'Non spécifié'}</p>
                            <p><strong>Classe:</strong> ${class_ || 'Non spécifiée'}</p>
                            <p><strong>Année:</strong> ${year || 'Non spécifiée'}</p>
                        </div>
                        <div class="col-6">
                            <p><strong>Couleur:</strong> ${color || 'Non spécifiée'}</p>
                            <p><strong>Propriétaire:</strong> ${ownerFirstName || ''} ${ownerLastName || ''}</p>
                            <p><strong>Statut:</strong> <i class="fas fa-${statusIcon} ${statusClass}"></i> ${status || 'Non défini'}</p>
                        </div>
                    </div>
                </div>
            `;
        } else {
            preview.innerHTML = `
                <i class="fas fa-car fa-3x text-muted mb-3"></i>
                <p class="text-muted mb-0">Aperçu en temps réel du véhicule</p>
            `;
        }
    }
    
    // Aperçu détaillé
    function previewVehicle() {
        const chassisNumber = document.getElementById('chassis_number').value;
        const brand = document.getElementById('brand').value;
        const model = document.getElementById('model').value;
        const class_ = document.getElementById('class').value;
        const year = document.getElementById('year').value;
        const color = document.getElementById('color').value;
        const ownerFirstName = document.getElementById('owner_first_name').value;
        const ownerLastName = document.getElementById('owner_last_name').value;
        const ownerPhone = document.getElementById('owner_phone').value;
        const ownerEmail = document.getElementById('owner_email').value;
        const status = document.getElementById('status').value;
        
        if (!chassisNumber || !brand || !model || !ownerFirstName || !ownerLastName) {
            alert('Veuillez remplir au minimum le numéro de châssis, la marque, le modèle et les informations du propriétaire');
            return;
        }
        
        const previewContent = document.getElementById('previewContent');
        previewContent.innerHTML = `
            <div class="text-center mb-4">
                <div class="vehicle-preview-large mb-3">
                    <i class="fas fa-car fa-5x text-primary"></i>
                </div>
                <h3 class="text-primary">${brand} ${model}</h3>
                <p class="text-muted">${class_ || 'Classe non spécifiée'}</p>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <h6><i class="fas fa-cog me-2"></i>Caractéristiques Techniques</h6>
                    <ul class="list-unstyled">
                        <li><strong>Numéro de châssis:</strong> ${chassisNumber}</li>
                        <li><strong>Marque:</strong> ${brand}</li>
                        <li><strong>Modèle:</strong> ${model}</li>
                        <li><strong>Classe:</strong> ${class_ || 'Non spécifiée'}</li>
                        <li><strong>Année:</strong> ${year || 'Non spécifiée'}</li>
                        <li><strong>Couleur:</strong> ${color || 'Non spécifiée'}</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6><i class="fas fa-user me-2"></i>Informations du Propriétaire</h6>
                    <ul class="list-unstyled">
                        <li><strong>Nom complet:</strong> ${ownerFirstName} ${ownerLastName}</li>
                        <li><strong>Téléphone:</strong> ${ownerPhone || 'Non spécifié'}</li>
                        <li><strong>Email:</strong> ${ownerEmail || 'Non spécifié'}</li>
                        <li><strong>Statut:</strong> ${status || 'Non défini'}</li>
                    </ul>
                </div>
            </div>
        `;
        
        const previewModal = new bootstrap.Modal(document.getElementById('previewModal'));
        previewModal.show();
    }
    
    // Écouteurs d'événements pour l'aperçu en temps réel
    document.getElementById('chassis_number').addEventListener('input', updatePreview);
    document.getElementById('brand').addEventListener('change', updatePreview);
    document.getElementById('model').addEventListener('input', updatePreview);
    document.getElementById('class').addEventListener('change', updatePreview);
    document.getElementById('year').addEventListener('input', updatePreview);
    document.getElementById('color').addEventListener('input', updatePreview);
    document.getElementById('owner_first_name').addEventListener('input', updatePreview);
    document.getElementById('owner_last_name').addEventListener('input', updatePreview);
    document.getElementById('status').addEventListener('change', updatePreview);
    
    // Validation du formulaire
    document.getElementById('vehicleForm').addEventListener('submit', function(e) {
        const chassisNumber = document.getElementById('chassis_number').value.trim();
        const brand = document.getElementById('brand').value;
        const model = document.getElementById('model').value.trim();
        const ownerFirstName = document.getElementById('owner_first_name').value.trim();
        const ownerLastName = document.getElementById('owner_last_name').value.trim();
        
        if (!chassisNumber) {
            e.preventDefault();
            alert('Le numéro de châssis est obligatoire');
            document.getElementById('chassis_number').focus();
            return false;
        }
        
        if (!brand) {
            e.preventDefault();
            alert('La marque est obligatoire');
            document.getElementById('brand').focus();
            return false;
        }
        
        if (!model) {
            e.preventDefault();
            alert('Le modèle est obligatoire');
            document.getElementById('model').focus();
            return false;
        }
        
        if (!ownerFirstName) {
            e.preventDefault();
            alert('Le prénom du propriétaire est obligatoire');
            document.getElementById('owner_first_name').focus();
            return false;
        }
        
        if (!ownerLastName) {
            e.preventDefault();
            alert('Le nom de famille du propriétaire est obligatoire');
            document.getElementById('owner_last_name').focus();
            return false;
        }
        
        // Validation du format du numéro de châssis
        if (chassisNumber.length < 10) {
            if (!confirm('Le numéro de châssis semble trop court. Voulez-vous continuer ?')) {
                e.preventDefault();
                return false;
            }
        }
    });
    
    // Initialisation de l'aperçu
    document.addEventListener('DOMContentLoaded', function() {
        updatePreview();
    });
</script>
@endsection 