<?php include 'header.php'; ?>
<h2>Ejercicio 5: empty()</h2>
<div class="resultado">
    <?php
    $c = 5.7;
    echo "¿La variable \$c está vacía? ";
    var_dump(empty($c));
    echo "<br><em>(Devuelve false porque tiene un valor asignado)</em>";
    ?>
</div>
</body>
</html>