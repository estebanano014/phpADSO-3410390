<?php
header('Content-Type: text/html; charset=utf-8'); // Para que se vean bien las tildes

// glob(): busca archivos que coincidan con un patrón
$archivos = glob(__DIR__ . '/*.php');   // todos los .php de esta carpeta

echo "<h3>Archivos PHP encontrados:</h3><ul>";
foreach ($archivos as $ruta) {
    // basename() deja solo el nombre del archivo
    echo "<li>" . basename($ruta) . "</li>";
}
echo "</ul>";
echo "Total: " . count($archivos);
