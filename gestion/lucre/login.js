document.getElementById('loginForm').addEventListener('submit', function (e) {
    e.preventDefault();
  
    const matricule = document.getElementById('matricule').value;
    const password = document.getElementById('password').value;
  
    fetch('login.php', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({ matricule, password })
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        window.location.href = 'agent-dashboard.html';
      } else {
        alert('Erreur de connexion');
      }
    });
  });
  