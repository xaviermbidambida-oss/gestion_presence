<?php
$conn = new mysqli('localhost', 'root', '', 'gestion_presence');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$matricule = $_POST['matricule'];
$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$email = $_POST['email'];
$mot_de_passe = $_POST['mot_de_passe'];
$statut = $_POST['statut'];
$commentaire = $_POST['commentaire'];

$sql = "UPDATE inscription SET nom='$nom', prenom='$prenom', email='$email', mot_de_passe='$mot_de_passe', statut='$statut', commentaire='$commentaire' WHERE matricule='$matricule'";
if ($conn->query($sql) === TRUE) {
    echo "Employé modifié avec succès";
} else {
    echo "Erreur: " . $sql . "<br>" . $conn->error;
}

$conn->close();
header("Location: index.php");
?>
