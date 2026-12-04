<?php include 'header.php'; ?>
<h2>Ejercicio 8: Subcadena</h2>
<div class="resultado">
    <?php
    $cadena = "Devuelve una parte del string definida por los parametros start y length.";
    $posicion = strpos($cadena, "definida");
    $subcadena = substr($cadena, $posicion, 27); // 27 es la cantidad de letras de la frase
    echo "Frase extraída: <strong>" . $subcadena . "</strong>";
    ?>
</div>
</body>
</html>