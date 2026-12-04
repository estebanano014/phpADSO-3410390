<?php include 'header.php'; ?>
<h2>Ejercicios 3 y 4: isset() y unset()</h2>
<div class="resultado">
    <?php
    $b = "Hola";

    echo "<strong>Punto 3:</strong> ¿\$b está definida? ";
    var_dump(isset($b)); 
    echo "<br><br>";

    unset($b);
    echo "<strong>Punto 4:</strong> Después del unset(), ¿\$b está definida? ";
    var_dump(isset($b));
    ?>
</div>
</body>
</html>