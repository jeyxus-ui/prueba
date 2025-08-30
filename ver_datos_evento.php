<?php
// Conectar a la base de datos
include 'conexion.php';
session_start();

// Verificar sesión
if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];

// Procesar inscripción
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_evento'])) {
    $id_evento = intval($_POST['id_evento']);

    // Verificar si ya está inscrito
    $check_sql = "SELECT * FROM participacion WHERE id_usuario = ? AND id_evento = ?";
    $stmt_check = $conn->prepare($check_sql);
    $stmt_check->bind_param("ii", $id_usuario, $id_evento);
    $stmt_check->execute();
    $result_check = $stmt_check->get_result();

    if ($result_check->num_rows > 0) {
        echo "<script>alert('Ya estás inscrito en este evento.');</script>";
    } else {
        $sql_participacion = "INSERT INTO participacion (id_usuario, id_evento) VALUES (?, ?)";
        $stmt_part = $conn->prepare($sql_participacion);
        $stmt_part->bind_param("ii", $id_usuario, $id_evento);
        if ($stmt_part->execute()) {
            echo "<script>alert('Te has inscrito en este evento exitosamente.');</script>";
        } else {
            echo "<script>alert('Error al inscribirse en el evento: " . $stmt_part->error . "');</script>";
        }
        $stmt_part->close();
    }
    $stmt_check->close();
}

// Obtener eventos del usuario
$sql_user_events = "SELECT * FROM eventos WHERE id_usuario = ? ORDER BY fecha_evento DESC";
$stmt_user = $conn->prepare($sql_user_events);
$stmt_user->bind_param("i", $id_usuario);
$stmt_user->execute();
$result_user = $stmt_user->get_result();

// Obtener eventos generales aprobados
$sql_general_events = "SELECT * FROM eventos WHERE estado = 'aprobado' ORDER BY fecha_evento DESC";
$stmt_general = $conn->prepare($sql_general_events);
$stmt_general->execute();
$result_general = $stmt_general->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Eventos</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(to right, #2c3e50, #34495e);
            color: #fff;
            margin: 0;
            padding: 20px;
            text-align: center;
        }
        header img { width: 120px; margin-bottom: 10px; }
        header h1 { margin: 0 0 20px 0; color: #00bcd4; text-shadow: 0 0 6px rgba(0,188,212,0.5); }
        .tab { display: inline-block; padding: 12px 20px; cursor: pointer; border-radius: 6px; margin: 0 5px; background-color: #3a3d40; transition: background 0.3s; }
        .tab:hover { background-color: #00bcd4; }
        .active { background-color: #00bcd4; }
        .table-container { margin: 20px auto; max-width: 900px; text-align: left; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; background: #1f232b; border-radius: 8px; overflow: hidden; }
        th, td { padding: 12px; border-bottom: 1px solid #444; text-align: left; }
        th { background: #00bcd4; color: #fff; }
        tr:hover { background: #2e3440; }
        .button-register, .button-back, .btn-participar { display: inline-block; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-weight: bold; transition: 0.3s; text-decoration: none; color: #fff; }
        .button-register, .btn-participar { background-color: #00bcd4; border: none; }
        .button-register:hover, .btn-participar:hover { background-color: #0097a7; }
        .button-back { background: #344955; }
        .button-back:hover { background: #1e3c72; }
    </style>
</head>
<body>
<header>
    <img src="imagenes/riders.png" alt="Logo de la Comunidad de Moteros">
    <h1>Eventos</h1>
</header>

<div>
    <div class="tab" onclick="showTab('userEvents')">Mis Eventos</div>
    <div class="tab" onclick="showTab('generalEvents')">Eventos Generales</div>
</div>

<!-- Mis Eventos -->
<div id="userEvents" class="table-container" style="display: none;">
    <h2>Mis Eventos Registrados</h2>
    <a href="registrar_evento.php" class="button-register">Registrar Nuevo Evento</a>
    <table>
        <tr>
            <th>Nombre del Evento</th>
            <th>Ubicación</th>
            <th>Fecha</th>
            <th>Descripción</th>
        </tr>
        <?php
        if ($result_user->num_rows > 0) {
            while ($row = $result_user->fetch_assoc()) {
                echo "<tr>
                        <td>".htmlspecialchars($row["nombre_evento"])."</td>
                        <td>".htmlspecialchars($row["ubicacion"])."</td>
                        <td>".htmlspecialchars($row["fecha_evento"])."</td>
                        <td>".htmlspecialchars($row["descripcion"])."</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No hay eventos registrados.</td></tr>";
        }
        $stmt_user->close();
        ?>
    </table>
</div>

<!-- Eventos Generales -->
<div id="generalEvents" class="table-container" style="display: none;">
    <h2>Eventos Generales</h2>
    <table>
        <tr>
            <th>Nombre del Evento</th>
            <th>Ubicación</th>
            <th>Fecha</th>
            <th>Descripción</th>
            <th>Acción</th>
        </tr>
        <?php
        if ($result_general->num_rows > 0) {
            while ($row = $result_general->fetch_assoc()) {
                echo "<tr>
                        <td>".htmlspecialchars($row["nombre_evento"])."</td>
                        <td>".htmlspecialchars($row["ubicacion"])."</td>
                        <td>".htmlspecialchars($row["fecha_evento"])."</td>
                        <td>".htmlspecialchars($row["descripcion"])."</td>
                        <td>
                            <form method='POST' action='' style='margin:0;'>
                                <input type='hidden' name='id_evento' value='".$row["id_evento"]."'>
                                <button type='submit' class='btn-participar'>Quiero Participar</button>
                            </form>
                        </td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No hay eventos generales registrados.</td></tr>";
        }
        $stmt_general->close();
        ?>
    </table>
</div>

<div>
    <a href="menu_principal.php" class="button-back">← Volver al Panel</a>
</div>

<script>
function showTab(tabName) {
    document.getElementById('userEvents').style.display = 'none';
    document.getElementById('generalEvents').style.display = 'none';
    document.getElementById(tabName).style.display = 'block';

    const tabs = document.querySelectorAll('.tab');
    tabs.forEach(tab => tab.classList.remove('active'));
    event.target.classList.add('active');
}
document.addEventListener('DOMContentLoaded', () => { showTab('userEvents'); });
</script>
</body>
</html>
