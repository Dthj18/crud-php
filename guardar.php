<!DOCTYPE html>
<html>
<head>
    <title>Guardar Persona</title>
</head>
<body>
    <h1>Guardar Persona</h1>

    <form method="post">
        <label>Nombre:</label>
        <input type="text" name="nombre" required><br><br>

        <label>Dirección:</label>
        <input type="text" name="direccion" required><br><br>

        <label>Teléfono:</label>
        <input type="text" name="telefono" required><br><br>

        <input type="submit" value="Guardar">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        require "db.php";

        try {
            $sql = "INSERT INTO personas (nombre, direccion, telefono) 
                    VALUES (:nombre, :direccion, :telefono)";
            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ":nombre" => $_POST["nombre"],
                ":direccion" => $_POST["direccion"],
                ":telefono" => $_POST["telefono"]
            ]);

            echo "<p>Registro guardado correctamente.</p>";

        } catch (PDOException $e) {
            echo "Error al guardar: " . $e->getMessage();
        }
    }
    ?>
    <br><br>
    <a href="view.php"><button type="button">Regresar al Home</button></a>

</body>
</html>
