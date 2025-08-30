<?php
session_start();
// Verificamos si el usuario es admin
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: login.php");
    exit();
}
include 'conexion.php';

// Filtrado por estado
$estadoFiltro = isset($_GET['estado']) ? $_GET['estado'] : '';

// Construir la consulta
$sql = "SELECT n.id_notificacion, n.tipo_notificacion, n.contenido, n.ubicacion, n.fecha, n.estado, u.nombre 
        FROM notificacionesseguridad n
        INNER JOIN usuarios u ON n.id_usuario = u.id_usuario";

// Agregar filtro si existe
$params = [];
$tipos = '';
if (!empty($estadoFiltro)) {
    $sql .= " WHERE n.estado = ?";
    $params[] = $estadoFiltro;
    $tipos .= 's';
}

// Ordenar de más reciente a más antiguo
$sql .= " ORDER BY n.fecha DESC";

$stmt = $conn->prepare($sql);

// Vincular parámetros si hay filtro
if (!empty($params)) {
    $stmt->bind_param($tipos, ...$params);
}

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Gestionar Problemáticas</title>
<style>
    body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #2b2f3a; margin: 0; padding: 20px; color: #f1f1f1; }
    h1 { text-align: center; color: #00bcd4; margin-bottom: 10px; font-size: 28px; }
    .volver { display: inline-block; margin: 15px 0 25px; padding: 10px 18px; background-color: #344955; color: #fff; text-decoration: none; border-radius: 6px; font-weight: bold; transition: 0.3s; }
    .volver:hover { background-color: #1e3c72; }
    .filtro { margin: 15px 0; text-align: center; }
    .filtro select { padding: 8px 12px; border-radius: 6px; border: none; font-size: 14px; }
    .table-container { background: #1f232b; border-radius: 12px; padding: 20px; box-shadow: 0 6px 12px rgba(0,0,0,0.3); overflow-x: auto; }
    table { width: 100%; border-collapse: collapse; color: #f1f1f1; }
    th { background-color: #344955; color: #ffffff; padding: 14px; text-align: center; font-size: 15px; text-transform: uppercase; letter-spacing: 0.5px; }
    td { padding: 12px; text-align: center; border-bottom: 1px solid #444; font-size: 14px; }
    tr:nth-child(even) { background-color: #2e3440; }
    tr:hover { background-color: #3a3f4b; }
    .acciones a { text-decoration: none; padding: 8px 14px; margin: 2px; border-radius: 6px; font-weight: bold; font-size: 13px; color: #fff; transition: 0.3s ease; display: inline-block; }
    .verificar { background-color: #ff9800; } .verificar:hover { background-color: #e68900; }
    .rechazar { background-color: #e53935; } .rechazar:hover { background-color: #c62828; }
    .pendiente { background-color: #4CAF50; } .pendiente:hover { background-color: #3e8e41; }
    @media (max-width: 768px) { th, td { font-size: 12px; padding: 8px; } .acciones a { display: block; margin: 4px 0; } }
</style>
</head>
<body>
<h1>Gestión de Problemáticas</h1>
<div style="text-align: center;">
    <a href="admin.php" class="volver">← Volver al Panel</a>
</div>

<!-- Filtro por estado -->
<div class="filtro">
    <form method="GET" action="">
        <label for="estado">Filtrar por Estado: </label>
        <select name="estado" id="estado" onchange="this.form.submit()">
            <option value="">Todos</option>
            <option value="pendiente" <?= $estadoFiltro=='pendiente' ? 'selected' : '' ?>>Pendiente</option>
            <option value="verificada" <?= $estadoFiltro=='verificada' ? 'selected' : '' ?>>Verificada</option>
            <option value="rechazada" <?= $estadoFiltro=='rechazada' ? 'selected' : '' ?>>Rechazada</option>
        </select>
    </form>
</div>

<div class="table-container">
    <table>
        <tr>
            <th>ID</th>
            <th>Tipo</th>
            <th>Descripción</th>
            <th>Ubicación</th>
            <th>Fecha</th>
            <th>Usuario</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
        <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['id_notificacion'] ?></td>
            <td><?= $row['tipo_notificacion'] ?></td>
            <td><?= $row['contenido'] ?></td>
            <td><?= $row['ubicacion'] ?></td>
            <td><?= $row['fecha'] ?></td>
            <td><?= $row['nombre'] ?></td>
            <td><?= $row['estado'] ?></td>
            <td class="acciones">
                <?php if($row['estado'] != 'verificada'): ?>
                    <a class="verificar" href="cambiar_estado_problematica.php?id=<?= $row['id_notificacion'] ?>&estado=verificada">Verificar</a>
                <?php endif; ?>
                <?php if($row['estado'] != 'rechazada'): ?>
                    <a class="rechazar" href="cambiar_estado_problematica.php?id=<?= $row['id_notificacion'] ?>&estado=rechazada">Rechazar</a>
                <?php endif; ?>
                <?php if($row['estado'] != 'pendiente'): ?>
                    <a class="pendiente" href="cambiar_estado_problematica.php?id=<?= $row['id_notificacion'] ?>&estado=pendiente">Pendiente</a>
                <?php endif; ?>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
