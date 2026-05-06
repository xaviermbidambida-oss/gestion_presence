<?php
include 'config.php'; // Inclure la connexion à la base de données

$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$matricule = $_POST['matricule'];
$mot_de_passe = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);
$zone = $_POST['zone'];

// Vérifier si la zone existe, sinon l'ajouter
$sql_zone_check = "SELECT id FROM zones WHERE nom_zone = ?";
$stmt_zone_check = $conn->prepare($sql_zone_check);
$stmt_zone_check->bind_param("s", $zone);
$stmt_zone_check->execute();
$result_zone_check = $stmt_zone_check->get_result();

if ($result_zone_check->num_rows == 0) {
    // Insérer la nouvelle zone
    $sql_insert_zone = "INSERT INTO zones (nom_zone) VALUES (?)";
    $stmt_insert_zone = $conn->prepare($sql_insert_zone);
    $stmt_insert_zone->bind_param("s", $zone);
    $stmt_insert_zone->execute();
    $zone_id = $stmt_insert_zone->insert_id;
    $stmt_insert_zone->close();
} else {
    $zone_data = $result_zone_check->fetch_assoc();
    $zone_id = $zone_data['id'];
}

$stmt_zone_check->close();

// Préparer et exécuter la requête d'insertion des utilisateurs
$sql = "INSERT INTO utilisateurs (nom, prénom, matricule, mot_de_passe, zone_id) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssii", $nom, $prenom, $matricule, $mot_de_passe, $zone_id);

if ($stmt->execute()) {
    echo "Utilisateur créé avec succès.";
} else {
    echo "Erreur lors de la création de l'utilisateur : " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
