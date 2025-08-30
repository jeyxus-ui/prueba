<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: login.php");
    exit();
}

include 'conexion.php';

$estados_permitidos = ['pendiente', 'aprobado', 'rechazado', 'finalizado'];

if (isset($_GET['id']) && isset($_GET['estado'])) {
    $id = intval($_GET['id']);
    $estado = $_GET['estado'];

    // Validar estado
    if (in_array($estado, $estados_permitidos)) {
        $sql = "UPDATE rutas SET estado = ? WHERE id_ruta = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("si", $estado, $id);
        $stmt->execute();
    }
}

// Redirigir a la gestión de rutas
header("Location: gestion_rutas.php");
exit();
?>
