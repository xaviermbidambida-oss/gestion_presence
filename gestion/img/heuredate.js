function updateDateTime() {
    const now = new Date();
    const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: false };
    const formattedDateTime = now.toLocaleString('fr-FR', options);
    
    document.getElementById('dateTime').innerText = formattedDateTime;
}

// Met à jour la date et l'heure immédiatement
updateDateTime();
// Met à jour la date et l'heure toutes les secondes
setInterval(updateDateTime, 1000);