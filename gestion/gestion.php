<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Demandes de Congé</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Gestion des Demandes de Congé</h2>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Matricule</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Date de début</th>
                    <th>Date de fin</th>
                    <th>Type de congé</th>
                    <th>Objet</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Connexion à la base de données
                $host = 'localhost';
                $dbname = 'gestion_conges';
                $username = 'username';
                $password = 'password';
                try {
                    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
                    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                } catch(PDOException $e) {
                    echo "Erreur de connexion : " . $e->getMessage();
                    die();
                }

                // Récupération des données de la base de données
                $sql = "SELECT * FROM demandes_conges";
                $stmt = $conn->prepare($sql);
                $stmt->execute();
                $demandes = $stmt->fetchAll(PDO::FETCH_ASSOC);

                // Affichage des demandes
                foreach ($demandes as $demande) {
                    echo "<tr>";
                    echo "<td>" . $demande["id"] . "</td>";
                    echo "<td>" . $demande["matricule"] . "</td>";
                    echo "<td>" . $demande["nom"] . "</td>";
                    echo "<td>" . $demande["prenom"] . "</td>";
                    echo "<td>" . $demande["date_debut"] . "</td>";
                    echo "<td>" . $demande["date_fin"] . "</td>";
                    echo "<td>" . $demande["type_conge"] . "</td>";
                    echo "<td>" . $demande["objet"] . "</td>";
                    echo "<td>" . $demande["statut"] . "</td>";
                    echo "<td>";
                    echo "<a href='traitement.php?action=approuver&id=" . $demande["id"] . "' class='btn btn-success'>Approuver</a>";
                    echo "<a href='traitement.php?action=refuser&id=" . $demande["id"] . "' class='btn btn-danger'>Refuser</a>";
                    echo "<a href='traitement.php?action=attente&id=" . $demande["id"] . "' class='btn btn-warning'>Mettre en attente</a>";
                    echo "</td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
