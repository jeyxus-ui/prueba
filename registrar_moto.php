<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Moto</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #2b2f3a, #1f232b);
            margin: 0;
            padding: 20px;
            color: #f1f1f1;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

        header {
            text-align: center;
            margin-bottom: 25px;
        }

        header .logo {
            width: 120px;
            margin-bottom: 10px;
        }

        header h1 {
            color: #00bcd4;
            font-size: 26px;
            margin: 0;
        }

        .form-container {
            width: 100%;
            max-width: 400px;
            background: #2e3440;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.5);
            animation: fadeIn 0.8s ease-in-out;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #00bcd4;
        }

        input[type="text"],
        input[type="number"] {
            width: 94%;
            padding: 12px;
            border: 1px solid #444;
            border-radius: 6px;
            background-color: #1f232b;
            color: #fff;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }

        input:focus {
            border-color: #00bcd4;
            outline: none;
        }

        .btn {
            width: 100%;
            padding: 12px;
            background-color: #00bcd4;
            border: none;
            border-radius: 6px;
            color: #fff;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .btn:hover {
            background-color: #0193a6;
            transform: translateY(-2px);
        }

        .volver {
            display: block;
            margin-top: 15px;
            text-align: center;
            color: #00bcd4;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s ease;
        }

        .volver:hover {
            color: #ffffff;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
    </style>
</head>
<body>
    <header>
        <img src="imagenes/riders.png" alt="Logo de la Comunidad de Moteros" class="logo">
        <h1>Registrar Moto</h1>
    </header>
    <div class="form-container">
        <form action="guardar_moto.php" method="post">
            <div class="form-group">
                <label for="marca">Marca:</label>
                <input type="text" id="marca" name="marca" required>
            </div>
            <div class="form-group">
                <label for="modelo">Modelo:</label>
                <input type="text" id="modelo" name="modelo" required>
            </div>
            <div class="form-group">
                <label for="anio">Año:</label>
                <input type="number" id="anio" name="anio">
            </div>
            <div class="form-group">
                <label for="placa">Placa:</label>
                <input type="text" id="placa" name="placa" required>
            </div>
            <button type="submit" class="btn">Registrar Moto</button>
        </form>
        <a href="menu_principal.php" class="volver">← Volver al Inicio</a>
    </div>
</body>
</html>
