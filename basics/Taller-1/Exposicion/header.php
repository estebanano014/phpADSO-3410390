<?php
// header(): envía una cabecera HTTP al navegador.
// Debe ejecutarse ANTES de cualquier salida (echo, HTML o espacios).
header('Content-Type: application/json; charset=utf-8');

$datos = ['grupo' => 2, 'tema' => 'header()', 'ok' => true];
echo json_encode($datos);

// Redirección (descomentar para probar):
// header('Location: isset.php');
// exit;   // Siempre detener el script después de redirigir
