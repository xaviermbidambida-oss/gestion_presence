<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Liste des Demandes de Congés - CAMTEL</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Liste des Demandes de Congés</h2>
        <a href="SAtableau.html" class="btn btn-primary btn-back mb-3">Retour</a>

        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Matricule</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Date Début</th>
                    <th>Date Fin</th>
                    <th>Type de Congé</th>
                    <th>Objet</th>
                    <th>Statut</th>
                    <th>Durée (en jours)</th>
                    <th>Date de Demande</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <?php
                // Configuration de la connexion PDO
                $dsn = "mysql:host=localhost;dbname=gestion_presence";
                $username = "root";
                $password = "";

                try {
                    // Connexion à la base de données
                    $db = new PDO($dsn, $username, $password);
                    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                    // Requête SQL pour récupérer les informations des demandes de congés
                    $sql = "SELECT * FROM demandes_conges";
                    $stmt = $db->prepare($sql);
                    $stmt->execute();

                    // Affichage des données des demandes de congés dans le tableau
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "<tr>";
                        echo "<td>" . $row["matricule"] . "</td>";
                        echo "<td>" . $row["nom"] . "</td>";
                        echo "<td>" . $row["prenom"] . "</td>";
                        echo "<td>" . $row["date_debut"] . "</td>";
                        echo "<td>" . $row["date_fin"] . "</td>";
                        echo "<td>" . $row["type_conge"] . "</td>";
                        echo "<td>" . $row["objet"] . "</td>";
                        echo "<td>" . $row["statut"] . "</td>";
                        echo "<td>" . $row["duree_conge"] . "</td>";
                        echo "<td>" . $row["date_demande"] . "</td>";
                        echo "<td>" . $row["email"] . "</td>";
                        echo "<td>";
                        echo "<a href='modifier_conge.php?id=" . $row["id"] . "' class='btn btn-primary btn-sm'>Modifier</a> ";
                        echo "<form method='post' action='supprimer_conge.php' class='d-inline'>";
                        echo "<input type='hidden' name='id' value='" . $row["id"] . "'>";
                        echo "<button type='submit' class='btn btn-danger btn-sm'>Supprimer</button>";
                        echo "</form>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } catch(PDOException $e) {
                    echo "Erreur de connexion : " . $e->getMessage();
                }
                ?>
            </tbody>
        </table>
        <button onclick="window.print()" class="btn btn-warning">Imprimer la liste</button><br>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
