<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "gestion";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Échec de la connexion : " . $conn->connect_error);
}

$input = json_decode(file_get_contents('php://input'), true);
$agentId = $input['agentId'];
$nom_zone = $input['zone']['nom_zone'];
$lat = $input['zone']['lat'];
$lng = $input['zone']['lng'];

// Récupérer le nom de l'agent de terrain
$sql_get_agent = "SELECT nom, prénom FROM utilisateurs WHERE id=$agentId";
$result = $conn->query($sql_get_agent);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $agent_nom = $row['nom'] . ' ' . $row['prénom'];

    // Rechercher si la zone existe déjà
    $sql_check_zone = "SELECT id FROM zones WHERE nom_zone='$nom_zone'";
    $result = $conn->query($sql_check_zone);

    if ($result->num_rows > 0) {
        // Si la zone existe, obtenir son ID
        $row = $result->fetch_assoc();
        $zone_id = $row['id'];

        // Mettre à jour la zone existante
        $sql_update_zone = "UPDATE zones SET lat=$lat, lng=$lng, agent_nom='$agent_nom' WHERE id=$zone_id";
        if ($conn->query($sql_update_zone) === TRUE) {
            // Mettre à jour l'agent avec la nouvelle zone
            $sql_update_agent = "UPDATE utilisateurs SET zone_id=$zone_id WHERE id=$agentId";
            if ($conn->query($sql_update_agent) === TRUE) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => "Erreur lors de la mise à jour de l'agent : " . $conn->error]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => "Erreur lors de la mise à jour de la zone : " . $conn->error]);
        }
    } else {
        // Si la zone n'existe pas, l'ajouter
        $sql_insert_zone = "INSERT INTO zones (nom_zone, lat, lng, agent_nom) VALUES ('$nom_zone', $lat, $lng, '$agent_nom')";
        if ($conn->query($sql_insert_zone) === TRUE) {
            $zone_id = $conn->insert_id;
            $sql_update_agent = "UPDATE utilisateurs SET zone_id=$zone_id WHERE id=$agentId";
            if ($conn->query($sql_update_agent) === TRUE) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => "Erreur lors de la mise à jour de l'agent : " . $conn->error]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => "Erreur lors de l'attribution de la zone : " . $conn->error]);
        }
    }
} else {
    echo json_encode(['success' => false, 'message' => "Erreur lors de la récupération des informations de l'agent : " . $conn->error]);
}

$conn->close();
?>
