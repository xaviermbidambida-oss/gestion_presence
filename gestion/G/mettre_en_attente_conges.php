<?php
// mettre_en_attente_conge.php

// Vérifier si l'ID est présent dans l'URL
if (isset($_POST['id']) && !empty($_POST['id'])) {
    $id = $_POST['id'];

    // Configuration de la connexion PDO (à adapter à votre configuration)
    $dsn = "mysql:host=localhost;dbname=gestion_presence";
    $username = "root";
    $password = "";

    try {
        // Connexion à la base de données
        $db = new PDO($dsn, $username, $password);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Préparer la requête de mise à jour
        $sql = "UPDATE demandes_conges SET statut = 'En attente' WHERE id = :id";
        $stmt = $db->prepare($sql);

        // Lier les paramètres
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        // Exécuter la requête
        $stmt->execute();

        // Rediriger vers la page de la liste des congés
        header("Location: listeDC.php"); // Remplacez par l'URL de votre page
        exit();

    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
} else {
    echo "ID de congé manquant.";
}
?>
