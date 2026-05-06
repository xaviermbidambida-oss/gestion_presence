<?php
header('Content-Type: application/json');

$conn = new mysqli('localhost', 'root', '', 'gestion');

$input = json_decode(file_get_contents('php://input'), true);
$nom = $input['nom'];
$adresse = $input['adresse'];
$cree_par = 1; // Remplacer par l'identifiant de l'utilisateur connecté

$sql = $conn->prepare('INSERT INTO points_de_vente (nom, adresse, créé_par) VALUES (?, ?, ?)');
$sql->bind_param('ssi', $nom, $adresse, $cree_par);

if ($sql->execute()) {
  echo json_encode(['success' => true]);
} else {
  echo json_encode(['success' => false]);
}
?>
