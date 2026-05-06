<?php
include 'config.php'; // Inclure la connexion à la base de données

$sql = "SELECT points_de_vente.id, points_de_vente.nom, points_de_vente.adresse, points_de_vente.zone, utilisateurs.nom AS cree_par 
        FROM points_de_vente 
        JOIN utilisateurs ON points_de_vente.créé_par = utilisateurs.id";
$result = $conn->query($sql);

if ($conn->error) {
    echo "Erreur lors de la requête SQL : " . $conn->error;
    exit();
}

$points_de_vente = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $points_de_vente[] = $row;
    }
}

$conn->close();

header('Content-Type: application/json');
echo json_encode($points_de_vente);
?>
