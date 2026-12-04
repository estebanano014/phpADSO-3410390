<?php include 'header.php'; ?>
<h2>Ejercicio 11: Reemplazar vocales</h2>
<div class="resultado">
    <?php
    $frase = "PHP es un lenguaje de programación interpretado, diseñado originalmente para la creación de páginas web dinámicas.";
    $vocales_min = array("a", "e", "i", "o", "u");
    $vocales_may = array("A", "E", "I", "O", "U");
    echo str_replace($vocales_min, $vocales_may, $frase);
    ?>
</div>
</body>
</html>