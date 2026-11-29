<?php
$errores = [];
$resultados = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $valor1Raw = trim($_REQUEST["valor1"] ?? "");
    $valor2Raw = trim($_REQUEST["valor2"] ?? "");

    $valor1 = filter_var($valor1Raw, FILTER_VALIDATE_INT);
    $valor2 = filter_var($valor2Raw, FILTER_VALIDATE_INT);

    if ($valor1 === false || $valor2 === false) {
        $errores[] = "Por favor, ingrese dos números enteros válidos.";
    } else {
        // Cada checkbox tiene un nombre distinto y solo existe en $_REQUEST si fue marcado.
        if (isset($_REQUEST["check1"])) {
            $suma = $valor1 + $valor2;
            $resultados[] = "La suma es: " . $suma;
        }

        if (isset($_REQUEST["check2"])) {
            $resta = $valor1 - $valor2;
            $resultados[] = "La resta es: " . $resta;
        }

        if (empty($resultados)) {
            $errores[] = "No seleccionaste ninguna operación (sumar o restar).";
        }
    }
} else {
    $errores[] = "Acceso no válido. Envía los datos desde el formulario.";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado - Problema 1</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main class="container">
        <div class="panel-resultado">
            <h2>Resultado</h2>

            <?php if (!empty($errores)): ?>
                <?php foreach ($errores as $error): ?>
                    <p class="resultado error"><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></p>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="detalle-valores">
                    Valores ingresados: <strong><?php echo $valor1; ?></strong> y <strong><?php echo $valor2; ?></strong>
                </p>
                <?php foreach ($resultados as $resultado): ?>
                    <p class="resultado exito"><?php echo htmlspecialchars($resultado, ENT_QUOTES, "UTF-8"); ?></p>
                <?php endforeach; ?>
            <?php endif; ?>

            <a href="index.php" class="btn-volver">Volver al formulario</a>
        </div>
    </main>
</body>
</html>
