<?php
include 'conexion.php';
session_start();

// Verificar si hay una sesión iniciada
if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit();
}

// Obtener todas las notificaciones verificadas con el nombre del usuario
$notificaciones = [];
$sql_notificaciones = "
    SELECT n.tipo_notificacion, n.contenido, n.fecha, n.ubicacion, n.estado, u.nombre AS nombre_usuario
    FROM notificacionesseguridad n
    INNER JOIN usuarios u ON n.id_usuario = u.id_usuario
    WHERE n.estado = 'verificada'
    ORDER BY n.fecha DESC
";
$result_notificaciones = $conn->query($sql_notificaciones);

while ($row = $result_notificaciones->fetch_assoc()) {
    $notificaciones[] = $row;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Notificaciones Verificadas</title>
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
        max-width: 900px;
        margin: 0 auto;
        padding: 25px;
        background: #1f232b;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.3);
        overflow-x: auto;
    }
    h1 {
        color: #00bcd4;
        margin-bottom: 20px;
        text-shadow: 0 0 6px rgba(0,188,212,0.5);
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
        background: #2c3e50;
        border-radius: 8px;
        overflow: hidden;
    }
    th, td {
        padding: 12px;
        border-bottom: 1px solid #444;
        text-align: left;
    }
    th {
        background: #00bcd4;
        color: #fff;
    }
    tr:hover { background: #34495e; }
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
        margin: 10px 5px;
        transition: 0.3s;
    }
    .button:hover { background-color: #0097a7; }
    @media (max-width: 600px) {
        .container { padding: 15px; }
        h1 { font-size: 1.5em; }
        th, td { padding: 8px; font-size: 0.9em; }
    }
</style>
</head>
<body>
<div class="container">
    <h1>Notificaciones Verificadas</h1>
    <?php if (count($notificaciones) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Tipo de Notificación</th>
                    <th>Contenido</th>
                    <th>Ubicación</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>Usuario</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($notificaciones as $notificacion): ?>
                    <tr>
                        <td><?= htmlspecialchars($notificacion['tipo_notificacion']) ?></td>
                        <td><?= htmlspecialchars($notificacion['contenido']) ?></td>
                        <td><?= htmlspecialchars($notificacion['ubicacion']) ?></td>
                        <td><?= htmlspecialchars($notificacion['fecha']) ?></td>
                        <td><?= htmlspecialchars($notificacion['estado']) ?></td>
                        <td><?= htmlspecialchars($notificacion['nombre_usuario']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No hay notificaciones verificadas.</p>
    <?php endif; ?>

    <div>
        <a href="registrar_problematica.php" class="button">Registrar Nueva Notificación</a>
        <a href="menu_principal.php" class="button">Volver al Menú</a>
    </div>
</div>
</body>
</html>
