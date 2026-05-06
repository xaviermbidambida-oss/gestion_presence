function authenticate() {
    const password = document.getElementById('password').value;
    const authMessage = document.getElementById('authMessage');

    if (password === 'CAMTEL') {
        // Afficher le tableau de congés après une authentification réussie
        document.getElementById('leaveTable').classList.remove('hidden');
        document.getElementById('countdown').classList.remove('hidden');
        startCountdown();
        startSlideshow();
        authMessage.innerText = "";
        return false; // Empêche l'envoi du formulaire
    } else {
        authMessage.innerText = "Mot de passe incorrect!";
        return false; // Empêche l'envoi du formulaire
    }
}

let leaveDays = 25; // Exemples de jours de congé
const countdownElement = document.getElementById('countdownMessage');

function startCountdown() {
    countdownElement.innerText = Jours de congé restants: ${leaveDays};
    setInterval(updateCountdown, 86400000); // Met à jour chaque jour (86400000 ms = 1 jour)
}

function updateCountdown() {
    if (leaveDays > 0) {
        leaveDays--;
        countdownElement.innerText = Jours de congé restants: ${leaveDays};
    } else {
        countdownElement.innerText = "Aucun jour de congé restant!";
    }
}

let slideIndex = 0;

function startSlideshow() {
    const slides = document.getElementsByClassName("mySlides");
    const showSlides = () => {
        for (let i = 0; i < slides.length; i++) {
            slides[i].style.display = "none";  
        }

        slideIndex++;
        if (slideIndex > slides.length) {
            slideIndex = 1;
        }

        slides[slideIndex - 1].style.display = "block";  
        setTimeout(showSlides, 3000); // Change d'illustration toutes les 3 secondes
    }

    showSlides();
}
