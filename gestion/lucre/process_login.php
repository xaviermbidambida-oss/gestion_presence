<?php
session_start();
include 'config.php'; // Inclure la connexion à la base de données

$matricule = $_POST['matricule'];
$mot_de_passe = $_POST['mot_de_passe'];

// Vérification des informations de connexion
$sql = "SELECT utilisateurs.*, zones.nom_zone, zones.lat, zones.lng FROM utilisateurs 
        LEFT JOIN zones ON utilisateurs.zone_id = zones.id WHERE matricule = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $matricule);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user && password_verify($mot_de_passe, $user['mot_de_passe'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role'] = $user['rôle'];
    $_SESSION['zone'] = $user['nom_zone'];
    $_SESSION['lat'] = $user['lat'];
    $_SESSION['lng'] = $user['lng'];

    // Rediriger l'utilisateur en fonction de son rôle
    switch ($user['rôle']) {
        case 'agent_de_terrain':
            header("Location: agent-dashboard.html");
            break;
        case 'admin_de_service':
            header("Location: service-dashboard.html");
            break;
        case 'admin_de_région':
            header("Location: dashboard_region.php");
            break;
        case 'admin_application':
            header("Location: dashboard_application.php");
            break;
        default:
            // Redirection par défaut si le rôle n'est pas reconnu
            header("Location: dashboard.php");
            break;
    }
    exit(); // Assurez-vous que le script s'arrête après la redirection
} else {
    echo "Matricule ou mot de passe incorrect.";
}
?>
