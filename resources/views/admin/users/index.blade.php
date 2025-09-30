@extends('layouts.app')

@section('title', 'Gestion des Utilisateurs - Admin')

@push('styles')
<style>
    /* Style pour le bouton de réinitialisation */
    .btn-reset {
        position: absolute;
        right: 10px;
        top: 50%;
        transform: translateY(-50%);
        background: transparent;
        border: none;
        color: #6c757d;
        cursor: pointer;
        display: none;
    }
    .search-wrapper {
        position: relative;
    }
    .search-wrapper:hover .btn-reset {
        display: block;
    }
    
    /* Style pour les filtres actifs */
    .active-filters {
        background: #f8f9fa;
        border-radius: 0.25rem;
        padding: 1rem;
        margin-bottom: 1.5rem;
        border-left: 4px solid #0d6efd;
    }
    .filter-badge {
        font-size: 0.85em;
        margin-right: 0.5rem;
        margin-bottom: 0.5rem;
    }
    .filter-badge .close {
        margin-left: 0.5em;
        font-size: 1.2em;
        line-height: 1;
    }
</style>
@endpush

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-users me-2"></i>Gestion des Utilisateurs
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i>Nouvel Utilisateur
            </a>
        </div>
    </div>
</div>

<!-- Filtres actifs -->
@if(request()->hasAny(['search', 'role', 'status']))
<div class="active-filters mb-4">
    <div class="d-flex align-items-center mb-2">
        <strong class="me-2">Filtres actifs :</strong>
        <div class="d-flex flex-wrap">
            @if(request('search'))
            <span class="badge bg-primary filter-badge">
                Recherche : "{{ request('search') }}"
                <a href="{{ route('admin.users.index', array_merge(request()->except('search'), ['page' => 1])) }}" class="text-white">
                    <i class="fas fa-times ms-1"></i>
                </a>
            </span>
            @endif
            
            @if(request('role'))
            <span class="badge bg-info text-dark filter-badge">
                Rôle : {{ ucfirst(request('role')) }}
                <a href="{{ route('admin.users.index', array_merge(request()->except('role'), ['page' => 1])) }}" class="text-dark">
                    <i class="fas fa-times ms-1"></i>
                </a>
            </span>
            @endif
            
            @if(request('status') !== null)
            <span class="badge {{ request('status') == '1' ? 'bg-success' : 'bg-warning text-dark' }} filter-badge">
                Statut : {{ request('status') == '1' ? 'Actif' : 'Inactif' }}
                <a href="{{ route('admin.users.index', array_merge(request()->except('status'), ['page' => 1])) }}" class="text-{{ request('status') == '1' ? 'white' : 'dark' }}">
                    <i class="fas fa-times ms-1"></i>
                </a>
            </span>
            @endif
        </div>
        @if(request()->hasAny(['search', 'role', 'status']))
        <div class="ms-auto">
            <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-danger">
                <i class="fas fa-times me-1"></i>Réinitialiser tous les filtres
            </a>
        </div>
        @endif
    </div>
</div>
@endif

<!-- Filtres et recherche -->
<div class="card mb-4">
    <div class="card-body">
        <form id="filterForm" method="GET" action="{{ route('admin.users.index') }}" class="row g-3">
            @csrf
            <div class="col-md-4">
                <label for="search" class="form-label">Rechercher</label>
                <div class="search-wrapper">
                    <input type="text" class="form-control" id="search" name="search" 
                           value="{{ request('search') }}" placeholder="Nom, email, rôle..."
                           onkeyup="this.value ? this.nextElementSibling.style.display='block' : this.nextElementSibling.style.display='none'">
                    @if(request('search'))
                    <button type="button" class="btn-reset" onclick="resetSearch()">
                        <i class="fas fa-times"></i>
                    </button>
                    @endif
                </div>
            </div>
            <div class="col-md-3">
                <label for="role" class="form-label">Rôle</label>
                <select class="form-select" id="role" name="role">
                    <option value="">Tous les rôles</option>
                    <option value="direction" {{ request('role') == 'direction' ? 'selected' : '' }}>Direction</option>
                    <option value="logistique" {{ request('role') == 'logistique' ? 'selected' : '' }}>Logistique</option>
                    <option value="bureau" {{ request('role') == 'bureau' ? 'selected' : '' }}>Bureau</option>
                    <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="status" class="form-label">Statut</label>
                <select class="form-select" id="status" name="status">
                    <option value="">Tous les statuts</option>
                    <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Actif</option>
                    <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Inactif</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <div class="d-flex">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="fas fa-search me-1"></i>Appliquer les filtres
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Liste des utilisateurs -->
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-list me-2"></i>Liste des Utilisateurs
            <span class="badge bg-secondary ms-2">{{ $users->total() }}</span>
        </h5>
    </div>
    <div class="card-body">
        @if($users->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Email</th>
                            <th>Nom d'utilisateur</th>
                            <th>Rôle</th>
                            <th>Département</th>
                            <th>Statut</th>
                            <th>Dernière connexion</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm me-2">
                                        <div class="avatar-title bg-primary rounded-circle">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">{{ $user->name }}</h6>
                                        @if($user->phone)
                                            <small class="text-muted">{{ $user->phone }}</small>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->username ?? 'N/A' }}</td>
                            <td>
                                @switch($user->role)
                                    @case('direction')
                                        <span class="badge bg-primary">Direction</span>
                                        @break
                                    @case('logistique')
                                        <span class="badge bg-success">Logistique</span>
                                        @break
                                    @case('bureau')
                                        <span class="badge bg-info">Bureau</span>
                                        @break
                                    @case('admin')
                                        <span class="badge bg-danger">Admin</span>
                                        @break
                                    @default
                                        <span class="badge bg-secondary">{{ ucfirst($user->role) }}</span>
                                @endswitch
                            </td>
                            <td>{{ $user->department ?? 'N/A' }}</td>
                            <td>
                                @if($user->is_active)
                                    <span class="badge bg-success">
                                        <i class="fas fa-check-circle me-1"></i>Actif
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        <i class="fas fa-times-circle me-1"></i>Inactif
                                    </span>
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
                                    <a href="{{ route('admin.users.edit', $user) }}" 
                                       class="btn btn-sm btn-outline-primary" 
                                       title="Modifier">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    
                                    @if($user->id !== auth()->id())
                                        <a href="{{ route('admin.users.toggle-status', $user) }}" 
                                           class="btn btn-sm btn-outline-{{ $user->is_active ? 'warning' : 'success' }}"
                                           title="{{ $user->is_active ? 'Désactiver' : 'Activer' }}"
                                           onclick="return confirm('Êtes-vous sûr de vouloir {{ $user->is_active ? 'désactiver' : 'activer' }} cet utilisateur ?')">
                                            <i class="fas fa-{{ $user->is_active ? 'ban' : 'check' }}"></i>
                                        </a>
                                        
                                        <form action="{{ route('admin.users.destroy', $user) }}" 
                                              method="POST" 
                                              class="d-inline"
                                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Supprimer">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="btn btn-sm btn-outline-secondary disabled" title="Vous ne pouvez pas modifier votre propre compte">
                                            <i class="fas fa-user"></i>
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $users->appends(request()->query())->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">Aucun utilisateur trouvé</h5>
                <p class="text-muted">Aucun utilisateur ne correspond à vos critères de recherche.</p>
                <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i>Créer le premier utilisateur
                </a>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const filterForm = document.getElementById('filterForm');
        const searchInput = document.getElementById('search');
        const roleSelect = document.getElementById('role');
        const statusSelect = document.getElementById('status');
        
        // Fonction pour soumettre le formulaire
        function submitForm() {
            // Réinitialiser à la première page lors d'un nouveau filtre
            const pageInput = document.createElement('input');
            pageInput.type = 'hidden';
            pageInput.name = 'page';
            pageInput.value = '1';
            filterForm.appendChild(pageInput);
            
            filterForm.submit();
        }
        
        // Gestion de la recherche avec délai
        let searchTimer;
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => {
                submitForm();
            }, 800);
        });
        
        // Soumission du formulaire lors du changement de sélection
        roleSelect.addEventListener('change', submitForm);
        statusSelect.addEventListener('change', submitForm);
        
        // Réinitialisation de la recherche
        window.resetSearch = function() {
            searchInput.value = '';
            submitForm();
        };
        
        // Afficher/masquer le bouton de réinitialisation de la recherche
        searchInput.addEventListener('input', function() {
            const resetButton = this.nextElementSibling;
            if (this.value.trim() !== '') {
                resetButton.style.display = 'block';
            } else {
                resetButton.style.display = 'none';
            }
        });
    });
</script>
@endpush

<!-- Statistiques rapides -->
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body text-center">
                <h3>{{ $users->where('is_active', true)->count() }}</h3>
                <p class="mb-0">Utilisateurs actifs</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body text-center">
                <h3>{{ $users->where('role', 'logistique')->count() }}</h3>
                <p class="mb-0">Logistique</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body text-center">
                <h3>{{ $users->where('role', 'bureau')->count() }}</h3>
                <p class="mb-0">Bureau</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body text-center">
                <h3>{{ $users->where('role', 'direction')->count() }}</h3>
                <p class="mb-0">Direction</p>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Auto-submit du formulaire de recherche lors du changement de filtre
    document.getElementById('role').addEventListener('change', function() {
        this.form.submit();
    });
    
    document.getElementById('status').addEventListener('change', function() {
        this.form.submit();
    });
</script>
@endsection 