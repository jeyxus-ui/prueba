<?php
session_start();
// Verificamos si el usuario es admin
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: login.php");
    exit();
}
include 'conexion.php';

$sql = "SELECT m.id_moto, m.marca, m.modelo, m.anio, m.placa, m.estado, u.nombre 
        FROM motos m
        INNER JOIN usuarios u ON m.id_usuario = u.id_usuario";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestionar Motos</title>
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

        table {
            width: 100%;
            border-collapse: collapse;
            color: #f1f1f1;
        }

        th {
            background-color: #344955;
            color: #ffffff;
            padding: 14px;
            text-align: center;
            font-size: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #444;
            font-size: 14px;
        }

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
            transition: 0.3s ease;
            display: inline-block;
        }

        .pendiente { background-color: #ff9800; }
        .pendiente:hover { background-color: #e68900; }

        .aprobado { background-color: #4CAF50; }
        .aprobado:hover { background-color: #3e8e41; }

        .rechazado { background-color: #e53935; }
        .rechazado:hover { background-color: #c62828; }

        .estado { font-weight: bold; }

        @media (max-width: 768px) {
            th, td { font-size: 12px; padding: 8px; }
            .acciones a { display: block; margin: 4px 0; }
        }
    </style>
</head>
<body>
    <h1>Gestión de Motos</h1>
    <div style="text-align: center;">
        <a href="admin.php" class="volver">← Volver al Panel</a>
    </div>
    <div class="table-container">
        <table>
            <tr>
                <th>ID Moto</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Año</th>
                <th>Placa</th>
                <th>Usuario</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
            <?php while($row = $result->fetch_assoc()) { 
                $estadoClase = strtolower($row['estado']); // para aplicar la clase CSS
            ?>
            <tr>
                <td><?= $row['id_moto'] ?></td>
                <td><?= htmlspecialchars($row['marca']) ?></td>
                <td><?= htmlspecialchars($row['modelo']) ?></td>
                <td><?= htmlspecialchars($row['anio']) ?></td>
                <td><?= htmlspecialchars($row['placa']) ?></td>
                <td><?= htmlspecialchars($row['nombre']) ?></td>
                <td class="estado <?= $estadoClase ?>"><?= ucfirst($row['estado']) ?></td>
                <td class="acciones">
                    <a class="pendiente" href="cambiar_estado_moto.php?id=<?= $row['id_moto'] ?>&estado=Pendiente">Pendiente</a>
                    <a class="aprobado" href="cambiar_estado_moto.php?id=<?= $row['id_moto'] ?>&estado=Aprobado">Aprobado</a>
                    <a class="rechazado" href="cambiar_estado_moto.php?id=<?= $row['id_moto'] ?>&estado=Rechazado">Rechazado</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</body>
</html>
