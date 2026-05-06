<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport de Présence</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <script>
        function printReport() { window.print(); }
    </script>
</head>
<body>

<div class="container mt-5">
    <h1>Gestion de Présence</h1>
    <form method="post" action="">
        <div class="form-group">
            <label for="matricule">Matricule:</label>
            <input type="text" class="form-control" id="matricule" name="matricule" required autocomplete="off">
        </div>
        <button type="submit" class="btn btn-primary">Générer Rapport</button>
        <button type="button" onclick="printReport()" class="btn btn-warning">Imprimer la liste</button>
        <a href="enregistrement.html" class="btn btn-warning">Retour</a>
    </form>

    <?php
    // Connexion à la base de données
    $host = 'localhost';
    $user = 'root';
    $password = '';
    $dbname = 'gestion_presence';

    try {
        $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Connection failed: " . $e->getMessage());
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $matricule = $_POST['matricule'];

        try {
            $sqlNom = "SELECT nom FROM users WHERE matricule = :matricule";
            $stmtNom = $conn->prepare($sqlNom);
            $stmtNom->bindParam(':matricule', $matricule, PDO::PARAM_STR);
            $stmtNom->execute();
            $nom = $stmtNom->fetchColumn();

            $sql = "SELECT date, total_heures FROM heures_travaillees WHERE matricule = :matricule AND date >= DATE_SUB(CURDATE(), INTERVAL 60 DAY) ORDER BY date";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':matricule', $matricule, PDO::PARAM_STR);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                echo "<h2>Rapport pour le matricule: $matricule - Nom: " . htmlspecialchars($nom) . "</h2>";
                echo "<table class='table table-striped'><tr><th>Date</th><th>Heures Travaillées</th></tr>";

                $totalMinutes = 0;

                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $totalHeures = $row['total_heures'];
                    echo "<tr><td>" . htmlspecialchars($row['date']) . "</td><td>" . htmlspecialchars($totalHeures) . " h</td></tr>";
                    $totalMinutes += $totalHeures * 60; // Convertir heures en minutes
                }

                echo "</table>";

                $totalHours = $totalMinutes / 60; // Total heures arrondies
                echo "<h4>Total des heures sur 60 jours: " . number_format($totalHours, 2) . " h</h4>";

                // Notifications basées sur les heures travaillées
                if ($totalHours >= 40) {
                    echo "<div class='alert alert-success'>🎉 Bravo! Vous avez atteint votre objectif de 40 heures cette semaine! Continuez votre excellent travail! 💪</div>";
                }

                if ($totalHours > 41) {
                    $extraHours = $totalHours - 41;
                    $prime = floor($extraHours) * 2000;
                    echo "<div class='alert alert-warning'>⚠️ Attention! Vous avez dépassé 41 heures. Vous avez droit à une prime de $prime FCFA après cinq jours de travail!</div>";
                }
            } else {
                echo "<div class='alert alert-info'>🔍 Aucun rapport trouvé pour ce matricule.</div>";
            }
        } catch (Exception $e) {
            echo "<div class='alert alert-danger'>Erreur: " . $e->getMessage() . "</div>";
        }
    }
    ?>
</div>

</body>
</html>
