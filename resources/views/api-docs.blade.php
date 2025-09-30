@extends('layouts.front')

@section('title', 'Documentation API - Gestion Pneus')
@section('meta_description', 'Documentation complète de l\'API REST pour l\'intégration frontend-backend.')

@push('styles')
<style>
.api-section {
    margin-bottom: 3rem;
    padding: 2rem;
    background: #f8f9fa;
    border-radius: 10px;
    border-left: 4px solid #ff9100;
}

.endpoint {
    background: #fff;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 1.5rem;
    margin: 1rem 0;
}

.method {
    display: inline-block;
    padding: 0.25rem 0.75rem;
    border-radius: 4px;
    font-weight: bold;
    font-size: 0.875rem;
    text-transform: uppercase;
}

.method.get { background: #28a745; color: white; }
.method.post { background: #007bff; color: white; }
.method.put { background: #ffc107; color: black; }
.method.delete { background: #dc3545; color: white; }

.url {
    font-family: 'Courier New', monospace;
    background: #f8f9fa;
    padding: 0.5rem;
    border-radius: 4px;
    margin: 0.5rem 0;
}

.code-block {
    background: #2d3748;
    color: #e2e8f0;
    padding: 1rem;
    border-radius: 8px;
    font-family: 'Courier New', monospace;
    overflow-x: auto;
    margin: 1rem 0;
}

.architecture-diagram {
    text-align: center;
    margin: 2rem 0;
    padding: 2rem;
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 10px;
}

.flow-step {
    display: inline-block;
    margin: 0 1rem;
    padding: 1rem;
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.flow-arrow {
    font-size: 1.5rem;
    color: #ff9100;
    margin: 0 0.5rem;
}
</style>
@endpush

@section('content')
<!-- ======= Hero Section ======= -->
<section class="hero-section" style="background: linear-gradient(135deg, rgba(24, 24, 24, 0.9) 0%, rgba(24, 24, 24, 0.7) 100%), url('/frontend/assets/img/misc/misc-5.webp'); background-size: cover; background-position: center; padding: 8rem 0 4rem; color: white; text-align: center;">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <h1 data-aos="fade-up">Documentation API</h1>
                <p data-aos="fade-up" data-aos-delay="200">
                    Guide complet pour l'intégration frontend-backend
                </p>
            </div>
        </div>
    </div>
</section>

<!-- ======= Architecture Section ======= -->
<section class="architecture-section py-5">
    <div class="container">
        <div class="architecture-diagram">
            <h3>Architecture Frontend-Backend</h3>
            <div class="row justify-content-center">
                <div class="col-md-3">
                    <div class="flow-step">
                        <i class="fas fa-desktop fa-2x text-primary mb-2"></i>
                        <h5>Frontend</h5>
                        <p>Interface utilisateur</p>
                    </div>
                </div>
                <div class="col-md-1 d-flex align-items-center">
                    <i class="fas fa-arrow-right flow-arrow"></i>
                </div>
                <div class="col-md-3">
                    <div class="flow-step">
                        <i class="fas fa-server fa-2x text-success mb-2"></i>
                        <h5>API REST</h5>
                        <p>Communication JSON</p>
                    </div>
                </div>
                <div class="col-md-1 d-flex align-items-center">
                    <i class="fas fa-arrow-right flow-arrow"></i>
                </div>
                <div class="col-md-3">
                    <div class="flow-step">
                        <i class="fas fa-database fa-2x text-warning mb-2"></i>
                        <h5>Backend</h5>
                        <p>Logique métier</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ======= API Documentation ======= -->
<section class="api-documentation py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <!-- Authentification -->
                <div class="api-section">
                    <h2><i class="fas fa-key"></i> Authentification</h2>
                    <p>L'API utilise Laravel Sanctum pour l'authentification par token.</p>
                    
                    <div class="endpoint">
                        <h4><span class="method post">POST</span> Connexion</h4>
                        <div class="url">/api/auth/login</div>
                        <p><strong>Headers requis :</strong></p>
                        <div class="code-block">
Accept: application/json
Content-Type: application/json
                        </div>
                        <p><strong>Body :</strong></p>
                        <div class="code-block">
{
    "email": "user@example.com",
    "password": "password123"
}
                        </div>
                        <p><strong>Réponse :</strong></p>
                        <div class="code-block">
{
    "success": true,
    "token": "1|abc123...",
    "user": {
        "id": 1,
        "name": "John Doe",
        "email": "user@example.com",
        "role": "direction"
    }
}
                        </div>
                    </div>

                    <div class="endpoint">
                        <h4><span class="method post">POST</span> Déconnexion</h4>
                        <div class="url">/api/auth/logout</div>
                        <p><strong>Headers requis :</strong></p>
                        <div class="code-block">
Authorization: Bearer {token}
Accept: application/json
                        </div>
                    </div>
                </div>

                <!-- Statistiques -->
                <div class="api-section">
                    <h2><i class="fas fa-chart-bar"></i> Statistiques</h2>
                    <p>Endpoints pour récupérer les données statistiques du dashboard.</p>
                    
                    <div class="endpoint">
                        <h4><span class="method get">GET</span> Statistiques Dashboard</h4>
                        <div class="url">/api/statistics/dashboard</div>
                        <p><strong>Headers requis :</strong></p>
                        <div class="code-block">
Authorization: Bearer {token}
Accept: application/json
                        </div>
                        <p><strong>Réponse :</strong></p>
                        <div class="code-block">
{
    "success": true,
    "data": {
        "users": {
            "total": 25,
            "by_role": {
                "direction": 3,
                "logistique": 8,
                "bureau": 5,
                "utilisateur": 9
            }
        },
        "tyres": {
            "total": 150,
            "in_stock": 120,
            "in_use": 25,
            "maintenance": 5
        },
        "vehicles": {
            "total": 45,
            "active": 40,
            "maintenance": 5
        },
        "messages": {
            "total": 12,
            "unread": 3,
            "read": 9
        }
    }
}
                        </div>
                    </div>
                </div>

                <!-- Gestion Utilisateurs -->
                <div class="api-section">
                    <h2><i class="fas fa-users"></i> Gestion Utilisateurs (Admin)</h2>
                    <p>Endpoints pour la gestion des utilisateurs (rôle direction uniquement).</p>
                    
                    <div class="endpoint">
                        <h4><span class="method get">GET</span> Liste des Utilisateurs</h4>
                        <div class="url">/api/admin/users</div>
                    </div>

                    <div class="endpoint">
                        <h4><span class="method post">POST</span> Créer un Utilisateur</h4>
                        <div class="url">/api/admin/users</div>
                        <p><strong>Body :</strong></p>
                        <div class="code-block">
{
    "name": "Nouvel Utilisateur",
    "email": "nouveau@example.com",
    "password": "password123",
    "role": "logistique"
}
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Sidebar -->
                <div class="card">
                    <div class="card-header">
                        <h5><i class="fas fa-info-circle"></i> Informations</h5>
                    </div>
                    <div class="card-body">
                        <h6>Base URL</h6>
                        <code>http://127.0.0.1:8000/api</code>
                        
                        <hr>
                        
                        <h6>Authentification</h6>
                        <p>Utilisez le token reçu lors de la connexion dans le header :</p>
                        <code>Authorization: Bearer {token}</code>
                        
                        <hr>
                        
                        <h6>Codes de Réponse</h6>
                        <ul class="list-unstyled">
                            <li><span class="badge bg-success">200</span> Succès</li>
                            <li><span class="badge bg-warning">401</span> Non authentifié</li>
                            <li><span class="badge bg-danger">403</span> Accès refusé</li>
                            <li><span class="badge bg-danger">404</span> Non trouvé</li>
                            <li><span class="badge bg-danger">500</span> Erreur serveur</li>
                        </ul>
                    </div>
                </div>

                <!-- Exemple JavaScript -->
                <div class="card mt-3">
                    <div class="card-header">
                        <h5><i class="fas fa-code"></i> Exemple JavaScript</h5>
                    </div>
                    <div class="card-body">
                        <h6>Connexion</h6>
                        <div class="code-block">
const api = new ApiClient();

// Connexion
const response = await api.login('user@example.com', 'password123');
if (response.success) {
    console.log('Connecté:', response.user);
}

// Récupérer les statistiques
const stats = await api.getDashboardStats();
console.log('Statistiques:', stats.data);
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ======= Test API Section ======= -->
<section class="test-api-section py-5 bg-light">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <h2><i class="fas fa-vial"></i> Tester l'API</h2>
                <p>Utilisez Postman ou curl pour tester les endpoints</p>
                
                <div class="row justify-content-center">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h5><i class="fab fa-postman"></i> Postman</h5>
                                <p>Importez cette collection :</p>
                                <a href="#" class="btn btn-primary">Télécharger Collection</a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h5><i class="fas fa-terminal"></i> cURL</h5>
                                <p>Exemple de commande :</p>
                                <div class="code-block">
curl -X POST http://127.0.0.1:8000/api/auth/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"email":"user@example.com","password":"password123"}'
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection 