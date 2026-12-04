<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Taller PHP Básico</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        /* Variables de color para mantener consistencia */
        :root {
            --primary-color: #4f46e5;
            --primary-hover: #4338ca;
            --bg-color: #f3f4f6;
            --card-bg: #ffffff;
            --text-main: #000000;
        }

        /* Estilos generales */
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            margin: 0;
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* Contenedor principal para limitar el ancho */
        .container {
            width: 100%;
            max-width: 900px;
        }

        /* Estilos del menú de navegación */
        .menu {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
            background: var(--card-bg);
            padding: 15px;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            margin-bottom: 30px;
        }

        .menu a {
            text-decoration: none;
            background-color: #e5e7eb;
            color: #374151;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .menu a:hover {
            background-color: var(--primary-color);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.4);
        }

        /* Estilos para los títulos y el contenido de los ejercicios */
        h2 {
            color: #000000;
            border-bottom: 2px solid #e5e7eb;
            padding-bottom: 10px;
            margin-top: 0;
        }

        /* Tarjeta donde se muestran los resultados */
        .resultado {
            background-color: var(--card-bg);
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            margin-top: 20px;
            font-size: 1.05rem;
            line-height: 1.8;
        }

        /* Estilo para los <pre> o <br> dentro de los resultados para que no queden tan apretados */
        .resultado br {
            display: block;
            content: "";
            margin-top: 8px;
        }
    </style>
</head>
<body>
    <div class="menu">
        <a href="ejercicio1.php">1</a>
        <a href="ejercicio2.php">2</a>
        <a href="ejercicio3_4.php">3 y 4</a>
        <a href="ejercicio5.php">5</a>
        <a href="ejercicio6.php">6</a>
        <a href="ejercicio7.php">7</a>
        <a href="ejercicio8.php">8</a>
        <a href="ejercicio9.php">9</a>
        <a href="ejercicio10.php">10</a>
        <a href="ejercicio11.php">11</a>
        <a href="ejercicio12_20.php">12 al 20</a>
    </div>
    <hr>
