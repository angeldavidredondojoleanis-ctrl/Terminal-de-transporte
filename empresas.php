<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Empresas</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include("includes/header.php"); ?>
    <h1>Empresas de Transporte</h1>
    <form method="POST" action="">
        <input type="text" name="nombre" placeholder="Nombre" required>
        <input type="text" name="telefono" placeholder="Teléfono">
        <input type="email" name="correo" placeholder="Correo">
        <button type="submit" name="guardar">Guardar</button>
    </form>

    <?php
    if (isset($_POST['guardar'])) {
        $nombre = $_POST['nombre'];
        $telefono = $_POST['telefono'];
        $correo = $_POST['correo'];
        $conexion->query("INSERT INTO empresa_transporte(nombre,telefono,correo) VALUES('$nombre','$telefono','$correo')");
        echo "<p>Empresa registrada correctamente.</p>";
    }

    $resultado = $conexion->query("SELECT * FROM empresa_transporte");
    echo "<table><tr><th>ID</th><th>Nombre</th><th>Teléfono</th><th>Correo</th><th>Acciones</th></tr>";
    while ($fila = $resultado->fetch_assoc()) {
        echo "<tr>
                <td>{$fila['id']}</td>
                <td>{$fila['nombre']}</td>
                <td>{$fila['telefono']}</td>
                <td>{$fila['correo']}</td>
                <td>
                    <a href='editar.php?id={$fila['id']}'>Editar</a> |
                    <a href='eliminar.php?id={$fila['id']}'>Eliminar</a>
                </td>
                tr>";
    }
    echo "</table>";
    ?>
</body>
</html>
