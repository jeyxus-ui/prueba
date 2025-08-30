<?php
session_start();
// Verificamos si el usuario es admin
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: login.php");
    exit();
}
include 'conexion.php';

// Filtrado por estado si se recibe por GET
$filtro_estado = isset($_GET['estado']) ? $_GET['estado'] : '';

// Consulta base
$sql = "SELECT r.id_ruta, r.nombre_ruta, r.dificultad, r.ubicacion, r.puntos_interes, 
               r.estado, e.nombre_evento, u.nombre 
        FROM rutas r
        INNER JOIN eventos e ON r.id_evento = e.id_evento
        INNER JOIN usuarios u ON r.id_usuario = u.id_usuario";

// Aplicar filtro si existe
if ($filtro_estado != '') {
    $sql .= " WHERE r.estado = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $filtro_estado);
} else {
    $stmt = $conn->prepare($sql);
}

// Ordenar de más recientes a más antiguos (por id_ruta)
$sql .= " ORDER BY r.id_ruta DESC";

// Ejecutar
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestionar Rutas</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #2b2f3a; margin: 0; padding: 20px; color: #f1f1f1; }
        h1 { text-align: center; color: #00bcd4; margin-bottom: 10px; font-size: 28px; }
        .volver { display: inline-block; margin: 15px 0 25px 0; padding: 10px 18px; background-color: #344955; color: #fff; text-decoration: none; border-radius: 6px; font-weight: bold; transition: background-color 0.3s ease; }
        .volver:hover { background-color: #1e3c72; }
        .filtro { margin: 10px 0; }
        .filtro select { padding: 6px 10px; border-radius: 6px; border: none; font-weight: bold; }
        .table-container { background: #1f232b; border-radius: 12px; padding: 20px; box-shadow: 0 6px 12px rgba(0,0,0,0.3); overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; color: #f1f1f1; }
        th { background-color: #344955; color: #ffffff; padding: 14px; text-align: center; font-size: 15px; text-transform: uppercase; letter-spacing: 0.5px; }
        td { padding: 12px; text-align: center; border-bottom: 1px solid #444; font-size: 14px; }
        tr:nth-child(even) { background-color: #2e3440; }
        tr:hover { background-color: #3a3f4b; }
        .acciones a { text-decoration: none; padding: 8px 14px; margin: 0 4px; border-radius: 6px; font-weight: bold; font-size: 13px; color: #fff; transition: 0.3s ease; display: inline-block; }
        .activar { background-color: #4CAF50; } .activar:hover { background-color: #3e8e41; }
        .suspender { background-color: #ff9800; } .suspender:hover { background-color: #e68900; }
        .eliminar { background-color: #e53935; } .eliminar:hover { background-color: #c62828; }
        @media (max-width: 768px) { th, td { font-size: 12px; padding: 8px; } .acciones a { display: block; margin: 4px 0; } }
    </style>
</head>
<body>
    <h1>Gestión de Rutas</h1>
    <div style="text-align: center;">
        <a href="admin.php" class="volver">← Volver al Panel</a>
    </div>

    <div class="filtro" style="text-align:center;">
        <form method="GET" action="">
            <label for="estado">Filtrar por Estado: </label>
            <select name="estado" onchange="this.form.submit()">
                <option value="">Todos</option>
                <option value="pendiente" <?= $filtro_estado=='pendiente'?'selected':''; ?>>Pendiente</option>
                <option value="aprobado" <?= $filtro_estado=='aprobado'?'selected':''; ?>>Aprobado</option>
                <option value="rechazado" <?= $filtro_estado=='rechazado'?'selected':''; ?>>Rechazado</option>
                <option value="finalizado" <?= $filtro_estado=='finalizado'?'selected':''; ?>>Finalizado</option>
            </select>
        </form>
    </div>

    <div class="table-container">
        <table>
            <tr>
                <th>ID Ruta</th>
                <th>Nombre</th>
                <th>Dificultad</th>
                <th>Ubicación</th>
                <th>Puntos de Interés</th>
                <th>Evento Asociado</th>
                <th>Usuario</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
            <?php while($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['id_ruta'] ?></td>
                <td><?= $row['nombre_ruta'] ?></td>
                <td><?= $row['dificultad'] ?></td>
                <td><?= $row['ubicacion'] ?></td>
                <td><?= $row['puntos_interes'] ?></td>
                <td><?= $row['nombre_evento'] ?></td>
                <td><?= $row['nombre'] ?></td>
                <td><?= $row['estado'] ?></td>
                <td class="acciones">
                    <a class="activar" href="cambiar_estado_ruta.php?id=<?= $row['id_ruta'] ?>&estado=aprobado">Aprobado</a>
                    <a class="suspender" href="cambiar_estado_ruta.php?id=<?= $row['id_ruta'] ?>&estado=pendiente">Pendiente</a>
                    <a class="eliminar" href="cambiar_estado_ruta.php?id=<?= $row['id_ruta'] ?>&estado=rechazado">Rechazado</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>
