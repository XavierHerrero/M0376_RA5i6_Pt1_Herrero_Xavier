<?php 
include 'cap.php'; 
?>

<main>
    <h2>Informació del fitxer</h2>
    <p>
        <strong>Nom del fitxer actual:</strong> 
        <?php echo basename(__FILE__); ?>
    </p>
    
    <p>
        <strong>Data d'avui:</strong> 
        <?php echo date("d/m/Y"); ?>
    </p>
</main>

<?php 
include 'peu.php'; 
?>