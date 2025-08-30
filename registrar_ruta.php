<?php
include 'conexion.php';
session_start();

if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];

$eventos = [];
$sql_eventos = "SELECT id_evento, nombre_evento FROM eventos WHERE id_usuario = ?";
$stmt_eventos = $conn->prepare($sql_eventos);
$stmt_eventos->bind_param("i", $id_usuario);
$stmt_eventos->execute();
$result_eventos = $stmt_eventos->get_result();

while ($row = $result_eventos->fetch_assoc()) {
    $eventos[] = $row;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre_ruta = $_POST['nombre_ruta'];
    $dificultad = $_POST['dificultad'];
    $ubicacion = $_POST['ubicacion'];
    $puntos_interes = $_POST['puntos_interes'];
    $id_evento = $_POST['id_evento'];

    $sql = "INSERT INTO rutas (nombre_ruta, dificultad, ubicacion, puntos_interes, id_evento, id_usuario) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssii", $nombre_ruta, $dificultad, $ubicacion, $puntos_interes, $id_evento, $id_usuario);

    if ($stmt->execute()) {
        echo "<script>alert('Ruta registrada exitosamente.'); window.location.href='datos.php';</script>";
    } else {
        echo "<script>alert('Error al registrar la ruta: " . $stmt->error . "');</script>";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registrar Ruta</title>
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
    .form-container {
        max-width: 600px;
        width: 90%;
        margin: 0 auto;
        padding: 20px;
        background: #1f232b;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.5);
        text-align: left;
    }
    label {
        display: block;
        margin-top: 12px;
        font-weight: bold;
    }
    input, textarea, select {
        width: 100%;
        padding: 12px;
        margin-top: 5px;
        border: none;
        border-radius: 6px;
        box-sizing: border-box;
        background: #3a3d40;
        color: #fff;
        font-size: 1em;
    }
    input:focus, textarea:focus, select:focus {
        outline: 2px solid #00bcd4;
    }
    .button-container {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-top: 20px;
    }
    .button-container button {
        width: 100%;
        padding: 12px;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
        border: none;
        font-size: 1em;
        transition: 0.3s;
    }
    .button-register {
        background-color: #00bcd4;
        color: white;
    }
    .button-register:hover {
        background-color: #0097a7;
    }
    .back-button {
        background-color: #344955;
        color: white;
    }
    .back-button:hover {
        background-color: #1e3c72;
    }

    /* Media Queries para pantallas grandes */
    @media(min-width: 600px) {
        .button-container {
            flex-direction: row;
            justify-content: space-between;
        }
        .button-container button {
            width: 48%;
        }
    }
</style>
</head>
<body>
<header>
    <img src="imagenes/riders.png" alt="Logo de la Comunidad de Moteros">
    <h1>Registrar Ruta</h1>
</header>

<div class="form-container">
    <form action="" method="POST">
        <label for="nombre_ruta">Nombre de la Ruta:</label>
        <input type="text" id="nombre_ruta" name="nombre_ruta" required>

        <label for="dificultad">Dificultad:</label>
        <select id="dificultad" name="dificultad" required>
            <option value="Baja">Baja</option>
            <option value="Media">Media</option>
            <option value="Alta">Alta</option>
        </select>

        <label for="ubicacion">Ubicación:</label>
        <input type="text" id="ubicacion" name="ubicacion" required>

        <label for="puntos_interes">Puntos de Interés:</label>
        <textarea id="puntos_interes" name="puntos_interes" rows="4" required></textarea>

        <label for="id_evento">Selecciona el Evento:</label>
        <select id="id_evento" name="id_evento" required>
            <?php foreach ($eventos as $evento): ?>
                <option value="<?php echo $evento['id_evento']; ?>"><?php echo $evento['nombre_evento']; ?></option>
            <?php endforeach; ?>
        </select>

        <div class="button-container">
            <button type="submit" class="button-register">Registrar Ruta</button>
            <button type="button" class="back-button" onclick="window.location.href='menu_principal.php'">Volver a Menu</button>
        </div>
    </form>
</div>
</body>
</html>
