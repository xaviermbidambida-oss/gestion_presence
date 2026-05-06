<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un Employé</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center">Modifier un Employé</h2>
    <div class="row mb-3">
        <div class="col-md-6">
            <a href="index.php" class="btn btn-secondary">Retour</a>
        </div>
    </div>

    <?php
    // Database configuration
    $dsn = 'mysql:host=localhost;dbname=gestion_presence'; // Replace with your database credentials
    $username = 'root'; // Replace with your database username
    $password = ''; // Replace with your database password

    try {
        // Create a PDO connection
        $pdo = new PDO($dsn, $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Enable exceptions for better error handling

        // Get the matricule from the URL
        $matricule = $_GET['matricule'];

        // Prepare the SQL statement for retrieving employee data
        $sql = "SELECT * FROM inscription WHERE matricule = :matricule";
        $stmt = $pdo->prepare($sql);

        // Bind the matricule to the prepared statement
        $stmt->bindValue(':matricule', $matricule, PDO::PARAM_STR);

        // Execute the query
        $stmt->execute();

        // Fetch the employee data
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Close the statement
        $stmt = null;

        // Check if employee data exists
        if ($row) {
            // Display the form for editing the employee information
            echo '<form action="update.php" method="post">';
            echo '<input type="hidden" name="matricule" value="' . $row['matricule'] . '">';
            echo '<div class="form-group">';
            echo '<label>Nom</label>';
            echo '<input type="text" name="nom" class="form-control" value="' . $row['nom'] . '" required>';
            echo '</div>';
            echo '<div class="form-group">';
            echo '<label>Prénom</label>';
            echo '<input type="text" name="prenom" class="form-control" value="' . $row['prenom'] . '" required>';
            echo '</div>';
            echo '<div class="form-group">';
            echo '<label>Email</label>';
            echo '<input type="email" name="email" class="form-control" value="' . $row['email'] . '" required>';
            echo '</div>';
            echo '<div class="form-group">';
            echo '<label>Mot de passe</label>';
            echo '<input type="password" name="mot_de_passe" class="form-control" value="' . $row['mot_de_passe'] . '" required>';
            echo '</div>';
            echo '<div class="form-group">';
            echo '<label>Statut</label>';
            echo '<input type="text" name="statut" class="form-control" value="' . $row['statut'] . '" required>';
            echo '</div>';
            echo '<div class="form-group">';
            echo '<label>Commentaire</label>';
            echo '<textarea name="commentaire" class="form-control" required>' . $row['commentaire'] . '</textarea>';
            echo '</div>';
            echo '<button type="submit" class="btn btn-primary">Modifier</button>';
            echo '</form>';
        } else {
            echo "Employé introuvable.";
        }

        // Close the connection
        $pdo = null;

    } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
    ?>
</div>
</body>
</html>
