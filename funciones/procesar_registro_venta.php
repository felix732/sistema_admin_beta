<?php
// Conexión a la base de datos
include "../conexion.php";

// Validar datos recibidos
if (!isset($_POST['codigo_cobrador'], $_POST['cliente'], $_POST['producto'], $_POST['cantidad'], $_POST['precio'])) {
    die('Error: Datos incompletos.');
}

// Obtener datos del formulario
$codigo_cobrador = trim($_POST['codigo_cobrador']);
$codigo_cliente = trim($_POST['cliente']);
$productos = $_POST['producto'];
$precios = $_POST['total'];
$cantidades = $_POST['cantidad'];
$fechas = $_POST['fecha_producto'];
$abonos = $_POST['abono'];
$restas = $_POST['resta'];

// Iniciar una transacción
$conexion->begin_transaction();

try {
    foreach ($productos as $index => $codigoProducto) {
        if (empty($codigoProducto) || intval($cantidades[$index]) <= 0) {
            continue; // Ignorar productos o cantidades vacías/invalidas
        }
    
        $cantidad = intval($cantidades[$index]);
        $precio = floatval($precios[$index]);
        $fechaProducto = $fechas[$index];
        $abono = floatval($abonos[$index] ?? 0);
        $resta = floatval($restas[$index] ?? 0);
        $cuentas_altas = ($precio * $cantidad > 20) ? 1 : 0;
        $cuentas_activas = 1;
        $cuentas_canceladas = 0;
        $cuentas_nuevas = 1;
        $efectivo = $abono;
    
        // Consultar el nombre del producto
        $queryProducto = "SELECT nombre, cantidad FROM inventario WHERE codigo = ?";
        $stmtProducto = $conexion->prepare($queryProducto);
        $stmtProducto->bind_param("s", $codigoProducto);
        $stmtProducto->execute();
        $resultProducto = $stmtProducto->get_result();
        $productoData = $resultProducto->fetch_assoc();
    
        if (!$productoData) {
            throw new Exception("Producto con código '$codigoProducto' no encontrado.");
        }
    
        $nombreProducto = $productoData['nombre'];
        $cantidadInventario = intval($productoData['cantidad']);
    
        // Verificar que hay suficiente cantidad en inventario
        if ($cantidadInventario < $cantidad) {
            throw new Exception("Cantidad insuficiente en inventario para el producto '$nombreProducto'.");
        }
    
        // Registrar la venta
        $queryVentas = "
            INSERT INTO ventas (
                codigo_vendedor, 
                producto, 
                precio, 
                cantidad, 
                fecha, 
                cuentas_altas, 
                cuentas_activas, 
                cuentas_canceladas, 
                cuentas_nuevas, 
                abono, 
                resta, 
                codigo_cliente
            ) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
        $stmtVentas = $conexion->prepare($queryVentas);
        if ($stmtVentas === false) {
            throw new Exception("Error al preparar la consulta de ventas.");
        }
    
        $stmtVentas->bind_param(
            "ssdissiiiids",
            $codigo_cobrador,
            $nombreProducto,
            $precio,
            $cantidad,
            $fechaProducto,
            $cuentas_altas,
            $cuentas_activas,
            $cuentas_canceladas,
            $cuentas_nuevas,
            $abono,
            $resta,
            $codigo_cliente
        );
        $stmtVentas->execute();
    
        // Actualizar inventario
        $nuevaCantidad = $cantidadInventario - $cantidad;
        $queryInventario = "
            UPDATE inventario 
            SET cantidad = ? 
            WHERE codigo = ?";
        $stmtInventario = $conexion->prepare($queryInventario);
        if ($stmtInventario === false) {
            throw new Exception("Error al preparar la consulta de actualización de inventario.");
        }
        $stmtInventario->bind_param("is", $nuevaCantidad, $codigoProducto);
        $stmtInventario->execute();
    
        
        $descripcionHistorial = "Cantidad retirada $cantidad - Cobrador $codigo_cobrador";
        $queryHistorial = "
            INSERT INTO historialinventario (
                codigo, 
                nombre, 
                cantidad, 
                descripcion, 
                fecha
            ) 
            VALUES (?, ?, ?, ?, NOW())";
        $stmtHistorial = $conexion->prepare($queryHistorial);
        if ($stmtHistorial === false) {
            throw new Exception("Error al preparar la consulta de historial.");
        }
        $stmtHistorial->bind_param("ssis", $codigoProducto, $nombreProducto, $cantidad, $descripcionHistorial);
        $stmtHistorial->execute();
    }
    
   
    $conexion->commit();
    
    
    header("Location: ../cobradores.php");
    exit();
} catch (Exception $e) {
    
    $conexion->rollback();
    echo "Error: " . $e->getMessage();
} finally {
    
    $conexion->close();
}
?>
