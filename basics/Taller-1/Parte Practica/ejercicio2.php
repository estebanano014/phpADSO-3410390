<?php include 'header.php'; ?>
<h2>Ejercicio 2: Tipos de datos</h2>
<div class="resultado">
    <?php
    $a = 5;
    $b = "Hola";
    $c = 5.7;
    $d = true;

    echo "La variable \$a es de tipo: " . gettype($a) . "<br>";
    echo "La variable \$b es de tipo: " . gettype($b) . "<br>";
    echo "La variable \$c es de tipo: " . gettype($c) . "<br>";
    echo "La variable \$d es de tipo: " . gettype($d) . "<br>";
    ?>
</div>
</body>
</html>