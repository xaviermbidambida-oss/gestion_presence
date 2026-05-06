<?php
session_start();
include 'config.php'; // Inclure la connexion à la base de données

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$nom = $_POST['nom'];
$adresse = $_POST['adresse'];
$cree_par = $_SESSION['user_id'];
$zone = $_SESSION['zone'];

// Préparer et exécuter la requête d'insertion des points de vente
$sql = "INSERT INTO points_de_vente (nom, adresse, créé_par, zone) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssis", $nom, $adresse, $cree_par, $zone);

if ($stmt->execute()) {
    echo "Point de vente enregistré avec succès.";
} else {
    echo "Erreur lors de l'enregistrement du point de vente : " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
