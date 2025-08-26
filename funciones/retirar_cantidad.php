<?php
include "../conexion.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $codigo = $_POST['codigo'];
    $cantidadRetirada = intval($_POST['cantidad_retirada']);
    $cantidadActual = intval($_POST['cantidad_actual']);

    try {
        // Verificar que la cantidad retirada no sea mayor que la cantidad actual
        if ($cantidadRetirada > $cantidadActual) {
            die("No puedes retirar más cantidad de la disponible.");
        }

        // Nueva cantidad después del retiro
        $nuevaCantidad = $cantidadActual - $cantidadRetirada;

        // Iniciar la conexión con PDO
        $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Actualizar la cantidad en la tabla `inventario`
        $queryUpdateInventario = "UPDATE inventario SET cantidad = :nuevaCantidad WHERE codigo = :codigo";
        $stmtUpdateInventario = $pdo->prepare($queryUpdateInventario);
        $stmtUpdateInventario->bindParam(':nuevaCantidad', $nuevaCantidad, PDO::PARAM_INT);
        $stmtUpdateInventario->bindParam(':codigo', $codigo, PDO::PARAM_STR);
        $stmtUpdateInventario->execute();

        // Insertar el movimiento en el historial
        $queryInsertHistorial = "
            INSERT INTO HistorialInventario (codigo, cantidad, cantidad_retirada, cantidad_actual, fecha) 
            VALUES (:codigo, 0, :cantidadRetirada, :cantidadActual, NOW())
        ";
        $stmtInsertHistorial = $pdo->prepare($queryInsertHistorial);
        $stmtInsertHistorial->bindParam(':codigo', $codigo, PDO::PARAM_STR);
        $stmtInsertHistorial->bindParam(':cantidadRetirada', $cantidadRetirada, PDO::PARAM_INT);
        $stmtInsertHistorial->bindParam(':cantidadActual', $cantidadActual, PDO::PARAM_INT);
        $stmtInsertHistorial->execute();

        echo "Cantidad retirada exitosamente.";
        header("Location: ../inventario.php");
    } catch (PDOException $e) {
        echo "Error al retirar la cantidad: " . $e->getMessage();
    }
} else {
    die("Acceso no autorizado.");
}
