<?php
// Incluir el archivo de conexión
include 'conexion.php';

// Supongamos que el usuario ha iniciado sesión y tenemos su ID guardado en la sesión
session_start();
$id_usuario = $_SESSION['id_usuario'] ?? null;

if (!$id_usuario) {
    echo "⚠️ No hay usuario en sesión.";
    exit;
}

// Consulta para obtener los datos del usuario
$sql = "SELECT * FROM usuarios WHERE id_usuario = :id_usuario";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id_usuario', $id_usuario, PDO::PARAM_INT);
$stmt->execute();
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

// Verificar si se encontraron datos
if (!$usuario) {
    echo "No se encontraron datos del usuario.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ver Datos del Usuario</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #2b2f3a, #1f232b);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            color: #f1f1f1;
        }

        .container {
            width: 100%;
            max-width: 450px;
            padding: 25px 30px;
            background-color: #2e3440;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.6);
            animation: fadeIn 0.8s ease-in-out;
        }

        .container h1 {
            font-size: 26px;
            color: #00bcd4;
            margin-bottom: 20px;
            text-align: center;
        }

        .info {
            font-size: 15px;
            margin: 12px 0;
            padding: 10px;
            background: #3a3f4b;
            border-radius: 6px;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.4);
        }

        .info strong {
            color: #00bcd4;
        }

        .volver {
            display: block;
            margin-top: 20px;
            padding: 12px;
            background-color: #00bcd4;
            color: #fff;
            text-align: center;
            border-radius: 6px;
            font-weight: bold;
            text-decoration: none;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .volver:hover {
            background-color: #0193a6;
            transform: translateY(-2px);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 20px;
            }

            .container h1 {
                font-size: 22px;
            }

            .info {
                font-size: 14px;
                padding: 8px;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Datos del Usuario</h1>
        <p class="info"><strong>Nombre:</strong> <?= htmlspecialchars($usuario['nombre']) ?></p>
        <p class="info"><strong>Correo:</strong> <?= htmlspecialchars($usuario['correo']) ?></p>
        <p class="info"><strong>Contraseña:</strong> <?= htmlspecialchars($usuario['contraseña']) ?></p>
        <p class="info"><strong>Cédula:</strong> <?= htmlspecialchars($usuario['cedula']) ?></p>

        <a href="menu_principal.php" class="volver">← Volver al Panel</a>
    </div>
</body>

</html>