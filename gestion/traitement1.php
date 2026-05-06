<?php
// Connexion à la base de données
$host = 'localhost';
$dbname = 'gestion_conges';
$username = 'username';
$password = 'password';
try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage();
    die();
}

// Vérification de l'action
if (isset($_GET["action"])) {
    $action = $_GET["action"];
    $id = $_GET["id"];

    switch ($action) {
        case "approuver":
            $sql = "UPDATE demandes_conges SET statut = 'approuvée' WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            header("Location: gestion.php");
            break;
        case "refuser":
            $sql = "UPDATE demandes_conges SET statut = 'refusée' WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            header("Location: gestion.php");
            break;
        case "attente":
            $sql = "UPDATE demandes_conges SET statut = 'en attente' WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            header("Location: gestion.php");
            break;
    }
}

?>
