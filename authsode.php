<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'];

    // Mot de passe de l'entreprise
    if ($password === 'CAMTEL') {
        $_SESSION['authenticated'] = true;
        header('Location: sold.html');
        exit;
    } else {
        echo "<script>alert('Mot de passe incorrect!'); window.location.href='solde.html';</script>";
    }
}
?>
