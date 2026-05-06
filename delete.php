<?php
$conn = new mysqli('localhost', 'root', '', 'gestion_presence');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = $_GET['id'];

$sql = "DELETE FROM inscription WHERE id=$id";
if ($conn->query($sql) === TRUE) {
    echo "Employé supprimé avec succès";
} else {
    echo "Erreur: " . $sql . "<br>" . $conn->error;
}

$conn->close();
header("Location: index.php");
?>
