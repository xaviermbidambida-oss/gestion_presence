<?php
header('Content-Type: application/json');

$conn = new mysqli('localhost', 'root', '', 'gestion');

$input = json_decode(file_get_contents('php://input'), true);
$nom = $input['nom'];
$prenom = $input['prenom'];
$matricule = $input['matricule'];
$mot_de_passe = password_hash($input['mot_de_passe'], PASSWORD_DEFAULT);
$zone = $input['zone'];

$sql = $conn->prepare('INSERT INTO utilisateurs (nom, prénom, matricule, mot_de_passe, rôle, zone) VALUES (?, ?, ?, ?, ?, ?)');
$sql->bind_param('ssssss', $nom, $prenom, $matricule, $mot_de_passe, 'agent_de_terrain', $zone);

if ($sql->execute()) {
  echo json_encode(['success' => true]);
} else {
  echo json_encode(['success' => false]);
}
?>
