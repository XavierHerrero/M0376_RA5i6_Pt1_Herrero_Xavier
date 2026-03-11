<?php include 'cap.php'; ?>

<h2>Càlcul d'espelmes d'aniversari</h2>
<form action="act5-respostaform.php" method="POST">
    <label>El teu nom:</label><br>
    <input type="text" name="nom" required><br><br>

    <label>Quants anys fas?:</label><br>
    <input type="number" name="edat" min="1" max="100" required><br><br>

    <input type="submit" value="Felicitar!">
</form>

<?php include 'peu.php'; ?>