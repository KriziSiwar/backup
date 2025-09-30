/**
 * API Client pour Gestion Pneus
 * Gère toutes les communications avec le backend
 */

class ApiClient {
    constructor() {
        this.baseUrl = '/api';
        this.token = localStorage.getItem('auth_token');
        this.headers = {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
        };
    }

    /**
     * Définir le token d'authentification
     */
    setToken(token) {
        this.token = token;
        localStorage.setItem('auth_token', token);
        if (token) {
            this.headers['Authorization'] = `Bearer ${token}`;
        } else {
            delete this.headers['Authorization'];
        }
    }

    /**
     * Effectuer une requête HTTP
     */
    async request(endpoint, options = {}) {
        const url = `${this.baseUrl}${endpoint}`;
        const config = {
            headers: this.headers,
            ...options
        };

        try {
            const response = await fetch(url, config);
            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Erreur de requête');
            }

            return data;
        } catch (error) {
            console.error('Erreur API:', error);
            throw error;
        }
    }

    /**
     * Authentification
     */
    async login(email, password) {
        const data = await this.request('/auth/login', {
            method: 'POST',
            body: JSON.stringify({ email, password })
        });

        if (data.success && data.token) {
            this.setToken(data.token);
        }

        return data;
    }

    async logout() {
        try {
            await this.request('/auth/logout', { method: 'POST' });
        } finally {
            this.setToken(null);
            localStorage.removeItem('auth_token');
        }
    }

    async getCurrentUser() {
        return await this.request('/auth/me');
    }

    /**
     * Statistiques
     */
    async getDashboardStats() {
        return await this.request('/statistics/dashboard');
    }

    async getUserStats() {
        return await this.request('/statistics/users');
    }

    async getTyreStats() {
        return await this.request('/statistics/tyres');
    }

    async getVehicleStats() {
        return await this.request('/statistics/vehicles');
    }

    async getRealtimeStats() {
        return await this.request('/statistics/realtime');
    }

    /**
     * Gestion des utilisateurs (Admin)
     */
    async getUsers() {
        return await this.request('/admin/users');
    }

    async createUser(userData) {
        return await this.request('/admin/users', {
            method: 'POST',
            body: JSON.stringify(userData)
        });
    }

    async updateUser(userId, userData) {
        return await this.request(`/admin/users/${userId}`, {
            method: 'PUT',
            body: JSON.stringify(userData)
        });
    }

    async deleteUser(userId) {
        return await this.request(`/admin/users/${userId}`, {
            method: 'DELETE'
        });
    }

    /**
     * Messages de contact (Admin)
     */
    async getContactMessages() {
        return await this.request('/admin/contact-messages');
    }

    async getContactMessage(messageId) {
        return await this.request(`/admin/contact-messages/${messageId}`);
    }

    async deleteContactMessage(messageId) {
        return await this.request(`/admin/contact-messages/${messageId}`, {
            method: 'DELETE'
        });
    }

    /**
     * Gestion des pneus
     */
    async getTyres() {
        return await this.request('/tyres');
    }

    async createTyre(tyreData) {
        return await this.request('/tyres', {
            method: 'POST',
            body: JSON.stringify(tyreData)
        });
    }

    async updateTyre(tyreId, tyreData) {
        return await this.request(`/tyres/${tyreId}`, {
            method: 'PUT',
            body: JSON.stringify(tyreData)
        });
    }

    async deleteTyre(tyreId) {
        return await this.request(`/tyres/${tyreId}`, {
            method: 'DELETE'
        });
    }

    /**
     * Gestion des véhicules
     */
    async getVehicles() {
        return await this.request('/vehicles');
    }

    async createVehicle(vehicleData) {
        return await this.request('/vehicles', {
            method: 'POST',
            body: JSON.stringify(vehicleData)
        });
    }

    async updateVehicle(vehicleId, vehicleData) {
        return await this.request(`/vehicles/${vehicleId}`, {
            method: 'PUT',
            body: JSON.stringify(vehicleData)
        });
    }

    async deleteVehicle(vehicleId) {
        return await this.request(`/vehicles/${vehicleId}`, {
            method: 'DELETE'
        });
    }
}

/**
 * Gestionnaire d'interface utilisateur pour les statistiques
 */
class DashboardManager {
    constructor() {
        this.api = new ApiClient();
        this.updateInterval = null;
    }

    /**
     * Initialiser le dashboard
     */
    async init() {
        try {
            await this.loadDashboardStats();
            this.startAutoRefresh();
        } catch (error) {
            console.error('Erreur d\'initialisation du dashboard:', error);
            this.showError('Erreur de chargement des données');
        }
    }

    /**
     * Charger les statistiques du dashboard
     */
    async loadDashboardStats() {
        try {
            const response = await this.api.getDashboardStats();
            
            if (response.success) {
                this.updateDashboardUI(response.data);
            } else {
                throw new Error(response.message);
            }
        } catch (error) {
            console.error('Erreur de chargement des statistiques:', error);
            this.showError('Impossible de charger les statistiques');
        }
    }

    /**
     * Mettre à jour l'interface utilisateur
     */
    updateDashboardUI(data) {
        // Mettre à jour les compteurs
        this.updateCounter('users-count', data.users.total);
        this.updateCounter('tyres-count', data.tyres.total);
        this.updateCounter('vehicles-count', data.vehicles.total);
        this.updateCounter('messages-count', data.messages.total);

        // Mettre à jour les graphiques si ils existent
        this.updateCharts(data);

        // Mettre à jour les dernières activités
        this.updateRecentActivities(data);
    }

    /**
     * Mettre à jour un compteur
     */
    updateCounter(elementId, value) {
        const element = document.getElementById(elementId);
        if (element) {
            element.textContent = value.toLocaleString();
        }
    }

    /**
     * Mettre à jour les graphiques
     */
    updateCharts(data) {
        // Ici tu peux ajouter la logique pour les graphiques
        // Par exemple avec Chart.js ou autre librairie
        console.log('Données pour graphiques:', data);
    }

    /**
     * Mettre à jour les activités récentes
     */
    updateRecentActivities(data) {
        const container = document.getElementById('recent-activities');
        if (container && data.system.last_activity) {
            // Logique pour afficher les activités récentes
        }
    }

    /**
     * Démarrer la mise à jour automatique
     */
    startAutoRefresh() {
        this.updateInterval = setInterval(() => {
            this.loadDashboardStats();
        }, 30000); // Mise à jour toutes les 30 secondes
    }

    /**
     * Arrêter la mise à jour automatique
     */
    stopAutoRefresh() {
        if (this.updateInterval) {
            clearInterval(this.updateInterval);
            this.updateInterval = null;
        }
    }

    /**
     * Afficher une erreur
     */
    showError(message) {
        // Créer une notification d'erreur
        const alert = document.createElement('div');
        alert.className = 'alert alert-danger alert-dismissible fade show';
        alert.innerHTML = `
            <i class="fas fa-exclamation-triangle me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        const container = document.querySelector('.content-header') || document.body;
        container.insertBefore(alert, container.firstChild);
    }

    /**
     * Afficher un succès
     */
    showSuccess(message) {
        const alert = document.createElement('div');
        alert.className = 'alert alert-success alert-dismissible fade show';
        alert.innerHTML = `
            <i class="fas fa-check-circle me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;

        const container = document.querySelector('.content-header') || document.body;
        container.insertBefore(alert, container.firstChild);
    }
}

/**
 * Gestionnaire de formulaires
 */
class FormManager {
    constructor() {
        this.api = new ApiClient();
    }

    /**
     * Gérer la soumission d'un formulaire
     */
    async handleFormSubmit(formElement, endpoint, method = 'POST') {
        const formData = new FormData(formElement);
        const data = Object.fromEntries(formData.entries());

        try {
            const response = await this.api.request(endpoint, {
                method: method,
                body: JSON.stringify(data)
            });

            return response;
        } catch (error) {
            throw error;
        }
    }

    /**
     * Valider un formulaire
     */
    validateForm(formElement) {
        const inputs = formElement.querySelectorAll('input[required], select[required], textarea[required]');
        let isValid = true;

        inputs.forEach(input => {
            if (!input.value.trim()) {
                input.classList.add('is-invalid');
                isValid = false;
            } else {
                input.classList.remove('is-invalid');
            }
        });

        return isValid;
    }
}

// Exporter les classes pour utilisation globale
window.ApiClient = ApiClient;
window.DashboardManager = DashboardManager;
window.FormManager = FormManager;

// Initialiser automatiquement si on est sur le dashboard
document.addEventListener('DOMContentLoaded', function() {
    if (document.querySelector('.dashboard-stats')) {
        const dashboard = new DashboardManager();
        dashboard.init();
    }
}); 