<div class="sidebar">
    <!-- Logo et nom de l'application -->
    <div class="sidebar-header text-center py-4">
        <a href="{{ route('dashboard') }}" class="text-decoration-none">
            <img src="{{ asset('frontend/assets/img/logo.webp') }}" alt="Logo" class="img-fluid" style="max-width: 120px;">
            <h5 class="mt-2 text-white">Gestion Pneus</h5>
        </a>
    </div>

    <!-- Informations utilisateur -->
    <div class="user-panel text-center py-3 border-top border-bottom border-secondary mx-3 my-4">
        <div class="image">
            <i class="fas fa-user-circle fa-3x text-white"></i>
        </div>
        <div class="info mt-2">
            <p class="text-white mb-1">{{ Auth::user()->name }}</p>
            <span class="badge bg-primary">{{ ucfirst(Auth::user()->role) }}</span>
        </div>
    </div>

    <!-- Menu de navigation -->
    <nav class="mt-4">
        @foreach($sections as $section)
            <div class="nav-section mb-4">
                <div class="nav-header px-3 py-2 text-uppercase small fw-bold text-muted">
                    <i class="{{ $section['icon'] }} me-2"></i> {{ $section['title'] }}
                </div>
                <ul class="nav flex-column">
                    @foreach($section['items'] as $item)
                        <li class="nav-item">
                            <a href="{{ route($item['route']) }}" 
                               class="nav-link {{ request()->routeIs($item['route'].'*') ? 'active' : '' }}"
                               @foreach($item['attributes'] ?? [] as $attr => $value)
                                   {{ $attr }}="{{ $value }}"
                               @endforeach>
                                <i class="{{ $item['icon'] }} me-2"></i>
                                <span>{{ $item['title'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </nav>
</div>

<!-- Formulaire de déconnexion caché -->
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>
