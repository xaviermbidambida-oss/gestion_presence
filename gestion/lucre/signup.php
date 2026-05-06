<?php
include 'config.php'; // Inclure la connexion à la base de données

$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$matricule = $_POST['matricule'];
$mot_de_passe = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);
$role = $_POST['role'];
$zone = $_POST['zone'];

// Obtenir l'ID de la zone
$sql_zone = "SELECT id FROM zones WHERE nom_zone = ?";
$stmt_zone = $conn->prepare($sql_zone);
$stmt_zone->bind_param("s", $zone);
$stmt_zone->execute();
$result_zone = $stmt_zone->get_result();
$zone_data = $result_zone->fetch_assoc();
$zone_id = $zone_data['id'];

// Préparer et exécuter la requête d'insertion
$sql = "INSERT INTO utilisateurs (nom, prénom, matricule, mot_de_passe, rôle, zone_id) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssi", $nom, $prenom, $matricule, $mot_de_passe, $role, $zone_id);

if ($stmt->execute()) {
    echo "Inscription réussie. Vous pouvez maintenant vous connecter.";
} else {
    echo "Erreur lors de l'inscription : " . $stmt->error;
}

$stmt_zone->close();
$stmt->close();
$conn->close();
?>
<?php
include 'config.php'; // Inclure la connexion à la base de données

$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$matricule = $_POST['matricule'];
$mot_de_passe = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);
$role = $_POST['role'];
$zone = $_POST['zone'];

// Obtenir l'ID de la zone
$sql_zone = "SELECT id FROM zones WHERE nom_zone = ?";
$stmt_zone = $conn->prepare($sql_zone);
$stmt_zone->bind_param("s", $zone);
$stmt_zone->execute();
$result_zone = $stmt_zone->get_result();
$zone_data = $result_zone->fetch_assoc();
$zone_id = $zone_data['id'];

// Préparer et exécuter la requête d'insertion
$sql = "INSERT INTO utilisateurs (nom, prénom, matricule, mot_de_passe, rôle, zone_id) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssi", $nom, $prenom, $matricule, $mot_de_passe, $role, $zone_id);

if ($stmt->execute()) {
    echo "Inscription réussie. Vous pouvez maintenant vous connecter.";
} else {
    echo "Erreur lors de l'inscription : " . $stmt->error;
}

$stmt_zone->close();
$stmt->close();
$conn->close();
?>
