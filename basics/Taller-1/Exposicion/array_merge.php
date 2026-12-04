<?php
header('Content-Type: text/html; charset=utf-8'); // Para que se vean bien las tildes

// array_merge(): combina varios arrays en uno solo
$a = ['rojo', 'verde'];
$b = ['azul', 'amarillo'];

// Arrays numéricos: se unen y los índices se renumeran
$colores = array_merge($a, $b);

// Claves de texto repetidas: gana el último valor
$pais = array_merge(['pais' => 'Colombia'], ['pais' => 'Perú']);

echo "<pre>";
print_r($colores);
print_r($pais);
echo "</pre>";
