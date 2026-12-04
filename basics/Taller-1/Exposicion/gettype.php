<?php
header('Content-Type: text/html; charset=utf-8'); // Para que se vean bien las tildes

// gettype(): devuelve el tipo de dato de una variable
$valores = [42, 3.14, "Hola", true, [1, 2], null];

foreach ($valores as $v) {
    // var_export muestra el valor de forma legible
    echo var_export($v, true) . " -> " . gettype($v) . "<br>";
}
