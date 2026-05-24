<?php
include("conexion.php");


if (isset($_POST['guardar'])) {
    $empresa_id = $_POST['empresa'];
    $tipo = $_POST['tipo'];
    $placa = $_POST['placa'];
    $capacidad = $_POST['capacidad'];

    $conexion->query("INSERT INTO vehiculo(empresa_id, tipo, placa, capacidad)
                    VALUES('$empresa_id', '$tipo','$placa','$capacidad')");
    echo "<p>Vehículo registrado correctamente.</p>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Vehículos</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include("includes/header.php"); ?>
    <h1>Registrar Vehículo</h1>
    <form method="POST" action="">
        <label>Empresa:</label>
        <select name="empresa">
            <?php
            $empresas = $conexion->query("SELECT * FROM empresa_transporte");
            while ($e = $empresas->fetch_assoc()) {
                echo "<option value='{$e['id']}'>{$e['nombre']}</option>";
        }
        ?>
        </select>

        <input type="text" name="tipo" placeholder="Tipo de vehículo" required>
        <input type="text" name="placa" placeholder="Placa" required>
        <input type="number" name="capacidad" placeholder="Capacidad" required>
        <button type="submit" name="guardar">Guardar</button>
    </form>

    <h2>Vehículos Registrados</h2>
    <table borde="1">
        <tr><th>ID</th><th>Empresa</th><th>Tipo</th><th>Placa</th><th>Capacidad</th></tr>
        <?php
        $vehiculos = $conexion->query("SELECT  v.id, v.tipo, v.placa, v.capacidad, e.nombre AS empresa FROM vehiculo v LEFT JOIN empresa_transporte e ON v.empresa_id = e.id");
        while ($v = $vehiculos->fetch_assoc()) {
            echo "<tr>
                    <td>{$v['id']}</td>
                    <td>{$v['empresa']}</td>
                    <td>{$v['tipo']}</td>
                    <td>{$v['placa']}</td>
                    <td>{$v['capacidad']}</td>
                </tr>";
        }
        ?>
    </table>
</body>
</html>