<?php
include("conexion.php");

if (isset($_POST['guardar'])) {
    $ruta_id = $_POST['ruta'];
    $vehiculo_id = $_POST['vehiculo'];
    $fecha = $_POST['fecha'];
    $hora = $_POST['hora'];

    $conexion->query("INSERT INTO horario(ruta_id, vehiculo_id, fecha, hora)
                            VALUES('$ruta_id','$vehiculo_id','$fecha','$hora')");
    echo "<p>Horario registrado correctamente.</p>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Horarios</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include("includes/header.php"); ?>
    <h1>Registrar Horario</h1>
    <form method="POST" action="">
        <label>Ruta:</label>
        <select name="ruta">
            <?php
            $rutas = $conexion->query("SELECT * FROM ruta");
            while ($r = $rutas->fetch_assoc()) {
                echo "<option value='{$r['id']}'>{$r['origen']} → {$r['destino']}</option>";
            }
            ?>
        </select>

            <label>Vehículo:</label>
            <select name="vehiculo">
                <?php
                $vehiculos = $conexion->query("SELECT * FROM vehiculo");
                while ($v = $vehiculos->fetch_assoc()) {
                    echo "<option value='{$v['id']}'>{$v['placa']} ({$v['tipo']})</option>";
                }
                ?>
            </select>

            <input type="date" name="fecha" required>
            <input type="time" name="hora" required>
            <button type="submit" name="guardar">Guardar</button>
    </form>

    <h2>Horarios Registrados</h2>
    <table border="1">
        <tr><th>ID</th><th>Ruta</th><th>Vehículo</th><th>Fecha</th><th>Hora</th></tr>
        <?php
        $horarios = $conexion->query("SELECT h.id, r.origen, r.destino, v.placa, h.fecha, h.hora
                                FROM horario h
                                JOIN ruta r ON h.ruta_id = r.id
                                JOIN vehiculo v ON h.vehiculo_id = v.id");
        while ($h = $horarios->fetch_assoc()) {
            echo "<tr>
                        <td>{$h['id']}</td>
                        <td>{$h['origen']} → {$h['destino']}</td>
                        <td>{$h['placa']}</td>
                        <td>{$h['fecha']}</td>
                        <td>{$h['hora']}</td>
                </tr>";
        }
        ?>
    </table>
</body>
</html>