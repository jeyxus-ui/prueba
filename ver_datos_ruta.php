<?php
include 'conexion.php';
session_start();

if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];

// Rutas del usuario (todas, sin filtrar por estado)
$rutas = [];
$sql_rutas = "SELECT r.nombre_ruta, r.dificultad, r.ubicacion, r.puntos_interes, e.nombre_evento
              FROM rutas r
              LEFT JOIN eventos e ON r.id_evento = e.id_evento
              WHERE r.id_usuario = ?
              ORDER BY r.id_ruta DESC"; // más recientes primero
$stmt_rutas = $conn->prepare($sql_rutas);
$stmt_rutas->bind_param("i", $id_usuario);
$stmt_rutas->execute();
$result_rutas = $stmt_rutas->get_result();
while ($row = $result_rutas->fetch_assoc()) {
    $rutas[] = $row;
}
$stmt_rutas->close();

// Rutas generales aprobadas con nombres de evento y usuario
$general_rutas = [];
$sql_general = "SELECT r.nombre_ruta, r.dificultad, r.ubicacion, r.puntos_interes,
                       e.nombre_evento, u.nombre AS nombre_usuario
                FROM rutas r
                LEFT JOIN eventos e ON r.id_evento = e.id_evento
                LEFT JOIN usuarios u ON r.id_usuario = u.id_usuario
                WHERE r.estado = 'aprobado'
                ORDER BY r.id_ruta DESC"; // más recientes primero
$result_general = $conn->query($sql_general);
while ($row = $result_general->fetch_assoc()) {
    $general_rutas[] = $row;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ver Rutas</title>
<style>
    body {
        font-family: 'Segoe UI', sans-serif;
        background: linear-gradient(to right, #2c3e50, #34495e);
        color: #fff;
        margin: 0;
        padding: 20px;
        text-align: center;
    }
    header img {
        width: 120px;
        max-width: 100%;
        height: auto;
        margin-bottom: 10px;
    }
    header h1 {
        margin: 0 0 20px 0;
        color: #00bcd4;
        text-shadow: 0 0 6px rgba(0,188,212,0.5);
        font-size: 2em;
    }
    .tab {
        display: inline-block;
        padding: 12px 20px;
        cursor: pointer;
        border-radius: 6px;
        margin: 0 5px 15px;
        background-color: #3a3d40;
        color: white;
        transition: background 0.3s ease;
    }
    .tab:hover { background-color: #00bcd4; }
    .active { background-color: #00bcd4; }
    .table-container {
        margin: 0 auto 20px;
        max-width: 95%;
        overflow-x: auto;
        background: #1f232b;
        padding: 15px;
        border-radius: 8px;
        text-align: left;
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    th, td {
        padding: 12px;
        border-bottom: 1px solid #444;
        text-align: left;
        white-space: nowrap;
    }
    th {
        background: #00bcd4;
        color: #fff;
    }
    tr:hover { background: #2e3440; }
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
    .button:hover { background-color: #0097a7; }

    @media (max-width: 600px) {
        th, td {
            padding: 8px;
            font-size: 0.9em;
        }
        header h1 {
            font-size: 1.5em;
        }
        .tab {
            padding: 10px 12px;
            margin: 0 3px 10px;
        }
    }
</style>
</head>
<body>
<header>
    <img src="imagenes/riders.png" alt="Logo de la Comunidad de Moteros">
    <h1>Rutas Registradas</h1>
</header>

<div>
    <div class="tab active" onclick="showTab('userRoutes')">Mis Rutas</div>
    <div class="tab" onclick="showTab('generalRoutes')">Rutas Generales</div>
</div>

<div id="userRoutes" class="table-container" style="display: block;">
    <?php if (count($rutas) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Nombre de la Ruta</th>
                    <th>Dificultad</th>
                    <th>Ubicación</th>
                    <th>Puntos de Interés</th>
                    <th>Evento</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rutas as $ruta): ?>
                    <tr>
                        <td><?= htmlspecialchars($ruta['nombre_ruta']) ?></td>
                        <td><?= htmlspecialchars($ruta['dificultad']) ?></td>
                        <td><?= htmlspecialchars($ruta['ubicacion']) ?></td>
                        <td><?= htmlspecialchars($ruta['puntos_interes']) ?></td>
                        <td><?= htmlspecialchars($ruta['nombre_evento']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No hay rutas registradas.</p>
    <?php endif; ?>
    <a href="registrar_ruta.php" class="button">Registrar Nueva Ruta</a>
    <a href="menu_principal.php" class="button">Volver a Menu</a>
</div>

<div id="generalRoutes" class="table-container" style="display: none;">
    <?php if (count($general_rutas) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Nombre de la Ruta</th>
                    <th>Dificultad</th>
                    <th>Ubicación</th>
                    <th>Puntos de Interés</th>
                    <th>Evento</th>
                    <th>Usuario</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($general_rutas as $ruta): ?>
                    <tr>
                        <td><?= htmlspecialchars($ruta['nombre_ruta']) ?></td>
                        <td><?= htmlspecialchars($ruta['dificultad']) ?></td>
                        <td><?= htmlspecialchars($ruta['ubicacion']) ?></td>
                        <td><?= htmlspecialchars($ruta['puntos_interes']) ?></td>
                        <td><?= htmlspecialchars($ruta['nombre_evento']) ?></td>
                        <td><?= htmlspecialchars($ruta['nombre_usuario']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No hay rutas generales aprobadas.</p>
    <?php endif; ?>
    <a href="registrar_ruta.php" class="button">Registrar Nueva Ruta</a>
    <a href="menu_principal.php" class="button">Volver a Menu</a>
</div>

<script>
function showTab(tabName) {
    document.getElementById('userRoutes').style.display = 'none';
    document.getElementById('generalRoutes').style.display = 'none';
    document.getElementById(tabName).style.display = 'block';

    const tabs = document.querySelectorAll('.tab');
    tabs.forEach(tab => tab.classList.remove('active'));
    event.target.classList.add('active');
}

document.addEventListener('DOMContentLoaded', () => {
    showTab('userRoutes');
});
</script>
</body>
</html>
