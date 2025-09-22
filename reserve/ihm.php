<?php
 include('api.php');
include('application.php');
 

?>


<!-- Toast Notifications  -->
    
    <div class="toast-container"></div>

    <!-- Login Section -->
    <section id="login-section" class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2><i class="bi bi-book-half me-2"></i>Bibliothèque Universitaire</h2>
                <p class="mb-0">Système de gestion des accès</p>
            </div>
            <div class="login-body">
                <form id="login-form">
                    <div class="mb-3">
                        <label for="username" class="form-label">Nom d'utilisateur</label>
                        <input type="text" class="form-control" id="username" placeholder="Entrez votre nom d'utilisateur" required>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label">Mot de passe</label>
                        <input type="password" class="form-control" id="password" placeholder="Entrez votre mot de passe" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 btn-action">
                        <span id="login-text">Se connecter</span>
                        <span id="login-spinner" class="loading-spinner d-none"></span>
                    </button>
                </form>
                <div id="login-error" class="alert alert-danger mt-3 d-none"></div>
            </div>
        </div>
    </section>

    <!-- Main Application -->
    <div id="app-container" class="d-none">
        <!-- Navigation -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">
                    <i class="bi bi-book-half me-2"></i>Gestion Bibliothèque
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav me-auto">
                        <li class="nav-item">
                            <a class="nav-link active" href="#" data-section="dashboard">
                                <i class="bi bi-speedometer2 me-1"></i>Tableau de bord
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-section="entry">
                                <i class="bi bi-box-arrow-in-right me-1"></i>Enregistrement
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-section="exit">
                                <i class="bi bi-box-arrow-in-left me-1"></i>Sortie
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-section="reports">
                                <i class="bi bi-graph-up me-1"></i>Rapports
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link position-relative" href="#" data-section="alerts">
                                <i class="bi bi-bell me-1"></i>Alertes
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger alert-badge" id="alert-count">0</span>
                            </a>
                        </li>
                    </ul>
                    <div class="d-flex align-items-center">
                        <span class="navbar-text me-3" id="user-info"></span>
                        <button class="btn btn-outline-light btn-sm" id="logout-btn">
                            <i class="bi bi-box-arrow-right me-1"></i>Déconnexion
                        </button>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Dashboard Section -->
        <section id="dashboard-section" class="section active-section">
            <div class="container-fluid section-content py-4">
                <h2 class="mb-4">Tableau de bord</h2>
                <div class="row">
                    <div class="col-md-3 col-sm-6 mb-4">
                        <div class="card dashboard-card text-center text-white bg-primary">
                            <div class="card-body py-4">
                                <i class="bi bi-people-fill display-6 mb-3"></i>
                                <h3 class="stat-number" id="current-count">0</h3>
                                <p class="stat-label">Personnes présentes</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-4">
                        <div class="card dashboard-card text-center text-white bg-success">
                            <div class="card-body py-4">
                                <i class="bi bi-credit-card display-6 mb-3"></i>
                                <h3 class="stat-number" id="tokens-assigned">0</h3>
                                <p class="stat-label">Jetons assignés</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-4">
                        <div class="card dashboard-card text-center bg-warning">
                            <div class="card-body py-4">
                                <i class="bi bi-exclamation-triangle display-6 mb-3"></i>
                                <h3 class="stat-number" id="alerts-count">0</h3>
                                <p class="stat-label">Alertes actives</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 mb-4">
                        <div class="card dashboard-card text-center text-white bg-info">
                            <div class="card-body py-4">
                                <i class="bi bi-lock-fill display-6 mb-3"></i>
                                <h3 class="stat-number" id="lockers-occupied">0</h3>
                                <p class="stat-label">Casiers occupés</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-lg-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Présence par faculté</h5>
                                <button class="btn btn-sm btn-outline-primary" id="refresh-chart">
                                    <i class="bi bi-arrow-clockwise"></i>
                                </button>
                            </div>
                            <div class="card-body">
                                <canvas id="faculty-chart" height="250"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Mouvements récents</h5>
                                <button class="btn btn-sm btn-outline-primary" id="refresh-movements">
                                    <i class="bi bi-arrow-clockwise"></i>
                                </button>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover table-sm">
                                        <thead>
                                            <tr>
                                                <th>Nom</th>
                                                <th>Faculté</th>
                                                <th>Heure</th>
                                                <th>Type</th>
                                            </tr>
                                        </thead>
                                        <tbody id="recent-movements">
                                            <!-- Rempli dynamiquement -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Entry Section -->
        <section id="entry-section" class="section">
            <div class="container-fluid section-content py-4">
                <h2 class="mb-4">Enregistrement d'entrée</h2>
                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header">
                                <h5 class="mb-0">Scanner QR Code</h5>
                            </div>
                            <div class="card-body">
                                <div class="scanner-container mb-3">
                                    <video id="qr-video" playsinline></video>
                                    <div class="scanner-overlay">
                                        <div class="scanner-line"></div>
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <button id="start-scanner" class="btn btn-primary btn-action flex-fill">
                                        <i class="bi bi-camera me-1"></i> Démarrer le scanner
                                    </button>
                                    <button id="stop-scanner" class="btn btn-secondary btn-action flex-fill d-none">
                                        <i class="bi bi-camera-off me-1"></i> Arrêter le scanner
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header">
                                <h5 class="mb-0">Entrée manuelle</h5>
                            </div>
                            <div class="card-body">
                                <form id="manual-entry-form">
                                    <div class="mb-3">
                                        <label class="form-label">Type d'utilisateur</label>
                                        <div class="d-flex gap-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="user_type" id="user-type-student" value="student" checked>
                                                <label class="form-check-label" for="user-type-student">Étudiant</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="user_type" id="user-type-external" value="external">
                                                <label class="form-check-label" for="user-type-external">Abonné externe</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="user_id" class="form-label" id="user-id-label">Matricule étudiant</label>
                                        <input type="text" class="form-control" id="user_id" required>
                                    </div>
                                    <div class="mb-3 form-check form-switch">
                                        <input type="checkbox" class="form-check-input" id="need_locker">
                                        <label class="form-check-label" for="need_locker">Attribuer un casier</label>
                                    </div>
                                    <button type="submit" class="btn btn-success btn-action w-100">
                                        <i class="bi bi-check-circle me-1"></i> Enregistrer l'entrée
                                    </button>
                                </form>
                                <div id="entry-result" class="mt-3"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Exit Section -->
        <section id="exit-section" class="section">
            <div class="container-fluid section-content py-4">
                <h2 class="mb-4">Gestion des sorties</h2>
                <div class="row">
                    <div class="col-lg-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header">
                                <h5 class="mb-0">Retour de jeton</h5>
                            </div>
                            <div class="card-body">
                                <form id="return-token-form">
                                    <div class="mb-3">
                                        <label for="token_number" class="form-label">Numéro de jeton</label>
                                        <input type="text" class="form-control" id="token_number" placeholder="Entrez le numéro du jeton" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-action w-100">
                                        <i class="bi bi-arrow-return-left me-1"></i> Enregistrer le retour
                                    </button>
                                </form>
                                <div id="return-result" class="mt-3"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 mb-4">
                        <div class="card h-100">
                            <div class="card-header">
                                <h5 class="mb-0">Jetons actifs</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover table-sm">
                                        <thead>
                                            <tr>
                                                <th>Jeton</th>
                                                <th>Utilisateur</th>
                                                <th>Entrée</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="active-tokens">
                                            <!-- Rempli dynamiquement -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Reports Section -->
        <section id="reports-section" class="section">
            <div class="container-fluid section-content py-4">
                <h2 class="mb-4">Rapports et statistiques</h2>
                <div class="row mb-4">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Statistiques de fréquentation</h5>
                            </div>
                            <div class="card-body">
                                <canvas id="attendance-chart" height="300"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100">
                            <div class="card-header">
                                <h5 class="mb-0">Filtres</h5>
                            </div>
                            <div class="card-body">
                                <form id="report-filters">
                                    <div class="mb-3">
                                        <label for="report-type" class="form-label">Type de rapport</label>
                                        <select class="form-select" id="report-type">
                                            <option value="daily">Journalier</option>
                                            <option value="weekly">Hebdomadaire</option>
                                            <option value="monthly">Mensuel</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="faculty-filter" class="form-label">Faculté</label>
                                        <select class="form-select" id="faculty-filter">
                                            <option value="all">Toutes les facultés</option>
                                            <!-- Rempli dynamiquement -->
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="date-range" class="form-label">Période</label>
                                        <input type="date" class="form-control mb-2" id="start-date">
                                        <input type="date" class="form-control" id="end-date">
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-action w-100">
                                        <i class="bi bi-filter me-1"></i> Appliquer les filtres
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Détail des mouvements</h5>
                                <button class="btn btn-sm btn-outline-primary" id="export-report">
                                    <i class="bi bi-download me-1"></i> Exporter
                                </button>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover table-sm" id="movements-table">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Utilisateur</th>
                                                <th>Faculté</th>
                                                <th>Type</th>
                                                <th>Jeton</th>
                                                <th>Casier</th>
                                                <th>Heure entrée</th>
                                                <th>Heure sortie</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Rempli dynamiquement -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Alerts Section -->
        <section id="alerts-section" class="section">
            <div class="container-fluid section-content py-4">
                <h2 class="mb-4">Gestion des alertes</h2>
                <div class="row">
                    <div class="col-md-8 mb-4">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Alertes actives</h5>
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-primary" id="refresh-alerts">
                                        <i class="bi bi-arrow-clockwise"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger" id="clear-resolved">
                                        <i class="bi bi-trash"></i> Supprimer résolues
                                    </button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-hover table-sm">
                                        <thead>
                                            <tr>
                                                <th>Type</th>
                                                <th>Description</th>
                                                <th>Utilisateur</th>
                                                <th>Date</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="alerts-list">
                                            <!-- Rempli dynamiquement -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <div class="card-header">
                                <h5 class="mb-0">Statistiques des alertes</h5>
                            </div>
                            <div class="card-body">
                                <canvas id="alerts-chart" height="250"></canvas>
                            </div>
                        </div>
                        
                        <div class="card mt-4">
                            <div class="card-header">
                                <h5 class="mb-0">Actions rapides</h5>
                            </div>
                            <div class="card-body">
                                <div class="d-grid gap-2">
                                    <button class="btn btn-warning btn-action" id="check-cards">
                                        <i class="bi bi-credit-card me-1"></i> Vérifier cartes non rendues
                                    </button>
                                    <button class="btn btn-info btn-action" id="check-tokens">
                                        <i class="bi bi-key me-1"></i> Vérifier jetons non rendus
                                    </button>
                                    <button class="btn btn-danger btn-action" id="check-fraud">
                                        <i class="bi bi-shield-exclamation me-1"></i> Scanner pour fraudes
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script src="bootstrap-5.3.7-dist/js/bootstrap.bundle.min.js"></script>
    <script src="package/dist/chart.umd.min.js"></script>
    <script src="node_modules/jsqr/dist/jsQR.js"></script> -->
    
    <script>
        // Code JavaScript de l'application
        document.addEventListener('DOMContentLoaded', function() {
            // Initialisation de l'application
            const app = {
                config: {
                    apiUrl: window.location.origin + '/api.php'
                },
                user: null,
                charts: {},
                scanner: {
                    active: false,
                    video: null,
                    canvas: null,
                    context: null,
                    stream: null
                },
                
                // Initialisation de l'application
                init: function() {
                    this.checkAuth();
                    this.bindEvents();
                    this.initCharts();
                    
                    // Vérifier si nous sommes en mode développement
                    if (window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1') {
                        console.log('Mode développement activé');
                    }
                },
                
                // Vérification de l'authentification
                checkAuth: function() {
                    const userData = localStorage.getItem('library_user');
                    if (userData) {
                        this.user = JSON.parse(userData);
                        this.showApp();
                    } else {
                        this.showLogin();
                    }
                },
                
                // Liaison des événements
                bindEvents: function() {
                    // Formulaire de connexion
                    document.getElementById('login-form').addEventListener('submit', (e) => {
                        e.preventDefault();
                        this.handleLogin();
                    });
                    
                    // Navigation
                    document.querySelectorAll('[data-section]').forEach(link => {
                        link.addEventListener('click', (e) => {
                            e.preventDefault();
                            this.showSection(link.getAttribute('data-section'));
                        });
                    });
                    
                    // Déconnexion
                    document.getElementById('logout-btn').addEventListener('click', () => {
                        this.handleLogout();
                    });
                    
                    // Changement de type d'utilisateur
                    document.querySelectorAll('input[name="user_type"]').forEach(radio => {
                        radio.addEventListener('change', (e) => {
                            this.updateUserTypeLabel();
                        });
                    });
                    
                    // Formulaire d'entrée manuelle
                    document.getElementById('manual-entry-form').addEventListener('submit', (e) => {
                        e.preventDefault();
                        this.handleManualEntry();
                    });
                    
                    // Formulaire de retour de jeton
                    document.getElementById('return-token-form').addEventListener('submit', (e) => {
                        e.preventDefault();
                        this.handleTokenReturn();
                    });
                    
                    // Scanner QR
                    document.getElementById('start-scanner').addEventListener('click', () => {
                        this.startQRScanner();
                    });
                    
                    document.getElementById('stop-scanner').addEventListener('click', () => {
                        this.stopQRScanner();
                    });
                    
                    // Boutons de rafraîchissement
                    document.getElementById('refresh-chart').addEventListener('click', () => {
                        this.loadFacultyData();
                    });
                    
                    document.getElementById('refresh-movements').addEventListener('click', () => {
                        this.loadRecentMovements();
                    });
                    
                    document.getElementById('refresh-alerts').addEventListener('click', () => {
                        this.loadAlerts();
                    });
                    
                    // Initialiser le scanner
                    this.initQRScanner();
                },
                
                // Initialisation des graphiques
                initCharts: function() {
                    // Graphique des facultés
                    const facultyCtx = document.getElementById('faculty-chart').getContext('2d');
                    this.charts.faculty = new Chart(facultyCtx, {
                        type: 'bar',
                        data: {
                            labels: [],
                            datasets: [{
                                label: 'Étudiants présents',
                                data: [],
                                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                                borderColor: 'rgba(54, 162, 235, 1)',
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    display: false
                                },
                                title: {
                                    display: true,
                                    text: 'Répartition par faculté'
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: {
                                        stepSize: 1
                                    }
                                }
                            }
                        }
                    });
                    
                    // Graphique de fréquentation
                    const attendanceCtx = document.getElementById('attendance-chart').getContext('2d');
                    this.charts.attendance = new Chart(attendanceCtx, {
                        type: 'line',
                        data: {
                            labels: [],
                            datasets: [{
                                label: 'Entrées',
                                data: [],
                                backgroundColor: 'rgba(40, 167, 69, 0.2)',
                                borderColor: 'rgba(40, 167, 69, 1)',
                                borderWidth: 2,
                                tension: 0.3,
                                fill: true
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                title: {
                                    display: true,
                                    text: 'Fréquentation quotidienne'
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true
                                }
                            }
                        }
                    });
                    
                    // Graphique des alertes
                    const alertsCtx = document.getElementById('alerts-chart').getContext('2d');
                    this.charts.alerts = new Chart(alertsCtx, {
                        type: 'doughnut',
                        data: {
                            labels: ['Jetons perdus', 'Cartes non rendues', 'Tentatives de fraude'],
                            datasets: [{
                                data: [0, 0, 0],
                                backgroundColor: [
                                    'rgba(255, 193, 7, 0.7)',
                                    'rgba(220, 53, 69, 0.7)',
                                    'rgba(108, 117, 125, 0.7)'
                                ],
                                borderColor: [
                                    'rgba(255, 193, 7, 1)',
                                    'rgba(220, 53, 69, 1)',
                                    'rgba(108, 117, 125, 1)'
                                ],
                                borderWidth: 1
                            }]
                        },
                        options: {
                            responsive: true,
                            plugins: {
                                legend: {
                                    position: 'bottom'
                                }
                            }
                        }
                    });
                },
                
                // Affichage de l'application
                showApp: function() {
                    document.getElementById('login-section').classList.add('d-none');
                    document.getElementById('app-container').classList.remove('d-none');
                    
                    // Mettre à jour les informations utilisateur
                    document.getElementById('user-info').textContent = `${this.user.full_name} (${this.user.role})`;
                    
                    // Charger les données initiales
                    this.loadDashboardData();
                },
                
                // Affichage de la page de connexion
                showLogin: function() {
                    document.getElementById('login-section').classList.remove('d-none');
                    document.getElementById('app-container').classList.add('d-none');
                },
                
                // Affichage d'une section
                showSection: function(sectionId) {
                    // Mettre à jour la navigation
                    document.querySelectorAll('.nav-link').forEach(link => {
                        link.classList.remove('active');
                    });
                    document.querySelector(`[data-section="${sectionId}"]`).classList.add('active');
                    
                    // Afficher la section
                    document.querySelectorAll('.section').forEach(section => {
                        section.classList.remove('active-section');
                    });
                    document.getElementById(`${sectionId}-section`).classList.add('active-section');
                    
                    // Charger les données spécifiques à la section
                    switch(sectionId) {
                        case 'dashboard':
                            this.loadDashboardData();
                            break;
                        case 'alerts':
                            this.loadAlerts();
                            break;
                        case 'reports':
                            this.loadReports();
                            break;
                        case 'exit':
                            this.loadActiveTokens();
                            break;
                    }
                    
                    // Arrêter le scanner si on quitte la section d'entrée
                    if (sectionId !== 'entry') {
                        this.stopQRScanner();
                    }
                },
                
                // Gestion de la connexion
                handleLogin: function() {
                    const username = document.getElementById('username').value;
                    const password = document.getElementById('password').value;
                    
                    if (!username || !password) {
                        this.showError('Veuillez remplir tous les champs', 'login-error');
                        return;
                    }
                    
                    // Afficher l'indicateur de chargement
                    document.getElementById('login-text').classList.add('d-none');
                    document.getElementById('login-spinner').classList.remove('d-none');
                    
                    // Envoyer la requête
                    fetch(`${this.config.apiUrl}?action=login`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ username, password })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            this.user = data.user;
                            localStorage.setItem('library_user', JSON.stringify(data.user));
                            this.showApp();
                            this.showToast('Connexion réussie', 'success');
                        } else {
                            this.showError(data.error, 'login-error');
                        }
                    })
                    .catch(error => {
                        console.error('Erreur:', error);
                        this.showError('Erreur de connexion au serveur', 'login-error');
                    })
                    .finally(() => {
                        // Cacher l'indicateur de chargement
                        document.getElementById('login-text').classList.remove('d-none');
                        document.getElementById('login-spinner').classList.add('d-none');
                    });
                },
                
                // Gestion de la déconnexion
                handleLogout: function() {
                    fetch(`${this.config.apiUrl}?action=logout`, {
                        method: 'POST'
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            localStorage.removeItem('library_user');
                            this.user = null;
                            this.showLogin();
                            this.showToast('Déconnexion réussie', 'success');
                        }
                    })
                    .catch(error => {
                        console.error('Erreur:', error);
                    });
                },
                
                // Chargement des données du tableau de bord
                loadDashboardData: function() {
                    fetch(`${this.config.apiUrl}?action=get_dashboard_data`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.error) {
                            console.error(data.error);
                            return;
                        }
                        
                        // Mise à jour des compteurs
                        document.getElementById('current-count').textContent = data.current_count;
                        document.getElementById('tokens-assigned').textContent = data.tokens_assigned;
                        document.getElementById('alerts-count').textContent = data.alerts_count;
                        document.getElementById('alert-count').textContent = data.alerts_count;
                        document.getElementById('lockers-occupied').textContent = data.lockers_occupied;
                        
                        // Mise à jour des mouvements récents
                        this.updateRecentMovements(data.recent_movements);
                        
                        // Mise à jour du graphique des facultés
                        this.updateFacultyChart(data.faculty_data);
                    })
                    .catch(error => {
                        console.error('Erreur lors du chargement des données:', error);
                    });
                },
                
                // Mise à jour des mouvements récents
                updateRecentMovements: function(movements) {
                    const tbody = document.getElementById('recent-movements');
                    tbody.innerHTML = '';
                    
                    movements.forEach(movement => {
                        const row = document.createElement('tr');
                        
                        const nameCell = document.createElement('td');
                        nameCell.textContent = movement.name;
                        
                        const facultyCell = document.createElement('td');
                        facultyCell.textContent = movement.faculty || 'Externe';
                        
                        const timeCell = document.createElement('td');
                        const entryTime = new Date(movement.entry_time);
                        timeCell.textContent = entryTime.toLocaleTimeString();
                        
                        const typeCell = document.createElement('td');
                        const badge = document.createElement('span');
                        badge.classList.add('badge', movement.exit_time ? 'bg-danger' : 'bg-success');
                        badge.textContent = movement.exit_time ? 'Sortie' : 'Entrée';
                        typeCell.appendChild(badge);
                        
                        row.appendChild(nameCell);
                        row.appendChild(facultyCell);
                        row.appendChild(timeCell);
                        row.appendChild(typeCell);
                        
                        tbody.appendChild(row);
                    });
                },
                
                // Mise à jour du graphique des facultés
                updateFacultyChart: function(facultyData) {
                    const labels = facultyData.map(item => item.name);
                    const data = facultyData.map(item => item.count);
                    
                    this.charts.faculty.data.labels = labels;
                    this.charts.faculty.data.datasets[0].data = data;
                    this.charts.faculty.update();
                },
                
                // Mise à jour du label selon le type d'utilisateur
                updateUserTypeLabel: function() {
                    const userType = document.querySelector('input[name="user_type"]:checked').value;
                    const label = document.getElementById('user-id-label');
                    
                    if (userType === 'student') {
                        label.textContent = 'Matricule étudiant';
                    } else {
                        label.textContent = 'ID abonné';
                    }
                },
                
                // Gestion de l'entrée manuelle
                handleManualEntry: function() {
                    const userType = document.querySelector('input[name="user_type"]:checked').value;
                    const userId = document.getElementById('user_id').value.trim();
                    const needLocker = document.getElementById('need_locker').checked;
                    
                    if (!userId) {
                        this.showError('Veuillez saisir un identifiant', 'entry-result');
                        return;
                    }
                    
                    // Vérifier d'abord l'utilisateur
                    const checkAction = userType === 'student' ? 'check_student' : 'check_subscriber';
                    const checkData = userType === 'student' ? { matricule: userId } : { subscriber_id: userId };
                    
                    fetch(`${this.config.apiUrl}?action=${checkAction}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify(checkData)
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Attribuer un jeton
                            return fetch(`${this.config.apiUrl}?action=assign_token`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json'
                                },
                                body: JSON.stringify({
                                    user_id: userType === 'student' ? data.student.id : data.subscriber.id,
                                    user_type: userType,
                                    need_locker: needLocker
                                })
                            });
                        } else {
                            throw new Error(data.error || 'Erreur de vérification');
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            let message = `Entrée enregistrée avec succès. Jeton: ${data.token}`;
                            if (data.locker) {
                                message += `, Casier: ${data.locker}`;
                            }
                            this.showSuccess(message, 'entry-result');
                            document.getElementById('manual-entry-form').reset();
                            
                            // Mettre à jour le tableau de bord
                            this.loadDashboardData();
                        } else {
                            throw new Error(data.error || 'Erreur d\'attribution');
                        }
                    })
                    .catch(error => {
                        console.error('Erreur lors de l\'enregistrement:', error);
                        this.showError(error.message, 'entry-result');
                    });
                },
                
                // Gestion du retour de jeton
                handleTokenReturn: function() {
                    const tokenNumber = document.getElementById('token_number').value.trim();
                    
                    if (!tokenNumber) {
                        this.showError('Veuillez saisir un numéro de jeton', 'return-result');
                        return;
                    }
                    
                    fetch(`${this.config.apiUrl}?action=return_token`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ token_number: tokenNumber })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            this.showSuccess('Jeton retourné avec succès', 'return-result');
                            document.getElementById('return-token-form').reset();
                            
                            // Mettre à jour le tableau de bord et la liste des jetons actifs
                            this.loadDashboardData();
                            this.loadActiveTokens();
                        } else {
                            throw new Error(data.error || 'Erreur de retour');
                        }
                    })
                    .catch(error => {
                        console.error('Erreur lors du retour:', error);
                        this.showError(error.message, 'return-result');
                    });
                },
                
                // Initialisation du scanner QR
                initQRScanner: function() {
                    this.scanner.video = document.getElementById('qr-video');
                    this.scanner.canvas = document.createElement('canvas');
                    this.scanner.context = this.scanner.canvas.getContext('2d');
                },
                
                // Démarrage du scanner QR
                startQRScanner: function() {
                    if (this.scanner.active) return;
                    
                    navigator.mediaDevices.getUserMedia({ video: { facingMode: "environment" } })
                    .then(stream => {
                        this.scanner.stream = stream;
                        this.scanner.video.srcObject = stream;
                        this.scanner.video.setAttribute("playsinline", true);
                        this.scanner.video.play();
                        
                        this.scanner.active = true;
                        document.getElementById('start-scanner').classList.add('d-none');
                        document.getElementById('stop-scanner').classList.remove('d-none');
                        
                        requestAnimationFrame(this.scanQRCode.bind(this));
                    })
                    .catch(error => {
                        console.error('Erreur d\'accès à la caméra:', error);
                        this.showError('Impossible d\'accéder à la caméra', 'entry-result');
                    });
                },
                
                // Arrêt du scanner QR
                stopQRScanner: function() {
                    if (!this.scanner.active) return;
                    
                    this.scanner.active = false;
                    document.getElementById('start-scanner').classList.remove('d-none');
                    document.getElementById('stop-scanner').classList.add('d-none');
                    
                    if (this.scanner.stream) {
                        this.scanner.stream.getTracks().forEach(track => track.stop());
                        this.scanner.stream = null;
                        this.scanner.video.srcObject = null;
                    }
                },
                
                // Scan des codes QR
                scanQRCode: function() {
                    if (!this.scanner.active) return;
                    
                    if (this.scanner.video.readyState === this.scanner.video.HAVE_ENOUGH_DATA) {
                        this.scanner.canvas.height = this.scanner.video.videoHeight;
                        this.scanner.canvas.width = this.scanner.video.videoWidth;
                        this.scanner.context.drawImage(this.scanner.video, 0, 0, this.scanner.canvas.width, this.scanner.canvas.height);
                        
                        const imageData = this.scanner.context.getImageData(0, 0, this.scanner.canvas.width, this.scanner.canvas.height);
                        const code = jsQR(imageData.data, imageData.width, imageData.height, {
                            inversionAttempts: "dontInvert",
                        });
                        
                        if (code) {
                            this.stopQRScanner();
                            this.processQRCode(code.data);
                        }
                    }
                    
                    if (this.scanner.active) {
                        requestAnimationFrame(this.scanQRCode.bind(this));
                    }
                },
                
                // Traitement du code QR scanné
                processQRCode: function(qrData) {
                    try {
                        const data = JSON.parse(qrData);
                        
                        if (data.type === 'student' && data.matricule) {
                            document.getElementById('user-type-student').checked = true;
                            this.updateUserTypeLabel();
                            document.getElementById('user_id').value = data.matricule;
                            this.handleManualEntry();
                        } else if (data.type === 'external' && data.subscriber_id) {
                            document.getElementById('user-type-external').checked = true;
                            this.updateUserTypeLabel();
                            document.getElementById('user_id').value = data.subscriber_id;
                            this.handleManualEntry();
                        } else {
                            throw new Error('Format de QR code non reconnu');
                        }
                    } catch (error) {
                        console.error('Erreur de traitement QR:', error);
                        this.showError('QR code invalide', 'entry-result');
                        this.startQRScanner();
                    }
                },
                
                // Chargement des jetons actifs
                loadActiveTokens: function() {
                    // Implémentation à compléter
                    console.log('Chargement des jetons actifs');
                },
                
                // Chargement des alertes
                loadAlerts: function() {
                    // Implémentation à compléter
                    console.log('Chargement des alertes');
                },
                
                // Chargement des rapports
                loadReports: function() {
                    // Implémentation à compléter
                    console.log('Chargement des rapports');
                },
                
                // Chargement des données de faculté
                loadFacultyData: function() {
                    // Implémentation à compléter
                    console.log('Chargement des données de faculté');
                },
                
                // Chargement des mouvements récents
                loadRecentMovements: function() {
                    // Implémentation à compléter
                    console.log('Chargement des mouvements récents');
                },
                
                // Affichage d'un message d'erreur
                showError: function(message, elementId = null) {
                    const div = document.createElement('div');
                    div.className = 'alert alert-danger';
                    div.textContent = message;
                    
                    if (elementId) {
                        const container = document.getElementById(elementId);
                        container.innerHTML = '';
                        container.appendChild(div);
                    } else {
                        this.showToast(message, 'error');
                    }
                },
                
                // Affichage d'un message de succès
                showSuccess: function(message, elementId = null) {
                    const div = document.createElement('div');
                    div.className = 'alert alert-success';
                    div.textContent = message;
                    
                    if (elementId) {
                        const container = document.getElementById(elementId);
                        container.innerHTML = '';
                        container.appendChild(div);
                    } else {
                        this.showToast(message, 'success');
                    }
                },
                
                // Affichage d'une notification toast
                showToast: function(message, type = 'info') {
                    const toastContainer = document.querySelector('.toast-container');
                    const toast = document.createElement('div');
                    toast.className = `toast align-items-center text-white bg-${type} border-0`;
                    toast.innerHTML = `
                        <div class="d-flex">
                            <div class="toast-body">
                                ${message}
                            </div>
                            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                        </div>
                    `;
                    
                    toastContainer.appendChild(toast);
                    
                    const bsToast = new bootstrap.Toast(toast);
                    bsToast.show();
                    
                    // Supprimer le toast du DOM après sa disparition
                    toast.addEventListener('hidden.bs.toast', () => {
                        toast.remove();
                    });
                }
            };
            
            // Initialiser l'application
            app.init();
        });
    </script>
  

