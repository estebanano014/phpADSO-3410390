<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Problema 1 - Control Checkbox</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <main class="container">
        <form action="process.php" method="post">
            <h2>Operaciones con Checkbox</h2>

            <div class="campo">
                <label for="valor1">Ingrese primer valor:</label>
                <input type="number" name="valor1" id="valor1" step="1" placeholder="Ej: 10" required>
            </div>

            <div class="campo">
                <label for="valor2">Ingrese segundo valor:</label>
                <input type="number" name="valor2" id="valor2" step="1" placeholder="Ej: 5" required>
            </div>

            <div class="campo">
                <span class="grupo-titulo">Seleccione las operaciones:</span>
                <label class="checkbox-item" for="check1">
                    <input type="checkbox" name="check1" id="check1">
                    <span>Sumar</span>
                </label>
                <label class="checkbox-item" for="check2">
                    <input type="checkbox" name="check2" id="check2">
                    <span>Restar</span>
                </label>
            </div>

            <button type="submit" name="operar">Operar</button>
        </form>
    </main>
</body>
</html>
