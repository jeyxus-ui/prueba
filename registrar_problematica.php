<?php
include 'conexion.php';
session_start();

if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];

// Fecha actual
$fecha_actual = date('Y-m-d H:i:s');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tipo_notificacion = $_POST['tipo_notificacion'];
    $contenido = $_POST['contenido'];
    $ubicacion = $_POST['ubicacion'];
    $estado = 'Pendiente';
    $fecha = $fecha_actual; // fecha actual generada automáticamente

    $sql = "INSERT INTO notificacionesseguridad (tipo_notificacion, contenido, ubicacion, fecha, estado, id_usuario) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssi", $tipo_notificacion, $contenido, $ubicacion, $fecha, $estado, $id_usuario);

    if ($stmt->execute()) {
        header("Location: ver_notificaciones.php");
        exit();
    } else {
        $error = "Error al registrar la notificación: " . $conn->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registrar Problema de Seguridad</title>
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background: linear-gradient(to right, #2c3e50, #34495e);
        color: #fff;
        margin: 0;
        padding: 20px;
        text-align: center;
    }
    .container {
        max-width: 600px;
        margin: 0 auto;
        padding: 25px;
        background: #1f232b;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.3);
    }
    h1 {
        color: #00bcd4;
        margin-bottom: 20px;
        text-shadow: 0 0 6px rgba(0,188,212,0.5);
    }
    label {
        display: block;
        text-align: left;
        margin-bottom: 6px;
        font-weight: bold;
    }
    input[type="text"], textarea, input[disabled] {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border-radius: 6px;
        border: 1px solid #444;
        background: #2c3e50;
        color: #fff;
        box-sizing: border-box;
    }
    input[type="text"]:focus, textarea:focus {
        outline: none;
        border-color: #00bcd4;
        box-shadow: 0 0 5px #00bcd4;
    }
    .button {
        display: inline-block;
        padding: 10px 20px;
        background-color: #00bcd4;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        text-decoration: none;
        font-weight: bold;
        margin: 5px;
        transition: 0.3s;
    }
    .button:hover {
        background-color: #0097a7;
    }
    .error {
        color: #ff6b6b;
        margin-bottom: 15px;
    }
    @media (max-width: 600px) {
        .container { padding: 15px; }
        h1 { font-size: 1.5em; }
    }
</style>
</head>
<body>
<div class="container">
    <h1>Registrar Problema de Seguridad</h1>

    <?php if (isset($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="tipo_notificacion">Tipo de Notificación:</label>
        <input type="text" id="tipo_notificacion" name="tipo_notificacion" required>

        <label for="contenido">Contenido:</label>
        <textarea id="contenido" name="contenido" rows="4" required></textarea>

        <label for="ubicacion">Ubicación:</label>
        <input type="text" id="ubicacion" name="ubicacion" required>

        <label for="fecha">Fecha del Reporte:</label>
        <input type="text" id="fecha" name="fecha" value="<?= $fecha_actual ?>" disabled>

        <button type="submit" class="button">Registrar Notificación</button>
    </form>

    <div style="margin-top: 15px;">
        <a href="ver_notificaciones.php" class="button">Ver Notificaciones</a>
        <a href="menu_principal.php" class="button">Volver al Menú</a>
    </div>
</div>
</body>
</html>
