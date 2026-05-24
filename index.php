<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terminal de Transporte Santa Marta</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php include("includes/header.php"); ?>

    <main>
        <!-- Información general -->
        <section id="info">
            <h2>Información de la Terminal</h2>
            <p>
                La Central de Transporte de Santa Marta ofrece servicios intermunicipales y nacionales con energía solar sostenible.
            </p>
        </section>

        <section id="disponibilidad">
            <h2>Disponibilidad</h2>
            <form id="formDisponibilidad">
                <label for="personas">Número de personas:</label>
                <input type="number" id="personas" min="1" max="50">
                <button type="submit">Consultar</button>
            </form>
            <div id="resultadoDisponibilidad"></div>
        </section>

        <section id="costos">
            <h2>Costos</h2>
            <p>Los costos dependen del destino y número de pasajeros.</p>
        </section>

        <section id="cotizaciones">
            <h2>Cotizaciones</h2>
            <form id="formCotizacion">
                <label for="destino">Destino:</label>
                <select id="destino">
                    <option value="Barranquilla">Barranquilla</option>
                    <option value="Bogotá">Bogotá</option>
                </select>
                <label for="pasajeros">Pasajeros:</label>
                <input type="number" id="pasajeros" min="1" max="50">
                <button type="submit">Calcular</button>
            </form>
            <div id="resultadoCotizacion"></div>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Terminal de Transporte Santa Marta</p>
    </footer>

    <script src="js/app.js"></script>
    <?php
        include("conexion.php");
        $resultado = $conexion->query("SELECT COUNT(*) AS total FROM empresa_transporte");
        $fila = $resultado->fetch_assoc();
        echo "<p>Empresas registradas: " . $fila['total'] . "</p>";
    ?>
</body>
</html>