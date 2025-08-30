<?php
// Iniciar la sesión
session_start();

// Conectar a la base de datos
include 'conexion.php';

// Validar que el año sea opcional
$anio = !empty($_POST['anio']) ? $_POST['anio'] : null;

// Otras variables
$modelo = $_POST['modelo'] ?? null;
$marca = $_POST['marca'] ?? null;
$placa = $_POST['placa'] ?? null;
$id_usuario = $_SESSION['id_usuario'] ?? null;

// Validar que tengamos usuario logueado
if (!$id_usuario) {
    die("Error: No hay un usuario en sesión.");
}

// Insertar en la base de datos, permitiendo que 'anio' sea NULL
$sql = "INSERT INTO motos (anio, modelo, marca, placa, id_usuario) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

// Aquí corregimos los tipos: i (anio), s (modelo), s (marca), s (placa), i (id_usuario)
$stmt->bind_param("isssi", $anio, $modelo, $marca, $placa, $id_usuario);

try {
    if ($stmt->execute()) {
        echo "Moto registrada exitosamente.";
    } else {
        echo "Error al registrar moto: " . $stmt->error;
    }
} catch (Exception $e) {
    echo "Excepción: " . $e->getMessage();
}

// Cerrar la conexión
$stmt->close();
$conn->close();
?>
