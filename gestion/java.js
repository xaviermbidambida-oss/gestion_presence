// Fonction pour afficher la date et l'heure
function afficherDateHeure() {
    const dateTimeElement = document.getElementById('date-time');
    const now = new Date();
    const options = { 
        weekday: 'long', 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric', 
        hour: '2-digit', 
        minute: '2-digit', 
        second: '2-digit',
        hour12: false // Utilise le format 24 heures
    };
    dateTimeElement.textContent = now.toLocaleDateString('fr-FR', options);
}

// Met à jour la date et l'heure toutes les secondes
setInterval(afficherDateHeure, 1000);
afficherDateHeure(); // Exécute immédiatement pour éviter d'attendre une secondea