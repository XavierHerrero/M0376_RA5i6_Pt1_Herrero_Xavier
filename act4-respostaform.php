<?php include 'cap.php'; ?>

<h2>Resultat de l'avaluació</h2>
<?php
    $nom = $_POST['nom'];
    $edat = $_POST['edat'];

    echo "<p>Benvingut/da, $nom.</p>";

    if ($edat < 35) {
        echo "<p style='color: green;'>Ets una persona <strong>jove</strong>!</p>";
    } else {
        echo "<p style='color: red;'>Ja has de passar la <strong>ITV</strong>!</p>";
    }
?>
<br>
<a href="act4-form.php">Provar una altra edat</a>

<?php include 'peu.php'; ?>