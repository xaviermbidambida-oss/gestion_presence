<?php
$host = 'localhost';
$dbname = 'gestion_presence';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stagiaire_id = $_POST['stagiaire_id'];
    $date = $_POST['date'];
    $type = $_POST['type'];

    $justification = null;
    if (isset($_FILES['justification']) && $_FILES['justification']['error'] == 0) {
        $target_dir = "justifications/";
        $justification = $target_dir . basename($_FILES['justification']['name']);
        move_uploaded_file($_FILES['justification']['tmp_name'], $justification);
    }

    $sql = "INSERT INTO absences_retards (stagiaire_id, date, type, justification) 
            VALUES (:stagiaire_id, :date, :type, :justification)";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':stagiaire_id', $stagiaire_id);
    $stmt->bindParam(':date', $date);
    $stmt->bindParam(':type', $type);
    $stmt->bindParam(':justification', $justification);

    if ($stmt->execute()) {
        echo "Absence/retard enregistré avec succès.";
    } else {
        echo "Erreur : " . $stmt->errorInfo()[2];
    }
}
?>
