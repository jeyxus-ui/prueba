<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: login.php");
    exit();
}
include 'conexion.php';

if (isset($_GET['id']) && isset($_GET['estado'])) {
    $id = intval($_GET['id']);
    $estado = $_GET['estado'];

    // Solo permitir estados válidos
    $estados_validos = ['Pendiente', 'Aprobado', 'Rechazado', 'Suspendido'];
    if (!in_array($estado, $estados_validos)) {
        die("Estado inválido");
    }

    $sql = "UPDATE motos SET estado = ? WHERE id_moto = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $estado, $id);
    $stmt->execute();
    $stmt->close();
}

header("Location: gestion_motos.php");
exit();
?>
