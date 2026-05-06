<?php
// mise_a_jour_heure.php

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

        // Préparer la requête de mise à jour
        $sql = "UPDATE heures_travaillees SET 
                matricule = :matricule,
                nom = :nom,
                date = :date,
                heure_debut = :heure_debut,
                heure_fin = :heure_fin,
                duree_pause = :duree_pause,
                duree_deplacement = :duree_deplacement,
                total_heures = :total_heures
                WHERE id = :id";
        $stmt = $conn->prepare($sql);

        // Lier les paramètres
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':matricule', $_POST['matricule'], PDO::PARAM_STR);
        $stmt->bindParam(':nom', $_POST['nom'], PDO::PARAM_STR);
        $stmt->bindParam(':date', $_POST['date'], PDO::PARAM_STR);
        $stmt->bindParam(':heure_debut', $_POST['heure_debut'], PDO::PARAM_STR);
        $stmt->bindParam(':heure_fin', $_POST['heure_fin'], PDO::PARAM_STR);
        $stmt->bindParam(':duree_pause', $_POST['duree_pause'], PDO::PARAM_STR);
        $stmt->bindParam(':duree_deplacement', $_POST['duree_deplacement'], PDO::PARAM_STR);
        $stmt->bindParam(':total_heures', $_POST['total_heures'], PDO::PARAM_STR);

        // Exécuter la requête
        $stmt->execute();

        // Rediriger vers la page principale après la mise à jour
        header("Location: listeHT.php"); // Remplacez par l'URL de votre page principale
        exit();

    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
} else {
    echo "ID manquant.";
}
?>
