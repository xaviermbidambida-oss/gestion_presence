<?php
header('Content-Type: application/json');

$conn = new mysqli('localhost', 'root', '', 'gestion');

$input = json_decode(file_get_contents('php://input'), true);
$id = $input['id'];

$sql = $conn->prepare('UPDATE utilisateurs SET bloqué = 1 WHERE id = ?');
$sql->bind_param('i', $id);

if ($sql->execute()) {
  echo json_encode(['success' => true]);
} else {
  echo json_encode(['success' => false]);
}
?>
