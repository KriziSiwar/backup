# Gestion Pneus - Mercedes-Benz Sierre

Application web complète pour la gestion du gardiennage de pneus chez un garage agréé Mercedes-Benz à Sierre.

## 🎯 Objectifs

Cette application permet de gérer efficacement le stockage et la consultation des pneus avec les fonctionnalités suivantes :

### Fonctions Principales

1. **Gestion des entrées/sorties** - Enregistrement et suivi des pneus en stock
2. **Consultation rapide** - Recherche instantanée par numéro de châssis ou QR code
3. **Interaction QR** - Scan de QR codes pour accès rapide aux informations
4. **Historique complet** - Suivi de tous les mouvements de stock

### Profils Utilisateurs

- **Direction** → Accès complet à toutes les fonctionnalités
- **Logistique** → Gestion du stock et entrées/sorties
- **Bureau** → Consultation rapide et historique

## 🚀 Installation

### Prérequis

- PHP 8.0+
- Composer
- MySQL 5.7+
- Node.js (pour les assets)

### Installation

1. **Cloner le projet**
```bash
git clone [url-du-repo]
cd gardiennagePneus
```

2. **Installer les dépendances PHP**
```bash
composer install
```

3. **Configurer l'environnement**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configurer la base de données**
```bash
# Dans .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gardiennage_pneus
DB_USERNAME=root
DB_PASSWORD=
```

5. **Migrer la base de données**
```bash
php artisan migrate
```

6. **Seeder les données initiales**
```bash
php artisan db:seed
```

7. **Installer les dépendances frontend**
```bash
npm install
npm run dev
```

8. **Démarrer le serveur**
```bash
php artisan serve
```

## 📋 Fonctionnalités

### 🔐 Authentification et Rôles

- **Système de connexion sécurisé**
- **Gestion des rôles** : Direction, Logistique, Bureau
- **Redirection automatique** selon le rôle
- **Middleware de protection** des routes

### 📊 Dashboard par Rôle

#### Direction
- Vue d'ensemble complète
- Statistiques détaillées
- Gestion des utilisateurs
- Rapports et exports

#### Logistique
- Gestion du stock
- Entrées/sorties de pneus
- Gestion des casiers
- Mouvements de stock

#### Bureau
- Consultation rapide
- Recherche par châssis
- Historique des mouvements

### 🔍 Consultation Rapide

- **Recherche par numéro de châssis** (6 derniers chiffres)
- **Scanner QR code** pour accès instantané
- **Informations détaillées** : véhicule, pneus, casier
- **Historique complet** des mouvements

### 📦 Gestion des Entrées/Sorties

- **Identification du véhicule** par scan ou saisie
- **Création/mise à jour de casiers**
- **Saisie des dimensions et usure** des pneus
- **Génération automatique de QR codes**
- **Stockage hors casier** (code 3960)

### 📱 Interface Mobile

- **Design responsive** pour tous les écrans
- **Scanner QR code** via caméra mobile
- **Interface tactile** optimisée

### 📈 Rapports et Statistiques

- **Statistiques en temps réel**
- **Exports CSV** des données
- **Graphiques interactifs**
- **Historique des mouvements**

## 🛠️ Structure Technique

### Architecture

```
gardiennagePneus/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/           # Contrôleurs admin
│   │   ├── Api/             # API endpoints
│   │   └── ConsultationController.php
│   ├── Models/              # Modèles Eloquent
│   └── Services/            # Services métier
├── resources/views/
│   ├── admin/              # Vues admin
│   ├── layouts/            # Layouts principaux
│   └── consultation-rapide.blade.php
├── public/
│   ├── css/               # Styles CSS
│   ├── js/                # JavaScript
│   └── img/               # Images et logos
└── routes/
    ├── web.php            # Routes web
    └── api.php            # Routes API
```

### Modèles Principaux

- **User** - Utilisateurs et rôles
- **Vehicle** - Véhicules et propriétaires
- **Tyre** - Pneus et caractéristiques
- **Locker** - Casiers de stockage
- **StockMovement** - Mouvements de stock
- **Audit** - Historique des actions

### Technologies Utilisées

- **Backend** : Laravel 10, PHP 8.0+
- **Frontend** : Bootstrap 5, jQuery, Chart.js
- **Base de données** : MySQL
- **QR Codes** : HTML5 QR Code Scanner
- **Authentification** : Laravel Sanctum

## 🔧 Configuration

### Variables d'environnement importantes

```env
APP_NAME="Gestion Pneus - Mercedes-Benz"
APP_ENV=production
APP_DEBUG=false

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=gardiennage_pneus
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="noreply@gardiennage-pneus.ch"
MAIL_FROM_NAME="${APP_NAME}"
```

### Permissions des dossiers

```bash
chmod -R 755 storage/
chmod -R 755 bootstrap/cache/
```

## 📱 Utilisation

### Connexion

1. Accéder à l'application
2. Se connecter avec ses identifiants
3. Redirection automatique selon le rôle

### Gestion des Entrées/Sorties

1. **Nouveau stockage**
   - Rechercher le véhicule par châssis
   - Scanner QR code ou document
   - Saisir les informations des pneus
   - Assigner un casier
   - Générer le QR code

2. **Consultation rapide**
   - Saisir le numéro de châssis
   - Scanner le QR code du casier
   - Consulter les informations détaillées

3. **Historique**
   - Consulter tous les mouvements
   - Filtrer par date, véhicule, action
   - Exporter les données

### Raccourcis Clavier

- `Ctrl+S` : Sauvegarder
- `Ctrl+K` : Focus sur la recherche
- `Escape` : Fermer les modales

## 🔒 Sécurité

- **Authentification** obligatoire
- **Middleware de rôles** pour protéger les routes
- **Validation** des données côté serveur
- **CSRF protection** sur tous les formulaires
- **Audit trail** de toutes les actions

## 📊 Maintenance

### Tâches Cron recommandées

```bash
# Nettoyage des logs
0 2 * * * php artisan log:clear

# Sauvegarde de la base de données
0 3 * * * php artisan backup:run

# Nettoyage des sessions expirées
0 4 * * * php artisan session:gc
```

### Monitoring

- **Logs Laravel** : `storage/logs/laravel.log`
- **Erreurs PHP** : `/var/log/php_errors.log`
- **Base de données** : Monitoring MySQL

## 🚀 Déploiement

### Production

1. **Optimiser l'application**
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
composer install --optimize-autoloader --no-dev
```

2. **Configurer le serveur web**
```apache
# Apache .htaccess
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteRule ^(.*)$ public/$1 [L]
</IfModule>
```

3. **Sécuriser l'application**
```bash
# Désactiver le debug
APP_DEBUG=false

# Configurer HTTPS
FORCE_HTTPS=true
```

## 🤝 Contribution

1. Fork le projet
2. Créer une branche feature (`git checkout -b feature/AmazingFeature`)
3. Commit les changements (`git commit -m 'Add some AmazingFeature'`)
4. Push vers la branche (`git push origin feature/AmazingFeature`)
5. Ouvrir une Pull Request

## 📄 Licence

Ce projet est développé pour Mercedes-Benz Sierre. Tous droits réservés.

## 📞 Support

Pour toute question ou problème :

- **Email** : support@gardiennage-pneus.ch
- **Téléphone** : +41 XX XXX XX XX
- **Documentation** : [Lien vers la documentation]

---

**Version** : 1.0.0  
**Dernière mise à jour** : 2024  
**Développé pour** : Mercedes-Benz Sierre
