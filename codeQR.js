      document.addEventListener('DOMContentLoaded', function() {
            // Variables pour le scanner QR
            const video = document.getElementById('qr-video');
            const startScannerBtn = document.getElementById('start-scanner');
            const stopScannerBtn = document.getElementById('stop-scanner');
            const authResult = document.getElementById('auth-result');
            let scannerActive = false;
            let stream = null;
            
            // Options d'authentification
            const optionScan = document.getElementById('option-scan');
            const optionManual = document.getElementById('option-manual');
            
            optionScan.addEventListener('click', function() {
                optionScan.classList.add('active');
                optionManual.classList.remove('active');
            });
            
            optionManual.addEventListener('click', function() {
                optionManual.classList.add('active');
                optionScan.classList.remove('active');
                stopScanner();
            });
            
            // Démarrer le scanner QR
            startScannerBtn.addEventListener('click', function() {
                startScanner();
            });
            
            // Arrêter le scanner QR
            stopScannerBtn.addEventListener('click', function() {
                stopScanner();
            });
            
            // Formulaire d'authentification manuelle
            document.getElementById('manual-auth-form').addEventListener('submit', function(e) {
                e.preventDefault();
                const matricule = document.getElementById('matricule').value;
                const password = document.getElementById('password').value;
                
                authenticateUser(matricule, password);
            });
            
            // Fonction pour démarrer le scanner
            function startScanner() {
                if (scannerActive) return;
                
                navigator.mediaDevices.getUserMedia({ video: { facingMode: "environment" } })
                .then(function(s) {
                    stream = s;
                    video.srcObject = stream;
                    video.setAttribute("playsinline", true);
                    video.play();
                    
                    scannerActive = true;
                    startScannerBtn.classList.add('d-none');
                    stopScannerBtn.classList.remove('d-none');
                    
                    requestAnimationFrame(scanQRCode);
                })
                .catch(function(error) {
                    console.error('Erreur d\'accès à la caméra:', error);
                    showResult('Impossible d\'accéder à la caméra. Veuillez vérifier les permissions.', 'danger');
                });
            }
            
            // Fonction pour arrêter le scanner
            function stopScanner() {
                if (!scannerActive) return;
                
                scannerActive = false;
                startScannerBtn.classList.remove('d-none');
                stopScannerBtn.classList.add('d-none');
                
                if (stream) {
                    stream.getTracks().forEach(track => track.stop());
                    stream = null;
                    video.srcObject = null;
                }
            }
            
            // Fonction pour scanner le QR code
            function scanQRCode() {
                if (!scannerActive) return;
                
                if (video.readyState === video.HAVE_ENOUGH_DATA) {
                    const canvas = document.createElement('canvas');
                    const context = canvas.getContext('2d');
                    canvas.height = video.videoHeight;
                    canvas.width = video.videoWidth;
                    context.drawImage(video, 0, 0, canvas.width, canvas.height);
                    
                    const imageData = context.getImageData(0, 0, canvas.width, canvas.height);
                    const code = jsQR(imageData.data, imageData.width, imageData.height, {
                        inversionAttempts: "dontInvert",
                    });
                    
                    if (code) {
                        // QR code détecté
                        stopScanner();
                        processQRCode(code.data);
                    }
                }
                
                if (scannerActive) {
                    requestAnimationFrame(scanQRCode);
                }
            }
            
            // Traitement du QR code scanné
            function processQRCode(qrData) {
                showResult('QR code détecté! Traitement en cours...', 'info');
                
                // Simulation du traitement du QR code
                // En réalité, le QR code contiendrait le matricule de l'étudiant
                // Pour cet exemple, nous allons simuler un matricule
                
                setTimeout(function() {
                    try {
                        // Essayer de parser le QR code comme JSON
                        const data = JSON.parse(qrData);
                        if (data.matricule) {
                            // Authentification avec le matricule du QR code
                            simulateQRCodeAuthentication(data.matricule);
                            return;
                        }
                    } catch (e) {
                        // Si ce n'est pas du JSON, utiliser directement la donnée comme matricule
                        simulateQRCodeAuthentication(qrData);
                    }
                }, 1500);
            }
            
            // Simulation de l'authentification par QR code
            function simulateQRCodeAuthentication(matricule) {
                showResult(`Authentification avec le matricule: ${matricule}`, 'info');
                
                // Simuler une requête au serveur
                setTimeout(function() {
                    // Pour la démo, nous considérons que l'authentification réussit toujours
                    // En réalité, cela vérifierait dans la base de données
                    
                    showResult('Authentication réussie! Redirection...', 'success');
                    
                    // Redirection vers le tableau de bord après 2 secondes
                    setTimeout(function() {
                        window.location.href = 'tableau-de-bord.html';
                    }, 2000);
                }, 2000); 
            }
            
            // Fonction d'authentification manuelle
            function authenticateUser(matricule, password) {
                showResult('Traitement de l\'authentification...', 'info');
                
                // Simuler une requête au serveur
                setTimeout(function() {
                    // Pour la démo, nous utilisons des identifiants fixes
                    if (matricule === '6775' && password === 'admin123') {
                        showResult("authentification reussi pour l'administrateur", 'success');
                        
                        // Redirection vers le tableau de bord après 2 secondes
                        setTimeout(function() {
                            window.location.href = 'application.php';
                        }, 2000);
                    } else {
                        showResult('Matricule ou mot de passe incorrect', 'danger');
                    }
                }, 1500);
            }
            
            // Afficher le résultat de l'authentification
            function showResult(message, type) {
                authResult.innerHTML = `
                    <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                        ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                `;
            }
            
            // Démarrer automatiquement le scanner si l'option est active au chargement
            if (optionScan.classList.contains('active')) {
                startScanner();
            }
        });