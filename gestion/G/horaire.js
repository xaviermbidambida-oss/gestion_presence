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

function afficherHoraires() {
    const horaires = [
        { heure: "7h30 - 8h30",   activite: "Planifier une visite", description: "Accueil du public" },
        { heure: "8h30 - 10h00",  activite: "Preparer une reunion", description: "Reunions internes" },
        { heure: "10h00 - 11h30", activite: "Planifier une livraison", description: "Reception des marchandises" },
        { heure: "11h30 - 12h00", activite: "Demander un rendez-vous", description: "Consultations individuelles" },
        { heure: "12h00 - 13h00", activite: "Planifier une pause", description: "Pause dejeuner" },
        { heure: "13h00 - 14h30", activite: "Planifier une visite", description: "Accueil du public" },
        { heure: "14h30 - 15h30", activite: "Preparer une reunion", description: "Reunions internes" },
    ];

    const horaireTable = document.getElementById("horaire-table");

    horaires.forEach(horaire => {
        const row = horaireTable.insertRow();
        const heureCell = row.insertCell();
        const activiteCell = row.insertCell();
        const descriptionCell = row.insertCell();

        heureCell.textContent = horaire.heure;
        activiteCell.textContent = horaire.activite;
        descriptionCell.textContent = horaire.description;

        // Message spécifique pour chaque horaire
        let message = "";
        if (horaire.activite === "Planifier une visite") {
            message = "<p class='info-message'>Accueil du public, soyez courtois et efficace.</p>";
        } else if (horaire.activite === "Preparer une réunion") {
            message = "<p class='warning-message'>Préparez bien vos presentations et vos dossiers.</p>";
        } else if (horaire.activite === "Planifier une livraison") {
            message = "<p class='success-message'>Reception des marchandises, verifiez la conformite.</p>";
        } else if (horaire.activite === "Demander un rendez-vous") {
            message = "<p class='error-message'>Soyez precis et ponctuel pour les consultations.</p>";
        }
        document.getElementById("horaire-message").innerHTML = message;
    });
}

function afficherMenu() {
    const menu = [
        { heure: "Matin", plat: "Fruits, Yaourt, Cereales" },
        { heure: "Midi", plat: "Salade, Poisson grille, Riz" },
        { heure: "Soir", plat: "Soupe, Poulet roti, Pommes de terre" },
    ];

    const menuTable = document.getElementById("menu-table");

    menu.forEach(item => {
        const row = menuTable.insertRow();
        const heureCell = row.insertCell();
        const platCell = row.insertCell();

        heureCell.textContent = item.heure;
        platCell.textContent = item.plat;
    });
}