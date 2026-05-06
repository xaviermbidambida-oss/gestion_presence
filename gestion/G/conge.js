    // Simuler une vérification (vous devrez le remplacer par une vraie vérification)
    if (username && password === 'CAMTEL') {
        // Afficher le formulaire de demande de congé
        document.getElementById('leave-request-form').style.display = 'block';
        document.getElementById('auth-form').style.display = 'none';
        document.getElementById('username_hidden').value = username; // Enregistrer le nom d'utilisateur
        authMessage.innerText = "Authentification réussie !";
    } else {
        authMessage.innerText = "Nom d'utilisateur ou mot de passe incorrect.";
    }
}

function showRequestForm() {
    const congeType = document.getElementById('conge-type').value;
    const requestForm = document.getElementById('request-specific-form');
    const requestTitle = document.getElementById('request-title');

    if (congeType) {
        requestTitle.innerText = "Demande de " + congeType.charAt(0).toUpperCase() + congeType.slice(1);
        requestForm.style.display = 'block';
    } else {
        requestForm.style.display = 'none';
    }
}