<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Usuario</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #2b2f3a, #1f232b); /* Fondo degradado oscuro */
            color: #f1f1f1;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 400px;
            padding: 30px 25px;
            background-color: #2e3440; /* Fondo contenedor */
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.5);
            text-align: center;
            animation: fadeIn 0.8s ease-in-out;
        }

        .container img {
            width: 120px; /* Tamaño del logo */
            margin-bottom: 15px;
        }

        .container h1 {
            font-size: 26px;
            color: #00bcd4; /* Azul cian */
            margin-bottom: 10px;
        }

        .container p {
            font-size: 15px;
            margin-bottom: 20px;
            color: #ddd;
        }

        .button {
            display: block;
            width: 94%;
            padding: 12px;
            margin: 8px 0;
            background-color: #00bcd4; /* Cian */
            color: #ffffff;
            text-decoration: none;
            border-radius: 6px;
            transition: background-color 0.3s ease, transform 0.2s ease;
            font-size: 15px;
            font-weight: bold;
        }

        .button:hover {
            background-color: #0193a6;
            transform: translateY(-2px);
        }

        .logout {
            background-color: #e53935 !important; /* Botón rojo para logout */
        }

        .logout:hover {
            background-color: #c62828 !important;
        }

        /* Animación suave */
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        /* Responsivo */
        @media (max-width: 480px) {
            .container {
                padding: 20px;
            }
            .container h1 {
                font-size: 22px;
            }
            .button {
                font-size: 14px;
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <img src="imagenes/riders.png" alt="Logo">
        <h1>Bienvenido</h1>
        <p>Selecciona una opción:</p>
        
        <a href="ver_datos.php" class="button">Ver Datos</a>
        <a href="ver_datos_moto.php" class="button">Ver Datos Moto</a>
        <a href="registrar_moto.php" class="button">Registrar Nueva Moto</a>
        <a href="registrar_evento.php" class="button">Registrar Evento</a>
        <a href="ver_datos_evento.php" class="button">Ver Eventos</a>
        <a href="registrar_ruta.php" class="button">Registrar Ruta</a>
        <a href="ver_datos_ruta.php" class="button">Ver Rutas</a>
        <a href="registrar_problematica.php" class="button">Registrar Problemática</a>
        <a href="ver_notificaciones.php" class="button">Ver Notificaciones</a>
        <a href="login.php" class="button logout">Cerrar Sesión</a>
    </div>
</body>
</html>
