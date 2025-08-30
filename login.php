<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión</title>
    <style>
        /* Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Estilo general */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #2b2f3a; /* Gris azulado oscuro */
            color: #f1f1f1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Header */
        header {
            text-align: center;
            padding: 30px 20px 10px 20px;
        }

        .logo {
            width: 130px;
            margin-bottom: 15px;
        }

        h1 {
            font-size: 2em;
            color: #00bcd4; /* Azul cian brillante */
        }

        /* Contenedor del formulario */
        .form-container {
            background: #1f232b;
            border-radius: 12px;
            padding: 25px;
            max-width: 380px;
            width: 90%;
            margin: auto;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        /* Inputs y labels */
        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            color: #00bcd4;
            font-weight: bold;
            font-size: 14px;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #444;
            border-radius: 6px;
            background-color: #2e3440;
            color: #f1f1f1;
            font-size: 14px;
            transition: border 0.3s;
        }

        input[type="email"]:focus,
        input[type="password"]:focus {
            outline: none;
            border: 1px solid #00bcd4;
        }

        /* Botón */
        .btn {
            background-color: #00bcd4;
            color: #fff;
            border: none;
            padding: 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            width: 100%;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .btn:hover {
            background-color: #0193a6;
            transform: scale(1.02);
        }

        /* Texto debajo */
        p {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
        }

        a {
            color: #00bcd4;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }

        /* Responsivo */
        @media (max-width: 600px) {
            h1 {
                font-size: 1.6em;
            }
            .form-container {
                padding: 20px;
            }
            input, .btn {
                font-size: 14px;
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <header>
        <img src="imagenes/riders.png" alt="Logo de la Comunidad de Moteros" class="logo">
        <h1>Iniciar Sesión</h1>
    </header>

    <div class="form-container">
        <form action="procesar_login.php" method="post">
            <div class="form-group">
                <label for="correo">Correo:</label>
                <input type="email" id="correo" name="correo" required>
            </div>
            <div class="form-group">
                <label for="contraseña">Contraseña:</label>
                <input type="password" id="contraseña" name="contraseña" required>
            </div>
            <button type="submit" class="btn">Iniciar Sesión</button>
        </form>
        <p>¿No tienes una cuenta? <a href="registro.php">Regístrate aquí</a></p>
    </div>
</body>
</html>
