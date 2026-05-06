<?php
include 'config.php'; // Inclure la connexion à la base de données

$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$matricule = $_POST['matricule'];
$mot_de_passe = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);
$role = $_POST['role'];
$zone = $_POST['zone'];

// Vérifier si le matricule existe déjà
$sql_matricule_check = "SELECT id FROM utilisateurs WHERE matricule = ?";
$stmt_matricule_check = $conn->prepare($sql_matricule_check);
$stmt_matricule_check->bind_param("s", $matricule);
$stmt_matricule_check->execute();
$result_matricule_check = $stmt_matricule_check->get_result();

if ($result_matricule_check->num_rows > 0) {
    echo "Erreur : Ce matricule est déjà utilisé.";
    $stmt_matricule_check->close();
    $conn->close();
    exit();
}

$stmt_matricule_check->close();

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
$sql = "INSERT INTO utilisateurs (nom, prénom, matricule, mot_de_passe, rôle, zone_id) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssi", $nom, $prenom, $matricule, $mot_de_passe, $role, $zone_id);

if ($stmt->execute()) {
    echo "Inscription réussie. Vous pouvez maintenant vous connecter.";
} else {
    echo "Erreur lors de l'inscription : " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
