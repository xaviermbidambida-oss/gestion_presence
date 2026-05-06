<?php
$host = 'localhost';
$dbname = 'gestion_presence';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Supprimer d'abord les enregistrements associés dans la table absences_retards
    $sql = "DELETE FROM absences_retards WHERE stagiaire_id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Ensuite, supprimer le stagiaire
    $sql = "DELETE FROM stagiaires WHERE id = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $id);

    if ($stmt->execute()) {
        echo "Stagiaire supprimé avec succès.";
    } else {
        echo "Erreur : " . $stmt->errorInfo()[2];
    }
}
?>
