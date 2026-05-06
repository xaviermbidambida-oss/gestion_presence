<?php
// Configuration de la base de données
$host = 'localhost';
$dbname = 'gestion_presence';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("<div class='alert alert-danger'>Erreur de connexion à la base de données : " . htmlspecialchars($e->getMessage()) . "</div>");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['stagiaire_id']) && isset($_POST['periode'])) {
    $stagiaire_id = $_POST['stagiaire_id'];
    $periode = $_POST['periode'];

    // Déterminer la période sélectionnée
    switch ($periode) {
        case 'quotidien':
            $date_clause = "AND DATE(a.date) = CURDATE()";
            break;
        case 'hebdomadaire':
            $date_clause = "AND YEARWEEK(a.date, 1) = YEARWEEK(CURDATE(), 1)";
            break;
        case 'mensuel':
            $date_clause = "AND MONTH(a.date) = MONTH(CURDATE()) AND YEAR(a.date) = YEAR(CURDATE())";
            break;
        default:
            $date_clause = "";
    }

    // Récupérer les informations du stagiaire
    $stmt_stagiaire = $pdo->prepare("SELECT nom, prenom FROM stagiaires WHERE id = :stagiaire_id");
    $stmt_stagiaire->bindParam(':stagiaire_id', $stagiaire_id, PDO::PARAM_INT);
    $stmt_stagiaire->execute();
    $stagiaire = $stmt_stagiaire->fetch(PDO::FETCH_ASSOC);

    if (!$stagiaire) {
        die("<div class='alert alert-danger'>Aucun stagiaire trouvé avec cet ID.</div>");
    }

    // Récupérer les absences et retards
    $stmt = $pdo->prepare("SELECT a.date, a.type, a.justification 
                           FROM absences_retards a
                           WHERE a.stagiaire_id = :stagiaire_id $date_clause
                           ORDER BY a.date");
    $stmt->bindParam(':stagiaire_id', $stagiaire_id, PDO::PARAM_INT);
    $stmt->execute();
    $absences_retards = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Rapport de Présence</title>
        <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body {
                background: #f4f6f9;
                font-family: 'Roboto', sans-serif;
            }
            .container {
                margin-top: 50px;
                background: #ffffff;
                padding: 30px;
                border-radius: 15px;
                box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.1);
            }
            .table-hover tbody tr:hover {
                background-color: #f1f1f1;
            }
            .thead-dark th {
                background-color: #007bff;
                color: white;
            }
            .btn {
                border-radius: 50px;
                transition: all 0.3s ease;
            }
            .btn:hover {
                transform: scale(1.1);
            }
            .alert {
                margin-top: 20px;
            }
            .text-center {
                margin-top: 30px;
            }
            .btn-primary, .btn-success {
                font-weight: bold;
                transition: all 0.2s;
            }
            .btn-primary:hover, .btn-success:hover {
                transform: scale(1.05);
                box-shadow: 0px 5px 15px rgba(0, 123, 255, 0.3);
            }
        </style>
    </head>
    <body>
    <div class="container">
        <a href="rapports_presence.php" class="btn btn-secondary mb-3">&#8592; Retour</a>
        <h3 class="text-center text-primary">Rapport de Présence pour : <?= htmlspecialchars($stagiaire['nom']) . " " . htmlspecialchars($stagiaire['prenom']) ?></h3>
        
        <?php if (count($absences_retards) > 0): ?>
            <table class="table table-bordered table-hover mt-4">
                <thead class="thead-dark">
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Justification</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($absences_retards as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['date']) ?></td>
                            <td><?= htmlspecialchars($row['type']) ?></td>
                            <td><?= $row['justification'] ? "<a href='" . htmlspecialchars($row['justification']) . "' class='btn btn-sm btn-primary'>Télécharger</a>" : "Aucune" ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class='alert alert-warning text-center'>Aucune absence ou retard trouvé pour cette période.</div>
        <?php endif; ?>
        
        <div class="text-center">
            <button onclick="window.print()" class="btn btn-success">Imprimer le Rapport</button>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    </body>
    </html>
    
    <?php
} else {
    die("<div class='alert alert-danger'>Requête invalide.</div>");
}
?>
