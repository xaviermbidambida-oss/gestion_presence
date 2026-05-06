<?php
header('Content-Type: application/json');

$conn = new mysqli('localhost', 'root', '', 'gestion');

$sql = 'SELECT * FROM points_de_vente WHERE créé_par = ?';
$stmt = $conn->prepare($sql);
$cree_par = 1; // Remplacer par l'identifiant de l'utilisateur connecté
$stmt->bind_param('i', $cree_par);
$stmt->execute();
$result = $stmt->get_result();
$pointsDeVente = [];

while ($row = $result->fetch_assoc()) {
  $pointsDeVente[] = $row;
}

echo json_encode($pointsDeVente);
?>
