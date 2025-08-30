<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Usuarios</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <img src="imagenes/riders.png" alt="Logo de la Comunidad de Moteros" class="logo"> <!-- Asegúrate de tener un logo -->
        <h1>Usuarios Registrados</h1>
    </header>
    <div class="table-container">
        <table>
            <tr>
                <th>id_usuario</th>
                <th>Nombre</th>
                <th>correo</th>
                <th>contraseña</th>
                <th>suscripcion</th>
                <th>cedula</th>
            </tr>

            <?php
            include 'conexion.php';

            $sql = "SELECT * FROM Usuarios";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr><td>" . $row["id_usuario"] . "</td><td>" . $row["nombre"] . "</td><td>" . $row["correo"] . "</td><td>" . $row["contraseña"] . "</td><td>" . $row["suscripcion"] . "</td><td>" . $row["cedula"] . "</td></tr>";
                }
            } else {
                echo "<tr><td colspan='6'>No hay usuarios registrados</td></tr>";
            }
            $conn->close();
            ?>
        </table>
    </div>
</body>
</html>
