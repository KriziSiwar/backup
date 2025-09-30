@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">
                <i class="fas fa-tachometer-alt me-2"></i>Dashboard Administration
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Administration</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </nav>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                <i class="fas fa-user-plus me-2"></i>Nouvel Utilisateur
            </a>
            <a href="{{ route('admin.statistics') }}" class="btn btn-outline-secondary">
                <i class="fas fa-chart-line me-2"></i>Statistiques
            </a>
        </div>
    </div>
</div>

<div class="row">
    <!-- Statistiques globales -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Utilisateurs
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalUsers ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Utilisateurs Actifs
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $activeUsers ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-user-check fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Messages Non Lus
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $unreadMessages ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-envelope fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Connexions Aujourd'hui
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $todayLogins ?? 0 }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-sign-in-alt fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Gestion des utilisateurs -->
    <div class="col-lg-8 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-users me-2"></i>Gestion des Utilisateurs
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Email</th>
                                <th>Rôle</th>
                                <th>Statut</th>
                                <th>Dernière Connexion</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(isset($recentUsers) && $recentUsers->count() > 0)
                                @foreach($recentUsers->take(10) as $user)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-sm me-3">
                                                    <i class="fas fa-user-circle fa-2x text-primary"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-bold">{{ $user->name }}</div>
                                                    <small class="text-muted">{{ $user->username ?? 'N/A' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $user->email }}</td>
                                        <td>
                                            @switch($user->role)
                                                @case('admin')
                                                    <span class="badge bg-danger">Admin</span>
                                                    @break
                                                @case('direction')
                                                    <span class="badge bg-primary">Direction</span>
                                                    @break
                                                @case('logistique')
                                                    <span class="badge bg-success">Logistique</span>
                                                    @break
                                                @case('bureau')
                                                    <span class="badge bg-info">Bureau</span>
                                                    @break
                                                @default
                                                    <span class="badge bg-secondary">{{ ucfirst($user->role) }}</span>
                                            @endswitch
                                        </td>
                                        <td>
                                            @if($user->is_active)
                                                <span class="badge bg-success">Actif</span>
                                            @else
                                                <span class="badge bg-danger">Inactif</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($user->last_login_at)
                                                <small>{{ $user->last_login_at->format('d/m/Y H:i') }}</small>
                                            @else
                                                <small class="text-muted">Jamais connecté</small>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-primary" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-outline-warning" 
                                                        onclick="toggleUserStatus({{ $user->id }})" title="Changer statut">
                                                    <i class="fas fa-toggle-on"></i>
                                                </button>
                                                @if(!$user->isAdmin())
                                                    <button type="button" class="btn btn-sm btn-outline-danger" 
                                                            onclick="deleteUser({{ $user->id }})" title="Supprimer">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="fas fa-users fa-3x mb-3"></i>
                                        <p>Aucun utilisateur trouvé</p>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <div class="text-center mt-3">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary">
                        Voir tous les utilisateurs
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions rapides et statistiques -->
    <div class="col-lg-4 mb-4">
        <!-- Actions rapides -->
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-bolt me-2"></i>Actions Rapides
                </h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-3">
                    <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                        <i class="fas fa-user-plus me-2"></i>Nouvel Utilisateur
                    </a>
                    <a href="{{ route('admin.statistics') }}" class="btn btn-success">
                        <i class="fas fa-chart-line me-2"></i>Statistiques Globales
                    </a>
                    <a href="{{ route('admin.contact-messages.index') }}" class="btn btn-warning">
                        <i class="fas fa-envelope me-2"></i>Messages Contact
                    </a>
                    <a href="{{ route('admin.faq.index') }}" class="btn btn-info">
                        <i class="fas fa-question-circle me-2"></i>Gestion FAQ
                    </a>
                </div>
            </div>
        </div>

        <!-- Messages récents -->
        <div class="card shadow mt-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-envelope me-2"></i>Messages Récents
                </h6>
            </div>
            <div class="card-body">
                @if(isset($recentMessages) && $recentMessages->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentMessages->take(5) as $message)
                            <div class="list-group-item d-flex justify-content-between align-items-start">
                                <div class="ms-2 me-auto">
                                    <div class="fw-bold">{{ $message->name }}</div>
                                    <small class="text-muted">{{ Str::limit($message->message, 50) }}</small>
                                    <br>
                                    <small class="text-muted">{{ $message->created_at->format('d/m/Y H:i') }}</small>
                                </div>
                                @if(!$message->is_read)
                                    <span class="badge bg-warning rounded-pill">Nouveau</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    <div class="text-center mt-3">
                        <a href="{{ route('admin.contact-messages.index') }}" class="btn btn-outline-primary btn-sm">
                            Voir tous les messages
                        </a>
                    </div>
                @else
                    <div class="text-center text-muted py-3">
                        <i class="fas fa-inbox fa-2x mb-2"></i>
                        <p>Aucun message récent</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Graphique des utilisateurs par rôle -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-pie me-2"></i>Répartition des Rôles
                </h6>
            </div>
            <div class="card-body">
                <canvas id="rolesChart" width="400" height="200"></canvas>
            </div>
        </div>
    </div>

    <!-- Activité récente -->
    <div class="col-lg-6 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-activity me-2"></i>Activité Récente
                </h6>
            </div>
            <div class="card-body">
                @if(isset($recentActivity) && count($recentActivity) > 0)
                    <div class="timeline">
                        @foreach($recentActivity->take(8) as $activity)
                            <div class="timeline-item d-flex mb-3">
                                <div class="timeline-marker me-3">
                                    <i class="fas fa-circle text-primary"></i>
                                </div>
                                <div class="timeline-content">
                                    <div class="fw-bold">{{ $activity['action'] }}</div>
                                    <small class="text-muted">{{ $activity['user'] }} - {{ $activity['time'] }}</small>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center text-muted py-3">
                        <i class="fas fa-clock fa-2x mb-2"></i>
                        <p>Aucune activité récente</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Graphique des rôles
    const ctx = document.getElementById('rolesChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Admin', 'Direction', 'Logistique', 'Bureau'],
            datasets: [{
                data: [{{ $adminCount ?? 1 }}, {{ $directionCount ?? 2 }}, {{ $logistiqueCount ?? 3 }}, {{ $bureauCount ?? 2 }}],
                backgroundColor: [
                    '#dc3545',
                    '#007bff',
                    '#28a745',
                    '#17a2b8'
                ],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                },
                title: {
                    display: true,
                    text: 'Répartition des utilisateurs par rôle'
                }
            }
        }
    });
});

// Fonction pour changer le statut d'un utilisateur
function toggleUserStatus(userId) {
    if (confirm('Êtes-vous sûr de vouloir changer le statut de cet utilisateur ?')) {
        fetch(`/admin/users/${userId}/toggle-status`, {
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erreur lors du changement de statut');
            }
        })
        .catch(error => {
            alert('Erreur lors du changement de statut');
        });
    }
}

// Fonction pour supprimer un utilisateur
function deleteUser(userId) {
    if (confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.')) {
        fetch(`/admin/users/${userId}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Erreur lors de la suppression');
            }
        })
        .catch(error => {
            alert('Erreur lors de la suppression');
        });
    }
}
</script>

<style>
.timeline {
    position: relative;
}

.timeline-item {
    position: relative;
}

.timeline-marker {
    width: 20px;
    height: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.timeline-content {
    flex: 1;
}

.avatar-sm {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
}
</style>
@endpush 