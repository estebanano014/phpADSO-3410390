<?php include 'header.php'; ?>
<h2>Ejercicio 7: Arreglo Asociativo</h2>
<div class="resultado">
    <?php
    $prendas = array(
        48 => "Camisa", 75 => "Pantalon", 26 => "Chaqueta", 35 => "Gorra",
        45 => "Camiseta", 22 => "Medias", 17 => "Correa", 15 => "Zapatos"
    );
    echo "<strong>Original:</strong><br> "; print_r($prendas); echo "<br><br>";

    ksort($prendas);
    echo "<strong>ksort() (Ordena por llave ascendente):</strong><br> "; print_r($prendas); echo "<br><br>";

    krsort($prendas);
    echo "<strong>krsort() (Ordena por llave descendente):</strong><br> "; print_r($prendas);
    ?>
</div>
</body>
</html>