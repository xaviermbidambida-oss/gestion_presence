<?php
// Configuration de la base de données
$host = 'localhost';
$dbname = 'gestion_presence';
$username = 'root';
$password = '';

// Connexion à la base de données
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . htmlspecialchars($e->getMessage()));
}

// Initialisation du message d'erreur
$message = '';

// Vérification de l'envoi du formulaire
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération des données du formulaire
    $matricules = $_POST['Matricules'] ?? '';
    $nom = $_POST['nom'] ?? '';
    $prenom = $_POST['prenom'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $statut = $_POST['Statut'] ?? ''; // Super Administrateur, Administrateur, etc.
    $service = $_POST['service'] ?? '';
    $telephone = $_POST['telephone'] ?? '';

    // Vérification des mots de passe
    if ($password !== ($_POST['confirm_password'] ?? '')) {
        $message = '<div class="alert alert-danger" role="alert">Les mots de passe ne correspondent pas. 😟</div>';
    } else {
        // Vérification de l'unicité du matricule et de l'email
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE matricule = ? OR email = ?");
        $stmt->execute([$matricules, $email]);
        $count = $stmt->fetchColumn();

        if ($count > 0) {
            $message = '<div class="alert alert-warning" role="alert">Le matricule ou l\'email existe déjà. Veuillez en choisir un autre. ⚠️</div>';
        } else {
            // Vérification qu'il n'y ait qu'un seul Super Administrateur
            if ($statut === "Super Administrateur") {
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE statut = 'Super Administrateur'");
                $stmt->execute();
                $superAdminExists = $stmt->fetchColumn();

                if ($superAdminExists > 0) {
                    $message = '<div class="alert alert-danger" role="alert">Un Super Administrateur existe déjà ! ❌</div>';
                }
            }

            // Vérification qu'un Administrateur ne puisse être créé qu'après un Super Administrateur
            if ($statut === "Administrateur") {
                $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE statut = 'Super Administrateur'");
                $stmt->execute();
                $superAdminExists = $stmt->fetchColumn();

                if ($superAdminExists == 0) {
                    $message = '<div class="alert alert-danger" role="alert">Vous devez d\'abord créer un Super Administrateur avant un Administrateur. 🚨</div>';
                } else {
                    // Vérification qu'un seul Administrateur soit enregistré
                    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE statut = 'Administrateur'");
                    $stmt->execute();
                    $adminExists = $stmt->fetchColumn();

                    if ($adminExists > 0) {
                        $message = '<div class="alert alert-danger" role="alert">Un Administrateur existe déjà ! ❌</div>';
                    }
                }
            }

            // Si aucun problème, on insère dans la base de données
            if (empty($message)) {
                // Hachage du mot de passe avant l'insertion
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                // Insertion dans la base de données
                $stmt = $pdo->prepare("INSERT INTO users (matricule, nom, prenom, email, password, statut, service, telephone) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$matricules, $nom, $prenom, $email, $hashedPassword, $statut, $service, $telephone]);

                // Redirection vers la page de connexion
                header("Location: connexion.html");
                exit;
            }
        }
    }
}

// Affichage du message d'erreur, si présent
if ($message) {
    echo $message;
}
?>
