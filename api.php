<?php

// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'gestion_bibliotheque');
define('DB_USER', 'root');
define('DB_PASS', '');

/**
 * Établit une connexion à la base de données
 * @return PDO|null L'objet PDO ou null en cas d'erreur
 */
function connectDB() {
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8", DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        return $pdo;
    } catch (PDOException $e) {
        die("Erreur de connexion : " . $e->getMessage());
    }
}

/**
 * Récupère les statistiques pour le tableau de bord
 * @param PDO $pdo Instance PDO
 * @return array Tableau des statistiques
 */
function getStats($pdo) {
    $stats = [];
    
    // Nombre de personnes présentes
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM mouvements WHERE heure_sortie IS NULL");
    $stats['nombre_presents'] = $stmt->fetchColumn();
    
    // Nombre de jetons attribués
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM jetons WHERE statut = 'attribue'");
    $stats['jetons_attribues'] = $stmt->fetchColumn();
    
    // Nombre de casiers occupés
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM casiers WHERE statut = 'occupe'");
    $stats['casiers_occupes'] = $stmt->fetchColumn();
    
    // Nombre d'alertes non résolues
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM alertes WHERE resolue = FALSE");
    $stats['nombre_alertes'] = $stmt->fetchColumn();
    
    return $stats;
}

/**
 * Récupère les mouvements récents
 * @param PDO $pdo Instance PDO
 * @return array Liste des mouvements
 */
function getMouvementsRecents($pdo) {
    $stmt = $pdo->prepare("
        SELECT m.*, 
               CASE 
                   WHEN m.type_utilisateur = 'etudiant' THEN e.nom 
                   WHEN m.type_utilisateur = 'abonne' THEN a.nom 
               END as nom
        FROM mouvements m
        LEFT JOIN etudiants e ON m.type_utilisateur = 'etudiant' AND m.id_utilisateur = e.id
        LEFT JOIN abonnes a ON m.type_utilisateur = 'abonne' AND m.id_utilisateur = a.id
        ORDER BY m.heure_entree DESC 
        LIMIT 10
    ");
    $stmt->execute();
    return $stmt->fetchAll();
}

/**
 * Récupère la répartition par faculté
 * @param PDO $pdo Instance PDO
 * @return array Liste des facultés avec nombre d'étudiants
 */
function getRepartitionFacultes($pdo) {
    $stmt = $pdo->prepare("
        SELECT f.nom, COUNT(*) as count 
        FROM mouvements m
        JOIN etudiants e ON m.type_utilisateur = 'etudiant' AND m.id_utilisateur = e.id
        JOIN facultes f ON e.id_faculte = f.id
        WHERE m.heure_sortie IS NULL
        GROUP BY f.id, f.nom
    ");
    $stmt->execute();
    return $stmt->fetchAll();
}

/**
 * Enregistre une entrée dans la bibliothèque
 * @param PDO $pdo Instance PDO
 * @param string $type_utilisateur Type d'utilisateur (etudiant/abonne)
 * @param string $identifiant Identifiant de l'utilisateur
 * @param bool $besoin_casier Si l'utilisateur a besoin d'un casier
 * @return string Message de résultat
 */
function enregistrerEntree($pdo, $type_utilisateur, $identifiant, $besoin_casier) {
    try {
        $pdo->beginTransaction();
        
        // Vérifier l'utilisateur
        if ($type_utilisateur === 'etudiant') {
            $stmt = $pdo->prepare("SELECT * FROM etudiants WHERE matricule = ? AND est_bloque = FALSE");
        } else {
            $stmt = $pdo->prepare("SELECT * FROM abonnes WHERE numero_abonnement = ? AND est_bloque = FALSE AND date_expiration >= CURDATE()");
        }
        
        $stmt->execute([$identifiant]);
        $utilisateur = $stmt->fetch();
        
        if (!$utilisateur) {
            $pdo->rollBack();
            return "Utilisateur non trouvé, non valide ou bloqué";
        }
        
        // Vérifier si l'utilisateur est déjà dans la bibliothèque
        $stmt = $pdo->prepare("
            SELECT * FROM mouvements 
            WHERE id_utilisateur = ? AND type_utilisateur = ? AND heure_sortie IS NULL
        ");
        $stmt->execute([$utilisateur['id'], $type_utilisateur]);
        
        if ($stmt->fetch()) {
            $pdo->rollBack();
            return "Cet utilisateur est déjà dans la bibliothèque";
        }
        
        // Trouver un jeton disponible
        $stmt = $pdo->prepare("SELECT * FROM jetons WHERE statut = 'disponible' LIMIT 1");
        $stmt->execute();
        $jeton = $stmt->fetch();
        
        if (!$jeton) {
            $pdo->rollBack();
            return "Aucun jeton disponible";
        }
        
        // Attribuer le jeton
        $stmt = $pdo->prepare("
            UPDATE jetons 
            SET statut = 'attribue', id_utilisateur = ?, type_utilisateur = ?, date_attribution = NOW() 
            WHERE id = ?
        ");
        $stmt->execute([$utilisateur['id'], $type_utilisateur, $jeton['id']]);
        
        $id_casier = null;
        $numero_casier = null;
        
        // Attribuer un casier si nécessaire
        if ($besoin_casier) {
            $stmt = $pdo->prepare("SELECT * FROM casiers WHERE statut = 'disponible' LIMIT 1");
            $stmt->execute();
            $casier = $stmt->fetch();
            
            if ($casier) {
                $stmt = $pdo->prepare("
                    UPDATE casiers 
                    SET statut = 'occupe', id_jeton = ?, date_occupation = NOW() 
                    WHERE id = ?
                ");
                $stmt->execute([$jeton['id'], $casier['id']]);
                $id_casier = $casier['id'];
                $numero_casier = $casier['numero_casier'];
            } else {
                $pdo->rollBack();
                return "Aucun casier disponible";
            }
        }
        
        // Enregistrer le mouvement
        $stmt = $pdo->prepare("
            INSERT INTO mouvements (id_utilisateur, type_utilisateur, id_jeton, id_casier, heure_entree) 
            VALUES (?, ?, ?, ?, NOW())
        ");
        $stmt->execute([$utilisateur['id'], $type_utilisateur, $jeton['id'], $id_casier]);
        
        $pdo->commit();
        
        $message = "Entrée enregistrée. Jeton: " . $jeton['numero_jeton'];
        if ($numero_casier) {
            $message .= ", Casier: " . $numero_casier;
        }
        
        return $message;
        
    } catch (PDOException $e) {
        $pdo->rollBack();
        return "Erreur: " . $e->getMessage();
    }
}

/**
 * Enregistre une sortie de la bibliothèque
 * @param PDO $pdo Instance PDO
 * @param string $numero_jeton Numéro du jeton à rendre
 * @return string Message de résultat
 */
function enregistrerSortie($pdo, $numero_jeton) {
    try {
        $pdo->beginTransaction();
        
        // Trouver le jeton
        $stmt = $pdo->prepare("SELECT * FROM jetons WHERE numero_jeton = ? AND statut = 'attribue'");
        $stmt->execute([$numero_jeton]);
        $jeton = $stmt->fetch();
        
        if (!$jeton) {
            $pdo->rollBack();
            return "Jeton non trouvé ou déjà rendu";
        }
        
        // Libérer le jeton
        $stmt = $pdo->prepare("
            UPDATE jetons 
            SET statut = 'disponible', id_utilisateur = NULL, type_utilisateur = NULL, date_attribution = NULL, date_retour = NOW() 
            WHERE id = ?
        ");
        $stmt->execute([$jeton['id']]);
        
        // Libérer le casier s'il y en a un
        $stmt = $pdo->prepare("SELECT * FROM casiers WHERE id_jeton = ?");
        $stmt->execute([$jeton['id']]);
        $casier = $stmt->fetch();
        
        if ($casier) {
            $stmt = $pdo->prepare("
                UPDATE casiers 
                SET statut = 'disponible', id_jeton = NULL, date_occupation = NULL, date_liberation = NOW() 
                WHERE id = ?
            ");
            $stmt->execute([$casier['id']]);
        }
        
        // Mettre à jour le mouvement
        $stmt = $pdo->prepare("
            UPDATE mouvements 
            SET heure_sortie = NOW(), carte_recuperee = TRUE 
            WHERE id_jeton = ? AND heure_sortie IS NULL
        ");
        $stmt->execute([$jeton['id']]);
        
        $pdo->commit();
        return "Sortie enregistrée avec succès";
        
    } catch (PDOException $e) {
        $pdo->rollBack();
        return "Erreur: " . $e->getMessage();
    }
}

/**
 * Génère un rapport par faculté pour une date donnée
 * @param PDO $pdo Instance PDO
 * @param string $date Date du rapport (format YYYY-MM-DD)
 * @return array Données du rapport
 */
function genererRapport($pdo, $date) {
    $stmt = $pdo->prepare("
        SELECT f.nom as faculte, COUNT(DISTINCT m.id_utilisateur) as nombre_etudiants
        FROM mouvements m
        JOIN etudiants e ON m.type_utilisateur = 'etudiant' AND m.id_utilisateur = e.id
        JOIN facultes f ON e.id_faculte = f.id
        WHERE DATE(m.heure_entree) = ? AND m.type_utilisateur = 'etudiant'
        GROUP BY f.id, f.nom
        ORDER BY f.nom
    ");
    $stmt->execute([$date]);
    return $stmt->fetchAll();
}
?>
