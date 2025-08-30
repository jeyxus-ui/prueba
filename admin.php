<?php
session_start();
// Verificamos si el usuario es admin
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Administrativo</title>
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #2b2f3a; /* gris azulado oscuro */
            color: #f1f1f1;
            display: flex;
            height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background-color: #1f232b;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px 10px;
            box-shadow: 4px 0 10px rgba(0,0,0,0.3);
        }

        .sidebar img {
            width: 120px;
            margin-bottom: 20px;
        }

        .sidebar h2 {
            font-size: 20px;
            margin-bottom: 30px;
            color: #00bcd4; /* azul cian */
        }

        .sidebar a {
            display: block;
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            background: #2e3440;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            text-align: center;
            transition: 0.3s ease;
        }

        .sidebar a:hover {
            background: #39424e;
            transform: translateX(5px);
        }

        .sidebar .logout {
            background: linear-gradient(135deg, #ef5350, #c62828);
        }

        .sidebar .logout:hover {
            background: linear-gradient(135deg, #e57373, #d32f2f);
        }

        /* Contenido principal */
        .main-content {
            flex: 1;
            padding: 30px;
            background-color: #f4f6f9;
            color: #333;
            overflow-y: auto;
        }

        .main-content h1 {
            font-size: 26px;
            margin-bottom: 20px;
            color: #1e3c72;
        }

        .card {
            background: #fff;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .card h2 {
            margin: 0 0 15px 0;
            font-size: 20px;
            color: #333;
        }

        .card p {
            font-size: 15px;
            color: #666;
        }

        /* Responsivo */
        @media (max-width: 768px) {
            body {
                flex-direction: column;
            }

            .sidebar {
                flex-direction: row;
                width: 100%;
                height: auto;
                justify-content: space-around;
                padding: 10px;
            }

            .sidebar h2 {
                display: none;
            }

            .sidebar img {
                display: none;
            }

            .main-content {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <img src="imagenes/riders.png" alt="Logo Riders Connect">
        <h2>Panel Admin</h2>
        <a href="gestion_usuarios.php">Gestionar Usuarios</a>
        <a href="gestion_motos.php">Gestionar Motos</a>
        <a href="gestion_eventos.php">Gestionar Eventos</a>
        <a href="gestion_rutas.php">Gestionar Rutas</a>
        <a href="gestion_problemas.php">Gestionar Problemáticas</a>
        <a href="login.php" class="logout">Cerrar Sesión</a>
    </div>

    <!-- Contenido principal -->
    <div class="main-content">
        <h1>Bienvenido al Panel Administrativo</h1>
        
        <div class="card">
            <h2>Usuarios</h2>
            <p>Administra los registros de los usuarios moteros.</p>
        </div>

        <div class="card">
            <h2>Motos</h2>
            <p>Gestiona las motos registradas por los usuarios.</p>
        </div>

        <div class="card">
            <h2>Eventos</h2>
            <p>Organiza, edita o elimina eventos de la comunidad.</p>
        </div>

        <div class="card">
            <h2>Rutas</h2>
            <p>Supervisa y aprueba rutas creadas por la comunidad.</p>
        </div>

        <div class="card">
            <h2>Problemáticas</h2>
            <p>Atiende los reportes de seguridad vial y problemáticas en las rutas.</p>
        </div>
    </div>
</body>
</html>
