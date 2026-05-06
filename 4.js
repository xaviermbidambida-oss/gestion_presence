function authenticate() {
    const password = document.getElementById('password').value;
    if (password === 'CAMTEL') {
        // Authentification réussie, rediriger vers la page d'accueil ou autre
        alert('Authentification réussie !');
        return true; // Permet de soumettre le formulaire
    } else {
        alert('Mot de passe incorrect. Veuillez réessayer.');
        return false; // Empêche la soumission du formulaire
    }
}

// Affichage de la date et de l'heure
function updateDateTime() {
    const now = new Date();
    const options = {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: false
    };
    const formattedDateTime = now.toLocaleString('fr-FR', options);
    document.getElementById('date-time').innerText = formattedDateTime;
}

// Mettre à jour la date et l'heure immédiatement, puis toutes les secondes
updateDateTime();
setInterval(updateDateTime, 1000);