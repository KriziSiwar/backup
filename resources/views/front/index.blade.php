@extends('layouts.front')

@section('title', 'Gestion de Pneus - Tableau de bord')
@section('meta_description', 'Solution professionnelle de gestion de pneus avec traçabilité QR et analyse IA')

@push('styles')
<style>
    .welcome-section {
        min-height: 80vh;
        display: flex;
        align-items: center;
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        padding: 4rem 0;
    }
    .welcome-card {
        background: white;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        padding: 3rem;
        text-align: center;
    }
    .welcome-icon {
        font-size: 4rem;
        color: #ff9100;
        margin-bottom: 1.5rem;
    }
    .feature-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        height: 100%;
    }
    .feature-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1) !important;
    }
    .feature-icon {
        font-size: 2.5rem;
        margin-bottom: 1.5rem;
        color: #0d6efd;
    }
    .btn-primary {
        background-color: #0d6efd;
        border-color: #0d6efd;
        padding: 0.5rem 1.5rem;
    }
    .btn-primary:hover {
        background-color: #0b5ed7;
        border-color: #0a58ca;
    }
    position: relative;
  }
  
  .hero-content {
    color: white;
    text-align: center;
    max-width: 800px;
    margin: 0 auto;
  }
  
  .hero-title {
    font-size: 3.5rem;
    font-weight: 700;
    margin-bottom: 1.5rem;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
  }
  
  .hero-subtitle {
    font-size: 1.3rem;
    margin-bottom: 2rem;
    opacity: 0.9;
    line-height: 1.6;
  }
  
  .hero-buttons {
    display: flex;
    gap: 1rem;
    justify-content: center;
    flex-wrap: wrap;
  }
  
  .btn-hero-primary {
    background: var(--accent-color);
    color: white;
    padding: 1rem 2rem;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    border: 2px solid var(--accent-color);
  }
  
  .btn-hero-primary:hover {
    background: transparent;
    color: var(--accent-color);
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(255,145,0,0.3);
  }
  
  .btn-hero-secondary {
    background: transparent;
    color: white;
    padding: 1rem 2rem;
    border-radius: 50px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
    border: 2px solid white;
  }
  
  .btn-hero-secondary:hover {
    background: white;
    color: var(--primary-color);
    transform: translateY(-3px);
  }
  
  /* Features Section */
  .features-section {
    padding: 5rem 0;
    background: var(--light-bg);
  }
  
  .feature-card {
    background: white;
    border-radius: 20px;
    padding: 2.5rem 2rem;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    height: 100%;
    border: 1px solid rgba(0,0,0,0.05);
  }
  
  .feature-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
  }
  
  .feature-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, var(--accent-color), #e67e00);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 1.5rem;
    color: white;
    font-size: 2rem;
  }
  
  .feature-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--primary-color);
    margin-bottom: 1rem;
  }
  
  .feature-description {
    color: #666;
    line-height: 1.6;
  }
  
  /* About Section */
  .about-section {
    padding: 5rem 0;
  }
  
  .about-content {
    display: flex;
    align-items: center;
    gap: 3rem;
  }
  
  .about-image {
    flex: 1;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
  }
  
  .about-image img {
    width: 100%;
    height: 400px;
    object-fit: cover;
  }
  
  .about-text {
    flex: 1;
  }
  
  .about-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--primary-color);
    margin-bottom: 1.5rem;
    border-left: 6px solid var(--accent-color);
    padding-left: 1rem;
  }
  
  .about-description {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #666;
    margin-bottom: 2rem;
  }
  
  /* Services Section */
  .services-section {
    padding: 5rem 0;
    background: var(--light-bg);
  }
  
  .service-card {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    height: 100%;
  }
  
  .service-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15);
  }
  
  .service-image {
    height: 200px;
    overflow: hidden;
  }
  
  .service-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
  }
  
  .service-card:hover .service-image img {
    transform: scale(1.1);
  }
  
  .service-content {
    padding: 2rem;
  }
  
  .service-title {
    font-size: 1.3rem;
    font-weight: 700;
    color: var(--primary-color);
    margin-bottom: 1rem;
  }
  
  .service-description {
    color: #666;
    line-height: 1.6;
    margin-bottom: 1.5rem;
  }
  
  .service-link {
    color: var(--accent-color);
    text-decoration: none;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
  }
  
  .service-link:hover {
    color: #e67e00;
  }
  
  /* Testimonials Section */
  .testimonials-section {
    padding: 5rem 0;
  }
  
  .testimonial-card {
    background: white;
    border-radius: 20px;
    padding: 2.5rem;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    position: relative;
    margin-bottom: 2rem;
  }
  
  .testimonial-card::before {
    content: '"';
    font-size: 4rem;
    color: var(--accent-color);
    position: absolute;
    top: -10px;
    left: 30px;
    font-family: serif;
  }
  
  .testimonial-content {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #666;
    margin-bottom: 2rem;
    font-style: italic;
  }
  
  .testimonial-author {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 1rem;
  }
  
  .testimonial-avatar {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid var(--accent-color);
  }
  
  .testimonial-info h5 {
    color: var(--primary-color);
    font-weight: 700;
    margin-bottom: 0.25rem;
  }
  
  .testimonial-info .company {
    color: var(--accent-color);
    font-weight: 600;
  }
  
  .testimonial-rating {
    color: var(--accent-color);
    font-size: 1.2rem;
    margin-top: 0.5rem;
  }
  
  /* Contact Section */
  .contact-section {
    padding: 5rem 0;
    background: var(--light-bg);
  }
  
  .contact-card {
    background: white;
    border-radius: 20px;
    padding: 3rem;
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    text-align: center;
  }
  
  .contact-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: var(--primary-color);
    margin-bottom: 1rem;
  }
  
  .contact-description {
    font-size: 1.1rem;
    color: #666;
    margin-bottom: 2rem;
  }
  
  .contact-info {
    display: flex;
    justify-content: center;
    gap: 2rem;
    margin-bottom: 2rem;
    flex-wrap: wrap;
  }
  
  .contact-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #666;
  }
  
  .contact-item i {
    color: var(--accent-color);
    font-size: 1.2rem;
  }
  
  /* Responsive */
  @media (max-width: 768px) {
    .hero-title {
      font-size: 2.5rem;
    }
    
    .hero-subtitle {
      font-size: 1.1rem;
    }
    
    .hero-buttons {
      flex-direction: column;
      align-items: center;
    }
    
    .about-content {
      flex-direction: column;
    }
    
    .contact-info {
      flex-direction: column;
      align-items: center;
    }
  }
  
  /* About section */
  .about-section {
    padding: 5rem 0;
  }
  
  /* Contact section */
  .contact-section {
    padding: 5rem 0;
  }
  
  .contact-card {
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
  }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="welcome-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="welcome-card">
                    <div class="welcome-icon">
                        <i class="fas fa-tire"></i>
                    </div>
                    <h1 class="display-4 fw-bold mb-4">Bienvenue sur Gestion Pneus</h1>
                    <p class="lead mb-4">
                        Solution professionnelle de gestion de pneus avec traçabilité QR et analyse IA.
                    </p>
                    
                    @guest
                        <div class="d-flex justify-content-center gap-3">
                            <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                                <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                            </a>
                        </div>
                    @else
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            Vous êtes connecté en tant que {{ Auth::user()->name }}
                        </div>
                        <div class="d-flex justify-content-center gap-3 flex-wrap">
                            @if(Auth::user()->role === 'direction' || Auth::user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">
                                    <i class="fas fa-tachometer-alt me-2"></i>Tableau de bord Direction
                                </a>
                            @elseif(Auth::user()->role === 'logistique')
                                <a href="{{ route('logistique.dashboard') }}" class="btn btn-primary">
                                    <i class="fas fa-tachometer-alt me-2"></i>Tableau de bord Logistique
                                </a>
                            @elseif(Auth::user()->role === 'bureau')
                                <a href="{{ route('bureau.dashboard') }}" class="btn btn-primary">
                                    <i class="fas fa-tachometer-alt me-2"></i>Tableau de bord Bureau
                                </a>
                            @endif
                            <a href="{{ route('logout') }}" class="btn btn-outline-secondary" 
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
                            </a>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold mb-3">Nos Services</h2>
            <p class="lead text-muted">Découvrez nos solutions complètes de gestion de pneus</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm feature-card">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon">
                            <i class="fas fa-qrcode"></i>
                        </div>
                        <h4 class="h5 mb-3">Traçabilité QR</h4>
                        <p class="text-muted">Suivez chaque pneu individuellement grâce à notre système de QR code unique.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm feature-card">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon">
                            <i class="fas fa-warehouse"></i>
                        </div>
                        <h4 class="h5 mb-3">Stockage Sécurisé</h4>
                        <p class="text-muted">Vos pneus sont stockés en toute sécurité dans nos entrepôts dédiés.</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm feature-card">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h4 class="h5 mb-3">Analyse IA</h4>
                        <p class="text-muted">Bénéficiez d'analyses avancées pour optimiser votre gestion de stock.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="py-5 about-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <div class="ratio ratio-16x9 rounded overflow-hidden shadow">
                    <img src="https://via.placeholder.com/800x450" alt="Gestion de pneus" class="img-fluid">
                </div>
            </div>
            <div class="col-lg-6 ps-lg-5">
                <h2 class="h1 fw-bold mb-4">À propos de notre solution</h2>
                <p class="lead mb-4">
                    Notre plateforme de gestion de pneus offre une solution complète pour le suivi, 
                    l'analyse et l'optimisation de votre parc de pneus.
                </p>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="text-primary me-3">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div>
                                <h5 class="h6 mb-0">Traçabilité complète</h5>
                                <small class="text-muted">Suivez chaque pneu individuellement</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="text-primary me-3">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div>
                                <h5 class="h6 mb-0">Analyse avancée</h5>
                                <small class="text-muted">Détection précoce de l'usure</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="text-primary me-3">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div>
                                <h5 class="h6 mb-0">Gestion des stocks</h5>
                                <small class="text-muted">Optimisez votre inventaire</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="text-primary me-3">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div>
                                <h5 class="h6 mb-0">Rapports détaillés</h5>
                                <small class="text-muted">Exportez vos données facilement</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="py-5 contact-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border-0 shadow contact-card">
                    <div class="card-body p-5">
                        <div class="text-center mb-5">
                            <h2 class="display-5 fw-bold">Contactez-nous</h2>
                            <p class="lead text-muted">Une question ? Notre équipe est là pour vous aider.</p>
                        </div>
                        
                        <div class="d-flex justify-content-center gap-4 mb-4">
                            <div class="text-center">
                                <div class="mb-2">
                                    <i class="fas fa-phone-alt fa-2x text-primary"></i>
                                </div>
                                <h5 class="h6 mb-1">Téléphone</h5>
                                <p class="text-muted mb-0">+41 22 123 45 67</p>
                            </div>
                            
                            <div class="text-center">
                                <div class="mb-2">
                                    <i class="fas fa-envelope fa-2x text-primary"></i>
                                </div>
                                <h5 class="h6 mb-1">Email</h5>
                                <p class="text-muted mb-0">info@it-koncept.ch</p>
                            </div>
                            
                            <div class="text-center">
                                <div class="mb-2">
                                    <i class="fas fa-map-marker-alt fa-2x text-primary"></i>
                                </div>
                                <h5 class="h6 mb-1">Adresse</h5>
                                <p class="text-muted mb-0">Genève, Suisse</p>
                            </div>
                        </div>
                        
                        <div class="text-center mt-4">
                            <a href="{{ route('front.contact') }}" class="btn btn-primary btn-lg">
                                <i class="fas fa-envelope me-2"></i>Nous contacter
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@if(session('success'))
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
        <div class="toast show" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header bg-success text-white">
                <strong class="me-auto">Succès</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body">
                {{ session('success') }}
            </div>
        </div>
    </div>
@endif

@if($errors->any())
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 11">
        <div class="toast show" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header bg-danger text-white">
                <strong class="me-auto">Erreur</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif

@push('scripts')
<script>
    // Désactiver le bouton de soumission du formulaire après le clic pour éviter les soumissions multiples
    document.addEventListener('DOMContentLoaded', function() {
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            form.addEventListener('submit', function() {
                const submitButton = this.querySelector('button[type="submit"]');
                if (submitButton) {
                    submitButton.disabled = true;
                    submitButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Traitement...';
                }
            });
        });
        
        // Fermer automatiquement les messages flash après 5 secondes
        const toastElList = [].slice.call(document.querySelectorAll('.toast'));
        const toastList = toastElList.map(function(toastEl) {
            const toast = new bootstrap.Toast(toastEl, {delay: 5000});
            toast.show();
            return toast;
        });
    });
</script>
@endpush

@endsection