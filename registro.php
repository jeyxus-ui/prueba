<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Usuario</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #2b2f3a, #1f232b); /* Fondo con gradiente oscuro */
            color: #f1f1f1;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        header {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo {
            width: 100px;
            margin-bottom: 10px;
        }

        h1 {
            font-size: 26px;
            color: #00bcd4; /* Azul cian */
            margin-bottom: 15px;
        }

        .form-container {
            width: 90%;
            max-width: 500px;
            padding: 20px 25px;
            background-color: #2e3440; /* Fondo contenedor */
            border-radius: 20px;
            box-shadow: 0 20px 20px rgba(0,0,0,0.5);
            animation: fadeIn 0.8s ease-in-out;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #f1f1f1;
            font-size: 14px;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 92%;
            padding: 12px;
            margin-bottom: 10px;
            border: 1px solid #444;
            border-radius: 6px;
            background-color: #1f232b;
            color: #f1f1f1;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }

        input:focus {
            border-color: #00bcd4;
            outline: none;
        }

        button {
            width: 100%;
            padding: 14px;
            background-color: #00bcd4;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        button:hover {
            background-color: #0193a6;
            transform: translateY(-2px);
        }

        /* Animación */
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        /* Responsivo */
        @media (max-width: 500px) {
            .form-container {
                padding: 20px;
            }
            h1 {
                font-size: 22px;
            }
            label {
                font-size: 13px;
            }
            button {
                font-size: 14px;
                padding: 12px;
            }
        }
    </style>
</head>
<body>
    <div>
        <header>
            <img src="imagenes/riders.png" alt="Logo de la Comunidad de Moteros" class="logo">
            <h1>Registro de Usuario</h1>
        </header>
        
        <div class="form-container">
            <form action="guardar_usuario.php" method="POST">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" required>

                <label for="correo">Correo:</label>
                <input type="email" id="correo" name="correo" required>

                <label for="contraseña">Contraseña:</label>
                <input type="password" id="contraseña" name="contraseña" required>

                <label for="cedula">Cédula:</label>
                <input type="text" id="cedula" name="cedula" required>

                <button type="submit">Registrar</button>
            </form>
        </div>
    </div>
</body>
</html>
