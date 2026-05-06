<?php
// Informations de connexion à la base de données
$host = 'localhost';
$dbname = 'gestion_presence';
$username = 'root';
$password = '';

// Créer une connexion à la base de données en utilisant PDO
try {
    $connexion = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Erreur de connexion à la base de données : " . $e->getMessage();
    exit();
}


    // Préparer une requête pour rechercher l'utilisateur correspondant en utilisant une requête préparée
    $requete = $connexion->prepare("SELECT Matricules, nom, statut FROM inscription where Matricules =:Matricules and mot_de_passe = :mot_de_passe and statut = :statut");

    // Relier les valeurs PHP aux paramètres de la requête en utilisant les marqueurs nominaux
    $requete->bindParam(':Matricules', $Matricules);
    $requete->bindParam(':mot_de_passe', $mot_de_passe);
    $requete->bindParam(':statut', $statut);

    // Exécuter la requête
    $requete->execute();

    // Obtenir le résultat
    $resultat = $requete->fetch();

    if ($resultat) {
        // Démarrer une session
        session_start();
        
        // Enregistrer le statut dans la session
        $_SESSION['statut'] = $resultat['statut'];
    
        // Vérifier le statut et rediriger
        switch ($resultat['statut']) {
            case "Super Administrateur":
                header('Location: genererrapport.html');
                break;
            default:
                echo "Statut incorrect! ❌";
                exit;
        }
        exit; // Toujours inclure un exit après redirection
    } else {
        // Identifiants incorrects
        echo "Identifiants incorrects! ❌";
    }
    
    // Fermer la connexion à la base de données
    $connexion = null;
    ?>
    