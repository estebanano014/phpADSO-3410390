<?php include 'header.php'; ?>
<h2>Ejercicio 1: Fecha y hora</h2>
<div class="resultado">
    <?php
    echo "Formato 1 (Día/Mes/Año): " . date("d/m/Y") . "<br>";
    echo "Formato 2 (Año-Mes-Día): " . date("Y-m-d") . "<br>";
    echo "Formato 3 (Hora:Minutos:Segundos): " . date("H:i:s") . "<br>";
    echo "Formato 4 (Completo): " . date("l, F j, Y, g:i a");
    ?>
</div>
</body>
</html>