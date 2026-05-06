<?php
// Configuration de la base de données
$host = 'localhost';
$dbname = 'gestion_presence';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . htmlspecialchars($e->getMessage()));
}

// Vérifier que l'utilisateur est un Super Administrateur
session_start();
if (!isset($_SESSION['statut']) || $_SESSION['statut'] !== 'Super Administrateur') {
    die("Accès non autorisé. Seul un Super Administrateur peut effectuer cette action.");
}

// Vérifier si le formulaire a été soumis
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matricule = trim($_POST['matricule']);

    if (empty($matricule)) {
        echo "Veuillez entrer un matricule valide. ⚠️";
    } else {
        // Vérification si l'utilisateur existe et est bloqué
        $stmt = $pdo->prepare("SELECT * FROM users WHERE matricule = :matricule AND compte_bloque = TRUE");
        $stmt->bindParam(':matricule', $matricule);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Débloquer l'utilisateur
            $stmt = $pdo->prepare("UPDATE users SET compte_bloque = FALSE WHERE matricule = :matricule");
            $stmt->bindParam(':matricule', $matricule);
            $stmt->execute();

            echo "L'utilisateur a été débloqué avec succès. ✅";
        } else {
            echo "Aucun utilisateur trouvé avec ce matricule ou ce compte n'est pas bloqué. ❌";
        }
    }
}
?>
