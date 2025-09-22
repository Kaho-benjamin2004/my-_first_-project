<?php
include('api.php');
// include('application.php');
session_start();
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Authentification  reception Bibliothèque</title>
    <link href="bootstrap-5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style1.css">
    <link rel="stylesheet" href="style2.css">
</head>
<body>
    <div class="container">
        <div class="auth-container">
            <div class="auth-header">
                <h2><i class="bi bi-book-half"></i> Bibliothèque Universitaire</h2>
                <p class="mb-0">Système d'authentification par QR Code</p>
            </div>
            
            <div class="auth-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="auth-option active" id="option-scan">
                            <div class="text-center mb-3">
                                <i class="bi bi-upc-scan display-1 text-primary"></i>
                            </div>
                            <h4 class="text-center">Scanner votre carte étudiante</h4>
                            <p class="text-center text-muted">Utilisez le QR code présent sur votre carte étudiante pour vous authentifier rapidement</p>
                            
                            <div class="scanner-container mt-4">
                                <video id="qr-video" playsinline></video>
                                <div class="scanner-overlay">
                                    <div class="scanner-line"></div>
                                </div>
                            </div>
                            
                            <div class="d-flex gap-2 mt-3">
                                <button id="start-scanner" class="btn btn-primary btn-auth w-100">
                                    <i class="bi bi-camera me-1"></i> Démarrer le scanner
                                </button>
                                <button id="stop-scanner" class="btn btn-secondary btn-auth w-100 d-none">
                                    <i class="bi bi-camera-off me-1"></i> Arrêter le scanner
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="auth-option" id="option-manual">
                            <div class="text-center mb-3">
                                <i class="bi bi-keyboard display-1 text-secondary"></i>
                            </div>
                            <h4 class="text-center">Authentification manuelle</h4>
                            <p class="text-center text-muted">Entrez manuellement vos identifiants</p>
                            
                            <form id="manual-auth-form" class="mt-4">
                                <div class="mb-3">
                                    <label for="matricule" class="form-label">Numéro matricule</label>
                                    <input type="text" class="form-control" id="matricule" placeholder="Ex: ST001" required>
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">Mot de passe</label>
                                    <input type="password" class="form-control" id="password" placeholder="Votre mot de passe" required>
                                </div>
                                <button type="submit" class="btn btn-primary btn-auth w-100">
                                    <i class="bi bi-box-arrow-in-right me-1"></i> Se connecter
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div id="auth-result" class="mt-4"></div>
                
                <div class="mt-4 text-center">
                    <p class="text-muted">En cas de problème avec votre QR code, utilisez l'authentification manuelle</p>
                </div>
            </div>
        </div>
    </div>

    <script src="bootstrap-5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    <script src="node_modules/jsqr/dist/jsQR.js"></script>
     <script src="codeQR.js"></script>
    
   
<?php 

?>

