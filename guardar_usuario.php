<?php
include 'conexion.php'; // Asegúrate de tener tu conexión a la base de datos

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Obtener los datos del formulario
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $contraseña = $_POST['contraseña'];
    $cedula = $_POST['cedula'];

    // Prepara la consulta SQL para evitar inyecciones SQL
    $stmt = $conn->prepare("INSERT INTO Usuarios (nombre, correo, contraseña, cedula) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nombre, $correo, $contraseña, $cedula);

    // Ejecuta la consulta y verifica si se insertó correctamente
    if ($stmt->execute()) {
        echo "Usuario registrado exitosamente.";
    } else {
        echo "Error al registrar el usuario: " . $conn->error;
    }

    // Cierra la conexión
    $stmt->close();
    $conn->close();
} else {
    // Redirecciona si no es una solicitud POST
    header("Location: registro.php");
    exit();
}
?>
