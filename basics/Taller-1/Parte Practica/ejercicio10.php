<?php include 'header.php'; ?>
<h2>Ejercicio 10: String a Arreglo</h2>
<div class="resultado">
    <?php
    $string = "Rosa*Juan*Pedro*Jose";
    $arreglo = explode("*", $string);
    echo "Resultado:<br>";
    print_r($arreglo);
    ?>
</div>
</body>
</html>