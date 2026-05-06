<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Employés</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center">Gestion des Employés</h2>
    <div class="row mb-3">
        <div class="col-md-6">
            <a href="connexion.html" class="btn btn-secondary">Retour</a>
        </div>
        <div class="col-md-6 text-right">
            <a href="demandeconge.html" class="btn btn-secondary">Suivant</a>
        </div>
    </div>
    <div class="row mb-3">
        <div class="col-md-12">
            <form class="form-inline" method="post" action="">
                <input class="form-control mr-sm-2" type="search" name="search" placeholder="Rechercher un employé" aria-label="Search">
                <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Rechercher</button>
            </form>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <a href="add.php" class="btn btn-success mb-2">Ajouter un Employé</a>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Matricule</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Mot de passe</th>
                        <th>Statut</th>
                        <th>Commentaire</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Connexion à la base de données
                    $conn = new mysqli('localhost', 'root', '', 'gestion_presence');
                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }

                    // Recherche
                    $search = isset($_POST['search']) ? $_POST['search'] : '';
                    $sql = "SELECT * FROM inscription WHERE nom LIKE '%$search%'";
                    $result = $conn->query($sql);

                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>
                                    <td>{$row['matricule']}</td>
                                    <td>{$row['nom']}</td>
                                    <td>{$row['prenom']}</td>
                                    <td>{$row['email']}</td>
                                    <td>{$row['mot_de_passe']}</td>
                                    <td>{$row['statut']}</td>
                                    <td>{$row['commentaire']}</td>
                                    <td>
                                        <a href='edit.php?matricule={$row['matricule']}' class='btn btn-primary'>Modifier</a>
                                        <a href='delete.php?matricule={$row['matricule']}' class='btn btn-danger'>Supprimer</a>
                                    </td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='8' class='text-center'>Aucun employé trouvé</td></tr>";
                    }
                    $conn->close();
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
