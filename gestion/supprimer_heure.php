<?php
// supprimer_heure.php

// Vérifier si l'ID est présent dans la requête POST
if (isset($_POST['id']) && !empty($_POST['id'])) {
    $id = $_POST['id'];

    // Configuration de la connexion à la base de données
    $host = "localhost";
    $dbname = "gestion_presence";
    $username = "root";
    $password = "";

    try {
        // Connexion à la base de données
        $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Préparer la requête de suppression
        $sql = "DELETE FROM heures_travaillees WHERE id = :id";
        $stmt = $conn->prepare($sql);

        // Lier les paramètres
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        // Exécuter la requête
        $stmt->execute();

        // Rediriger vers la page principale après la suppression
        header("Location: listeHT.php"); // Remplacez par l'URL de votre page principale
        exit();

    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
} else {
    echo "ID manquant.";
}
?>
