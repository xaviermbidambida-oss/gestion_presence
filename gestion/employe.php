<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Employés - CAMTEL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }
        h2 {
            color: #007bff;
            font-size: 32px;
            font-weight: bold;
            text-align: center;
            margin-bottom: 30px;
        }
        .btn-back {
            margin-bottom: 20px;
        }
        table {
            margin-top: 30px;
            border-radius: 8px;
            overflow: hidden;
        }
        table th {
            background-color: #007bff;
            color: white;
            text-align: center;
        }
        table td {
            text-align: center;
            vertical-align: middle;
        }
        .btn-print,
        .btn-export {
            margin-top: 20px;
        }
        .btn-sm {
            padding: 5px 12px;
            font-size: 14px;
        }
        .btn-warning {
            background-color: #ffc107;
            border-color: #ffc107;
        }
        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }
        .btn-primary:hover, .btn-warning:hover, .btn-danger:hover {
            opacity: 0.8;
        }
        .actions {
            display: flex;
            justify-content: center;
            gap: 10px;
        }
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #f9f9f9;
        }
        .table-hover tbody tr:hover {
            background-color: #e0f7fa;
        }
        .table th, .table td {
            padding: 10px 15px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2>Liste des Employés</h2>
        <a href="SAtableau.html" class="btn btn-primary btn-back">
            <i class="fas fa-arrow-left"></i> Retour
        </a>
        
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Matricule</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Email</th>
                    <th>Statut</th>
                    <th>Date d'Inscription</th>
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
                        echo "<td class='actions'>";
                        echo "<a href='edit_user.php?id=" . $row["id"] . "' class='btn btn-warning btn-sm' title='Modifier'><i class='fas fa-edit'></i></a> ";
                        echo "<a href='delete_user.php?id=" . $row["id"] . "' class='btn btn-danger btn-sm' title='Supprimer' onclick='return confirm(\"Êtes-vous sûr de vouloir supprimer cet utilisateur ?\");'><i class='fas fa-trash-alt'></i></a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } catch(PDOException $e) {
                    echo "Erreur de connexion : " . $e->getMessage();
                }
                ?>
            </tbody>
        </table>
        
        <div class="d-flex justify-content-center">
            <button onclick="window.print()" class="btn btn-warning btn-print">
                <i class="fas fa-print"></i> Imprimer la liste
            </button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
