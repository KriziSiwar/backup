@extends('layouts.app')

@section('title', 'Modifier le Casier - Gestion du Stock')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-edit me-2"></i>Modifier le Casier
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="{{ route('lockers.index') }}" class="btn btn-outline-secondary">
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
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-box me-2"></i>Modifier le Casier {{ $locker->number }}
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('lockers.update', $locker->id) }}" method="POST" id="lockerForm">
                    @csrf
                    @method('PUT')
                    
                    <!-- Numéro du casier -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="number" class="form-label">
                                <i class="fas fa-hashtag me-1"></i>Numéro du Casier *
                            </label>
                            <input type="text" 
                                   class="form-control form-control-lg @error('number') is-invalid @enderror" 
                                   id="number" 
                                   name="number" 
                                   value="{{ old('number', $locker->number) }}" 
                                   placeholder="Ex: A101, B201, C301"
                                   required>
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Format recommandé : Lettre + Numéro (ex: A101, B201)
                            </div>
                            @error('number')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="type" class="form-label">
                                <i class="fas fa-tag me-1"></i>Type de Casier *
                            </label>
                            <select class="form-select form-select-lg @error('type') is-invalid @enderror" 
                                    id="type" 
                                    name="type" 
                                    required>
                                <option value="">Sélectionnez un type...</option>
                                <option value="casier" {{ old('type', $locker->type) == 'casier' ? 'selected' : '' }}>
                                    <i class="fas fa-box"></i> Casier Standard
                                </option>
                                <option value="hors_casier" {{ old('type', $locker->type) == 'hors_casier' ? 'selected' : '' }}>
                                    <i class="fas fa-warehouse"></i> Hors Casier
                                </option>
                            </select>
                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Emplacement et description -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="location" class="form-label">
                                <i class="fas fa-map-marker-alt me-1"></i>Zone/Emplacement
                            </label>
                            <input type="text" 
                                   class="form-control @error('location') is-invalid @enderror" 
                                   id="location" 
                                   name="location" 
                                   value="{{ old('location', $locker->location) }}" 
                                   placeholder="Ex: Zone A, Étage 1, Secteur Nord">
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Zone géographique ou emplacement physique du casier
                            </div>
                            @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6">
                            <label for="status" class="form-label">
                                <i class="fas fa-toggle-on me-1"></i>Statut *
                            </label>
                            <select class="form-select @error('status') is-invalid @enderror" 
                                    id="status" 
                                    name="status" 
                                    required>
                                <option value="">Sélectionnez un statut...</option>
                                <option value="disponible" {{ old('status', $locker->status) == 'disponible' ? 'selected' : '' }}>
                                    <i class="fas fa-check-circle"></i> Disponible
                                </option>
                                <option value="maintenance" {{ old('status', $locker->status) == 'maintenance' ? 'selected' : '' }}>
                                    <i class="fas fa-tools"></i> En Maintenance
                                </option>
                                <option value="occupe" {{ old('status', $locker->status) == 'occupe' ? 'selected' : '' }}>
                                    <i class="fas fa-lock"></i> Occupé
                                </option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Description détaillée -->
                    <div class="mb-4">
                        <label for="description" class="form-label">
                            <i class="fas fa-align-left me-1"></i>Description Détaillée
                        </label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" 
                                  name="description" 
                                  rows="4" 
                                  placeholder="Description détaillée du casier, caractéristiques spéciales, notes importantes...">{{ old('description', $locker->description) }}</textarea>
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Informations complémentaires sur le casier (optionnel)
                        </div>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Aperçu du casier -->
                    <div class="mb-4">
                        <label class="form-label">
                            <i class="fas fa-eye me-1"></i>Aperçu du Casier
                        </label>
                        <div class="card bg-light border-dashed">
                            <div class="card-body text-center py-4">
                                <div id="lockerPreview">
                                    <i class="fas fa-box fa-3x text-muted mb-3"></i>
                                    <p class="text-muted mb-0">Aperçu en temps réel du casier</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('lockers.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-1"></i>Annuler
                        </a>
                        
                        <div class="btn-group">
                            <button type="button" class="btn btn-outline-info" onclick="previewLocker()">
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
                    <i class="fas fa-eye me-2"></i>Aperçu du Casier
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="previewContent">
                <!-- Contenu de l'aperçu -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <button type="button" class="btn btn-primary" onclick="document.getElementById('lockerForm').submit()">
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
        const number = document.getElementById('number').value;
        const type = document.getElementById('type').value;
        const location = document.getElementById('location').value;
        const status = document.getElementById('status').value;
        const description = document.getElementById('description').value;
        
        const preview = document.getElementById('lockerPreview');
        
        if (number || type || location || status) {
            let statusIcon = '';
            let statusClass = '';
            
            switch(status) {
                case 'disponible':
                    statusIcon = 'check-circle';
                    statusClass = 'text-success';
                    break;
                case 'maintenance':
                    statusIcon = 'tools';
                    statusClass = 'text-warning';
                    break;
                case 'occupe':
                    statusIcon = 'lock';
                    statusClass = 'text-danger';
                    break;
                default:
                    statusIcon = 'question-circle';
                    statusClass = 'text-muted';
            }
            
            preview.innerHTML = `
                <div class="text-center">
                    <div class="locker-icon mb-3">
                        <i class="fas fa-${type === 'hors_casier' ? 'warehouse' : 'box'} fa-4x text-primary"></i>
                    </div>
                    <h4 class="text-primary mb-2">${number || 'N/A'}</h4>
                    <div class="row text-start">
                        <div class="col-6">
                            <p><strong>Type:</strong> ${type === 'casier' ? 'Casier Standard' : 'Hors Casier'}</p>
                            <p><strong>Zone:</strong> ${location || 'Non spécifiée'}</p>
                        </div>
                        <div class="col-6">
                            <p><strong>Statut:</strong> <i class="fas fa-${statusIcon} ${statusClass}"></i> ${status || 'Non défini'}</p>
                            <p><strong>Description:</strong> ${description || 'Aucune description'}</p>
                        </div>
                    </div>
                </div>
            `;
        } else {
            preview.innerHTML = `
                <i class="fas fa-box fa-3x text-muted mb-3"></i>
                <p class="text-muted mb-0">Aperçu en temps réel du casier</p>
            `;
        }
    }
    
    // Aperçu détaillé
    function previewLocker() {
        const number = document.getElementById('number').value;
        const type = document.getElementById('type').value;
        const location = document.getElementById('location').value;
        const status = document.getElementById('status').value;
        const description = document.getElementById('description').value;
        
        if (!number || !type || !status) {
            alert('Veuillez remplir au minimum le numéro, le type et le statut du casier');
            return;
        }
        
        const previewContent = document.getElementById('previewContent');
        previewContent.innerHTML = `
            <div class="text-center mb-4">
                <div class="locker-preview-large mb-3">
                    <i class="fas fa-${type === 'hors_casier' ? 'warehouse' : 'box'} fa-5x text-primary"></i>
                </div>
                <h3 class="text-primary">${number}</h3>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <h6><i class="fas fa-info-circle me-2"></i>Informations Générales</h6>
                    <ul class="list-unstyled">
                        <li><strong>Numéro:</strong> ${number}</li>
                        <li><strong>Type:</strong> ${type === 'casier' ? 'Casier Standard' : 'Hors Casier'}</li>
                        <li><strong>Zone:</strong> ${location || 'Non spécifiée'}</li>
                        <li><strong>Statut:</strong> ${status}</li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6><i class="fas fa-align-left me-2"></i>Description</h6>
                    <p>${description || 'Aucune description fournie'}</p>
                </div>
            </div>
        `;
        
        const previewModal = new bootstrap.Modal(document.getElementById('previewModal'));
        previewModal.show();
    }
    
    // Écouteurs d'événements pour l'aperçu en temps réel
    document.getElementById('number').addEventListener('input', updatePreview);
    document.getElementById('type').addEventListener('change', updatePreview);
    document.getElementById('location').addEventListener('input', updatePreview);
    document.getElementById('status').addEventListener('change', updatePreview);
    document.getElementById('description').addEventListener('input', updatePreview);
    
    // Validation du formulaire
    document.getElementById('lockerForm').addEventListener('submit', function(e) {
        const number = document.getElementById('number').value.trim();
        const type = document.getElementById('type').value;
        const status = document.getElementById('status').value;
        
        if (!number) {
            e.preventDefault();
            alert('Le numéro du casier est obligatoire');
            document.getElementById('number').focus();
            return false;
        }
        
        if (!type) {
            e.preventDefault();
            alert('Le type de casier est obligatoire');
            document.getElementById('type').focus();
            return false;
        }
        
        if (!status) {
            e.preventDefault();
            alert('Le statut est obligatoire');
            document.getElementById('status').focus();
            return false;
        }
        
        // Validation du format du numéro
        if (!/^[A-Z]\d{3}$/.test(number) && number !== '3960') {
            if (!confirm('Le format recommandé est une lettre suivie de 3 chiffres (ex: A101). Voulez-vous continuer ?')) {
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