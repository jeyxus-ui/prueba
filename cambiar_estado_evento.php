<?php
session_start();
if (!isset($_SESSION['rol']) || $_SESSION['rol'] != 'admin') {
    header("Location: login.php");
    exit();
}

include 'conexion.php'; // aquí tu conexión con PDO

if (isset($_GET['id']) && isset($_GET['estado'])) {
    $id = intval($_GET['id']);
    $estado = $_GET['estado'];

    try {
        $sql = "UPDATE eventos SET estado = :estado WHERE id_evento = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':estado', $estado, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    } catch (PDOException $e) {
        echo "❌ Error al actualizar: " . $e->getMessage();
        exit();
    }
}

header("Location: gestion_eventos.php");
exit();
