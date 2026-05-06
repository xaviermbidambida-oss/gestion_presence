document.getElementById('enregistrement-heures').addEventListener('submit', function(event) {
    event.preventDefault(); 

    var employeid = document.getElementById('employeid').value;
    var date = document.getElementById('date').value;
    var arrivee = document.getElementById('arrivee').value;
    var depart = document.getElementById('depart').value;
    var pause = document.getElementById('pause').value || 0;
    var deplacement = document.getElementById('deplacement').value || 0;

    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'enregistrer_heures.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onload = function() {
        if (xhr.status >= 200 && xhr.status < 300) {
            alert(xhr.responseText);
            document.getElementById('enregistrement-heures').reset();
        } else {
            console.error('Erreur lors de la requête AJAX:', xhr.status, xhr.statusText);
        }
    };
    xhr.onerror = function() {
        console.error('Erreur lors de la requête AJAX:', xhr.status, xhr.statusText);
    };
    xhr.send('employeid=' + employeid + '&date=' + date + '&arrivee=' + arrivee + '&depart=' + depart + '&pause=' + pause + '&deplacement=' + deplacement);
});
