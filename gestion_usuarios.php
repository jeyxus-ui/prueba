<?php
session_start();
// Verificamos si el usuario es admin
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: login.php");
    exit();
}
include 'conexion.php';

// Obtener filtro de estado si existe
$filtro_estado = isset($_GET['estado']) ? $_GET['estado'] : 'todos';

// Construir la consulta según filtro
if ($filtro_estado === 'todos') {
    $sql = "SELECT id_usuario, nombre, correo, cedula, rol, estado FROM usuarios ORDER BY id_usuario DESC";
} else {
    $sql = "SELECT id_usuario, nombre, correo, cedula, rol, estado FROM usuarios WHERE estado = ? ORDER BY id_usuario DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $filtro_estado);
    $stmt->execute();
    $result = $stmt->get_result();
}

// Solo si no se usa filtro
if ($filtro_estado === 'todos') {
    $result = $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestionar Usuarios</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #2b2f3a;
            margin: 0;
            padding: 20px;
            color: #f1f1f1;
        }

        h1 {
            text-align: center;
            color: #00bcd4;
            margin-bottom: 10px;
            font-size: 28px;
        }

        .volver {
            display: inline-block;
            margin: 15px 0 25px 0;
            padding: 10px 18px;
            background-color: #344955;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }
        .volver:hover { background-color: #1e3c72; }

        .table-container {
            background: #1f232b;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 6px 12px rgba(0,0,0,0.3);
            overflow-x: auto;
        }

        table { width: 100%; border-collapse: collapse; color: #f1f1f1; }
        th {
            background-color: #344955;
            color: #ffffff;
            padding: 14px;
            text-align: center;
            text-transform: uppercase;
        }
        td { padding: 12px; text-align: center; border-bottom: 1px solid #444; }
        tr:nth-child(even) { background-color: #2e3440; }
        tr:hover { background-color: #3a3f4b; }

        .acciones a {
            text-decoration: none;
            padding: 8px 14px;
            margin: 0 4px;
            border-radius: 6px;
            font-weight: bold;
            font-size: 13px;
            color: #fff;
            display: inline-block;
            transition: 0.3s ease;
        }
        .activar { background-color: #4CAF50; }
        .activar:hover { background-color: #3e8e41; }
        .suspender { background-color: #ff9800; }
        .suspender:hover { background-color: #e68900; }

        select, .filtro-form select {
            background-color: #344955;
            color: #fff;
            border: none;
            padding: 5px 10px;
            border-radius: 6px;
            font-weight: bold;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            th, td { font-size: 12px; padding: 8px; }
            .acciones a { display: block; margin: 4px 0; }
        }
    </style>
</head>
<body>
    <h1>Gestión de Usuarios</h1>
    <div style="text-align: center;">
        <a href="admin.php" class="volver">← Volver al Panel</a>
    </div>

    <!-- Filtro por estado -->
    <div style="text-align:center; margin-bottom:15px;">
        <form method="get" class="filtro-form">
            <label for="estado">Filtrar por estado: </label>
            <select name="estado" id="estado" onchange="this.form.submit()">
                <option value="todos" <?= $filtro_estado=='todos'?'selected':'' ?>>Todos</option>
                <option value="pendiente" <?= $filtro_estado=='pendiente'?'selected':'' ?>>Pendiente</option>
                <option value="activo" <?= $filtro_estado=='activo'?'selected':'' ?>>Activo</option>
                <option value="suspendido" <?= $filtro_estado=='suspendido'?'selected':'' ?>>Suspendido</option>
            </select>
        </form>
    </div>

    <div class="table-container">
        <table>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Cédula</th>
                <th>Rol</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
            <?php while($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?= $row['id_usuario'] ?></td>
                <td><?= $row['nombre'] ?></td>
                <td><?= $row['correo'] ?></td>
                <td><?= $row['cedula'] ?></td>
                <td>
                    <form action="cambiar_rol_usuario.php" method="post">
                        <input type="hidden" name="id" value="<?= $row['id_usuario'] ?>">
                        <select name="rol" onchange="this.form.submit()">
                            <option value="usuario" <?= $row['rol']=='usuario'?'selected':'' ?>>Usuario</option>
                            <option value="admin" <?= $row['rol']=='admin'?'selected':'' ?>>Admin</option>
                        </select>
                    </form>
                </td>
                <td><?= $row['estado'] ?></td>
                <td class="acciones">
                    <a class="activar" href="cambiar_estado_usuario.php?id=<?= $row['id_usuario'] ?>&estado=activo">Activar</a>
                    <a class="suspender" href="cambiar_estado_usuario.php?id=<?= $row['id_usuario'] ?>&estado=suspendido">Suspender</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>
