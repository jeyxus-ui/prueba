<?php
session_start();
if ($_SESSION['rol'] != 'admin') { header("Location: login.php"); exit(); }
include 'conexion.php';

if (isset($_POST['id']) && isset($_POST['rol'])) {
    $id = intval($_POST['id']);
    $rol = $_POST['rol'];

    $sql = "UPDATE usuarios SET rol = ? WHERE id_usuario = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $rol, $id);
    $stmt->execute();
}
header("Location: gestion_usuarios.php");
exit();
?>