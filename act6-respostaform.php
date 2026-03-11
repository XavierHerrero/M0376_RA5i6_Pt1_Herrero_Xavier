<?php include 'cap.php'; ?>

<h2>Resultat de la Gestió de Vectors</h2>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $cadena = $_POST['numeros'];

    $vectorOriginal = explode(",", $cadena);

    $vectorParells = array();

    foreach ($vectorOriginal as $numero) {
        $n = trim($numero);
        if (is_numeric($n) && $n % 2 == 0) {
            $vectorParells[] = $n; 
        }
    }


    echo "<p><strong>Vector original:</strong> " . implode(", ", $vectorOriginal) . "</p>";
    
    if (count($vectorParells) > 0) {
        echo "<p><strong>Vector de parells:</strong> " . implode(", ", $vectorParells) . "</p>";
        echo "<p>S'han trobat <strong>" . count($vectorParells) . "</strong> números parells.</p>";
    } else {
        echo "<p>No s'ha trobat cap número parell.</p>";
    }
}
?>

<br>
<a href="act6-form.php">Torna enrere</a>

<?php include 'peu.php'; ?>