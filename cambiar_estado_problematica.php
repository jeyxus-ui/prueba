<?php
include 'conexion.php';
session_start();

// Validar que vengan los parámetros
if (!isset($_GET['id']) || !isset($_GET['estado'])) {
    header("Location: gestion_problemas.php");
    exit();
}

$id = intval($_GET['id']);       // Asegura que sea un entero
$estado = $_GET['estado'];       // El estado puede ser 'pendiente', 'resuelto', etc.

// Preparar y ejecutar la actualización
$sql = "UPDATE notificacionesseguridad SET estado = ? WHERE id_notificacion = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $estado, $id);
$stmt->execute();
$stmt->close();

// Redirigir al listado de problemas
header("Location: gestion_problemas.php");
exit();
?>
