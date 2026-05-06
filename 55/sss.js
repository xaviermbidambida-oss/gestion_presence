function authentifier() {
    const username = document.getElementById("username").value;
    const authMessage = document.getElementById("auth-message");

    // Vérification de l'utilisateur dans la base de données
    // (remplacer par une requête à votre base de données)
    if (username === "CAMTEL") {
        authMessage.innerHTML = "<p class='success-message'>Authentification réussie!</p>";
        document.getElementById("authentification").style.display = "none";
        document.getElementById("conge").style.display = "block";
        afficherHoraires();
        afficherMenu();
    } else {
        authMessage.innerHTML = "<p class='error-message'>Nom d'utilisateur incorrect.</p>";
    }
}

let countdownInterval;
let daysLeft = 30;

function startCountdown() {
    clearInterval(countdownInterval);
    countdownInterval = setInterval(() => {
        if (daysLeft > 0) {
            daysLeft -= 1;
            document.getElementById('paidLeave').textContent = daysLeft + ' jours';
        } else {
            clearInterval(countdownInterval);
        }
    }, 86400000); // 1 jour = 86400000 ms
}

function submitRequest(event) {
    event.preventDefault();
    const leaveType = document.getElementById('leaveType').value;
    const daysRequested = parseInt(document.getElementById('daysRequested').value);
    let message = '';

    if (leaveType === 'paid' && daysLeft >= daysRequested) {
        daysLeft -= daysRequested;
        message = 'Demande de congé soumise avec succès!';
    } else {
        message = 'Vous n’avez pas assez de jours de congé.';
    }

    document.getElementById('requestMessage').textContent = message;
}

// Diaporama
const slides = [
    'Message 1: Bienvenue chez CAMTEL!',
    'Message 2: Nos horaires: 7h30 - 15h30, Lundi à Vendredi.',
    'Message 3: Rappel: Veuillez consulter vos soldes de congés régulièrement.',
    'Message 4: N’oubliez pas de soumettre vos demandes à l’avance.',
    'Message 5: Vos congés sont précieux, utilisez-les judicieusement.',
    'Message 6: Profitez de la flexibilité de notre système.',
    'Message 7: Pour toute question, contactez l’administrateur.',
    'Message 8: Merci de faire partie de l’équipe CAMTEL!'
];

let slideIndex = 0;

function showSlides() {
    const slideshow = document.getElementById('slideshow');
    slideshow.innerHTML = `<div class="slide">${slides[slideIndex]}</div>`;
    slideIndex = (slideIndex + 1) % slides.length;
}

setInterval(showSlides, 3000); // Change message every 3 seconds
showSlides();