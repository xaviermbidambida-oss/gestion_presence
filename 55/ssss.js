function authentifier() {
    const username = document.getElementById("username").value;
    const authMessage = document.getElementById("auth-message");

    // Vérification de l'utilisateur dans la base de données
    // (remplacer par une requête à votre base de données)
    if (username === "CAMTEL") {
        authMessage.innerHTML = "<p class='success-message'>Authentification réussie!</p>";
        document.getElementById("authentification").style.display = "none";
        document.getElementById("horaires").style.display = "block";
        afficherHoraires();
        afficherMenu();
    } else {
        authMessage.innerHTML = "<p class='error-message'>Nom d'utilisateur incorrect.</p>";
    }
}
        function validateForm(event) {
            // Empêche la soumission du formulaire par défaut
            event.preventDefault();
            
            const password = document.getElementById('password').value;
            const correctPassword = 'CAMTEL';

            if (password !== correctPassword) {
                alert('Mot de passe incorrect');
                return false; // Empêche la soumission du formulaire
            }
            alert('Connexion réussie !'); // Message de succès
            document.getElementById('loginForm').submit(); // Soumet le formulaire si le mot de passe est correct
            return true; // Autorise la soumission du formulaire
        }