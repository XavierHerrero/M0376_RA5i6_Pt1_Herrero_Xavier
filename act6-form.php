<?php include 'cap.php'; ?>

<h2>Filtre de números parells</h2>
<p>Introdueix una llista de números separats per comes (per exemple: 1,2,3,4,5,6):</p>

<form action="act6-respostaform.php" method="POST">
    <label for="numeros">Llista de números:</label><br>
    <input type="text" id="numeros" name="numeros" placeholder="Ex: 10,15,20,25" required style="width: 300px;"><br><br>

    <input type="submit" value="Processar Vector">
</form>

<?php include 'peu.php'; ?>