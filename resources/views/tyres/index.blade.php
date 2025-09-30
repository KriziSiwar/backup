@extends('layouts.app')

@section('title', 'Gestion des Pneus - Gestion du Stock')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-tire me-2"></i>Gestion des Pneus
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <input type="text" class="form-control" placeholder="Rechercher un pneu..." id="searchInput">
        </div>
        <div class="btn-group">
            <a href="{{ route('tyres.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Nouveau Pneu
            </a>
        </div>
    </div>
</div>

<!-- Indicateur de chargement -->
<div id="loadingIndicator" class="text-center py-4" style="display: none;">
    <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Chargement...</span>
    </div>
    <p class="mt-2">Chargement des pneus...</p>
</div>

<!-- Message d'erreur -->
<div id="errorMessage" class="alert alert-danger d-none"></div>

<!-- Statistiques rapides -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between">
                <div>
                    <h3>{{ \App\Models\Tyre::count() }}</h3>
                    <p>Total Pneus</p>
                </div>
                <div class="align-self-center">
                    <i class="fas fa-tire fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between">
                <div>
                    <h3>{{ \App\Models\Tyre::where('status', 'en_stock')->count() }}</h3>
                    <p>En Stock</p>
                </div>
                <div class="align-self-center">
                    <i class="fas fa-box fa-2x text-success"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between">
                <div>
                    <h3>{{ \App\Models\Tyre::where('status', 'destocke')->count() }}</h3>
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
                    <h3>{{ \App\Models\Tyre::where('status', 'archive')->count() }}</h3>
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
                <select class="form-select filter-control" id="filterStatus">
                    <option value="">Tous les statuts</option>
                    <option value="en_stock">En stock</option>
                    <option value="destocke">Destocké</option>
                    <option value="archive">Archivé</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="filterEquipment" class="form-label">Type d'équipement</label>
                <select class="form-select filter-control" id="filterEquipment">
                    <option value="">Tous les types</option>
                    <option value="roues été">Roues été</option>
                    <option value="roues hiver">Roues hiver</option>
                    <option value="roues toute saison">Roues toute saison</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="filterWheelsType" class="form-label">Type de jantes</label>
                <select class="form-select filter-control" id="filterWheelsType">
                    <option value="">Tous les types</option>
                    <option value="alu">Aluminium</option>
                    <option value="acier">Acier</option>
                    <option value="carbone">Carbone</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="filterWear" class="form-label">État d'usure</label>
                <select class="form-select filter-control" id="filterWear">
                    <option value="">Tous les états</option>
                    <option value="excellent">Excellent (8-10)</option>
                    <option value="bon">Bon (6-7)</option>
                    <option value="moyen">Moyen (4-5)</option>
                    <option value="mauvais">Mauvais (1-3)</option>
                </select>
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

<!-- Liste des pneus -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-list me-2"></i>Liste des Pneus
        </h5>
        <div class="text-muted small" id="tyresCount">
            {{ count($tyres ?? []) }} pneu(s) trouvé(s)
        </div>
    </div>
    <div class="card-body p-0">
        <!-- Le contenu sera chargé dynamiquement ici -->
        <div id="tyresTableContainer">
            @include('tyres.partials.tyres_table', ['tyres' => $tyres ?? []])
        </div>
    </div>
</div>

<!-- Modal pour les détails du pneu -->
<div class="modal fade" id="tyreDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-tire me-2"></i>Détails du Pneu
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="tyreDetailsContent">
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
@parent
<script>
    // Vérifier que le DOM est chargé
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Document chargé, initialisation des filtres...');
        
        // Vérifier si jQuery est disponible
        if (typeof jQuery == 'undefined') {
            console.error('jQuery n\'est pas chargé. Assurez-vous que jQuery est inclus avant ce script.');
        }
        
        // Délai pour éviter les appels trop fréquents lors de la saisie
        let filterTimeout;
        const FILTER_DELAY = 300; // 300ms de délai
        
        // Fonction pour récupérer les filtres actuels
        function getFilters() {
            return {
                search: $('#searchInput').val(),
                status: $('#filterStatus').val(),
                equipment: $('#filterEquipment').val(),
                wheels_type: $('#filterWheelsType').val(),
                wear: $('#filterWear').val()
            };
        }
        
        // Fonction pour mettre à jour le nombre de pneus
        function updateTyresCount(count) {
            $('#tyresCount').text(count + ' pneu(s) trouvé(s)');
        }
        
        // Fonction pour appliquer les filtres via AJAX
        function applyFilters() {
            // Annuler le délai précédent s'il existe
            clearTimeout(filterTimeout);
            
            // Masquer le contenu et afficher l'indicateur de chargement
            $('#tyresTableContainer').hide();
            $('#loadingIndicator').show();
            $('#errorMessage').addClass('d-none');
            
            // Démarrer un nouveau délai
            filterTimeout = setTimeout(function() {
                const filters = getFilters();
                console.log('Application des filtres avec les valeurs:', filters);
                
                // Effectuer la requête AJAX
                $.ajax({
                    url: '{{ route("tyres.index") }}',
                    type: 'GET',
                    data: filters,
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            // Mettre à jour le contenu du tableau
                            $('#tyresTableContainer').html(response.html);
                            
                            // Mettre à jour le compteur
                            const count = $(response.html).find('tbody tr:not([style*="display: none"])').length;
                            updateTyresCount(count);
                            
                            // Réinitialiser les tooltips
                            if (typeof bootstrap !== 'undefined') {
                                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                                tooltipTriggerList.map(function (tooltipTriggerEl) {
                                    return new bootstrap.Tooltip(tooltipTriggerEl);
                                });
                            }
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Erreur lors du chargement des pneus:', error);
                        $('#errorMessage')
                            .removeClass('d-none')
                            .text('Une erreur est survenue lors du chargement des pneus. Veuillez réessayer.');
                    },
                    complete: function() {
                        // Masquer l'indicateur de chargement et afficher le contenu
                        $('#loadingIndicator').hide();
                        $('#tyresTableContainer').fadeIn();
                    }
                });
            }, FILTER_DELAY);
        }
        
        function resetFilters() {
            document.getElementById('filterStatus').value = '';
            document.getElementById('filterEquipment').value = '';
            document.getElementById('filterWheelsType').value = '';
            document.getElementById('filterWear').value = '';
            document.getElementById('searchInput').value = '';
            
            const rows = document.querySelectorAll('#tyresTable tbody tr');
            rows.forEach(row => {
                row.style.display = '';
            });
        }
        
        function viewTyre(tyreId) {
            fetch(`/tyres/${tyreId}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/json',
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('tyreDetailsContent').innerHTML = data.html;
                    new bootstrap.Modal(document.getElementById('tyreDetailsModal')).show();
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                alert('Erreur lors du chargement des détails du pneu');
            });
        }
        
        function generateQR(tyreId) {
            window.open(`/tyres/${tyreId}/qr`, '_blank');
        }
        
        function viewHistory(tyreId) {
            window.open(`/stock-movements/tyre/${tyreId}`, '_blank');
        }
        
        // Recherche en temps réel
        document.getElementById('searchInput').addEventListener('input', function() {
            applyFilters();
        });
        
        // Ajouter la classe filter-control aux éléments de filtre
        $('#filterStatus, #filterEquipment, #filterWheelsType, #filterWear').addClass('filter-control');
        
        // Activer les tooltips Bootstrap
        if (typeof bootstrap !== 'undefined') {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        } else {
            console.warn('Bootstrap n\'est pas correctement chargé. Les tooltips ne fonctionneront pas.');
        }
        
        console.log('Filtres initialisés avec succès');
    });
</script>
@endsection