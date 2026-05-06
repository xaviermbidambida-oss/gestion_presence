// Fonction pour enregistrer les heures de travail
function enregistrerHeures() {
    const employeID = document.getElementById("employeID").value;
    const date = document.getElementById("date").value;
   \\

    // Implémentation fictive : ici, vous pouvez intégrer des appels API ou d'autres fonctionnalités
    const message = Heures enregistrées pour l'employé ID: ${employeID}, Date: ${date}, Heure de Début: ${heureDebut}, Heure de Fin: ${heureFin}.;
    document.getElementById("time-message").innerText = message;

    // Réinitialiser le formulaire
    document.getElementById("time-form").reset();
    return false; // Empêche le rechargement de la page
}

// Fonction pour demander un congé
function demanderConge() {
    const employeLeaveID = document.getElementById("employeLeaveID").value;
    const typeConge = document.getElementById("typeConge").value;
    const dateDebut = document.getElementById("dateDebut").value;
    const dateFin = document.getElementById("dateFin").value;

    // Implémentation fictive
    const message = Demande de congé pour l'employé ID: ${employeLeaveID}, Type: ${typeConge}, Date de Début: ${dateDebut}, Date de Fin: ${dateFin}.;
    document.getElementById("leave-message").innerText = message;

    // Réinitialiser le formulaire
    document.getElementById("leave-form").reset();
    return false; // Empêche le rechargement de la page
}

// Fonction pour consulter le planning (fictif)
function consulterPlanning() {
    // Exemple de données fictives
    const horaires = [
        { date: "2024-08-25", heureDebut: "09:00", heureFin: "17:00", employeID: 1 },
        { date: "2024-08-26", heureDebut: "09:00", heureFin: "17:00", employeID: 1 }
    ];

    let output = "<h3>Planning :</h3><ul>";
    horaires.forEach(horaire => {
        output += <li>ID Employé: ${horaire.employeID}, Date: ${horaire.date}, Début: ${horaire.heureDebut}, Fin: ${horaire.heureFin}</li>;
    });
    output += "</ul>";
    document.getElementById("schedule-output").innerHTML = output;
}

// Fonction pour ajouter un employé (fictif)
function ajouterEmploye() {
    const nom = document.getElementById("nom").value;
    const prenom = document.getElementById("prenom").value;
    const departement = document.getElementById("departement").value;
    const poste = document.getElementById("poste").value;
    const salaire = document.getElementById("salaire").value;

    // Implémentation fictive
    const message = Employé ajouté : ${nom} ${prenom}, Département: ${departement}, Poste: ${poste}, Salaire: ${salaire}.;
    document.getElementById("employee-message").innerText = message;

    // Réinitialiser le formulaire
    document.getElementById("employee-form").reset();
    return false; // Empêche le rechargement de la page
    <script>
		// Obtenir l'élément calendrier
		var calendrier = document.getElementById('calendrier');

		// Obtenir l'élément horloge
		var horloge = document.getElementById('horloge');

		// Fonction pour afficher la date et l'heure
		function afficherDateHeure() {
			// Obtenir la date et l'heure actuelles
			var maintenant = new Date();

			// Formater la date
			var jour = maintenant.getDate();
			var mois = maintenant.getMonth() + 1;
			var annee = maintenant.getFullYear();

			// Formater l'heure
			var heures = maintenant.getHours();
			var minutes = maintenant.getMinutes();
			var secondes = maintenant.getSeconds();

			// Afficher la date et l'heure
			calendrier.innerHTML = jour + '/' + mois + '/' + annee;
			horloge.innerHTML = heures + ':' + minutes + ':' + secondes;
		}

		// Appeler la fonction toutes les secondes
		setInterval(afficherDateHeure, 1000);

		// Appeler la fonction une fois pour afficher la date et l'heure initiales
		afficherDateHeure();
	</script>
}