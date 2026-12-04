<?php

$nombre = isset($_POST["txtNombre"]) ? $_POST["txtNombre"] : "";
$tipoEstudio = isset($_POST["txtTipoEstudio"]) ? $_POST["txtTipoEstudio"] : "";
$tipoDeporte = isset($_POST["txtTipoDeporte"]) ? $_POST["txtTipoDeporte"] : "";
$observaciones = $_POST["txtObservaciones"] ?? "";
$txtBaloncesto = $_POST["txtBaloncesto"] ?? "";
$txtFutbol = $_POST["txtFutbol"] ?? "";
$txtTenis = $_POST["txtTenis"] ?? "";
$txtVoleibol = $_POST["txtVoleibol"] ?? "";

switch ($tipoDeporte) {
    case 'txtBaloncesto':
        $tipoDeporte = "Baloncesto";
        break;
    case 'txtFutbol':
        $tipoDeporte = "Futbol";
        break;
    case 'txtTenis':
        $tipoDeporte = "Tenis";
        break;
    case 'txtVoleibol':
        $tipoDeporte = "Voleibol";
        break;
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main class="container">
        <ul class="listado">
            <li><strong>Nombre:</strong> <span><?php echo $nombre; ?></span></li>
            <li><strong>Tipo Estudio:</strong> <span><?php echo $tipoEstudio; ?></span></li>
            <li><strong>Tipo Deporte:</strong> <span><?php echo $tipoDeporte; ?></span></li>
            <li><strong>Observaciones:</strong> <span><?php echo $observaciones; ?></span></li>
        </ul>
    </main>
</body>
</html>