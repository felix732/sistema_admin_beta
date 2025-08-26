<?php
// Conexión a la base de datos
include "../conexion.php";

// Verificar que se hayan enviado datos
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['codigo_cliente'])) {
    $codigo_cliente = $_POST['codigo_cliente'];
    $fechas = $_POST['fecha'];
    $productos = $_POST['producto'];
    $precios = $_POST['precio'];
    $cantidades = $_POST['cantidad'];
    $abonos = $_POST['abono'];
    $restas = $_POST['resta'];

    // Validar que los arrays sean coherentes
    if (count($fechas) === count($productos) && count($productos) === count($precios)) {
        foreach ($productos as $index => $producto) {
            $fecha = $fechas[$index];
            $precio = $precios[$index];
            $cantidad = $cantidades[$index];
            $abono = $abonos[$index];
            $resta = $restas[$index];

            // Saltar si no hay producto especificado
            if (empty($producto)) {
                continue;
            }

            // Comprobar si el producto ya existe para el cliente
            $queryCheck = "SELECT id, abono, resta FROM ventas WHERE codigo_cliente = ? AND producto = ?";
            $stmtCheck = $conexion->prepare($queryCheck);
            $stmtCheck->bind_param("ss", $codigo_cliente, $producto);
            $stmtCheck->execute();
            $resultCheck = $stmtCheck->get_result();

            if ($resultCheck->num_rows > 0) {
                // Si el producto ya existe, actualizar abono y resta
                $registroExistente = $resultCheck->fetch_assoc();
                $nuevoAbono = $registroExistente['abono'] + $abono;
                $nuevaResta = $registroExistente['resta'] - $abono;

                $queryUpdate = "UPDATE ventas SET abono = ?, resta = ? WHERE id = ?";
                $stmtUpdate = $conexion->prepare($queryUpdate);
                $stmtUpdate->bind_param("ddi", $nuevoAbono, $nuevaResta, $registroExistente['id']);
                $stmtUpdate->execute();
            } else {
                // Si el producto no existe, insertar un nuevo registro
                $queryInsert = "INSERT INTO ventas (codigo_cliente, fecha, producto, precio, cantidad, abono, resta) 
                                VALUES (?, ?, ?, ?, ?, ?, ?)";
                $stmtInsert = $conexion->prepare($queryInsert);
                $stmtInsert->bind_param("sssddds", $codigo_cliente, $fecha, $producto, $precio, $cantidad, $abono, $resta);
                $stmtInsert->execute();
            }
        }

        echo "Registros guardados o actualizados correctamente.";
    } else {
        echo "Error: La cantidad de datos enviados no coincide.";
    }
} else {
    echo "Error: No se recibieron datos válidos.";
}

// Cerrar conexión
$conexion->close();
?>
