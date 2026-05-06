<?php
// Configuration de la base de données
$host = 'localhost';
$dbname = 'gestion_presence';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . htmlspecialchars($e->getMessage()));
}

// Récupérer les comptes bloqués
$stmt = $pdo->prepare("SELECT matricule, nom, prenom, email FROM users WHERE compte_bloque = TRUE");
$stmt->execute();
$blockedAccounts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Retourner les comptes bloqués en format JSON
header('Content-Type: application/json');
echo json_encode($blockedAccounts);
?>
