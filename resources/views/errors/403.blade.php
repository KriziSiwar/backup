@extends('layouts.front')

@section('title', 'Accès Refusé - IT-Koncept SA')

@push('styles')
<style>
.error-hero {
    background: linear-gradient(135deg, rgba(24, 24, 24, 0.9) 0%, rgba(24, 24, 24, 0.7) 100%), 
                url('/frontend/assets/img/misc/misc-5.webp');
    background-size: cover;
    background-position: center;
    padding: 8rem 0 4rem;
    color: white;
    text-align: center;
}

.error-hero h1 {
    font-size: 4rem;
    font-weight: 700;
    margin-bottom: 1rem;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
}

.error-hero .error-code {
    font-size: 8rem;
    font-weight: 900;
    color: var(--accent-color);
    text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
    margin-bottom: 1rem;
}

.error-section {
    padding: 5rem 0;
    background: var(--light-bg);
}

.error-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    padding: 3rem;
    text-align: center;
    max-width: 600px;
    margin: 0 auto;
}

.error-icon {
    font-size: 4rem;
    color: var(--accent-color);
    margin-bottom: 1.5rem;
}

.error-title {
    font-size: 2rem;
    font-weight: 700;
    color: var(--primary-color);
    margin-bottom: 1rem;
}

.error-message {
    font-size: 1.1rem;
    color: #666;
    margin-bottom: 2rem;
    line-height: 1.6;
}

.btn-home {
    background: linear-gradient(135deg, var(--primary-color) 0%, #333 100%);
    border: none;
    border-radius: 12px;
    padding: 0.75rem 2rem;
    font-weight: 600;
    color: white;
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-block;
}

.btn-home:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    color: white;
}

@media (max-width: 768px) {
    .error-hero h1 {
        font-size: 2.5rem;
    }
    
    .error-hero .error-code {
        font-size: 5rem;
    }
    
    .error-card {
        padding: 2rem;
        margin: 0 1rem;
    }
}
</style>
@endpush

@section('content')
<!-- ======= Hero Section ======= -->
<section class="error-hero">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="error-code" data-aos="fade-up">403</div>
                <h1 data-aos="fade-up" data-aos-delay="200">Accès Refusé</h1>
                <p data-aos="fade-up" data-aos-delay="400">
                    Vous n'avez pas les permissions nécessaires pour accéder à cette page
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ======= Error Section ======= -->
<section class="error-section">
    <div class="container">
        <div class="error-card" data-aos="fade-up">
            <div class="error-icon">
                <i class="fas fa-lock"></i>
            </div>
            <h2 class="error-title">Accès Non Autorisé</h2>
            <p class="error-message">
                @if(isset($exception))
                    {{ $exception->getMessage() }}
                @else
                    Vous n'avez pas les permissions nécessaires pour accéder à cette page. 
                    Veuillez contacter votre administrateur si vous pensez qu'il s'agit d'une erreur.
                @endif
            </p>
            
            <div class="mt-4">
                <a href="{{ route('front.index') }}" class="btn-home">
                    <i class="fas fa-home me-2"></i>
                    Retour à l'accueil
                </a>
            </div>
            
            @auth
                <div class="mt-3">
                    <small class="text-muted">
                        Connecté en tant que : <strong>{{ Auth::user()->name }}</strong> 
                        ({{ ucfirst(Auth::user()->role) }})
                    </small>
                </div>
            @endauth
        </div>
    </div>
</section>
@endsection 