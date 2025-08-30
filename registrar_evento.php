<?php
// Conectar a la base de datos
include 'conexion.php';
session_start();

// Verificar si hay una sesión iniciada
if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php"); // Redirige al login si no hay sesión
    exit();
}

$id_usuario = $_SESSION['id_usuario'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recoger datos del formulario
    $nombre_evento = $_POST['nombre_evento'];
    $ubicacion = $_POST['ubicacion'];
    $fecha_evento = $_POST['fecha_evento'];
    $descripcion = $_POST['descripcion'];

    // Preparar y ejecutar la consulta
    $sql = "INSERT INTO eventos (nombre_evento, ubicacion, fecha_evento, descripcion, id_usuario) 
            VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $nombre_evento, $ubicacion, $fecha_evento, $descripcion, $id_usuario);

    if ($stmt->execute()) {
        echo "<script>alert('Evento registrado exitosamente.'); window.location.href='ver_datos_evento.php';</script>";
    } else {
        echo "<script>alert('Error al registrar el evento: " . $stmt->error . "');</script>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Evento</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #2c3e50, #34495e); /* Degradado moderno */
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: #f1f1f1;
        }

        .form-container {
            width: 100%;
            max-width: 450px;
            background-color: #1f232b;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.4);
            text-align: center;
        }

        header img {
            width: 120px;
            margin-bottom: 15px;
        }

        header h1 {
            margin-bottom: 20px;
            font-size: 26px;
            color: #00bcd4;
            text-shadow: 0 0 6px rgba(0,188,212,0.5);
        }

        label {
            display: block;
            text-align: left;
            margin-top: 15px;
            font-weight: bold;
            color: #ddd;
        }

        input, textarea, button, .volver {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border: none;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 14px;
        }

        input, textarea {
            background-color: #2e3440;
            color: #f1f1f1;
        }

        input:focus, textarea:focus {
            outline: none;
            border: 1px solid #00bcd4;
            box-shadow: 0 0 6px rgba(0,188,212,0.6);
        }

        button {
            margin-top: 20px;
            background-color: #00bcd4;
            color: #fff;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s ease;
        }

        button:hover {
            background-color: #0097a7;
            transform: scale(1.05);
        }

        .volver {
            display: inline-block;
            text-align: center;
            margin-top: 15px;
            background-color: #344955;
            color: #fff;
            font-weight: bold;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }

        .volver:hover {
            background-color: #1e3c72;
        }

        /* Responsivo */
        @media (max-width: 600px) {
            .form-container {
                margin: 20px;
                padding: 20px;
            }
            header h1 {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>
    <div class="form-container">
        <header>
            <img src="imagenes/riders.png" alt="Logo de la Comunidad de Moteros" class="logo">
            <h1>Registrar Evento</h1>
        </header>
        
        <form action="" method="POST">
            <label for="nombre_evento">Nombre del Evento:</label>
            <input type="text" id="nombre_evento" name="nombre_evento" required>

            <label for="ubicacion">Ubicación:</label>
            <input type="text" id="ubicacion" name="ubicacion" required>

            <label for="fecha_evento">Fecha del Evento:</label>
            <input type="date" id="fecha_evento" name="fecha_evento" required>

            <label for="descripcion">Descripción:</label>
            <textarea id="descripcion" name="descripcion" rows="4" required></textarea>

            <button type="submit">Registrar Evento</button>
        </form>

        <!-- Botón para volver al panel -->
        <a href="menu_principal.php" class="volver">← Volver al Panel</a>
    </div>
</body>
</html>
