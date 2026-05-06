<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport des Heures Travaillées</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .btn-back {
            margin-bottom: 20px;
        }
        .btn-action {
            margin: 5px;
        }
    </style>
</head>
<body>

    <div class="container mt-5">
        <h2 class="text-center mb-4">Liste des Heures Travaillées</h2>
        <a href="SAtableau.html" class="btn btn-primary btn-back">Retour</a><br><br> 

        <?php
        // Configuration de la connexion à la base de données
        $host = "localhost"; // Remplacez par votre hôte de base de données
        $dbname = "gestion_presence"; // Remplacez par le nom de votre base de données
        $username = "root"; // Remplacez par votre nom d'utilisateur de la base de données
        $password = ""; // Remplacez par votre mot de passe de la base de données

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
                <table class="table table-striped table-bordered">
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
                                <td>
                                    <a href="modifier_heure.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm btn-action">Modifier</a>
                                    <form method="post" action="supprimer_heure.php" class="d-inline" onsubmit="return confirm('Voulez-vous vraiment supprimer cette heure ?');">
                                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" class="btn btn-danger btn-sm btn-action">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
                <button onclick="window.print()" class="btn btn-warning">Imprimer la liste</button><br>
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
