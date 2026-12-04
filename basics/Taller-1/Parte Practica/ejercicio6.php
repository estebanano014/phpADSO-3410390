<?php include 'header.php'; ?>
<h2>Ejercicio 6: Arreglo Escalar</h2>
<div class="resultado">
    <?php
    $nombres = array("Ana", "Juan", "Pedro", "Maria", "Esteban", "Luis", "Jose", "Alejandro");
    echo "<strong>Original:</strong><br> "; print_r($nombres); echo "<br><br>";

    sort($nombres);
    echo "<strong>sort() (Orden alfabético):</strong><br> "; print_r($nombres); echo "<br><br>";

    rsort($nombres);
    echo "<strong>rsort() (Orden inverso):</strong><br> "; print_r($nombres);
    ?>
</div>
</body>
</html>