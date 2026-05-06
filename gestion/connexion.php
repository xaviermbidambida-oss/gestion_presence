<?php
// Configuration de la base de données
$host = 'localhost'; 
$db = 'gestion_presence';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Could not connect to the database: " . $e->getMessage());
}

// Démarrer la session
session_start();

// Vérification du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matricules = trim($_POST['matricules'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($matricules) || empty($password)) {
        echo "Veuillez remplir tous les champs. ✏️";
    } else {
        // Vérification si l'utilisateur existe
        $stmt = $pdo->prepare("SELECT * FROM users WHERE matricule = :matricule");
        $stmt->bindParam(':matricule', $matricules);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Vérification du compte bloqué
            if ($user['compte_bloque']) {
                echo "Votre compte est bloqué. Veuillez contacter votre Super Administrateur. 🚫";
            } else {
                // Vérification du mot de passe haché
                if (password_verify($password, $user['password'])) {
                    // Réinitialiser les tentatives échouées en cas de succès
                    $stmt = $pdo->prepare("UPDATE users SET tentatives_echouees = 0 WHERE matricule = :matricule");
                    $stmt->bindParam(':matricule', $matricules);
                    $stmt->execute();

                    // Définir la variable de session statut
                    $_SESSION['statut'] = $user['statut'];
                    $_SESSION['matricule'] = $user['matricule'];

                    // Redirection en fonction du statut
                    switch ($user['statut']) {
                        case 'Employé':
                            header("Location: TA.html");
                            exit;
                        case 'Administrateur':
                            header("Location: Atableau.html");
                            exit;
                        case 'Super Administrateur':
                            header("Location: SAtableau.html");
                            exit;
                        default:
                            echo "Statut inconnu. ❓";
                            break;
                    }
                } else {
                    // Augmenter le nombre de tentatives échouées
                    $stmt = $pdo->prepare("UPDATE users SET tentatives_echouees = tentatives_echouees + 1 WHERE matricule = :matricule");
                    $stmt->bindParam(':matricule', $matricules);
                    $stmt->execute();

                    // Vérification si le nombre de tentatives a dépassé 3
                    $stmt = $pdo->prepare("SELECT tentatives_echouees FROM users WHERE matricule = :matricule");
                    $stmt->bindParam(':matricule', $matricules);
                    $stmt->execute();
                    $tentatives = $stmt->fetchColumn();

                    if ($tentatives >= 3) {
                        // Bloquer le compte après 3 échecs
                        $stmt = $pdo->prepare("UPDATE users SET compte_bloque = TRUE WHERE matricule = :matricule");
                        $stmt->bindParam(':matricule', $matricules);
                        $stmt->execute();

                        echo "Votre compte a été bloqué après 3 tentatives infructueuses. 🚫";
                    } else {
                        echo "Mot de passe incorrect. Vous avez encore " . (3 - $tentatives) . " tentatives. ❌";
                    }
                }
            }
        } else {
            echo "Cet utilisateur n'existe pas. 🚫";
        }
    }
}

// Fonction pour créer un nouvel utilisateur
function createUser($matricules, $password, $statut) {
    global $pdo; // Utiliser la variable PDO définie en haut

    // Hachage du mot de passe avant l'insertion
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Préparer la requête d'insertion
    $stmt = $pdo->prepare("INSERT INTO users (matricule, password, statut) VALUES (:matricule, :password, :statut)");
    $stmt->bindParam(':matricule', $matricules);
    $stmt->bindParam(':password', $hashedPassword); // Utiliser le mot de passe haché
    $stmt->bindParam(':statut', $statut);

    // Exécuter la requête
    if ($stmt->execute()) {
        echo "Nouvel utilisateur créé avec succès. 🎉";
    } else {
        echo "Erreur lors de la création de l'utilisateur. ⚠️";
    }
}
?>
