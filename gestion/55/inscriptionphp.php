<?php

$db   = 'base_de_gestion';     // Nom de la base de données
$user = 'root';            // Nom d'utilisateur MySQL
$pass = '';                // Mot de passe MySQL
$charset = 'utf8mb4';
<php include'inscriptionphp.php';?>

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération des données du formulaire
    $nom = htmlspecialchars($_POST['nom']);
    $prenom = htmlspecialchars($_POST['prenom']);
    $email = htmlspecialchars($_POST['email']);
    $mot_de_passe = htmlspecialchars($_POST['mot_de_passe']);

    // Validation simple (vous pouvez ajouter plus de validations)
    if (!empty($nom) && !empty($prenom) && !empty($email) && !empty($mot_de_passe)) {
        // Ici, vous pouvez ajouter le code pour enregistrer les données dans une base de données
        // Par exemple, en utilisant PDO ou MySQLi

        echo "Inscription réussie ! Bienvenue, $prenom.";
    } else {
        echo "Tous les champs sont obligatoires.";
    }
}
?>