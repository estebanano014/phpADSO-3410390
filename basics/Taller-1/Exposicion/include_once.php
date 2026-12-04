<?php
header('Content-Type: text/html; charset=utf-8'); // Para que se vean bien las tildes

// include_once(): incluye el archivo solo si no se ha incluido antes
include_once 'funciones.php';
include_once 'funciones.php';   // Se ignora: ya estaba cargado

echo saludar('Grupo 2');        // Hola, Grupo 2

// Si usáramos include dos veces, daría Fatal error:
// la función saludar() quedaría declarada dos veces.
