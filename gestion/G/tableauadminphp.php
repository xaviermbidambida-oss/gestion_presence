<!-- Pour enregistrer une absence -->
<form action="traitement_absence.php" method="POST">
    <input type="hidden" name="action" value="enregistrer">
    <label for="absenceType">Type d'absence :</label>
    <input type="text" id="absenceType" name="absenceType" required>
    
    <label for="absenceDate">Date de l'absence :</label>
    <input type="date" id="absenceDate" name="absenceDate" required>

    <button type="submit">Enregistrer Absence</button>
</form>

<!-- Pour modifier une absence -->
<form action="traitement_absence.php" method="POST">
    <input type="hidden" name="action" value="modifier">
    <label for="indexModif">Index de l'absence à modifier :</label>
    <input type="number" id="indexModif" name="index" min="0" required>

    <label for="absenceTypeModif">Nouveau type d'absence :</label>
    <input type="text" id="absenceTypeModif" name="absenceType" required>

    <label for="absenceDateModif">Nouvelle date de l'absence :</label>
    <input type="date" id="absenceDateModif" name="absenceDate" required>

    <button type="submit">Modifier Absence</button>
</form>

<!-- Pour supprimer une absence -->
<form action="traitement_absence.php" method="POST">
    <input type="hidden" name="action" value="supprimer">
    <label for="indexSuppr">Index de l'absence à supprimer :</label>
    <input type="number" id="indexSuppr" name="index" min="0" required>

    <button type="submit">Supprimer Absence</button>
</form>