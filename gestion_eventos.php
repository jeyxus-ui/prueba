<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: login.php");
    exit();
}
include 'conexion.php';

// Filtro de estado
$estado_filtro = isset($_GET['estado']) ? $_GET['estado'] : 'todos';

$sql = "SELECT e.id_evento, e.nombre_evento, e.ubicacion, e.fecha_evento, e.descripcion, e.estado, u.nombre 
        FROM eventos e
        INNER JOIN usuarios u ON e.id_usuario = u.id_usuario";

// Aplicar filtro si no es 'todos'
if ($estado_filtro != 'todos') {
    $sql .= " WHERE e.estado = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $estado_filtro);
} else {
    $stmt = $conn->prepare($sql);
}

$sql .= " ORDER BY e.fecha_evento DESC"; // Ordenar de más reciente a más antiguo

$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestionar Eventos</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #2b2f3a;
            margin: 0;
            padding: 20px;
            color: #f1f1f1;
        }
        h1 { text-align: center; color: #00bcd4; margin-bottom: 10px; font-size: 28px; }
        .volver { display: inline-block; margin: 15px 0 25px; padding: 10px 18px; background-color: #344955; color: #fff; text-decoration: none; border-radius: 6px; font-weight: bold; transition: 0.3s; }
        .volver:hover { background-color: #1e3c72; }
        .table-container { background: #1f232b; border-radius: 12px; padding: 20px; box-shadow: 0 6px 12px rgba(0,0,0,0.3); overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; color: #f1f1f1; }
        th { background-color: #344955; color: #fff; padding: 14px; text-align: center; font-size: 15px; text-transform: uppercase; letter-spacing: 0.5px; }
        td { padding: 12px; text-align: center; border-bottom: 1px solid #444; font-size: 14px; }
        tr:nth-child(even) { background-color: #2e3440; }
        tr:hover { background-color: #3a3f4b; }
        .acciones a { text-decoration: none; padding: 8px 14px; margin: 0 4px; border-radius: 6px; font-weight: bold; font-size: 13px; color: #fff; transition: 0.3s ease; display: inline-block; }
        .activar { background-color: #4CAF50; } .activar:hover { background-color: #3e8e41; }
        .suspender { background-color: #ff9800; } .suspender:hover { background-color: #e68900; }
        .eliminar { background-color: #e53935; } .eliminar:hover { background-color: #c62828; }
        .finalizar { background-color: #607d8b; } .finalizar:hover { background-color: #455a64; }
        .filtro { margin-bottom: 20px; text-align: center; }
        select { padding: 8px 12px; border-radius: 6px; border: none; background: #344955; color: #fff; font-weight: bold; cursor: pointer; }
        @media (max-width: 768px) { th, td { font-size: 12px; padding: 8px; } .acciones a { display: block; margin: 4px 0; } }
    </style>
</head>
<body>
    <h1>Gestión de Eventos</h1>
    <div style="text-align: center;">
        <a href="admin.php" class="volver">← Volver al Panel</a>
    </div>

    <div class="filtro">
        <form method="GET" action="">
            <label for="estado">Filtrar por estado: </label>
            <select name="estado" id="estado" onchange="this.form.submit()">
                <option value="todos" <?= $estado_filtro == 'todos' ? 'selected' : '' ?>>Todos</option>
                <option value="pendiente" <?= $estado_filtro == 'pendiente' ? 'selected' : '' ?>>Pendiente</option>
                <option value="aprobado" <?= $estado_filtro == 'aprobado' ? 'selected' : '' ?>>Aprobado</option>
                <option value="rechazado" <?= $estado_filtro == 'rechazado' ? 'selected' : '' ?>>Rechazado</option>
                <option value="finalizado" <?= $estado_filtro == 'finalizado' ? 'selected' : '' ?>>Finalizado</option>
            </select>
        </form>
    </div>

    <div class="table-container">
        <table>
            <tr>
                <th>ID Evento</th>
                <th>Nombre</th>
                <th>Ubicación</th>
                <th>Fecha</th>
                <th>Descripción</th>
                <th>Usuario</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
            <?php while($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['id_evento'] ?></td>
                <td><?= $row['nombre_evento'] ?></td>
                <td><?= $row['ubicacion'] ?></td>
                <td><?= $row['fecha_evento'] ?></td>
                <td><?= $row['descripcion'] ?></td>
                <td><?= $row['nombre'] ?></td>
                <td><?= $row['estado'] ?></td>
                <td class="acciones">
                    <a class="activar" href="cambiar_estado_evento.php?id=<?= $row['id_evento'] ?>&estado=aprobado">Aprobado</a>
                    <a class="suspender" href="cambiar_estado_evento.php?id=<?= $row['id_evento'] ?>&estado=pendiente">Pendiente</a>
                    <a class="eliminar" href="cambiar_estado_evento.php?id=<?= $row['id_evento'] ?>&estado=rechazado">Rechazado</a>
                    <a class="finalizar" href="cambiar_estado_evento.php?id=<?= $row['id_evento'] ?>&estado=finalizado">Finalizar</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>
