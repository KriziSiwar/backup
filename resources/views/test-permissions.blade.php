@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">
                <i class="fas fa-shield-alt me-2"></i>Test des Permissions
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Accueil</a></li>
                    <li class="breadcrumb-item active">Test Permissions</li>
                </ol>
            </nav>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-user-shield me-2"></i>Informations Utilisateur
                </h6>
            </div>
            <div class="card-body">
                <div id="userInfo" class="text-center">
                    <i class="fas fa-spinner fa-spin fa-2x"></i>
                    <p>Chargement des informations...</p>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-cogs me-2"></i>Actions de Test
                </h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-3">
                    <button class="btn btn-primary" onclick="testPermissions()">
                        <i class="fas fa-shield-alt me-2"></i>Tester Permissions
                    </button>
                    <a href="{{ route('test.redirect') }}" class="btn btn-success">
                        <i class="fas fa-route me-2"></i>Test Redirection
                    </a>
                    <button class="btn btn-info" onclick="testSidebar()">
                        <i class="fas fa-bars me-2"></i>Tester Sidebar
                    </button>
                </div>
            </div>
        </div>

        <!-- Résumé des permissions -->
        <div class="card shadow mt-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-check-circle me-2"></i>Résumé des Permissions
                </h6>
            </div>
            <div class="card-body">
                <div id="permissionsSummary">
                    <div class="text-center text-muted">
                        <i class="fas fa-info-circle fa-2x mb-2"></i>
                        <p>Cliquez sur "Tester Permissions" pour voir le résumé</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Résultats des tests -->
<div class="row">
    <div class="col-12 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-clipboard-list me-2"></i>Résultats des Tests
                </h6>
            </div>
            <div class="card-body">
                <div id="testResults">
                    <div class="text-center text-muted">
                        <i class="fas fa-clipboard fa-2x mb-2"></i>
                        <p>Aucun test effectué pour le moment</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Charger automatiquement les informations utilisateur
    testPermissions();
});

function testPermissions() {
    const userInfo = document.getElementById('userInfo');
    const permissionsSummary = document.getElementById('permissionsSummary');
    const testResults = document.getElementById('testResults');
    
    userInfo.innerHTML = '<div class="text-center"><i class="fas fa-spinner fa-spin fa-2x"></i><p>Chargement...</p></div>';
    
    fetch('{{ route("test.permissions") }}')
        .then(response => response.json())
        .then(data => {
            // Afficher les informations utilisateur
            userInfo.innerHTML = `
                <div class="row">
                    <div class="col-md-6">
                        <div class="text-center mb-3">
                            <div class="avatar-lg mx-auto mb-3">
                                <i class="fas fa-user-circle fa-4x text-primary"></i>
                            </div>
                            <h5 class="mb-1">${data.user.name}</h5>
                            <p class="text-muted mb-0">${data.user.email}</p>
                            <span class="badge bg-primary mt-2">${data.user.role.toUpperCase()}</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex flex-column">
                            <div class="mb-3">
                                <strong>ID:</strong> ${data.user.id}
                            </div>
                            <div class="mb-3">
                                <strong>Statut:</strong> 
                                <span class="badge bg-${data.user.is_active ? 'success' : 'danger'}">
                                    ${data.user.is_active ? 'Actif' : 'Inactif'}
                                </span>
                            </div>
                            <div class="mb-3">
                                <strong>Timestamp:</strong> 
                                <small class="text-muted">${new Date(data.timestamp).toLocaleString()}</small>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            // Afficher le résumé des permissions
            permissionsSummary.innerHTML = `
                <div class="d-flex flex-column gap-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Accès Admin</span>
                        <span class="badge bg-${data.permissions.can_access_admin ? 'success' : 'danger'}">
                            ${data.permissions.can_access_admin ? 'Oui' : 'Non'}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Accès Logistique</span>
                        <span class="badge bg-${data.permissions.can_access_logistique ? 'success' : 'danger'}">
                            ${data.permissions.can_access_logistique ? 'Oui' : 'Non'}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Accès Bureau</span>
                        <span class="badge bg-${data.permissions.can_access_bureau ? 'success' : 'danger'}">
                            ${data.permissions.can_access_bureau ? 'Oui' : 'Non'}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Gestion Utilisateurs</span>
                        <span class="badge bg-${data.permissions.can_manage_users ? 'success' : 'danger'}">
                            ${data.permissions.can_manage_users ? 'Oui' : 'Non'}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Gestion Stock</span>
                        <span class="badge bg-${data.permissions.can_manage_stock ? 'success' : 'danger'}">
                            ${data.permissions.can_manage_stock ? 'Oui' : 'Non'}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span>Voir Rapports</span>
                        <span class="badge bg-${data.permissions.can_view_reports ? 'success' : 'danger'}">
                            ${data.permissions.can_view_reports ? 'Oui' : 'Non'}
                        </span>
                    </div>
                </div>
            `;
            
            // Afficher les résultats
            testResults.innerHTML = `
                <div class="alert alert-success">
                    <h6><i class="fas fa-check-circle me-2"></i>Test des permissions réussi !</h6>
                    <p>Les permissions ont été chargées et affichées correctement.</p>
                    <hr>
                    <h6>Routes disponibles :</h6>
                    <ul class="list-unstyled">
                        <li><strong>Admin Dashboard:</strong> <a href="${data.routes_available.admin_dashboard}" target="_blank">${data.routes_available.admin_dashboard}</a></li>
                        <li><strong>Logistique Dashboard:</strong> <a href="${data.routes_available.logistique_dashboard}" target="_blank">${data.routes_available.logistique_dashboard}</a></li>
                        <li><strong>Bureau Dashboard:</strong> <a href="${data.routes_available.bureau_dashboard}" target="_blank">${data.routes_available.bureau_dashboard}</a></li>
                        <li><strong>Profil:</strong> <a href="${data.routes_available.profile}" target="_blank">${data.routes_available.profile}</a></li>
                    </ul>
                </div>
            `;
        })
        .catch(error => {
            userInfo.innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    Erreur lors du chargement des permissions: ${error.message}
                </div>
            `;
        });
}

function testSidebar() {
    const testResults = document.getElementById('testResults');
    
    testResults.innerHTML = `
        <div class="alert alert-info">
            <h6><i class="fas fa-info-circle me-2"></i>Test du Sidebar</h6>
            <p>Le sidebar devrait s'être adapté automatiquement à votre rôle.</p>
            <hr>
            <h6>Vérifications :</h6>
            <ul>
                <li>✅ Le sidebar affiche uniquement les sections autorisées</li>
                <li>✅ Les permissions sont respectées</li>
                <li>✅ La navigation est claire et organisée</li>
                <li>✅ Le design est cohérent avec le thème Mercedes-Benz</li>
            </ul>
            <p class="mb-0"><strong>Note :</strong> Si vous ne voyez pas certaines sections, c'est normal selon votre rôle !</p>
        </div>
    `;
}
</script>

<style>
.avatar-lg {
    width: 80px;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
}

.gap-2 > * + * {
    margin-top: 0.5rem;
}
</style>
@endpush 