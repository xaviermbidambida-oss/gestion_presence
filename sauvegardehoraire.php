<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: auth.php");
    exit();
}

// Récupérer et traiter les nouveaux horaires
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $new_horaires = json_decode($_POST['horaires'], true);
    // Ici, vous pouvez enregistrer les nouveaux horaires dans une base de données
    // Exemple : enregistrement dans un fichier JSON
    file_put_contents("horaires.json", json_encode($new_horaires));

    echo "Horaires mis à jour avec succès!";
}
?>