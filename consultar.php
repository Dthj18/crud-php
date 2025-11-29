<!DOCTYPE html>
<html>
<head>
    <title>Lista de Personas</title>
</head>
<body>
    <h1>Lista de Personas</h1>

    <?php
    require "db.php"; // conexión a PostgreSQL

    try {
        $sql = "SELECT * FROM personas ORDER BY clave ASC";
        $stmt = $pdo->query($sql);

        if ($stmt->rowCount() > 0) {
            echo "<table border='1' cellpadding='5'>
                    <tr>
                        <th>Clave</th>
                        <th>Nombre</th>
                        <th>Dirección</th>
                        <th>Teléfono</th>
                    </tr>";
            while ($p = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>
                        <td>" . htmlspecialchars($p['clave']) . "</td>
                        <td>" . htmlspecialchars($p['nombre']) . "</td>
                        <td>" . htmlspecialchars($p['direccion']) . "</td>
                        <td>" . htmlspecialchars($p['telefono']) . "</td>
                      </tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No hay registros guardados.</p>";
        }

    } catch (PDOException $e) {
        echo "Error al consultar la base de datos: " . $e->getMessage();
    }
    ?>
    <br><br>
    <a href="view.php"><button type="button">Regresar al Home</button></a>

</body>
</html>
