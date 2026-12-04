<?php
header('Content-Type: text/html; charset=utf-8'); // Para que se vean bien las tildes

// array_fill(inicio, cantidad, valor): crea un array con el mismo valor repetido
$lista = array_fill(5, 7, 'vacío');   // 3 elementos desde el índice 5

// <pre> conserva el formato de print_r en el navegador
echo "<pre>";
print_r($lista);   // [5] => vacío, [6] => vacío, [7] => vacío
echo "</pre>";
