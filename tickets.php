<?php
include("conexion.php"); // conexión a la base

if (isset($_POST['comprar'])) {
    $usuario = $_POST['usuario'];
    $horario_id = $_POST['horario'];
    $cantidad = $_POST['cantidad'];

    // Obtener costo de la ruta asociada al horario
    $consulta = $conexion->query("SELECT r.costo 
                                FROM horario h 
                                JOIN ruta r ON h.ruta_id = r.id 
                                WHERE h.id = $horario_id");
    $fila = $consulta->fetch_assoc();
    $costo = $fila['costo'];

    $total = $cantidad * $costo;

    // Insertar ticket
    $conexion->query("INSERT INTO ticket(usuario,horario_id,cantidad,total) 
                    VALUES('$usuario','$horario_id','$cantidad','$total')");

    echo "<p>Ticket comprado correctamente. Total a pagar: $total</p>";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Compra de Tickets</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include("includes/header.php"); ?>
    <h1>Cotización y Compra de Tickets</h1>
    <form method="POST" action="">
        <input type="text" name="usuario" placeholder="Nombre del usuario" required>
    
        <label for="horario">Seleccione horario:</label>
        <select name="horario" required>
            <?php
            $horarios = $conexion->query("SELECT h.id, r.origen, r.destino, h.fecha, h.hora, r.costo 
                                    FROM horario h 
                                    JOIN ruta r ON h.ruta_id = r.id");
            while ($h = $horarios->fetch_assoc()) {
                echo "<option value='{$h['id']}'>
                        {$h['origen']} → {$h['destino']} | {$h['fecha']} {$h['hora']} | Costo: {$h['costo']}
                    </option>";
            }
            ?>
    <   /select>

        <input type="number" name="cantidad" placeholder="Cantidad de personas" min="1" required>
        <button type="submit" name="comprar">Comprar Ticket</button>
    </form>
</body>
</html>