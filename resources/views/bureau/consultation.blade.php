@extends('layouts.app')

@section('title', 'Consultation Rapide - Bureau')

@push('styles')
<style>
    #searchButton {
        cursor: pointer !important;
        opacity: 1 !important;
        pointer-events: auto !important;
    }
    #searchButton:disabled {
        opacity: 0.6 !important;
        cursor: not-allowed !important;
    }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-search me-2"></i>Consultation Rapide
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="{{ route('bureau.dashboard') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i>Retour au Dashboard
            </a>
        </div>
    </div>
</div>

<!-- Recherche rapide -->
<div class="row mb-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-search me-2"></i>Recherche Rapide
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <div class="input-group">
                            <input type="text" class="form-control" id="quickSearch" 
                                   placeholder="Numéro de châssis, immatriculation, nom du propriétaire...">
                            <button class="btn btn-primary" type="button" id="searchButton" style="cursor: pointer;">
                                <i class="fas fa-search"></i> Rechercher
                            </button>
                        </div>
                        <small class="form-text text-muted">
                            Saisissez les 6 derniers chiffres du châssis, l'immatriculation ou le nom du propriétaire
                        </small>
                    </div>
                    <div class="col-md-4">
                        <select class="form-select" id="statusFilter">
                            <option value="">Tous les statuts</option>
                            <option value="en_stock">En stock</option>
                            <option value="destocke">Destocké</option>
                            <option value="en_entretien">En entretien</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="button" class="btn btn-outline-info w-100" data-bs-toggle="modal" data-bs-target="#qrModal">
                            <i class="fas fa-qrcode me-2"></i>Scanner QR
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Results Section -->
    <div class="row mt-4" id="searchResultsContainer" style="display: none;">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2"></i>Résultats de la recherche
                    </h5>
                    <span class="badge bg-primary" id="resultsCount">0</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" id="resultsTable">
                            <thead class="table-light">
                                <tr>
                                    <th>N° Châssis</th>
                                    <th>Immatriculation</th>
                                    <th>Marque/Modèle</th>
                                    <th>Propriétaire</th>
                                    <th>Type de pneus</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="resultsBody">
                                <!-- Results will be inserted here by JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer text-muted d-flex justify-content-between align-items-center">
                    <div id="searchMessage"></div>
                    <div class="btn-group" id="paginationContainer">
                        <!-- Pagination will be inserted here by JavaScript -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Filters -->
<div class="col-lg-4">
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="fas fa-filter me-2"></i>Filtres Rapides
            </h5>
        </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-success" onclick="window.filterByStatus('en_stock')">
                        <i class="fas fa-warehouse me-2"></i>En Stock
                    </button>
                    <button class="btn btn-outline-warning" onclick="window.filterByStatus('destocke')">
                        <i class="fas fa-arrow-up me-2"></i>Destockés
                    </button>
                    <button class="btn btn-outline-info" onclick="showAdvancedSearch()">
                        <i class="fas fa-search-plus me-2"></i>Recherche Avancée
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Résultats de recherche -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-list me-2"></i>Résultats de Recherche
                    <span class="badge bg-secondary ms-2" id="resultsCount">0</span>
                </h5>
            </div>
            <div class="card-body">
                <div id="searchResults">
                    <div class="text-center py-5">
                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Recherche de véhicules</h5>
                        <p class="text-muted">Saisissez un terme de recherche pour commencer</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recherche avancée -->
<div class="modal fade" id="advancedSearchModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-search-plus me-2"></i>Recherche Avancée
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="advancedSearchForm">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="chassis" class="form-label">Numéro de Châssis</label>
                            <input type="text" class="form-control" id="chassis" name="chassis" 
                                   placeholder="6 derniers chiffres...">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="registration" class="form-label">Immatriculation</label>
                            <input type="text" class="form-control" id="registration" name="registration" 
                                   placeholder="VS123456...">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="owner" class="form-label">Propriétaire</label>
                            <input type="text" class="form-control" id="owner" name="owner" 
                                   placeholder="Nom ou prénom...">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="model" class="form-label">Modèle</label>
                            <input type="text" class="form-control" id="model" name="model" 
                                   placeholder="A 200, GLA 250...">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Statut</label>
                            <select class="form-select" id="status" name="status">
                                <option value="">Tous les statuts</option>
                                <option value="en_stock">En Stock</option>
                                <option value="destocke">Destocké</option>
                                <option value="archive">Archivé</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="class" class="form-label">Classe</label>
                            <input type="text" class="form-control" id="class" name="class" 
                                   placeholder="A 200, GLA 250...">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <button type="button" class="btn btn-primary" onclick="advancedSearch()">
                    <i class="fas fa-search me-1"></i>Rechercher
                </button>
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
                <div id="scanResult" class="mt-3"></div>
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

<!-- Modal Détails Véhicule -->
<div class="modal fade" id="vehicleDetailsModal" tabindex="-1" aria-labelledby="vehicleDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title" id="vehicleDetailsModalLabel">
                    <i class="fas fa-car me-2"></i>Détails du Véhicule
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>
            <div class="modal-body" id="vehicleDetailsBody">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mt-2">Chargement des détails du véhicule...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Fermer
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
// Fonction pour afficher les résultats de recherche
function displayResults(vehicles) {
    const resultsDiv = document.getElementById('searchResults');
    
    if (!vehicles || vehicles.length === 0) {
        resultsDiv.innerHTML = `
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                Aucun véhicule trouvé
            </div>
        `;
        return;
    }
    
    // Construire le tableau des résultats
    let html = `
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Immatriculation</th>
                        <th>Marque/Modèle</th>
                        <th>N° de châssis</th>
                        <th>Statut</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
    `;
    
    vehicles.forEach(vehicle => {
        html += `
            <tr>
                <td>${vehicle.registration_number || 'N/A'}</td>
                <td>${vehicle.brand || ''} ${vehicle.model || ''}</td>
                <td>${vehicle.chassis_number || 'N/A'}</td>
                <td><span class="badge bg-${getStatusBadgeClass(vehicle.status)}">${vehicle.status || 'Inconnu'}</span></td>
                <td>
                    <button class="btn btn-sm btn-info" onclick="showVehicleDetails('${vehicle.id}')">
                        <i class="fas fa-eye"></i> Détails
                    </button>
                    <button class="btn btn-sm btn-secondary" onclick="showVehicleHistory('${vehicle.id}')">
                        <i class="fas fa-history"></i> Historique
                    </button>
                </td>
            </tr>
        `;
    });
    
    html += `
                </tbody>
            </table>
        </div>
    `;
    
    resultsDiv.innerHTML = html;
}

// Fonction utilitaire pour obtenir la classe CSS du badge en fonction du statut
function getStatusBadgeClass(status) {
    const statusClasses = {
        'en_stock': 'success',
        'en_utilisation': 'primary',
        'en_reparation': 'warning',
        'hors_service': 'danger'
    };
    return statusClasses[status] || 'secondary';
}

// Fonction utilitaire pour nettoyer les entrées de recherche
function cleanSearchInput(input) {
    // Supprimer les espaces et mettre en majuscules
    return input.trim().toUpperCase();
}

// Fonction de recherche rapide avec gestion des erreurs améliorée
// Global filterByStatus function
window.filterByStatus = function(status) {
    const form = document.getElementById('searchForm');
    if (!form) {
        console.error('Search form not found');
        return;
    }

    // Clear any existing status parameters
    const existingStatus = form.querySelector('input[name="status"]');
    if (existingStatus) {
        existingStatus.remove();
    }

    // Add the new status filter
    if (status) {
        const statusInput = document.createElement('input');
        statusInput.type = 'hidden';
        statusInput.name = 'status';
        statusInput.value = status;
        form.appendChild(statusInput);
    }

    // Submit the form
    form.submit();
};

function quickSearch() {
    const searchInput = document.getElementById('quickSearch');
    const query = cleanSearchInput(searchInput.value);
    const resultsDiv = document.getElementById('searchResults');
    const countSpan = document.getElementById('resultsCount');
    
    // Vérifier la longueur minimale de recherche (au moins 3 caractères pour les recherches partielles)
    if (query.length < 3) {
        if (query.length === 0) {
            resultsDiv.innerHTML = `
                <div class="text-center py-5">
                    <i class="fas fa-search fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Recherche de véhicules</h5>
                    <p class="text-muted">Saisissez un terme de recherche pour commencer</p>
                </div>
            `;
        } else {
            resultsDiv.innerHTML = `
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Veuillez saisir au moins 3 caractères
                </div>
            `;
        }
        countSpan.textContent = '0';
        return;
    }
    
    // Afficher un indicateur de chargement
    resultsDiv.innerHTML = `
        <div class="text-center my-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Chargement...</span>
            </div>
            <p class="mt-2">Recherche en cours pour : <strong>${query}</strong></p>
        </div>
    `;
    
    // Effectuer la recherche via AJAX avec gestion d'erreur
    fetch(routeUrl, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ 
            query: query,
            // Ajouter un timestamp pour éviter le cache du navigateur
            _token: document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            displayResults(data.vehicles);
            countSpan.textContent = data.count;
            
            // Afficher un message de succès
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-success alert-dismissible fade show';
            alertDiv.innerHTML = `
                <i class="fas fa-check-circle me-2"></i>
                ${data.count} résultat(s) trouvé(s) pour "${query}"
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            `;
            resultsDiv.prepend(alertDiv);
        } else {
            throw new Error(data.message || 'Erreur lors de la recherche');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        resultsDiv.innerHTML = `
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i>
                Une erreur est survenue lors de la recherche: ${error.message}
            </div>
        `;
        countSpan.textContent = '0';
    });
}

// Fonction pour filtrer par statut
function filterByStatus(status) {
    const resultsDiv = document.getElementById('searchResults');
    const countSpan = document.getElementById('resultsCount');
    
    // Afficher un indicateur de chargement
    resultsDiv.innerHTML = `
        <div class="text-center my-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Chargement...</span>
            </div>
            <p class="mt-2">Filtrage en cours...</p>
        </div>`;
    
    // Envoyer la requête de filtrage
    fetch('{{ route("bureau.filter.by.status") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ status: status })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            displayResults(data.vehicles);
            if (countSpan) countSpan.textContent = data.count;
            
            // Afficher un message de succès
            const alertDiv = document.createElement('div');
            alertDiv.className = 'alert alert-info alert-dismissible fade show';
            alertDiv.innerHTML = `
                <i class="fas fa-info-circle me-2"></i>
                ${data.message || 'Filtrage réussi'}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            `;
            resultsDiv.prepend(alertDiv);
        } else {
            throw new Error(data.message || 'Erreur lors du filtrage');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        showError(resultsDiv, `Erreur lors du filtrage: ${error.message}`);
    });
}

// Initialiser l'application quand le DOM est chargé
document.addEventListener('DOMContentLoaded', function() {
    // Remplacer les gestionnaires onclick par des écouteurs d'événements
    const searchBtn = document.querySelector('button[onclick*="quickSearch"]');
    if (searchBtn) {
        searchBtn.addEventListener('click', quickSearch);
        searchBtn.removeAttribute('onclick');
    }
    
    // Remplacer les gestionnaires de filtres
    document.querySelectorAll('button[onclick*="filterByStatus"]').forEach(btn => {
        const status = btn.getAttribute('onclick').match(/'([^']+)'/)[1];
        btn.addEventListener('click', () => filterByStatus(status));
        btn.removeAttribute('onclick');
    });
    
    // Remplacer le gestionnaire de recherche avancée
    const advancedSearchBtn = document.querySelector('button[onclick*="showAdvancedSearch"]');
    if (advancedSearchBtn) {
        advancedSearchBtn.addEventListener('click', showAdvancedSearch);
        advancedSearchBtn.removeAttribute('onclick');
    }
    
    // Gestion de la recherche à la volée
    const quickSearchInput = document.getElementById('quickSearch');
    if (quickSearchInput) {
        let searchTimeout;
        
        quickSearchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const query = this.value.trim();
            
            if (query.length >= 3) {
                searchTimeout = setTimeout(() => {
                    quickSearch();
                }, 500);
            }
        });
        
        quickSearchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                quickSearch();
            }
        });
    }

    // Fonction utilitaire pour afficher un indicateur de chargement
    function showLoadingIndicator(element, message = 'Chargement...') {
        if (element) {
            element.innerHTML = `
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">${message}</span>
                    </div>
                    <p class="mt-2">${message}</p>
                </div>
            `;
        }
        return element;
    }

    // Fonction utilitaire pour afficher une erreur
    function showError(element, message) {
        if (element) {
            element.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    ${message}
                </div>
            `;
        }
    }

    // Fonction pour effectuer une recherche
    function performSearch(searchParams, targetElement) {
        const resultsDiv = targetElement || document.getElementById('searchResults');
        const routeUrl = '{{ route("bureau.search.vehicle") }}';
        const resultsContainer = document.getElementById('searchResultsContainer');
        const resultsBody = document.getElementById('resultsBody');
        const resultsCount = document.getElementById('resultsCount');
        
        console.log('Performing search with params:', Object.fromEntries(searchParams));
        
        // Show loading state
        if (resultsContainer) resultsContainer.style.display = 'block';
        if (resultsBody) {
            resultsBody.innerHTML = `
                <tr>
                    <td colspan="5" class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                        <p class="mt-2">Recherche en cours...</p>
                    </td>
                </tr>
            `;
        }
        
        // Make the API request
        fetch(routeUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            },
            body: JSON.stringify(Object.fromEntries(searchParams)),
            credentials: 'same-origin'
        })
        .then(async response => {
            // First get the response text
            const responseText = await response.text();
            console.log('Raw response:', responseText);
            
            // Try to parse as JSON
            try {
                const data = JSON.parse(responseText);
                console.log('Parsed response:', data);
                
                if (data.vehicles) {
                    displayResults(data.vehicles);
                    if (resultsCount) {
                        resultsCount.textContent = `${data.count || data.vehicles.length} résultat(s) trouvé(s)`;
                    }
                } else {
                    throw new Error('Format de réponse inattendu');
                }
            } catch (e) {
                console.error('Error parsing JSON:', e);
                throw new Error('Erreur lors de l\'analyse de la réponse du serveur');
            }
        })
        .then(async response => {
            const data = await response.json();
            if (!response.ok) {
                throw new Error(data.message || 'Erreur lors de la recherche');
            }
            return data;
        })
        .then(data => {
            console.log('Search results:', data);
            if (data.success && data.vehicles) {
                displayResults(data.vehicles);
                if (resultsCount) {
                    resultsCount.textContent = `${data.count || 0} résultat(s) trouvé(s)`;
                }
            } else {
                throw new Error(data.message || 'Aucun résultat trouvé');
            }
        })
        .catch(error => {
            console.error('Search error:', error);
            if (resultsBody) {
                resultsBody.innerHTML = `
                    <tr>
                        <td colspan="7" class="text-center py-4 text-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            ${error.message || 'Une erreur est survenue lors de la recherche'}
                        </td>
                    </tr>
                `;
            }
            if (resultsCount) {
                resultsCount.textContent = 'Erreur de recherche';
            }
        });
        
        // Convert URLSearchParams to a plain object
        const params = {};
        for (let [key, value] of searchParams.entries()) {
            params[key] = value;
        }
        
        // Make sure we're sending proper JSON data
        const requestBody = JSON.stringify(params);
        
        console.log('Sending request to:', routeUrl);
        console.log('Request body:', requestBody);
        
        // Add request timeout
        const controller = new AbortController();
        const timeoutId = setTimeout(() => controller.abort(), 30000); // 30 second timeout
        
        fetch(routeUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                'X-Request-ID': 'search-' + Date.now()
            },
            body: requestBody,
            credentials: 'same-origin',
            signal: controller.signal
        })
        .then(async response => {
            // Clear the timeout as the request completed
            clearTimeout(timeoutId);
            
            console.log('Response status:', response.status, response.statusText);
            const responseText = await response.text();
            console.log('Raw response:', responseText);
            
            if (!response.ok) {
                throw new Error(`Erreur réseau: ${response.status} ${response.statusText}`);
            }
            
            try {
                const data = JSON.parse(responseText);
                console.log('Search response:', data);
                
                if (data.success) {
                    // Check if we have the expected data structure
                    if (data.vehicles) {
                        displayResults(data.vehicles);
                    } else if (data.data) {
                        // Handle case where data is nested under 'data' key
                        displayResults(data.data);
                    } else {
                        // If no vehicles array is found, try to use the root object as an array
                        displayResults(Array.isArray(data) ? data : [data]);
                    }
                } else {
                    throw new Error(data.message || 'Erreur lors de la recherche');
                }
            } catch (e) {
                console.error('Failed to parse JSON response:', e);
                console.error('Response text:', responseText);
                throw new Error('Réponse invalide du serveur');
            }
        })
        .catch(error => {
            // Clear the timeout in case it's still pending
            if (timeoutId) clearTimeout(timeoutId);
            
            console.error('Erreur détaillée:', {
                message: error.message,
                name: error.name,
                stack: error.stack
            });
            
            const resultsBody = document.getElementById('resultsBody');
            if (resultsBody) {
                let errorMessage = error.message;
                
                // Handle specific error cases
                if (error.name === 'AbortError' || error.message.includes('aborted')) {
                    errorMessage = 'La recherche a pris trop de temps. Veuillez réessayer avec des critères plus spécifiques.';
                } else if (error.message.includes('NetworkError') || error.message.includes('Failed to fetch')) {
                    errorMessage = 'Erreur de connexion au serveur. Veuillez vérifier votre connexion internet.';
                } else if (error.message.includes('500')) {
                    errorMessage = 'Erreur interne du serveur. Veuillez réessayer plus tard.';
                } else if (error.message.includes('404')) {
                    errorMessage = 'Service introuvable. Veuillez contacter l\'administrateur.';
                } else if (error.message.includes('422')) {
                    errorMessage = 'Données de recherche invalides. Veuillez vérifier vos critères.';
                }
                
                resultsBody.innerHTML = `
                    <tr>
                        <td colspan="7" class="text-center text-danger py-4">
                            <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                            <h5 class="mb-2">Erreur lors de la recherche</h5>
                            <p class="text-muted">${errorMessage}</p>
                            <button class="btn btn-sm btn-outline-secondary mt-2" onclick="window.location.reload()">
                                <i class="fas fa-sync-alt me-1"></i> Réessayer
                            </button>
                        </td>
                    </tr>
                `;
            }
        });
    }

    // Fonction pour formater la date
    function formatDate(dateString) {
        if (!dateString) return 'N/A';
        const options = { year: 'numeric', month: '2-digit', day: '2-digit', hour: '2-digit', minute: '2-digit' };
        return new Date(dateString).toLocaleDateString('fr-FR', options);
    }

    // Fonction pour obtenir la classe CSS en fonction du statut
    function getStatusBadgeClass(status) {
        const statusClasses = {
            'en_stock': 'bg-success',
            'destocke': 'bg-warning text-dark',
            'en_entretien': 'bg-info',
            'default': 'bg-secondary'
        };
        return statusClasses[status] || statusClasses['default'];
    }

    // Fonction pour obtenir le libellé du statut
    function getStatusLabel(status) {
        const statusLabels = {
            'en_stock': 'En Stock',
            'destocke': 'Destocké',
            'en_entretien': 'En Entretien',
            'default': 'Inconnu'
        };
        return statusLabels[status] || statusLabels['default'];
    }

    // Fonction pour afficher les résultats de la recherche
    function displayResults(vehicles) {
        const resultsBody = document.getElementById('resultsBody');
        const resultsContainer = document.getElementById('searchResultsContainer');
        const resultsCount = document.getElementById('resultsCount');
        const searchMessage = document.getElementById('searchMessage');
        
        // Clear previous results
        resultsBody.innerHTML = '';
        
        if (!vehicles || vehicles.length === 0) {
            searchMessage.textContent = 'Aucun véhicule trouvé';
            resultsContainer.style.display = 'none';
            return;
        }
        
        // Update results count
        resultsCount.textContent = vehicles.length;
        searchMessage.textContent = `${vehicles.length} véhicule(s) trouvé(s)`;
        
        // Populate results table
        vehicles.forEach(vehicle => {
            const row = document.createElement('tr');
            const hasTyres = vehicle.tyres && vehicle.tyres.length > 0;
            const firstTyre = hasTyres ? vehicle.tyres[0] : null;
            
            row.innerHTML = `
                <td>${vehicle.chassis_number || 'N/A'}</td>
                <td>${vehicle.registration_number || 'N/A'}</td>
                <td>
                    <strong>${vehicle.brand || 'N/A'}</strong><br>
                    <small class="text-muted">${vehicle.model || ''}</small>
                </td>
                <td>
                    ${vehicle.owner_first_name || ''} ${vehicle.owner_last_name || 'N/A'}<br>
                    <small class="text-muted">${vehicle.owner_phone || ''}</small>
                </td>
                <td>${hasTyres ? firstTyre.equipment_type : 'Aucun pneu'}</td>
                <td>
                    <span class="badge ${getStatusBadgeClass(vehicle.status)}">
                        ${getStatusLabel(vehicle.status)}
                    </span>
                </td>
                <td>
                    <button class="btn btn-sm btn-outline-primary" onclick="showVehicleDetails(${vehicle.id})">
                        <i class="fas fa-eye"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-secondary" onclick="showVehicleHistory(${vehicle.id})">
                        <i class="fas fa-history"></i>
                    </button>
                </td>
            `;
            
            resultsBody.appendChild(row);
        });
        
        // Show results container
        resultsContainer.style.display = 'block';
    }

    // Fonction pour effectuer une recherche rapide
    function quickSearch() {
        console.log('quickSearch function called');
        const searchInput = document.getElementById('quickSearch');
        const statusFilter = document.getElementById('statusFilter');
        
        if (!searchInput) {
            console.error('Search input element not found');
            return;
        }
        
        const query = searchInput.value.trim();
        const status = statusFilter ? statusFilter.value : '';
        
        // Build search parameters
        const searchParams = new URLSearchParams();
        if (query) searchParams.append('query', query);
        if (status) searchParams.append('status', status);
        
        console.log('Search parameters:', {
            query,
            status,
            params: Object.fromEntries(searchParams)
        });
        
        // Show loading state
        const resultsContainer = document.getElementById('searchResultsContainer');
        const resultsBody = document.getElementById('resultsBody');
        
        if (resultsContainer) resultsContainer.style.display = 'block';
        if (resultsBody) {
            resultsBody.innerHTML = `
                <tr>
                    <td colspan="7" class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                        <p class="mt-2">Recherche en cours...</p>
                    </td>
                </tr>`;
        }
        
        // Perform search with the searchParams object
        performSearch(searchParams);
    }

    // Initialize event listeners when the DOM is fully loaded
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM fully loaded');
        
        // Set up search button click handler
        const searchButton = document.getElementById('searchButton');
        if (searchButton) {
            searchButton.addEventListener('click', quickSearch);
            console.log('Search button event listener added');
        } else {
            console.error('Search button not found');
        }
        
        // Set up Enter key handler for search input
        const searchInput = document.getElementById('quickSearch');
        if (searchInput) {
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    console.log('Enter key pressed');
                    quickSearch();
                }
            });
        }
        
        // Log element availability for debugging
        console.log('Search elements check:', {
            searchButton: !!document.getElementById('searchButton'),
            searchInput: !!document.getElementById('quickSearch'),
            resultsDiv: !!document.getElementById('searchResults')
        });
    });
    
    // Make quickSearch globally available
    window.quickSearch = quickSearch;

    // Fonction pour filtrer par statut
    function filterByStatus(status) {
        const searchInput = document.getElementById('quickSearch');
        const searchParams = new URLSearchParams();
        
        if (searchInput && searchInput.value.trim()) {
            searchParams.append('query', searchInput.value.trim());
        }
        
        if (status) {
            searchParams.append('status', status);
            // Update the status filter dropdown
            const statusFilter = document.getElementById('statusFilter');
            if (statusFilter) {
                statusFilter.value = status;
            }
        }
        
        // Perform search with the status filter
        performSearch(searchParams);
    }
    
    // Initialize event listeners when the DOM is fully loaded
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM fully loaded');
        
        // Set up search button click handler
        const searchButton = document.getElementById('searchButton');
        if (searchButton) {
            searchButton.addEventListener('click', quickSearch);
            console.log('Search button event listener added');
        } else {
            console.error('Search button not found');
        }
        
        // Set up Enter key handler for search input
        const searchInput = document.getElementById('quickSearch');
        if (searchInput) {
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    console.log('Enter key pressed');
                    quickSearch();
                }
            });
        }
        
        // Log element availability for debugging
        console.log('Search elements check:', {
            searchButton: !!document.getElementById('searchButton'),
            searchInput: !!document.getElementById('quickSearch'),
            resultsDiv: !!document.getElementById('searchResults')
        });
    });
    
    // Make quickSearch globally available
    window.quickSearch = quickSearch;
    
    // Function to show vehicle details
    function showVehicleDetails(vehicleId) {
        console.log('Showing details for vehicle:', vehicleId);
        // Implement vehicle details modal or page navigation
        alert(`Afficher les détails du véhicule ID: ${vehicleId}`);
    }
    
    // Function to show vehicle history
    function showVehicleHistory(vehicleId) {
        console.log('Showing history for vehicle:', vehicleId);
        // Implement vehicle history modal or page navigation
        alert(`Afficher l'historique du véhicule ID: ${vehicleId}`);
    }
    
    // Function to show advanced search
    function showAdvancedSearch() {
        const modalElement = document.getElementById('advancedSearchModal');
        if (modalElement) {
            const modal = new bootstrap.Modal(modalElement);
            modal.show();
        } else {
            console.warn('Advanced search modal element not found');
            alert('Fonction de recherche avancée non disponible');
        }
    }
    
    // Function to handle advanced search form submission
    function advancedSearch(event) {
        event.preventDefault();
        
        const form = document.getElementById('advancedSearchForm');
        if (!form) return;
        
        const formData = new FormData(form);
        const searchParams = new URLSearchParams();
        
        // Add form data to search parameters
        for (let [key, value] of formData.entries()) {
            if (value) {
                searchParams.append(key, value);
            }
        }
        
        // Close the modal
        const modal = bootstrap.Modal.getInstance(document.getElementById('advancedSearchModal'));
        if (modal) {
            modal.hide();
        }
        
        // Perform search with advanced parameters
        performSearch(searchParams);
    }
    
    // Function to show error messages
    function showError(element, message) {
        if (!element) return;
        
        const errorDiv = document.createElement('div');
        errorDiv.className = 'alert alert-danger alert-dismissible fade show';
        errorDiv.innerHTML = `
            <i class="fas fa-exclamation-triangle me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        `;
        
        // Clear previous alerts
        const existingAlerts = element.getElementsByClassName('alert');
        while (existingAlerts[0]) {
            existingAlerts[0].parentNode.removeChild(existingAlerts[0]);
        }
        
        element.prepend(errorDiv);
    }
    
    // Function to show loading indicator
    function showLoadingIndicator(element, message = 'Chargement...') {
        if (!element) return null;
        
        const loadingDiv = document.createElement('div');
        loadingDiv.className = 'text-center py-4';
        loadingDiv.innerHTML = `
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Chargement...</span>
            </div>
            <p class="mt-2">${message}</p>
        `;
        
        element.innerHTML = '';
        element.appendChild(loadingDiv);
        
        return loadingDiv;
    }
            console.error('Élément modal introuvable');
        }
    }

    // Function to reset the search form
    function resetSearchForm() {
        const form = document.getElementById('searchForm');
        if (form) {
            form.reset();
        }
        
        const searchInput = document.getElementById('quickSearch');
        if (searchInput) {
            searchInput.value = '';
        }
        
        const statusFilter = document.getElementById('statusFilter');
        if (statusFilter) {
            statusFilter.value = '';
        }
        
        // Clear the results
        const resultsContainer = document.getElementById('searchResultsContainer');
        if (resultsContainer) {
            resultsContainer.style.display = 'none';
        }
        
        const resultsBody = document.getElementById('resultsBody');
        if (resultsBody) {
            resultsBody.innerHTML = '';
        }
        
        const resultsCount = document.getElementById('resultsCount');
        if (resultsCount) {
            resultsCount.textContent = '0';
        }
        
        const searchMessage = document.getElementById('searchMessage');
        if (searchMessage) {
            searchMessage.textContent = '';
        }
    }
    
    // Function to initialize the page
    function initializePage() {
        // Set up event listeners for filter buttons
        const filterButtons = document.querySelectorAll('.filter-btn');
        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                const status = this.getAttribute('data-status');
                filterByStatus(status);
            });
        });
        
        // Set up reset button
        const resetButton = document.getElementById('resetSearchBtn');
        if (resetButton) {
            resetButton.addEventListener('click', resetSearchForm);
        }
        
        // Set up advanced search form submission
        const advancedSearchForm = document.getElementById('advancedSearchForm');
        if (advancedSearchForm) {
            advancedSearchForm.addEventListener('submit', advancedSearch);
        }
        
        console.log('Page initialization complete');
    }
    
    // Initialize the page when DOM is loaded
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM fully loaded');
        initializePage();
        
        // Set up event listeners for search form
        const searchForm = document.getElementById('searchForm');
        if (searchForm) {
            searchForm.addEventListener('submit', function(e) {
                e.preventDefault();
                quickSearch();
            });
        }
        
        // Set up event listener for status filter change
        const statusFilter = document.getElementById('statusFilter');
        if (statusFilter) {
            statusFilter.addEventListener('change', function() {
                const status = this.value;
                if (status) {
                    filterByStatus(status);
                }
            });
        }
    });
    
    // Make functions globally available
    window.showVehicleDetails = showVehicleDetails;
    window.showVehicleHistory = showVehicleHistory;
    window.showAdvancedSearch = showAdvancedSearch;
    window.advancedSearch = advancedSearch;
    window.resetSearchForm = resetSearchForm;
    window.filterByStatus = filterByStatus;
    window.quickSearch = quickSearch;
    window.showVehicleDetails = showVehicleDetails;
    
    // Function to show vehicle details in a modal
    function showVehicleDetails(vehicleId) {
        if (!vehicleId) {
            console.error('No vehicle ID provided');
            return;
        }
        
        const modal = new bootstrap.Modal(document.getElementById('vehicleDetailsModal'));
        const modalBody = document.getElementById('vehicleDetailsBody');
        const modalTitle = document.getElementById('vehicleDetailsModalLabel');
        
        // Show loading state
        modalBody.innerHTML = `
            <div class="text-center py-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Chargement...</span>
                </div>
                <p class="mt-2">Chargement des détails du véhicule...</p>
            </div>
        `;
        
        // Show the modal
        modal.show();
        
        // Fetch vehicle details
        fetch(`/bureau/vehicle/${vehicleId}/details`, {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
            },
            credentials: 'same-origin'
        })
        .then(response => {
            if (!response.ok) {
                throw new Error(`Erreur HTTP: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (data.success && data.vehicle) {
                const vehicle = data.vehicle;
                
                // Update modal title
                modalTitle.textContent = `Détails du véhicule #${vehicleId}`;
                
                // Format the vehicle details
                const formattedDetails = `
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Informations générales</h5>
                            <table class="table table-sm">
                                <tr>
                                    <th>N° de châssis:</th>
                                    <td>${vehicle.chassis_number || 'N/A'}</td>
                                </tr>
                                <tr>
                                    <th>Immatriculation:</th>
                                    <td>${vehicle.registration_number || 'N/A'}</td>
                                </tr>
                                <tr>
                                    <th>Marque/Modèle:</th>
                                    <td>${vehicle.brand || ''} ${vehicle.model || ''}</td>
                                </tr>
                                <tr>
                                    <th>Année:</th>
                                    <td>${vehicle.year || 'N/A'}</td>
                                </tr>
                                <tr>
                                    <th>Kilométrage:</th>
                                    <td>${vehicle.mileage ? vehicle.mileage.toLocaleString() + ' km' : 'N/A'}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5>Propriétaire</h5>
                            <table class="table table-sm">
                                <tr>
                                    <th>Nom:</th>
                                    <td>${vehicle.owner_last_name || 'N/A'}</td>
                                </tr>
                                <tr>
                                    <th>Prénom:</th>
                                    <td>${vehicle.owner_first_name || 'N/A'}</td>
                                </tr>
                                <tr>
                                    <th>Téléphone:</th>
                                    <td>${vehicle.owner_phone || 'N/A'}</td>
                                </tr>
                                <tr>
                                    <th>Email:</th>
                                    <td>${vehicle.owner_email || 'N/A'}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <h5>Pneus</h5>
                            ${vehicle.tyres && vehicle.tyres.length > 0 ? 
                                this.renderTyresTable(vehicle.tyres) : 
                                '<p class="text-muted">Aucun pneu associé à ce véhicule.</p>'}
                        </div>
                    </div>
                    <div class="row mt-3">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <button class="btn btn-outline-secondary" onclick="showVehicleHistory(${vehicleId})">
                                    <i class="fas fa-history me-1"></i> Voir l'historique
                                </button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                    <i class="fas fa-times me-1"></i> Fermer
                                </button>
                            </div>
                        </div>
                    </div>
                `;
                
                modalBody.innerHTML = formattedDetails;
            } else {
                throw new Error(data.message || 'Erreur lors du chargement des détails du véhicule');
            }
        })
        .catch(error => {
            console.error('Erreur lors du chargement des détails du véhicule:', error);
            modalBody.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Une erreur est survenue lors du chargement des détails du véhicule.
                    <p class="mt-2 mb-0 text-muted">${error.message}</p>
                </div>
                <div class="text-end">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i> Fermer
                    </button>
                </div>
            `;
        });
    }
    
    // Helper function to render tyres table
    function renderTyresTable(tyres) {
        if (!tyres || tyres.length === 0) return '<p class="text-muted">Aucun pneu trouvé.</p>';
        
        const statusConfig = {
            'en_stock': { class: 'success', icon: 'box', text: 'En Stock' },
            'en_utilisation': { class: 'primary', icon: 'truck', text: 'En Utilisation' },
            'hors_service': { class: 'danger', icon: 'ban', text: 'Hors Service' },
            'en_entretien': { class: 'info', icon: 'tools', text: 'En Entretien' },
            'inconnu': { class: 'secondary', icon: 'question-circle', text: 'Inconnu' }
        };
        
        let tableHtml = `
            <div class="table-responsive">
                <table class="table table-sm table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Référence</th>
                            <th>Type</th>
                            <th>Marque</th>
                            <th>Dimensions</th>
                            <th>État</th>
                            <th>Localisation</th>
                        </tr>
                    </thead>
                    <tbody>
        `;
        
        tyres.forEach(tyre => {
            const status = tyre.status || 'inconnu';
            const statusInfo = statusConfig[status] || statusConfig.inconnu;
            const location = tyre.locker ? 
                `Casier ${tyre.locker.reference || 'N/A'}` : 'Non assigné';
            
            tableHtml += `
                <tr>
                    <td>${tyre.reference || 'N/A'}</td>
                    <td>${tyre.type || 'N/A'}</td>
                    <td>${tyre.brand || 'N/A'}</td>
                    <td>${tyre.dimensions || 'N/A'}</td>
                    <td>
                        <span class="badge bg-${statusInfo.class}">
                            <i class="fas fa-${statusInfo.icon} me-1"></i>
                            ${statusInfo.text}
                        </span>
                    </td>
                    <td>${location}</td>
                </tr>
            `;
        });
        
        tableHtml += `
                    </tbody>
                </table>
            </div>
        `;
        
        return tableHtml;
    }
    
    // Helper functions for status handling
    function getStatusClass(status) {
        const statusMap = {
            'en_stock': 'success',
            'en_utilisation': 'primary',
            'hors_service': 'danger',
            'en_entretien': 'warning',
            'inconnu': 'secondary'
        };
        return statusMap[status] || 'secondary';
    }

    function getStatusText(status) {
        const statusMap = {
            'en_stock': 'En Stock',
            'en_utilisation': 'En Utilisation',
            'hors_service': 'Hors Service',
            'en_entretien': 'En Entretien',
            'inconnu': 'Inconnu'
        };
        return statusMap[status] || status;
    }

    function getStatusIcon(status) {
        const iconMap = {
            'en_stock': 'box',
            'en_utilisation': 'truck',
            'hors_service': 'ban',
            'en_entretien': 'tools',
            'inconnu': 'question-circle'
        };
        return iconMap[status] || 'question-circle';
    }

    // Make functions globally available
    window.getStatusClass = getStatusClass;
    window.getStatusText = getStatusText;
    window.getStatusIcon = getStatusIcon;
    window.renderTyresTable = renderTyresTable;

    function displayResults(vehicles) {
        console.log('Displaying results for vehicles:', vehicles);
        const resultsBody = document.getElementById('resultsBody');
        const resultsContainer = document.getElementById('searchResultsContainer');
        const resultsCount = document.getElementById('resultsCount');
        
        if (!vehicles || vehicles.length === 0) {
            console.log('No vehicles found');
            if (resultsBody) {
                resultsBody.innerHTML = `
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            <i class="fas fa-info-circle me-2"></i>
                            Aucun véhicule trouvé
                        </td>
                    </tr>
                `;
            }
            if (resultsCount) {
                resultsCount.textContent = 'Aucun résultat';
            }
            return;
        }
        
        // Clear previous results
        resultsBody.innerHTML = '';
        
        // Helper function to get status badge HTML
        const getStatusBadge = (status) => {
            const statusConfig = {
                'en_stock': { class: 'success', icon: 'box', text: 'En Stock' },
                'destocke': { class: 'warning', icon: 'box-open', text: 'Destocké' },
                'en_utilisation': { class: 'primary', icon: 'truck', text: 'En Utilisation' },
                'hors_service': { class: 'danger', icon: 'ban', text: 'Hors Service' }
            }[status] || { class: 'secondary', icon: 'question-circle', text: 'Inconnu' };
            
            return `
                <span class="badge bg-${statusConfig.class}">
                    <i class="fas fa-${statusConfig.icon} me-1"></i>
                    ${statusConfig.text}
                </span>
            `;
        };
        
        // Add each vehicle to the table
        vehicles.forEach(vehicle => {
            if (!vehicle) return;
            
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${vehicle.registration_number || 'N/A'}</td>
                <td>${vehicle.brand || ''} ${vehicle.model || ''}</td>
                <td>${vehicle.chassis_number || 'N/A'}</td>
                <td>${getStatusBadge(vehicle.status)}</td>
                <td>
                    <button class="btn btn-sm btn-outline-primary" 
                            onclick="showVehicleDetails(${vehicle.id || 0})">
                        <i class="fas fa-eye me-1"></i> Voir
                    </button>
                </td>
            `;
            
            resultsBody.appendChild(row);
        });
        
        // Make sure the container is visible
        if (resultsContainer) {
            resultsContainer.style.display = 'block';
        }
        
        // Clear previous results
        if (resultsBody) {
            resultsBody.innerHTML = '';
        }
        
        // Process each vehicle
        vehicles.forEach(vehicle => {
            if (!vehicle) return;
            
            const status = vehicle.status || 'inconnu';
            const statusClass = getStatusClass(status);
            const statusText = getStatusText(status);
            const statusIcon = getStatusIcon(status);
            
            // Get owner information
            const ownerName = vehicle.owner_first_name || vehicle.owner_last_name 
                ? `${vehicle.owner_first_name || ''} ${vehicle.owner_last_name || ''}`.trim() 
                : 'N/A';
            
            // Get tire information if available
            let tireInfo = 'Aucun pneu';
            if (vehicle.tyres && vehicle.tyres.length > 0) {
                const tire = vehicle.tyres[0];
                tireInfo = tire.equipment_type || 'Pneu standard';
            }
            
            // Create the table row
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${vehicle.registration_number || 'N/A'}</td>
                <td>${vehicle.brand || ''} ${vehicle.model || ''}</td>
                <td>${vehicle.chassis_number || 'N/A'}</td>
                <td>
                    <span class="badge bg-${statusClass}">
                        <i class="fas fa-${statusIcon} me-1"></i>
                        ${statusText}
                    </span>
                </td>
                <td>
                    <button class="btn btn-sm btn-outline-primary" 
                            onclick="showVehicleDetails(${vehicle.id})">
                        <i class="fas fa-eye me-1"></i> Voir
                    </button>
                </td>
            `;
            
            if (resultsBody) {
                resultsBody.appendChild(row);
            }
        });
        
        // Update results count
        if (resultsCount) {
            resultsCount.textContent = `${vehicles.length} résultat(s) trouvé(s)`;
        }
            const chassisDisplay = vehicle.chassis_number ? 
                `<span class="text-monospace">${vehicle.chassis_number.slice(-6)}</span>` : 'N/A';
            
            // Get the first tyre if exists
            const firstTyre = hasTyres ? vehicle.tyres[0] : null;
            
            html += `
                <tr class="vehicle-row align-top" data-vehicle-id="${vehicle.id}">
                    <td class="border-end">
                        <div class="d-flex align-items-start">
                            <div class="me-3 text-center" style="min-width: 40px;">
                                <i class="fas fa-car-alt fa-2x text-${statusConfig.class}" style="opacity: 0.8;"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">${vehicle.brand || 'Marque inconnue'}</h6>
                                <div class="text-muted small mb-2">${vehicle.model || ''} ${vehicle.class ? `• ${vehicle.class}` : ''}</div>
                                
                                <div class="d-flex flex-wrap gap-2 mb-2">
                                    <span class="badge bg-light text-dark border">
                                        <i class="fas fa-fingerprint text-primary me-1"></i>
                                        ${chassisDisplay}
                                    </span>
                                    ${vehicle.registration_number ? `
                                    <span class="badge bg-light text-dark border">
                                        <i class="fas fa-tag text-success me-1"></i>
                                        ${vehicle.registration_number}
                                    </span>` : ''}
                                    <span class="badge bg-${statusConfig.class} bg-opacity-10 text-${statusConfig.class} border border-${statusConfig.class} border-opacity-25">
                                        <i class="fas fa-${statusConfig.icon} me-1"></i>
                                        ${statusConfig.text}
                                    </span>
                                </div>
                                
                                ${vehicle.owner_first_name || vehicle.owner_last_name ? `
                                <div class="d-flex align-items-center small text-muted mt-2">
                                    <i class="fas fa-user-circle me-2"></i>
                                    <span>${vehicle.owner_first_name || ''} ${vehicle.owner_last_name || ''}</span>
                                </div>` : ''}
                                
                                ${vehicle.owner_phone ? `
                                <div class="d-flex align-items-center small text-muted">
                                    <i class="fas fa-phone-alt me-2"></i>
                                    <a href="tel:${vehicle.owner_phone}" class="text-decoration-none text-muted">
                                        ${vehicle.owner_phone}
                                    </a>
                                </div>` : ''}
                                
                                ${vehicle.owner_email ? `
                                <div class="d-flex align-items-center small text-muted text-truncate" style="max-width: 250px;" title="${vehicle.owner_email}">
                                    <i class="fas fa-envelope me-2"></i>
                                    <a href="mailto:${vehicle.owner_email}" class="text-decoration-none text-muted">
                                        ${vehicle.owner_email}
                                    </a>
                                </div>` : ''}
                            </div>
                        </div>
                    </td>
                    <td class="border-end">
                        <div class="d-flex flex-column h-100">
                            ${hasTyres ? 
                                vehicle.tyres.map((tyre, index) => {
                                    const tyreType = tyre.equipment_type?.toLowerCase() || '';
                                    const tyreClass = tyreType.includes('hiver') ? 'primary' : 
                                                    tyreType.includes('été') ? 'warning' : 
                                                    tyreType.includes('saison') ? 'success' : 'secondary';
                                    const wearPercentage = calculateWear(tyre);
                                    
                                    return `
                                    <div class="mb-3 ${index > 0 ? 'pt-2 border-top' : ''}">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <span class="badge bg-${tyreClass} bg-opacity-10 text-${tyreClass} border border-${tyreClass} border-opacity-25">
                                                <i class="fas fa-${tyreType.includes('hiver') ? 'snowflake' : 'sun'} me-1"></i>
                                                ${tyre.equipment_type || 'Pneus'}
                                            </span>
                                            <span class="badge bg-light text-dark">
                                                <i class="fas fa-boxes me-1"></i>${tyre.locker?.number || 'N/A'}
                                            </span>
                                        </div>
                                        
                                        <div class="small mb-2">
                                            <div class="d-flex align-items-center mb-1">
                                                <span class="text-muted me-2" style="width: 60px;">Avant:</span>
                                                <span class="fw-medium">${tyre.front_tyres_dimension || '-'}</span>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <span class="text-muted me-2" style="width: 60px;">Arrière:</span>
                                                <span class="fw-medium">${tyre.rear_tyres_dimension || '-'}</span>
                                            </div>
                                        </div>
                                        
                                        <div class="small text-muted d-flex justify-content-between mb-1">
                                            <span>État</span>
                                            <span>${(10 - (wearPercentage/10)).toFixed(1)}/10</span>
                                        </div>
                                        <div class="progress mb-2" style="height: 6px;">
                                            <div class="progress-bar bg-${wearPercentage > 70 ? 'danger' : wearPercentage > 40 ? 'warning' : 'success'}" 
                                                 role="progressbar" 
                                                 style="width: ${wearPercentage}%" 
                                                 aria-valuenow="${wearPercentage}" 
                                                 aria-valuemin="0" 
                                                 aria-valuemax="100">
                                            </div>
                                        </div>
                                        
                                        ${tyre.locker?.location ? `
                                        <div class="small text-muted d-flex align-items-center">
                                            <i class="fas fa-map-marker-alt me-1"></i>
                                            <span>${tyre.locker.location}</span>
                                        </div>` : ''}
                                        
                                        ${tyre.stored_at ? `
                                        <div class="small text-muted d-flex align-items-center">
                                            <i class="far fa-calendar-alt me-1"></i>
                                            Stocké le ${formatDate(tyre.stored_at)}
                                        </div>` : ''}
                                    </div>`;
                                }).join('')
                                : `
                                <div class="alert alert-warning py-2 mb-0">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    Aucun pneu enregistré
                                </div>`
                            }
                        </div>
                    </td>
                    <td>
                        ${hasTyres ? 
                            vehicle.tyres.map(tyre => {
                                const wearPercentage = calculateWear(tyre);
                                const tyreType = tyre.equipment_type?.toLowerCase() || '';
                                const tyreClass = tyreType.includes('hiver') ? 'primary' : 
                                                tyreType.includes('été') ? 'warning' : 
                                                tyreType.includes('saison') ? 'success' : 'secondary';
                                
                                return `
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="badge bg-${tyreClass} text-white">
                                            <i class="fas fa-${tyreType.includes('hiver') ? 'snowflake' : 'sun'} me-1"></i>
                                            ${tyre.equipment_type || 'Pneus'}
                                        </span>
                                        <span class="badge bg-light text-dark">
                                            <i class="fas fa-boxes me-1"></i>${tyre.locker?.number || 'N/A'}
                                        </span>
                                    </div>
                                    
                                    <div class="d-flex small text-muted mb-1">
                                        <div class="me-3">
                                            <i class="fas fa-tachometer-alt me-1"></i>
                                            <span>Usure: <strong>${wearPercentage}%</strong></span>
                                        </div>
                                        <div>
                                            <i class="fas fa-warehouse me-1"></i>
                                            <span>${tyre.locker?.location || 'Zone inconnue'}</span>
                                        </div>
                                    </div>
                                    
                                    <div class="small mb-2">
                                        <div class="d-flex">
                                            <span class="text-muted me-2" style="width: 30px;">Av:</span>
                                            <span class="fw-medium">${tyre.front_tyres_dimension || '-'}</span>
                                        </div>
                                        <div class="d-flex">
                                            <span class="text-muted me-2" style="width: 30px;">Ar:</span>
                                            <span class="fw-medium">${tyre.rear_tyres_dimension || '-'}</span>
                                        </div>
                                    </div>
                                    
                                    <div class="progress" style="height: 8px;" data-bs-toggle="tooltip" 
                                         title="Niveau d'usure: ${10 - (wearPercentage/10)}/10">
                                        <div class="progress-bar bg-${wearPercentage > 70 ? 'danger' : wearPercentage > 40 ? 'warning' : 'success'}" 
                                             role="progressbar" 
                                             style="width: ${wearPercentage}%" 
                                             aria-valuenow="${wearPercentage}" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100">
                                        </div>
                                    </div>
                                    
                                    ${tyre.stored_at ? `
                                    <div class="small text-muted mt-1">
                                        <i class="far fa-calendar-alt me-1"></i>
                                        Stocké le ${formatDate(tyre.stored_at)}
                                    </div>` : ''}
                                </div>`;
                            }).join('')
                            : `
                            <div class="text-center py-2">
                                <i class="fas fa-exclamation-triangle text-warning mb-2"></i>
                                <div class="small text-muted">Aucun pneu enregistré</div>
                            </div>`
                        }
                    </td>
                    <td class="border-end">
                        ${hasTyres && firstTyre?.stock_movements?.length > 0 ? `
                            <div class="mb-3">
                                <h6 class="small fw-bold text-uppercase text-muted mb-2">Dernier mouvement</h6>
                                <div class="d-flex align-items-start">
                                    <div class="me-2">
                                        <i class="fas fa-${firstTyre.stock_movements[0].type === 'entree' ? 'sign-in-alt text-success' : 'sign-out-alt text-danger'}"></i>
                                    </div>
                                    <div>
                                        <div class="fw-medium">${firstTyre.stock_movements[0].type === 'entree' ? 'Entrée en stock' : 'Sortie de stock'}</div>
                                        <div class="small text-muted">${formatDate(firstTyre.stock_movements[0].movement_date)}</div>
                                        ${firstTyre.stock_movements[0].notes ? `
                                        <div class="small text-muted mt-1">
                                            <i class="far fa-comment-dots me-1"></i>
                                            ${firstTyre.stock_movements[0].notes}
                                        </div>` : ''}
                                        ${firstTyre.stock_movements[0]?.user?.name ? `
                                        <div class="small text-muted">
                                            <i class="fas fa-user-tie me-1"></i>
                                            ${firstTyre.stock_movements[0].user.name}
                                        </div>` : ''}
                                    </div>
                                </div>
                            </div>` : ''
                        }
                        
                        <div class="border-top pt-3">
                            <div class="small text-muted mb-1">Dernière mise à jour</div>
                            <div class="d-flex align-items-center">
                                <i class="far fa-clock me-2 text-muted"></i>
                                <div>
                                    <div>${formatDate(vehicle.updated_at || vehicle.created_at)}</div>
                                    <div class="small text-muted">${formatDate(vehicle.updated_at || vehicle.created_at, 'HH:mm')}</div>
                                </div>
                            </div>
                        </div>
                    </td>
                    <td class="text-end" style="min-width: 120px;">
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="btn btn-outline-primary" 
                                    onclick="showVehicleDetails(${vehicle.id})" 
                                    data-bs-toggle="tooltip" 
                                    title="Voir les détails">
                                <i class="fas fa-eye"></i>
                            </button>
                            <button class="btn btn-outline-info" 
                                    onclick="showVehicleHistory(${vehicle.id})" 
                                    data-bs-toggle="tooltip" 
                                    title="Historique">
                                <i class="fas fa-history"></i>
                            </button>
                            <button class="btn btn-outline-secondary" 
                                    onclick="printVehicleCard(${vehicle.id})" 
                                    data-bs-toggle="tooltip" 
                                    title="Imprimer la fiche">
                                <i class="fas fa-print"></i>
                            </button>
                        </div>
                        
                        <div class="dropdown d-inline-block ms-1">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                                    type="button" 
                                    data-bs-toggle="dropdown" 
                                    aria-expanded="false">
                                <i class="fas fa-ellipsis-v"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a class="dropdown-item" href="#" onclick="editVehicle(${vehicle.id})">
                                        <i class="fas fa-edit me-2"></i>Modifier
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item text-danger" href="#" onclick="deleteVehicle(${vehicle.id})">
                                        <i class="fas fa-trash-alt me-2"></i>Supprimer
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </td>
                </tr>
            `;
        });
        
        html += '</tbody></table></div>';
        resultsDiv.innerHTML = html;
        
        // Initialize tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }
    
    // Export to Excel function
    function exportToExcel() {
        const table = document.getElementById('vehiclesTable');
        const ws = XLSX.utils.table_to_sheet(table);
        const wb = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(wb, ws, 'Vehicules');
        XLSX.writeFile(wb, `vehicules_${new Date().toISOString().split('T')[0]}.xlsx`);
    }
    
    // Print vehicle card
    function printVehicleCard(vehicleId) {
        const printWindow = window.open('', '_blank');
        const vehicleRow = document.querySelector(`tr[data-vehicle-id="${vehicleId}"]`);
        
        if (!vehicleRow) {
            alert('Véhicule non trouvé');
            return;
        }
        
        const printContent = `
            <!DOCTYPE html>
            <html>
            <head>
                <title>Fiche Véhicule #${vehicleId}</title>
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
                <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
                <style>
                    @media print {
                        @page { size: A4; margin: 1cm; }
                        body { font-size: 12pt; }
                        .no-print { display: none !important; }
                        .print-header { margin-bottom: 20px; }
                        .print-section { margin-bottom: 15px; }
                        .print-section h5 { 
                            border-bottom: 1px solid #dee2e6; 
                            padding-bottom: 5px; 
                            margin-top: 15px;
                        }
                    }
                </style>
            </head>
            <body>
                <div class="container">
                    ${vehicleRow.outerHTML}
                </div>
                <script>
                    window.onload = function() { window.print(); };
                </script>
            </body>
            </html>
        `;
        
        printWindow.document.open();
        printWindow.document.write(printContent);
        printWindow.document.close();
    }
    
    // Edit vehicle function
    function editVehicle(vehicleId) {
        // Implement edit functionality
        console.log('Edit vehicle:', vehicleId);
        // You can redirect to edit page or show a modal
        // window.location.href = `/vehicles/${vehicleId}/edit`;
    }
    
    // Delete vehicle function
    function deleteVehicle(vehicleId) {
        if (confirm('Êtes-vous sûr de vouloir supprimer ce véhicule ? Cette action est irréversible.')) {
            // Implement delete functionality
            console.log('Delete vehicle:', vehicleId);
            // Example with fetch:
            /*
            fetch(`/vehicles/${vehicleId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Refresh the list or remove the row
                    document.querySelector(`tr[data-vehicle-id="${vehicleId}"]`).remove();
                } else {
                    alert('Erreur lors de la suppression du véhicule');
                }
            });
            */
        }
    }

    function scanQR() {
        const qrData = document.getElementById('qrData').value;
        const resultDiv = document.getElementById('scanResult');
        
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
                        <h6>Pneu trouvé !</h6>
                        <p><strong>Véhicule:</strong> ${data.vehicle.chassis_number}</p>
                        <p><strong>Propriétaire:</strong> ${data.vehicle.owner_first_name} ${data.vehicle.owner_last_name}</p>
                        <p><strong>Équipement:</strong> ${data.tyre.equipment_type}</p>
                        <p><strong>Casier:</strong> ${data.locker ? data.locker.number : 'Hors casier'}</p>
                        <p><strong>Statut:</strong> ${data.tyre.status}</p>
                        <button class="btn btn-sm btn-primary mt-2" onclick="showVehicleDetails(${data.vehicle.id})">
                            Voir les détails du véhicule
                        </button>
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

    function showVehicleDetails(vehicleId) {
        const modalBody = document.getElementById('vehicleDetailsBody');
        modalBody.innerHTML = '<div class="text-center"><i class="fas fa-spinner fa-spin fa-2x"></i></div>';
        
        const modal = new bootstrap.Modal(document.getElementById('vehicleDetailsModal'));
        modal.show();
        
        fetch(`{{ url('bureau/vehicle') }}/${vehicleId}/details`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const vehicle = data.vehicle;
                    modalBody.innerHTML = `
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Informations Véhicule</h6>
                                <p><strong>Châssis:</strong> ${vehicle.chassis_number}</p>
                                <p><strong>Immatriculation:</strong> ${vehicle.registration_number || 'N/A'}</p>
                                <p><strong>Marque:</strong> ${vehicle.brand}</p>
                                <p><strong>Modèle:</strong> ${vehicle.model}</p>
                                <p><strong>Classe:</strong> ${vehicle.class || 'N/A'}</p>
                                <p><strong>Statut:</strong> <span class="badge bg-${vehicle.status === 'en_stock' ? 'success' : 'warning'}">${vehicle.status}</span></p>
                            </div>
                            <div class="col-md-6">
                                <h6>Informations Propriétaire</h6>
                                <p><strong>Nom:</strong> ${vehicle.owner_first_name} ${vehicle.owner_last_name}</p>
                                <p><strong>Téléphone:</strong> ${vehicle.owner_phone || 'N/A'}</p>
                                <p><strong>Email:</strong> ${vehicle.owner_email || 'N/A'}</p>
                                <p><strong>Date création:</strong> ${new Date(vehicle.created_at).toLocaleDateString()}</p>
                            </div>
                        </div>
                        <hr>
                        <h6>Pneus en Stock (${vehicle.tyres.length})</h6>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Équipement</th>
                                        <th>Pneus Avant</th>
                                        <th>Pneus Arrière</th>
                                        <th>Jantes</th>
                                        <th>Casier</th>
                                        <th>Usure Moy.</th>
                                        <th>Date Stockage</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${vehicle.tyres.map(tyre => `
                                        <tr>
                                            <td>${tyre.equipment_type}</td>
                                            <td>${tyre.front_tyres_dimension || 'N/A'}</td>
                                            <td>${tyre.rear_tyres_dimension || 'N/A'}</td>
                                            <td>${tyre.wheels_type || 'N/A'}</td>
                                            <td>${tyre.locker ? tyre.locker.number : 'Hors casier'}</td>
                                            <td>${tyre.average_wear}/10</td>
                                            <td>${tyre.stored_at ? new Date(tyre.stored_at).toLocaleDateString() : 'N/A'}</td>
                                        </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                        </div>
                    `;
                } else {
                    modalBody.innerHTML = '<div class="alert alert-danger">Erreur lors du chargement des détails.</div>';
                }
            })
            .catch(error => {
                modalBody.innerHTML = '<div class="alert alert-danger">Erreur lors du chargement des détails.</div>';
            });
    }

    function showVehicleHistory(vehicleId) {
        // Rediriger vers une nouvelle page ou ouvrir un modal pour l'historique
        window.open(`{{ route('bureau.vehicle.history', '') }}/${vehicleId}`, '_blank');
    }

// Fonction utilitaire pour le debounce
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Initialiser les écouteurs d'événements après le chargement du DOM
document.addEventListener('DOMContentLoaded', function() {
    // Gestion de la recherche avec debounce (500ms)
    const quickSearchInput = document.getElementById('quickSearch');
    const searchButton = document.querySelector('button[onclick="quickSearch()"]');
    
    // Débounce la fonction de recherche pour éviter les appels trop fréquents
    const debouncedSearch = debounce(quickSearch, 500);
    
    // Recherche au clic sur le bouton
    if (searchButton) {
        searchButton.addEventListener('click', quickSearch);
    }
    
    // Recherche à la frappe avec debounce
    if (quickSearchInput) {
        quickSearchInput.addEventListener('input', function() {
            // Ne déclencher la recherche que si plus de 2 caractères
            if (this.value.trim().length >= 3) {
                debouncedSearch();
            } else if (this.value.trim().length === 0) {
                // Réinitialiser l'affichage si le champ est vide
                const resultsDiv = document.getElementById('searchResults');
                const countSpan = document.getElementById('resultsCount');
                resultsDiv.innerHTML = `
                    <div class="text-center py-5">
                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Recherche de véhicules</h5>
                        <p class="text-muted">Saisissez un terme de recherche pour commencer</p>
                    </div>
                `;
                countSpan.textContent = '0';
            }
        });
        
        // Recherche avec la touche Entrée
        quickSearchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && this.value.trim().length > 0) {
                quickSearch();
            }
        });
    }
    
    // Remplacer les gestionnaires onclick par des écouteurs d'événements
    const searchBtn = document.querySelector('button[onclick*="quickSearch"]');
    if (searchBtn) {
        searchBtn.onclick = quickSearch;
        searchBtn.removeAttribute('onclick');
    }
    
    // Remplacer les gestionnaires de filtres
    document.querySelectorAll('button[onclick*="filterByStatus"]').forEach(btn => {
        const status = btn.getAttribute('onclick').match(/'([^']+)'/)[1];
        btn.onclick = () => filterByStatus(status);
        btn.removeAttribute('onclick');
    });
    
    // Remplacer le gestionnaire de recherche avancée
    const advancedSearchBtn = document.querySelector('button[onclick*="showAdvancedSearch"]');
    if (advancedSearchBtn) {
        advancedSearchBtn.onclick = showAdvancedSearch;
        advancedSearchBtn.removeAttribute('onclick');
    }
    
    if (quickSearchInput) {
        // Recherche automatique lors de la saisie (avec délai)
        quickSearchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const query = this.value.trim();
            
            if (query.length >= 3) {
                searchTimeout = setTimeout(() => {
                    quickSearch();
                }, 500);
            }
        });

        // Recherche avec Entrée
        quickSearchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                quickSearch();
            }
        });
    }
});

// Exposer les fonctions globalement
window.quickSearch = quickSearch;
window.filterByStatus = filterByStatus;
window.showAdvancedSearch = showAdvancedSearch;
window.showVehicleDetails = showVehicleDetails;
window.showVehicleHistory = showVehicleHistory;
window.showLoadingIndicator = showLoadingIndicator;
window.showError = showError;
window.performSearch = performSearch;

// Fonction pour afficher les détails d'un véhicule
function showVehicleDetails(vehicleId) {
    const modal = new bootstrap.Modal(document.getElementById('vehicleDetailsModal'));
    const modalBody = document.getElementById('vehicleDetailsBody');
    
    // Afficher un indicateur de chargement
    modalBody.innerHTML = `
        <div class="text-center my-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Chargement...</span>
            </div>
            <p class="mt-2">Chargement des détails du véhicule...</p>
        </div>
    `;
    
    // Charger les détails du véhicule via AJAX
    fetch(`/bureau/vehicles/${vehicleId}/details`, {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Mettre à jour le contenu du modal avec les détails du véhicule
            modalBody.innerHTML = `
                <div class="row">
                    <div class="col-md-6">
                        <h5>Informations du véhicule</h5>
                        <p><strong>Marque:</strong> ${data.vehicle.brand || 'N/A'}</p>
                        <p><strong>Modèle:</strong> ${data.vehicle.model || 'N/A'}</p>
                        <p><strong>Immatriculation:</strong> ${data.vehicle.registration_number || 'N/A'}</p>
                        <p><strong>N° de châssis:</strong> ${data.vehicle.chassis_number || 'N/A'}</p>
                        <p><strong>Statut:</strong> 
                            <span class="badge bg-${getStatusBadgeClass(data.vehicle.status)}">
                                ${data.vehicle.status || 'Inconnu'}
                            </span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h5>Détails supplémentaires</h5>
                        ${data.vehicle.notes ? `<p><strong>Notes:</strong> ${data.vehicle.notes}</p>` : ''}
                        <p><strong>Date d'ajout:</strong> ${new Date(data.vehicle.created_at).toLocaleDateString()}</p>
                        <p><strong>Dernière mise à jour:</strong> ${new Date(data.vehicle.updated_at).toLocaleDateString()}</p>
                    </div>
                </div>
            `;
        } else {
            throw new Error(data.message || 'Erreur lors du chargement des détails');
        }
    })
    .catch(error => {
        console.error('Erreur:', error);
        modalBody.innerHTML = `
            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle me-2"></i>
                Une erreur est survenue lors du chargement des détails: ${error.message}
            </div>
        `;
    });
    
    // Afficher le modal
    modal.show();
}

// Fonction pour afficher l'historique d'un véhicule
function showVehicleHistory(vehicleId) {
    // Rediriger vers la page d'historique
    window.location.href = `/bureau/vehicles/${vehicleId}/history`;
}

// Fonction pour afficher la recherche avancée
function showAdvancedSearch() {
    const modal = new bootstrap.Modal(document.getElementById('advancedSearchModal'));
    modal.show();
}

// Fonction utilitaire pour obtenir la classe CSS du badge en fonction du statut
function getStatusBadgeClass(status) {
    const statusClasses = {
        'en_stock': 'success',
        'en_utilisation': 'primary',
        'en_reparation': 'warning',
        'hors_service': 'danger'
    };
    return statusClasses[status] || 'secondary';
}

// Initialisation de l'application
initApp();
</script>
@endsection