<!DOCTYPE html>
<html>
<head>
    <title>Eliminar Persona</title>
</head>
<body>
    <h1>Eliminar Persona</h1>

    <form method="post">
        <label>Clave de la persona a eliminar:</label>
        <input type="number" name="clave" required><br><br>

        <input type="submit" value="Eliminar">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        require "db.php";

        try {
            $sql = "DELETE FROM personas WHERE clave = :clave";
            $stmt = $pdo->prepare($sql);

            $stmt->execute([":clave" => $_POST["clave"]]);

            if ($stmt->rowCount() > 0) {
                echo "<p>Persona eliminada correctamente.</p>";
            } else {
                echo "<p>No se encontró una persona con esa clave.</p>";
            }
        } catch (PDOException $e) {
            echo "Error al eliminar: " . $e->getMessage();
        }
    }
    ?>
    <br><br>
    <a href="view.php"><button type="button">Regresar al Home</button></a>

</body>
</html>
