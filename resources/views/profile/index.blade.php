@extends('layouts.front')

@section('title', 'Mon Profil - IT-Koncept SA')
@section('meta_description', 'Gérez votre profil utilisateur, modifiez vos informations personnelles et changez votre mot de passe.')

@push('styles')
<style>
  /* Hero Section */
  .profile-hero {
    background: linear-gradient(135deg, rgba(24, 24, 24, 0.9) 0%, rgba(24, 24, 24, 0.7) 100%), 
                url('/frontend/assets/img/misc/misc-5.webp');
    background-size: cover;
    background-position: center;
    padding: 8rem 0 4rem;
    color: white;
    text-align: center;
  }
  
  .profile-hero h1 {
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 1.5rem;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
  }
  
  .profile-hero p {
    font-size: 1.2rem;
    opacity: 0.9;
    max-width: 600px;
    margin: 0 auto;
  }

  /* Profile Section */
  .profile-section {
    padding: 5rem 0;
    background: var(--light-bg);
  }

  .profile-container {
    max-width: 800px;
    margin: 0 auto;
  }

  .profile-card {
    background: white;
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    overflow: hidden;
    margin-bottom: 2rem;
  }

  .profile-card-header {
    background: linear-gradient(135deg, var(--primary-color) 0%, #333 100%);
    color: white;
    padding: 2rem;
    text-align: center;
  }

  .profile-card-header h3 {
    font-size: 1.8rem;
    font-weight: 700;
    margin: 0;
  }

  .profile-card-header .icon {
    font-size: 2.5rem;
    color: var(--accent-color);
    margin-bottom: 1rem;
  }

  .profile-card-body {
    padding: 2.5rem;
  }

  .form-group {
    margin-bottom: 1.5rem;
  }

  .form-label {
    font-weight: 600;
    color: var(--primary-color);
    margin-bottom: 0.5rem;
    display: block;
  }

  .form-control {
    border: 2px solid #e9ecef;
    border-radius: 12px;
    padding: 0.75rem 1rem;
    font-size: 1rem;
    transition: all 0.3s ease;
    background: #f8f9fa;
  }

  .form-control:focus {
    border-color: var(--accent-color);
    box-shadow: 0 0 0 0.2rem rgba(255, 145, 0, 0.25);
    background: white;
  }

  .form-control[readonly] {
    background: #e9ecef;
    color: #6c757d;
  }

  .btn-primary {
    background: linear-gradient(135deg, var(--primary-color) 0%, #333 100%);
    border: none;
    border-radius: 12px;
    padding: 0.75rem 2rem;
    font-weight: 600;
    transition: all 0.3s ease;
  }

  .btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
  }

  .btn-warning {
    background: linear-gradient(135deg, var(--accent-color) 0%, #ff7b00 100%);
    border: none;
    border-radius: 12px;
    padding: 0.75rem 2rem;
    font-weight: 600;
    color: white;
    transition: all 0.3s ease;
  }

  .btn-warning:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(255, 145, 0, 0.3);
    color: white;
  }

  .alert {
    border-radius: 12px;
    border: none;
    padding: 1rem 1.5rem;
    margin-bottom: 1.5rem;
  }

  .alert-success {
    background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
    color: #155724;
  }

  .alert-danger {
    background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
    color: #721c24;
  }

  .actions-section {
    text-align: center;
    margin-top: 3rem;
  }

  .btn-outline-secondary {
    border: 2px solid var(--primary-color);
    color: var(--primary-color);
    border-radius: 12px;
    padding: 0.75rem 2rem;
    font-weight: 600;
    transition: all 0.3s ease;
    margin: 0 0.5rem;
  }

  .btn-outline-secondary:hover {
    background: var(--primary-color);
    color: white;
    transform: translateY(-2px);
  }

  .btn-outline-primary {
    border: 2px solid var(--accent-color);
    color: var(--accent-color);
    border-radius: 12px;
    padding: 0.75rem 2rem;
    font-weight: 600;
    transition: all 0.3s ease;
    margin: 0 0.5rem;
  }

  .btn-outline-primary:hover {
    background: var(--accent-color);
    color: white;
    transform: translateY(-2px);
  }

  .text-muted {
    color: #6c757d !important;
    font-size: 0.875rem;
  }

  .required {
    color: #dc3545;
  }

  @media (max-width: 768px) {
    .profile-hero h1 {
      font-size: 2rem;
    }
    
    .profile-card-body {
      padding: 1.5rem;
    }
    
    .actions-section .btn {
      display: block;
      margin: 0.5rem auto;
      max-width: 200px;
    }
  }
</style>
@endpush

@section('content')
<!-- ======= Hero Section ======= -->
<section class="profile-hero">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <h1 data-aos="fade-up">Mon Profil</h1>
        <p data-aos="fade-up" data-aos-delay="200">
          Gérez vos informations personnelles et sécurisez votre compte
        </p>
      </div>
    </div>
  </div>
</section>

<!-- ======= Profile Section ======= -->
<section class="profile-section">
  <div class="container">
    <div class="profile-container">
      
      @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" data-aos="fade-up">
          <i class="fas fa-check-circle me-2"></i>
          {{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert" data-aos="fade-up">
          <i class="fas fa-exclamation-triangle me-2"></i>
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      <!-- Informations personnelles -->
      <div class="profile-card" data-aos="fade-up">
        <div class="profile-card-header">
          <div class="icon">
            <i class="fas fa-user-edit"></i>
          </div>
          <h3>Informations personnelles</h3>
        </div>
        <div class="profile-card-body">
          <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="name" class="form-label">
                    Nom complet <span class="required">*</span>
                  </label>
                  <input type="text" 
                         class="form-control @error('name') is-invalid @enderror" 
                         id="name" 
                         name="name" 
                         value="{{ old('name', $user->name) }}" 
                         required>
                  @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
              
              <div class="col-md-6">
                <div class="form-group">
                  <label for="email" class="form-label">
                    Adresse e-mail <span class="required">*</span>
                  </label>
                  <input type="email" 
                         class="form-control @error('email') is-invalid @enderror" 
                         id="email" 
                         name="email" 
                         value="{{ old('email', $user->email) }}" 
                         required>
                  @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                </div>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="role" class="form-label">Rôle</label>
                  <input type="text" 
                         class="form-control" 
                         id="role" 
                         value="{{ ucfirst($user->role) }}" 
                         readonly>
                  <small class="text-muted">Le rôle ne peut être modifié que par un administrateur.</small>
                </div>
              </div>
              
              <div class="col-md-6">
                <div class="form-group">
                  <label for="created_at" class="form-label">Membre depuis</label>
                  <input type="text" 
                         class="form-control" 
                         id="created_at" 
                         value="{{ $user->created_at->format('d/m/Y') }}" 
                         readonly>
                </div>
              </div>
            </div>

            <div class="text-center">
              <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-2"></i>
                Mettre à jour
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Changement de mot de passe -->
      <div class="profile-card" data-aos="fade-up" data-aos-delay="200">
        <div class="profile-card-header">
          <div class="icon">
            <i class="fas fa-lock"></i>
          </div>
          <h3>Changer le mot de passe</h3>
        </div>
        <div class="profile-card-body">
          <form action="{{ route('profile.password') }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
              <label for="current_password" class="form-label">
                Mot de passe actuel <span class="required">*</span>
              </label>
              <input type="password" 
                     class="form-control @error('current_password') is-invalid @enderror" 
                     id="current_password" 
                     name="current_password" 
                     required>
              @error('current_password')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                  <label for="password" class="form-label">
                    Nouveau mot de passe <span class="required">*</span>
                  </label>
                  <input type="password" 
                         class="form-control @error('password') is-invalid @enderror" 
                         id="password" 
                         name="password" 
                         required>
                  @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                  @enderror
                  <small class="text-muted">Minimum 8 caractères.</small>
                </div>
              </div>
              
              <div class="col-md-6">
                <div class="form-group">
                  <label for="password_confirmation" class="form-label">
                    Confirmer le mot de passe <span class="required">*</span>
                  </label>
                  <input type="password" 
                         class="form-control" 
                         id="password_confirmation" 
                         name="password_confirmation" 
                         required>
                </div>
              </div>
            </div>

            <div class="text-center">
              <button type="submit" class="btn btn-warning">
                <i class="fas fa-key me-2"></i>
                Changer le mot de passe
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- Actions -->
      <div class="actions-section" data-aos="fade-up" data-aos-delay="400">
        <a href="{{ route('front.index') }}" class="btn btn-outline-secondary">
          <i class="fas fa-arrow-left me-2"></i>
          Retour à l'accueil
        </a>
        
        @if(in_array($user->role, ['direction', 'logistique', 'bureau']))
          <a href="{{ route('home') }}" class="btn btn-outline-primary">
            <i class="fas fa-tachometer-alt me-2"></i>
            Tableau de bord
          </a>
        @endif
      </div>

    </div>
  </div>
</section>
@endsection 