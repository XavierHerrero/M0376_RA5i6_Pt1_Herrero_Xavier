<?php include 'cap.php'; ?>

<h2>Resposta del servidor</h2>
<?php
    $nom = $_POST['nom'];
    $edat = $_POST['edat'];

    echo "<p>Hola <strong>$nom</strong>, has dit que tens <strong>$edat</strong> anys.</p>";
?>
<a href="act3-form.php">Torna al formulari</a>

<?php include 'peu.php'; ?>