<?php include 'cap.php'; ?>

<?php
function felicitarAniversariEspelmes($nom, $anys) {
    echo "<h2>Per molts anys, $nom!</h2>";
    echo "<p>Aquí tens les teves $anys espelmes:</p>";
    echo "<div style='display: flex; flex-wrap: wrap; gap: 5px;'>";

    for ($i = 1; $i <= $anys; $i++) {
        echo "<img src='espelma.png' alt='espelma' style='width: 30px;'>";
    }

    echo "</div>";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom_usuari = $_POST['nom'];
    $edat_usuari = $_POST['edat'];
    felicitarAniversariEspelmes($nom_usuari, $edat_usuari);
}
?>

<br><br>
<a href="act5-form.php">Torna enrere</a>

<?php include 'peu.php'; ?>