<?php
$host = 'localhost'; // Remplacez par l'adresse de votre serveur de base de données
$db = 'base de gestion'; // Nom de votre base de données
$user = 'votre_utilisateur'; // Remplacez par votre nom d'utilisateur
$pass = ''; // Remplacez par votre mot de passe

try {
    // Connexion à la base de données
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nom_utilisateur = htmlspecialchars($_POST['username_hidden']);
        $type_conge = htmlspecialchars($_POST['type_conge']);
        $id_employe = htmlspecialchars($_POST['id_employe']);
        $nom = htmlspecialchars($_POST['nom']);
        $prenom = htmlspecialchars($_POST['prenom']);
        $telephone = htmlspecialchars($_POST['telephone']);
        $departement = htmlspecialchars($_POST['departement']);
        $poste = htmlspecialchars($_POST['poste']);
        $date_debut = htmlspecialchars($_POST['date_debut']);
        $date_fin = htmlspecialchars($_POST['date_fin']);
        $raison = htmlspecialchars($_POST['raison']);

        // Préparation de l'insertion des données
        $stmt = $pdo->prepare("INSERT INTO demandes_conge (nom_utilisateur, type_conge, id_employe, nom, prenom, telephone, departement, poste, date_debut, date_fin, raison) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$nom_utilisateur, $type_conge, $id_employe, $nom, $prenom, $telephone, $departement, $poste, $date_debut, $date_fin, $raison]);

        echo "Demande de congé réussie pour l'utilisateur $nom_utilisateur.";
    }
} catch (PDOException $e) {
    die("Erreur : " . $e->getMessage());
}
?>