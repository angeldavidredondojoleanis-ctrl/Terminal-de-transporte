<?php
include("conexion.php");

if (isset($_POST['guardar'])) {
    $origen = $_POST['origen'];
    $destino = $_POST['destino'];
    $costo = $_POST['costo'];

    $conexion->query("INSERT INTO ruta(origen, destino, costo)
                        VALUES('$origen','$destino','$costo')");
    echo "<p>Ruta registrada correctamente.</p>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Rutas</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include("includes/header.php"); ?>
    <h1>Registrar Ruta</h1>
    <form method="POST" action="">
        <input type="text" name="origen" placeholder="Origen" required>
        <input type="text" name="destino" placeholder="Destino" required>
        <input type="number" step="0.01" name="costo" placeholder="Costo" required>
        <button type="submit" name="guardar">Guardar</button>
    </form>

    <h2>Rutas Registradas</h2>
    <table borde="1">
        <tr><th>ID</th><th>Origen</th><th>Destino</th><th>Costo</th></tr>
        <?php
        $rutas = $conexion->query("SELECT * FROM ruta");
        while ($r = $rutas->fetch_assoc()) {
            echo "<tr>
                    <td>{$r['id']}</td>
                    <td>{$r['origen']}</td>
                    <td>{$r['destino']}</td>
                    <td>{$r['costo']}</td>
                </tr>";
        }
        ?>
    </table>
</body>
</html>


