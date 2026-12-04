<?php include 'header.php'; ?>
<h2>Ejercicio 9: Contar caracteres</h2>
<div class="resultado">
    <?php
    $frase = "El formulario de inscripción podrá imprimirse descargándose de la página institucional del SENA.";
    echo "La frase tiene <strong>" . mb_strlen($frase) . "</strong> caracteres.";
    ?>
</div>
</body>
</html>