<?php
session_start(); // Démarre une session

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $password = $_POST['password'];

    // Vérification du mot de passe
    if ($password === "CAMTEL") {
        $_SESSION['login'] = true; // Définit une session de connexion
        header("Location: dashboard.html"); // Redirige vers une autre page
        exit();
    } else {
        $error_message = "Mot de passe incorrect. Veuillez réessayer.";
    }
}
if (isset($error_message)) echo "<p style='color:red;'>$error_message</p>";
?>