@extends('layouts.app')

@section('title', 'Statistiques Bureau - Gestion du Stock')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-chart-line me-2"></i>Statistiques & Rapports
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <select class="form-select" id="periodSelect">
                <option value="week">Cette semaine</option>
                <option value="month" selected>Ce mois</option>
                <option value="quarter">Ce trimestre</option>
                <option value="year">Cette année</option>
            </select>
        </div>
        <div class="btn-group">
            <button type="button" class="btn btn-outline-primary" onclick="exportReport()">
                <i class="fas fa-download me-1"></i>Exporter
            </button>
            <button type="button" class="btn btn-primary" onclick="refreshData()">
                <i class="fas fa-sync-alt me-1"></i>Actualiser
            </button>
        </div>
    </div>
</div>

<!-- Statistiques générales -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between">
                <div>
                    <h3 id="totalVehicles">0</h3>
                    <p>Véhicules totaux</p>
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
                    <h3 id="vehiclesInStock">0</h3>
                    <p>Véhicules en stock</p>
                </div>
                <div class="align-self-center">
                    <i class="fas fa-warehouse fa-2x text-success"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stats-card">
            <div class="d-flex justify-content-between">
                <div>
                    <h3 id="totalTyres">0</h3>
                    <p>Pneus totaux</p>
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
                    <h3 id="dailyMovements">0</h3>
                    <p>Mouvements du jour</p>
                </div>
                <div class="align-self-center">
                    <i class="fas fa-exchange-alt fa-2x text-warning"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Graphique des mouvements -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-area me-2"></i>Évolution des Mouvements
                </h5>
            </div>
            <div class="card-body">
                <canvas id="movementsChart" width="400" height="200"></canvas>
            </div>
        </div>
    </div>

    <!-- Répartition par statut -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-chart-pie me-2"></i>Répartition par Statut
                </h5>
            </div>
            <div class="card-body">
                <canvas id="statusChart" width="300" height="300"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <!-- Top modèles -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-trophy me-2"></i>Top Modèles de Véhicules
                </h5>
            </div>
            <div class="card-body">
                <div id="topModels">
                    <!-- Chargé via JavaScript -->
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Activité récente -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-clock me-2"></i>Activité Récente
                </h5>
            </div>
            <div class="card-body">
                <div id="recentActivity">
                    <!-- Chargé via JavaScript -->
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Alertes de stock -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-exclamation-triangle me-2"></i>Alertes de Stock
                </h5>
            </div>
            <div class="card-body">
                <div id="stockAlerts">
                    <!-- Chargé via JavaScript -->
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let movementsChart, statusChart;
    
    document.addEventListener('DOMContentLoaded', function() {
        initCharts();
        loadStatistics();
        
        // Auto-refresh toutes les 60 secondes
        setInterval(loadStatistics, 60000);
        
        // Event listener pour le changement de période
        document.getElementById('periodSelect').addEventListener('change', loadStatistics);
    });
    
    function initCharts() {
        // Graphique des mouvements
        const movementsCtx = document.getElementById('movementsChart').getContext('2d');
        movementsChart = new Chart(movementsCtx, {
            type: 'line',
            data: {
                labels: [],
                datasets: [{
                    label: 'Entrées',
                    data: [],
                    borderColor: 'rgb(75, 192, 192)',
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    tension: 0.1
                }, {
                    label: 'Sorties',
                    data: [],
                    borderColor: 'rgb(255, 99, 132)',
                    backgroundColor: 'rgba(255, 99, 132, 0.2)',
                    tension: 0.1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'Mouvements de stock dans le temps'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
        
        // Graphique de répartition par statut
        const statusCtx = document.getElementById('statusChart').getContext('2d');
        statusChart = new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['En stock', 'Destocké', 'Archivé'],
                datasets: [{
                    data: [0, 0, 0],
                    backgroundColor: [
                        'rgba(75, 192, 192, 0.8)',
                        'rgba(255, 206, 86, 0.8)',
                        'rgba(153, 102, 255, 0.8)'
                    ],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });
    }
    
    function loadStatistics() {
        const period = document.getElementById('periodSelect').value;
        
        fetch(`{{ route('bureau.statistics') }}?ajax=1&period=${period}`, {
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
                updateMovementsChart(data.movements);
                updateStatusChart(data.status);
                updateTopModels(data.topModels);
                updateRecentActivity(data.recentActivity);
                updateStockAlerts(data.stockAlerts);
            }
        })
        .catch(error => {
            console.error('Erreur lors du chargement des statistiques:', error);
        });
    }
    
    function updateStatistics(stats) {
        document.getElementById('totalVehicles').textContent = stats.totalVehicles || 0;
        document.getElementById('vehiclesInStock').textContent = stats.vehiclesInStock || 0;
        document.getElementById('totalTyres').textContent = stats.totalTyres || 0;
        document.getElementById('dailyMovements').textContent = stats.dailyMovements || 0;
    }
    
    function updateMovementsChart(movements) {
        movementsChart.data.labels = movements.labels || [];
        movementsChart.data.datasets[0].data = movements.entries || [];
        movementsChart.data.datasets[1].data = movements.exits || [];
        movementsChart.update();
    }
    
    function updateStatusChart(status) {
        statusChart.data.datasets[0].data = [
            status.en_stock || 0,
            status.destocke || 0,
            status.archive || 0
        ];
        statusChart.update();
    }
    
    function updateTopModels(models) {
        const container = document.getElementById('topModels');
        
        if (!models || models.length === 0) {
            container.innerHTML = '<p class="text-muted text-center">Aucune donnée disponible</p>';
            return;
        }
        
        container.innerHTML = models.map((model, index) => `
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h6 class="mb-0">${index + 1}. ${model.name}</h6>
                    <small class="text-muted">${model.count} véhicules</small>
                </div>
                <div>
                    <span class="badge bg-primary">${model.percentage}%</span>
                </div>
            </div>
        `).join('');
    }
    
    function updateRecentActivity(activities) {
        const container = document.getElementById('recentActivity');
        
        if (!activities || activities.length === 0) {
            container.innerHTML = '<p class="text-muted text-center">Aucune activité récente</p>';
            return;
        }
        
        container.innerHTML = activities.map(activity => `
            <div class="d-flex align-items-center mb-3">
                <div class="me-3">
                    <i class="fas fa-${getActivityIcon(activity.type)} text-${getActivityColor(activity.type)}"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="fw-bold">${activity.description}</div>
                    <small class="text-muted">${formatDate(activity.date)}</small>
                </div>
            </div>
        `).join('');
    }
    
    function updateStockAlerts(alerts) {
        const container = document.getElementById('stockAlerts');
        
        if (!alerts || alerts.length === 0) {
            container.innerHTML = '<p class="text-success text-center"><i class="fas fa-check-circle me-2"></i>Aucune alerte de stock</p>';
            return;
        }
        
        container.innerHTML = alerts.map(alert => `
            <div class="alert alert-${alert.level} d-flex align-items-center" role="alert">
                <i class="fas fa-${getAlertIcon(alert.level)} me-2"></i>
                <div class="flex-grow-1">
                    <strong>${alert.title}</strong>
                    <div>${alert.message}</div>
                </div>
                <button type="button" class="btn btn-sm btn-outline-${alert.level}" onclick="resolveAlert(${alert.id})">
                    Résoudre
                </button>
            </div>
        `).join('');
    }
    
    function getActivityIcon(type) {
        switch(type) {
            case 'entry': return 'arrow-down';
            case 'exit': return 'arrow-up';
            case 'search': return 'search';
            case 'export': return 'download';
            default: return 'circle';
        }
    }
    
    function getActivityColor(type) {
        switch(type) {
            case 'entry': return 'success';
            case 'exit': return 'warning';
            case 'search': return 'info';
            case 'export': return 'primary';
            default: return 'secondary';
        }
    }
    
    function getAlertIcon(level) {
        switch(level) {
            case 'danger': return 'exclamation-triangle';
            case 'warning': return 'exclamation-circle';
            case 'info': return 'info-circle';
            default: return 'bell';
        }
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
    
    function refreshData() {
        loadStatistics();
    }
    
    function exportReport() {
        const period = document.getElementById('periodSelect').value;
        window.open(`{{ route('bureau.statistics') }}?export=1&period=${period}`, '_blank');
    }
    
    function resolveAlert(alertId) {
        if (confirm('Êtes-vous sûr de vouloir marquer cette alerte comme résolue ?')) {
            // Ici vous pouvez envoyer une requête AJAX pour résoudre l'alerte
            console.log('Résolution de l\'alerte:', alertId);
            loadStatistics(); // Recharger les données
        }
    }
</script>
@endsection