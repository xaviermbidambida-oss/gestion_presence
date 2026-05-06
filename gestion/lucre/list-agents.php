<?php
include 'config.php'; // Inclure la connexion à la base de données

$sql = "SELECT utilisateurs.nom, utilisateurs.prénom, utilisateurs.matricule, zones.nom_zone AS zone_nom
        FROM utilisateurs 
        JOIN zones ON utilisateurs.zone_id = zones.id
        WHERE utilisateurs.rôle = 'agent_de_terrain'";
$result = $conn->query($sql);

if ($conn->error) {
    echo "Erreur lors de la requête SQL : " . $conn->error;
    exit();
}

$agents = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $agents[] = $row;
    }
}

$conn->close();

header('Content-Type: application/json');
echo json_encode($agents);
?>
