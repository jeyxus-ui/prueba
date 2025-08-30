<?php
// Iniciar la sesión
session_start();

// Conectar a la base de datos (usa PDO en conexion.php)
include 'conexion.php';

// Obtener los datos del formulario
$correo = $_POST['correo'];
$contraseña = $_POST['contraseña'];

try {
    // Consulta para verificar el usuario y su estado
    $sql = "SELECT id_usuario, nombre, rol, estado, contraseña 
            FROM usuarios 
            WHERE correo = :correo";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':correo', $correo, PDO::PARAM_STR);
    $stmt->execute();
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verificar si el usuario existe
    if ($usuario) {
        // Verificar contraseña (usa password_verify si está hasheada)
        if ($usuario['contraseña'] === $contraseña) {
            if ($usuario['estado'] === 'activo') {
                $_SESSION['id_usuario'] = $usuario['id_usuario'];
                $_SESSION['nombre'] = $usuario['nombre'];
                $_SESSION['rol'] = $usuario['rol'];

                // Redirigir según rol
                if ($usuario['rol'] === 'admin') {
                    header("Location: admin.php");
                } else {
                    header("Location: menu_principal.php");
                }
                exit();
            } else {
                header("Location: index.php?error=Usuario inactivo, contacte al administrador");
                exit();
            }
        } else {
            header("Location: index.php?error=Credenciales inválidas");
            exit();
        }
    } else {
        header("Location: index.php?error=Credenciales inválidas");
        exit();
    }
} catch (PDOException $e) {
    die("❌ Error en la consulta: " . $e->getMessage());
}
