


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página de Inicio</title>
    <style>
        /* Reset http://localhost:3000/index.php*/
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #2b2f3a, #1f232b); /* Gradiente moderno */
            color: #f1f1f1;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            text-align: center;
        }

        .container {
            width: 90%;
            max-width: 420px;
            padding: 40px 30px;
            background-color: #2e3440; /* Fondo del contenedor */
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5);
            animation: fadeIn 0.8s ease-in-out;
        }

        .container img {
            width: 120px;
            margin-bottom: 20px;
            border-radius: 10px;
        }

        .container h1 {
            font-size: 26px;
            color: #00bcd4; /* Azul cian */
            margin-bottom: 15px;
        }

        .container p {
            font-size: 15px;
            color: #dcdcdc;
            margin-bottom: 25px;
        }

        .button {
            display: block;
            width: 100%;
            padding: 14px;
            margin: 10px 0;
            background-color: #00bcd4; /* Botón cian */
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            transition: background-color 0.3s ease, transform 0.2s ease;
            font-size: 15px;
            font-weight: bold;
            text-align: center;
        }

        .button:hover {
            background-color: #0193a6;
            transform: translateY(-2px);
        }

        .footer {
            margin-top: 20px;
            font-size: 13px;
            color: #aaa;
        }

        /* Animación de entrada */
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        /* Responsivo */
        @media (max-width: 500px) {
            .container {
                padding: 25px 20px;
            }
            .container h1 {
                font-size: 22px;
            }
            .button {
                font-size: 14px;
                padding: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <img src="imagenes/riders.png" alt="Logo" />
        <h1>Bienvenido a Nuestro Sistema</h1>
        <p>Por favor, selecciona una opción:</p>
        <a href="registro.php" class="button">Registrarse</a>
        <a href="login.php" class="button">Iniciar Sesión</a>
        <div class="footer">
            <p>&copy; 2025 GRIZZDER TECHNOLOGY. Todos los derechos reservados.</p>
        </div>
    </div>
</body>
</html>
