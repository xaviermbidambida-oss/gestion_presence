<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Employés - CAMTEL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
        }
        h2 {
            color: #007bff;
        }
        .btn-back {
            margin-bottom: 20px;
        }
        table {
            margin-top: 20px;
        }
        .btn-print,
        .btn-export {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center mb-4">Liste des Employés</h2>
        <a href="SAtableau.html" class="btn btn-primary btn-back">Retour</a>
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Matricule</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Statut</th>
                    <th>Date et Heure d'Inscription</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Configuration de la connexion PDO
                $dsn = "mysql:host=localhost;dbname=gestion_presence";
                $username = "root";
                $password = "";

                try {
                    // Connexion à la base de données
                    $db = new PDO($dsn, $username, $password);
                    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

                    // Requête SQL pour récupérer les informations des employés
                    $sql = "SELECT id, matricule, nom, prenom, email, statut, date_inscription FROM users";
                    $stmt = $db->prepare($sql);
                    $stmt->execute();

                    // Affichage des données des employés dans le tableau
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "<tr>";
                        echo "<td>" . $row["matricule"] . "</td>";
                        echo "<td>" . $row["nom"] . "</td>";
                        echo "<td>" . $row["prenom"] . "</td>";
                        echo "<td>" . $row["email"] . "</td>";
                        echo "<td>" . $row["statut"] . "</td>";
                        echo "<td>" . $row["date_inscription"] . "</td>";
                        echo "<td>";
                        echo "<a href='edit_user.php?id=" . $row["id"] . "' class='btn btn-warning btn-sm'>Modifier</a> ";
                        echo "<a href='delete_user.php?id=" . $row["id"] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Êtes-vous sûr de vouloir supprimer cet utilisateur ?\");'>Supprimer</a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } catch(PDOException $e) {
                    echo "Erreur de connexion : " . $e->getMessage();
                }
                ?>
            </tbody>
        </table>
        <button onclick="window.print()" class="btn btn-warning btn-print">Imprimer la liste</button>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
