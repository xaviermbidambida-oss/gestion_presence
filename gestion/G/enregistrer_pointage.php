<?php
// Paramètres de connexion à la base de données
$host = 'localhost';
$dbname = 'gestion_presence';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupération des données du formulaire
    $stagiaire_id = $_POST['stagiaire_id'];
    $type_pointage = $_POST['type_pointage'];
    $date_pointage = date('Y-m-d');
    $heure_pointage = date('H:i:s');

    // Insertion des données dans la base de données
    $sql = "INSERT INTO pointages_stagiaires (stagiaire_id, date_pointage, heure_pointage, type_pointage) 
            VALUES (:stagiaire_id, :date_pointage, :heure_pointage, :type_pointage)";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':stagiaire_id', $stagiaire_id);
    $stmt->bindParam(':date_pointage', $date_pointage);
    $stmt->bindParam(':heure_pointage', $heure_pointage);
    $stmt->bindParam(':type_pointage', $type_pointage);

    // Exécuter la requête
    $stmt->execute();

    // Redirection vers la page de confirmation
    header("Location: confirmation_pointage.php");
    exit();

} catch(PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>
