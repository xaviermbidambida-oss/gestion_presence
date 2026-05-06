const authForm = document.getElementById('auth-form');
const congesInterface = document.getElementById('conges-interface');
const soldeCongesPayes = document.getElementById('solde-conges-payes');
const soldeCongesMaladies = document.getElementById('solde-conges-maladies');
const demandeCongesForm = document.getElementById('demande-conges-form');
const compteRebours = document.getElementById('compte-rebours');

authForm.addEventListener('submit', (e) => {
	e.preventDefault();
	const password = document.getElementById('password').value;
	if (password === 'CAMTEL') {
		congesInterface.style.display = 'block';
		authForm.style.display = 'none';
	} else {
		alert('Mot de passe incorrect');
	}
});

demandeCongesForm.addEventListener('submit', (e) => {
	e.preventDefault();
	const typeConges = document.getElementById('type-conges').value;
	const nbJours = document.getElementById('nb-jours').
