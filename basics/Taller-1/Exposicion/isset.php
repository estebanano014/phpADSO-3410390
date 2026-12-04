<?php
header('Content-Type: text/html; charset=utf-8'); // Para que se vean bien las tildes

// isset(): comprueba que la variable exista y no sea null
$edad = 20;
$vacia = null;

echo "edad: "  . (isset($edad)  ? 'existe' : 'no existe') . "<br>";
echo "vacia: " . (isset($vacia) ? 'existe' : 'no existe') . "<br>";

// Uso típico: validar datos de la URL. Probar: isset.php?nombre=Ana
if (isset($_GET['nombre'])) {
    // htmlspecialchars evita que se inyecte HTML
    echo "Hola, " . htmlspecialchars($_GET['nombre']);
} else {
    echo "Agrega ?nombre=Ana a la URL";
}
