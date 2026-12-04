<?php
header('Content-Type: text/html; charset=utf-8'); // Para que se vean bien las tildes

// include(): inserta y ejecuta otro archivo PHP
include 'cabecera.php';          // Trae el contenido de cabecera.php
echo "<p>Contenido de la página</p>";

// Archivo inexistente: PHP muestra un warning pero el script continúa
include 'no_existe.php';
echo "<p>El script sigue ejecutándose</p>";
