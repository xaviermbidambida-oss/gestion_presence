<?php
header('Content-Type: application/json');

$conn = new mysqli('localhost', 'root', '', 'gestion');

$sql = 'SELECT * FROM utilisateurs WHERE rôle = "agent_de_terrain"';
$result = $conn->query($sql);
$agents = [];

while ($row = $result->fetch_assoc()) {
  $agents[] = $row;
}

echo json_encode($agents);
?>
