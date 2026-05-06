<?php
// Database configuration
$dsn = 'mysql:host=localhost;dbname=gestion_presence'; // Replace with your database credentials
$username = 'root'; // Replace with your database username
$password = ''; // Replace with your database password

try {
    // Create a PDO connection
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Enable exceptions for better error handling

    // Prepare the SQL statement for getting employee data
    $sql = "SELECT * FROM inscription WHERE matricule = :matricule";
    $stmt = $pdo->prepare($sql);

    // Get the matricule from the URL
    $matricule = $_GET['matricule'];

    // Bind the matricule to the prepared statement
    $stmt->bindValue(':matricule', $matricule, PDO::PARAM_STR);

    // Execute the query
    $stmt->execute();

    // Fetch the employee data
    $employee = $stmt->fetch(PDO::FETCH_ASSOC);

    // Close the statement
    $stmt = null;

    // Check if employee data exists
    if ($employee) {
        // Display the form for editing the employee information
        echo '<div class="container mt-5">';
        echo '<h2 class="text-center">Modifier un Employé</h2>';
        echo '<div class="row mb-3">';
        echo '<div class="col-md-6">';
        echo '<a href="index.php" class="btn btn-secondary">Retour</a>';
        echo '</div>';
        echo '</div>';
        echo '<form action="update.php" method="post">';
        echo '<input type="hidden" name="matricule" value="' . $employee['matricule'] . '">';
        echo '<div class="form-group">';
        echo '<label>Nom</label>';
        echo '<input type="text" name="nom" class="form-control" value="' . $employee['nom'] . '" required>';
        echo '</div>';
        // ... (Add other form fields for editing) 
        echo '<button type="submit" class="btn btn-primary">Modifier</button>';
        echo '</form>';
        echo '</div>';
    } else {
        echo "Employé introuvable.";
    }

    // Close the connection
    $pdo = null;

} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}

?>
