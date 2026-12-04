<?php include 'header.php'; ?>
<h2>Ejercicios 12 al 20: Manejo de datos de usuario</h2>
<div class="resultado">
    <?php
    // Variables de ejemplo
    $nombre = "carlos";
    $email = "CarlosPerez@Sena.edu.co";
    $peso = 70; 
    $nombre_buscar = "carlos";
    
    echo "Nombre original: $nombre<br>";
    echo "Email original: $email<br><br>";

    echo "<strong>12. Mayúscula inicial:</strong> " . ucfirst($nombre) . "<br>";
    echo "<strong>13. Email en minúscula:</strong> " . strtolower($email) . "<br>";
    echo "<strong>14. Letras del nombre:</strong> " . strlen($nombre) . "<br>";
    
    $solo_nombre = strstr($email, "@", true);
    echo "<strong>15. Nombre del correo:</strong> " . $solo_nombre . "<br>";
    
    $nombre_leet = str_replace(array("a", "e", "i"), array("@", "3", "1"), $nombre);
    echo "<strong>16. Nombre modificado (leet):</strong> " . $nombre_leet . "<br>";
    
    echo "<strong>17. Posición de la @:</strong> " . strpos($email, "@") . "<br>";
    echo "<strong>18. Raíz cuadrada del peso:</strong> " . sqrt($peso) . "<br>";
    echo "<strong>19. Últimos 4 caracteres del nombre:</strong> " . substr($nombre, -4) . "<br>";
    
    $vector = array("Ana", "Luis", "Carlos", "Maria");
    echo "<strong>20. ¿El nombre '$nombre_buscar' existe en el vector?</strong> ";
    echo (in_array($nombre_buscar, $vector)) ? "Sí, existe." : "No, no existe.";
    ?>
</div>
</body>
</html>