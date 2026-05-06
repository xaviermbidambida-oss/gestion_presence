<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport des Heures Travaillées</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container {
            background-color: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        h2 {
            font-size: 32px;
            font-weight: bold;
            color: #007bff;
            text-align: center;
            margin-bottom: 30px;
        }
        .btn-back {
            margin-bottom: 20px;
            font-size: 16px;
        }
        .btn-action {
            margin: 5px;
            padding: 8px 16px;
            font-size: 14px;
        }
        .btn-warning {
            background-color: #ffca2c;
            border-color: #ffca2c;
        }
        .btn-warning:hover {
            background-color: #e0a800;
            border-color: #e0a800;
        }
        .table th {
            background-color: #007bff;
            color: white;
            text-align: center;
        }
        .table td {
            text-align: center;
            vertical-align: middle;
        }
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #f9f9f9;
        }
        .table-hover tbody tr:hover {
            background-color: #f1f7fa;
        }
        .actions {
            display: flex;
            justify-content: center;
            gap: 10px;
        }
        .table th, .table td {
            padding: 12px 20px;
        }
        .btn-back, .btn-print {
            width: 200px;
        }
        .btn-back {
            margin-bottom: 30px;
        }
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>

    <div class="container mt-5">
        <h2>Liste des Heures Travaillées</h2>
        <a href="SAtableau.html" class="btn btn-primary btn-back">
            <i class="fas fa-arrow-left"></i> Retour
        </a>

        <?php
        // Configuration de la connexion à la base de données
        $host = "localhost";
        $dbname = "gestion_presence";
        $username = "root";
        $password = "";

        try {
            // Connexion à la base de données
            $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Requête SQL pour récupérer les informations des heures travaillées
            $sql = "SELECT * FROM heures_travaillees";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

            // Affichage des données dans un tableau Bootstrap
            if ($result) {
                ?>
                <table class="table table-striped table-bordered table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th>ID</th>
                            <th>Matricule</th>
                            <th>Nom</th>
                            <th>Date</th>
                            <th>Heure Début</th>
                            <th>Heure Fin</th>
                            <th>Durée Pause</th>
                            <th>Durée Déplacement</th>
                            <th>Total Heures</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($result as $row) {
                            ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo $row['matricule']; ?></td>
                                <td><?php echo $row['nom']; ?></td>
                                <td><?php echo $row['date']; ?></td>
                                <td><?php echo $row['heure_debut']; ?></td>
                                <td><?php echo $row['heure_fin']; ?></td>
                                <td><?php echo $row['duree_pause']; ?></td>
                                <td><?php echo $row['duree_deplacement']; ?></td>
                                <td><?php echo $row['total_heures']; ?></td>
                                <td class="actions">
                                    <a href="modifier_heure.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm btn-action" title="Modifier"><i class="fas fa-edit"></i></a>
                                    <form method="post" action="supprimer_heure.php" class="d-inline" onsubmit="return confirm('Voulez-vous vraiment supprimer cette heure ?');">
                                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" class="btn btn-danger btn-sm btn-action" title="Supprimer"><i class="fas fa-trash-alt"></i></button>
                                    </form>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
                <div class="text-center">
                    <button onclick="window.print()" class="btn btn-warning btn-print">
                        <i class="fas fa-print"></i> Imprimer la liste
                    </button>
                </div>
                <?php
            } else {
                echo "<p class='text-center'>Aucune donnée disponible.</p>";
            }

            // Fermeture de la connexion
            $conn = null;
        } catch(PDOException $e) {
            echo "Erreur de connexion à la base de données: " . $e->getMessage();
        }
        ?>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
