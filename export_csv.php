<?php
$dsn = "mysql:host=localhost;dbname=gestion_presence";
$username = "root";
$password = "";

try {
    $db = new PDO($dsn, $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    header('Content-Type: text/csv');
    header('Content-Disposition: attachment;filename=employes.csv');

    $output = fopen('php://output', 'w');
    fputcsv($output, array('Matricule', 'Nom', 'Prénom', 'Email', 'Statut', 'Date et Heure d\'Inscription'));

    $sql = "SELECT matricule, nom, prenom, email, statut, date_inscription FROM users";
    $stmt = $db->prepare($sql);
    $stmt->execute();

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        fputcsv($output, $row);
    }
    fclose($output);
} catch(PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage();
}
?>
