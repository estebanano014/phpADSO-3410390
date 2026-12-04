<?php
header('Content-Type: text/html; charset=utf-8'); // Para que se vean bien las tildes

// implode(): une los elementos de un array en una cadena
$frutas = ['Manzana', 'Pera', 'Uva'];

// Unimos los elementos usando coma y espacio como separador
$texto = implode(',', $frutas);

echo "Frutas: " . $texto;   // Frutas: Manzana, Pera, Uva
