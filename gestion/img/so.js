const correctPassword = 'CAMTEL';
let currentSlide = 0;
const slides = document.querySelectorAll('.slide');

function authenticate() {
    const password = document.getElementById("password").value;
    const authMessage = document.getElementById("authMessage");

    if (password === correctPassword) {
        document.getElementById("authSection").style.display = "none";
        document.getElementById("mainSection").style.display = "block";
        startSlideshow();
    } else {
        authMessage.textContent = "Mot de passe incorrect!";
        authMessage.style.color = "red";
    }
}
 // Afficher un message de bienvenue
 const welcomeMessage = document.createElement('div');
 welcomeMessage.innerText = 'Bienvenue dans la gestion des congés ! 🎉';
 welcomeMessage.style.color = 'green';
 welcomeMessage.style.textAlign = 'center';
 document.getElementById('mainContainer').insertAdjacentElement('afterbegin', welcomeMessage);

 startSlideshow(); // Lancer le diaporama
} else {
 authMessage.textContent = 'Mot de passe incorrect. Veuillez réessayer.';
 authMessage.style.color = 'red'; // Changer la couleur du message d'erreur
}

return false; // Empêche la soumission du formulaire par défaut
}

function startSlideshow() {
slides[0].classList.add('active');
setInterval(() => {
 slides[currentSlide].classList.remove('active');
 currentSlide = (currentSlide + 1) % slides.length;
 slides[currentSlide].classList.add('active');
}, 3000);
}

function showLeaveBalance(type) {
const balanceInfo = document.getElementById("balanceInfo");
const leaveBalance = document.getElementById("leaveBalance");

if (type === 'payés') {
 balanceInfo.textContent = "Vous avez 20 jours de congés payés restants.";
} else {
 balanceInfo.textContent = "Vous avez 10 jours de congés maladie restants.";
}

leaveBalance.style.display = "block";
}

function submitRequest(event) {
event.preventDefault();
let leaveDays = parseInt(document.getElementById("leaveDays").value);
const requestMessage = document.getElementById("requestMessage");
const countdownDiv = document.getElementById("countdown");
const countdownDays = document.getElementById("countdownDays");

// Set countdown
countdownDays.textContent = leaveDays;
countdownDiv.style.display = "block";

// Simulate countdown
const countdownTimer = setInterval(() => {
 if (leaveDays > 0) {
     leaveDays--;
     countdownDays.textContent = leaveDays;
 } else {
     clearInterval(countdownTimer);
     requestMessage.textContent = "Votre demande de congé a été traitée.";
 }
}, 86400000); // Decrement each day
}

function startSlideshow() {
    slides[0].classList.add('active');
    setInterval(() => {
        slides[currentSlide].classList.remove('active');
        currentSlide = (currentSlide + 1) % slides.length;
        slides[currentSlide].classList.add('active');
    }, 3000);
}

function showLeaveBalance(type) {
    const balanceInfo = document.getElementById("balanceInfo");
    const leaveBalance = document.getElementById("leaveBalance");

    if(type === 'payés') {
        balanceInfo.textContent = "Vous avez 20 jours de congés payés restants.";
    } else {
        balanceInfo.textContent = "Vous avez 10 jours de congés maladie restants.";
    }
    leaveBalance.style.display = "block";
}

function submitRequest(event) {
    event.preventDefault();
    const leaveDays = document.getElementById("leaveDays").value;
    const requestMessage = document.getElementById("requestMessage");
    const countdownDiv = document.getElementById("countdown");
    const countdownDays = document.getElementById("countdownDays");

    // Set countdown
    countdownDays.textContent = leaveDays;
    countdownDiv.style.display = "block";
    
    // Simulate countdown
    const countdownTimer = setInterval(() => {
        if (leaveDays > 0) {
            leaveDays--;
            countdownDays.textContent = leaveDays;
        } else {
            clearInterval(countdownTimer);
            requestMessage.textContent = "Votre demande de congé a été traitée.";
        }
    }, 86400000); // Decrement each day
}