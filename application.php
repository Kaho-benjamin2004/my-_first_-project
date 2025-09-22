<?php
require_once 'api.php';
// session_start();

// Connexion à la base de données
$pdo = connectDB();

// Traitement des formulaires
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'enregistrer_entree':
                $type_utilisateur = $_POST['type_utilisateur'];
                $identifiant = $_POST['identifiant'];
                $besoin_casier = isset($_POST['besoin_casier']);
                $message = enregistrerEntree($pdo, $type_utilisateur, $identifiant, $besoin_casier);
                break;
            case 'enregistrer_sortie':
                $numero_jeton = $_POST['numero_jeton'];
                $message = enregistrerSortie($pdo, $numero_jeton);
                break;
            case 'generer_rapport':
                $date = $_POST['date_rapport'];
                $rapport = genererRapport($pdo, $date);
                break;
        }
    }
}

// Récupération des statistiques pour le tableau de bord
$stats = getStats($pdo);
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Bibliothèque Universitaire</title>
    <link rel="stylesheet" href="bootstrap-5.3.7/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#" onclick="showSection('accueil')">Gestion Bibliothèque</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link active" href="#" onclick="showSection('accueil')">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showSection('entree')">Entrée</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showSection('sortie')">Sortie</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showSection('rapports')">Rapports</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?php if (!empty($message)): ?>
            <div class="alert alert-info"><?php echo $message; ?></div>
        <?php endif; ?>

        <!-- Section Accueil -->
        <div id="accueil" class="section active">
            <h2>Tableau de bord</h2>
            <div class="row">
                <div class="col-md-3 mb-3">
                    <div class="card text-white bg-primary">
                        <div class="card-body text-center">
                            <h5 class="card-title">Présents</h5>
                            <p class="card-text display-4"><?php echo $stats['nombre_presents']; ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card text-white bg-success">
                        <div class="card-body text-center">
                            <h5 class="card-title">Jetons attribués</h5>
                            <p class="card-text display-4"><?php echo $stats['jetons_attribues']; ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card text-white bg-warning">
                        <div class="card-body text-center">
                            <h5 class="card-title">Casiers occupés</h5>
                            <p class="card-text display-4"><?php echo $stats['casiers_occupes']; ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card text-white bg-danger">
                        <div class="card-body text-center">
                            <h5 class="card-title">Alertes</h5>
                            <p class="card-text display-4"><?php echo $stats['nombre_alertes']; ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5>Mouvements récents</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Nom</th>
                                            <th>Type</th>
                                            <th>Heure</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $mouvements = getMouvementsRecents($pdo);
                                        foreach ($mouvements as $mouvement):
                                        ?>
                                        <tr>
                                            <td><?php echo $mouvement['nom']; ?></td>
                                            <td>
                                                <span class="badge bg-<?php echo $mouvement['type_utilisateur'] == 'etudiant' ? 'primary' : 'info'; ?>">
                                                    <?php echo $mouvement['type_utilisateur']; ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('H:i', strtotime($mouvement['heure_entree'])); ?></td>
                                            <td>
                                                <span class="badge bg-<?php echo $mouvement['heure_sortie'] ? 'secondary' : 'success'; ?>">
                                                    <?php echo $mouvement['heure_sortie'] ? 'Sortie' : 'Entrée'; ?>
                                                </span>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5>Répartition par faculté</h5>
                        </div>
                        <div class="card-body">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Faculté</th>
                                        <th>Étudiants présents</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $repartition = getRepartitionFacultes($pdo);
                                    foreach ($repartition as $faculte):
                                    ?>
                                    <tr>
                                        <td><?php echo $faculte['nom']; ?></td>
                                        <td><?php echo $faculte['count']; ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section Entrée -->
        <div id="entree" class="section">
            <h2>Enregistrement d'entrée</h2>
            <form method="POST" action="">
                <input type="hidden" name="action" value="enregistrer_entree">
                <div class="mb-3">
                    <label class="form-label">Type d'utilisateur</label>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="type_utilisateur" id="etudiant" value="etudiant" checked>
                        <label class="form-check-label" for="etudiant">Étudiant</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="type_utilisateur" id="abonne" value="abonne">
                        <label class="form-check-label" for="abonne">Abonné externe</label>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="identifiant" class="form-label">Identifiant</label>
                    <input type="text" class="form-control" id="identifiant" name="identifiant" required>
                    <div class="form-text">
                        Pour les étudiants: numéro matricule (ex: ST001)<br>
                        Pour les abonnés: numéro d'abonnement (ex: EXT001)
                    </div>
                </div>
                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="besoin_casier" name="besoin_casier">
                    <label class="form-check-label" for="besoin_casier">Attribuer un casier</label>
                </div>
                <button type="submit" class="btn btn-primary">Enregistrer l'entrée</button>
            </form>
        </div>

        <!-- Section Sortie -->
        <div id="sortie" class="section">
            <h2>Enregistrement de sortie</h2>
            <form method="POST" action="">
                <input type="hidden" name="action" value="enregistrer_sortie">
                <div class="mb-3">
                    <label for="numero_jeton" class="form-label">Numéro de jeton</label>
                    <input type="text" class="form-control" id="numero_jeton" name="numero_jeton" required>
                </div>
                <button type="submit" class="btn btn-primary">Enregistrer la sortie</button>
            </form>
        </div>

        <!-- Section Rapports -->
        <div id="rapports" class="section">
            <h2>Rapports</h2>
            <form method="POST" action="">
                <input type="hidden" name="action" value="generer_rapport">
                <div class="mb-3">
                    <label for="date_rapport" class="form-label">Date du rapport</label>
                    <input type="date" class="form-control" id="date_rapport" name="date_rapport" value="<?php echo date('Y-m-d'); ?>">
                </div>
                <button type="submit" class="btn btn-primary">Générer le rapport</button>
            </form>

            <?php if (isset($rapport)): ?>
            <div class="mt-4">
                <h4>Rapport du <?php echo date('d/m/Y', strtotime($date)); ?></h4>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>Faculté</th>
                                <th>Nombre d'étudiants</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rapport as $ligne): ?>
                            <tr>
                                <td><?php echo $ligne['faculte']; ?></td>
                                <td><?php echo $ligne['nombre_etudiants']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="bootstrap-5.3.7/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function showSection(sectionId) {
            // Masquer toutes les sections
            document.querySelectorAll('.section').forEach(section => {
                section.classList.remove('active');
            });
            
            // Afficher la section sélectionnée
            document.getElementById(sectionId).classList.add('active');
            
            // Mettre à jour la navigation
            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.remove('active');
            });
            event.target.classList.add('active');
        }
    </script>

