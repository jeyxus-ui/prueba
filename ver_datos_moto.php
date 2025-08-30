<?php
// Conectar a la base de datos
include 'conexion.php';

// Verificar si hay una sesión iniciada y obtener el id del usuario
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php"); // Redirige al login si no hay sesión
    exit();
}

$id_usuario = $_SESSION['id_usuario'];

// Obtener datos de la moto del usuario
$sql = "SELECT * FROM motos WHERE id_usuario = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos de la Moto</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #2b2f3a, #1f232b);
            margin: 0;
            padding: 20px;
            color: #f1f1f1;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

        header {
            text-align: center;
            margin-bottom: 25px;
        }

        header .logo {
            width: 120px;
            margin-bottom: 10px;
        }

        header h1 {
            color: #00bcd4;
            font-size: 26px;
            margin: 0;
        }

        .table-container {
            width: 100%;
            max-width: 700px;
            background: #2e3440;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.5);
            overflow-x: auto;
            animation: fadeIn 0.8s ease-in-out;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            color: #f1f1f1;
        }

        th, td {
            padding: 14px;
            text-align: center;
            border-bottom: 1px solid #444;
            font-size: 15px;
        }

        th {
            background-color: #344955;
            color: #ffffff;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        tr:nth-child(even) {
            background-color: #3a3f4b;
        }

        tr:hover {
            background-color: #455067;
        }

        .volver {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 20px;
            background-color: #00bcd4;
            color: #fff;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .volver:hover {
            background-color: #0193a6;
            transform: translateY(-2px);
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }

        /* Responsivo */
        @media (max-width: 600px) {
            th, td {
                font-size: 13px;
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <header>
        <img src="imagenes/riders.png" alt="Logo de la Comunidad de Moteros" class="logo">
        <h1>Datos de tu Moto</h1>
    </header>
    
    <div class="table-container">
        <table>
            <tr>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Año</th>
                <th>Placa</th>
            </tr>

            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>" . htmlspecialchars($row['marca']) . "</td>
                            <td>" . htmlspecialchars($row['modelo']) . "</td>
                            <td>" . htmlspecialchars($row['anio']) . "</td>
                            <td>" . htmlspecialchars($row['placa']) . "</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No hay motos registradas para este usuario.</td></tr>";
            }
            $stmt->close();
            $conn->close();
            ?>
        </table>
    </div>

    <a href="menu_principal.php" class="volver">← Volver al Panel</a>
</body>
</html>
