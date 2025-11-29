<!DOCTYPE html>
<html>
<head>
    <title>Modificar Persona</title>
</head>
<body>
    <h1>Modificar Persona</h1>

    <form method="post">
        <label>Clave de la persona a modificar:</label>
        <input type="number" name="clave" required><br><br>

        <label>Nuevo Nombre:</label>
        <input type="text" name="nombre" required><br><br>

        <label>Nueva Dirección:</label>
        <input type="text" name="direccion" required><br><br>

        <label>Nuevo Teléfono:</label>
        <input type="text" name="telefono" required><br><br>

        <input type="submit" value="Modificar">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        require "db.php";

        $sql = "UPDATE personas 
                SET nombre = :nombre, direccion = :direccion, telefono = :telefono 
                WHERE clave = :clave";
        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ":nombre" => $_POST["nombre"],
            ":direccion" => $_POST["direccion"],
            ":telefono" => $_POST["telefono"],
            ":clave" => $_POST["clave"]
        ]);

        if ($stmt->rowCount() > 0) {
            echo "<p>Registro modificado correctamente.</p>";
        } else {
            echo "<p>No se encontró la persona con esa clave.</p>";
        }
    }
    ?>
    <br><br>
        <a href="view.php"><button type="button">Regresar al Home</button></a>

</body>
</html>
