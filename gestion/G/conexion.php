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

// Récupérer les valeurs du formulaire de connexion
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['matricules']) && isset($_POST['password'])) {
        $matricules = $_POST['matricules'];
        $password = $_POST['password'];

        // Préparer une requête pour rechercher l'utilisateur correspondant
        $requete = $connexion->prepare("SELECT matricules, nom, statut, password FROM users WHERE matricules = :matricules");
        $requete->bindParam(':matricules', $matricules);
        
        // Exécuter la requête
        $requete->execute();

        // Obtenir le résultat
        $resultat = $requete->fetch(PDO::FETCH_ASSOC);
        
        // Vérification du mot de passe
        if ($resultat && password_verify($password, $resultat['password'])) {
            echo "Connexion réussie ! 🎉";
            // Logique de connexion ici
        } else {
            echo "<div class='alert alert-danger'>Identifiants incorrects.</div>";
        }
    } else {
        echo "<div class='alert alert-danger'>Veuillez remplir tous les champs requis.</div>";
    }
}

// Traitement de l'inscription
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'register') {
    $matricule = $_POST['matricules'] ?? '';
    $nom = $_POST['nom'] ?? '';
    $prenom = $_POST['prenom'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirmation_mot_de_passe = $_POST['confirmation_mot_de_passe'] ?? '';
    $statut = $_POST['statut'] ?? '';
    $commentaire = $_POST['commentaire'] ?? '';

    // Vérifications
    $errors = [];

    if ($password !== $confirmation_mot_de_passe) {
        $errors[] = "Les mots de passe ne correspondent pas.";
    }

    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $connexion->prepare("INSERT INTO users (matricules, nom, prenom, email, password, statut, commentaire) VALUES (?, ?, ?, ?, ?, ?, ?)");

        if ($stmt->execute([$matricule, $nom, $prenom, $email, $hashed_password, $statut, $commentaire])) {
            echo "<div class='alert alert-success'>Inscription réussie! 🎉</div>";
        } else {
            echo "<div class='alert alert-danger'>Erreur lors de l'inscription.</div>";
        }
    } else {
        foreach ($errors as $error) {
            echo "<div class='alert alert-danger'>$error</div>";
        }
    }
}
?>
