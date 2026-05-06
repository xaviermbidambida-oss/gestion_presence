<?php
// Informations de connexion à la base de données
$host = 'localhost';
$dbname = 'gestion_presence';
$username = 'root';
$password = '';

try {
    $connexion = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Erreur de connexion à la base de données : " . $e->getMessage();
    exit();
}

// Vérification des données POST
if (isset($_POST['matricules'], $_POST['password'], $_POST['statut']) &&
    !empty(trim($_POST['matricules'])) &&
    !empty(trim($_POST['password'])) &&
    !empty(trim($_POST['statut']))) {

    $matricules = trim($_POST['matricules']);
    $passwordInput = trim($_POST['password']);
    $statut = trim($_POST['statut']);

    $requete = $connexion->prepare("SELECT matricules, nom, password, statut FROM users WHERE matricules = :matricules AND statut = :statut");
    $requete->bindParam(':matricules', $matricules);
    $requete->bindParam(':statut', $statut);

    $requete->execute();
    $resultat = $requete->fetch();

    // Vérification de l'utilisateur et du mot de passe
    if ($resultat && password_verify($passwordInput, $resultat['password'])) {
        session_start();
        $_SESSION['statut'] = $resultat['statut'];

        // Redirection selon le statut
        switch ($resultat['statut']) {
            case "Administrateur":
                header('Location: Admintab.html');
                break;
            case "Super Administrateur":
                header('Location: SAtableau.html');
                break;
            case "Employe":
                header('Location: 2.html');
                break;
            default:
                echo "Statut inconnu!";
                exit;
        }
        exit;
    } else {
        echo "❌ Identifiants incorrects!";
    }
    }
$connexion = null;
?>