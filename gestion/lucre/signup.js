document.getElementById('signupForm').addEventListener('submit', function (e) {
    e.preventDefault();
  
    const nom = document.getElementById('nom').value;
    const prenom = document.getElementById('prenom').value;
    const matricule = document.getElementById('matricule').value;
    const mot_de_passe = document.getElementById('mot_de_passe').value;
    const role = document.getElementById('role').value;
    const zone = document.getElementById('zone').value;
  
    fetch('signup.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({ nom, prenom, matricule, mot_de_passe, role, zone })
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        window.location.href = 'login.html';
      } else {
        alert('Erreur d\'inscription');
      }
    });
  });
  