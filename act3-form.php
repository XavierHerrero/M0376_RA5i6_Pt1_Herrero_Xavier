<?php include 'cap.php'; ?>

<h2>Formulari de dades</h2>
<form action="act3-respostaform.php" method="POST">
    <label for="nom">Nom:</label><br>
    <input type="text" id="nom" name="nom" required><br><br>

    <label for="edat">Edat:</label><br>
    <input type="number" id="edat" name="edat" required><br><br>

    <input type="submit" value="Enviar dades">
</form>

<?php include 'peu.php'; ?>