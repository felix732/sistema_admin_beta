<?php
include "../conexion.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo_cobrador = $_POST['codigo_cobrador'];
    $codigo_cliente = $_POST['codigo_cliente'];
    $fecha = $_POST['fecha'];
    $productos = $_POST['producto']; 
    $precios = $_POST['precio'];
    $cantidades = $_POST['cantidad'];
    $abonos = $_POST['abono'];
    $restas = $_POST['resta'];

    // Validar que haya datos
    if (!empty($productos)) {
        for ($i = 0; $i < count($productos); $i++) {
            $producto = $productos[$i];
            $precio = $precios[$i];
            $cantidad = $cantidades[$i];
            $abono = $abonos[$i];
            $resta = $restas[$i];
            $fecha_venta = $fecha[$i];

            // Calcular si es una cuenta alta, activa o cancelada
            $total = $precio * $cantidad;
            $cuenta_alta = ($total >= 20) ? 1 : 0; // 1 si es cuenta alta, 0 si no lo es
            $cuenta_cancelada = ($resta <= 0) ? 1 : 0; // 1 si está cancelada
            $cuenta_activa = ($resta > 0) ? 1 : 0; // 1 si está activa

            // Determinar si es una cuenta nueva (puedes establecer tu lógica para esto)
            // Por ejemplo: si no existe previamente un registro del cliente con este producto
            $queryCheckNueva = "
                SELECT COUNT(*) AS total 
                FROM ventas 
                WHERE codigo_cliente = ? AND producto = ?";
            $stmtCheckNueva = $conexion->prepare($queryCheckNueva);
            $stmtCheckNueva->bind_param("ss", $codigo_cliente, $producto);
            $stmtCheckNueva->execute();
            $resultCheckNueva = $stmtCheckNueva->get_result();
            $isNueva = ($resultCheckNueva->fetch_assoc()['total'] == 0) ? 1 : 0;

            // Insertar en la tabla ventas
            $queryInsert = "
                INSERT INTO ventas 
                (codigo_cliente, fecha, producto, precio, cantidad, abono, resta, codigo_vendedor, cuentas_altas, cuentas_canceladas, cuentas_activas, cuentas_nuevas)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conexion->prepare($queryInsert);
            $stmt->bind_param(
                "sssiiddsiiii",
                $codigo_cliente,
                $fecha_venta,
                $producto,
                $precio,
                $cantidad,
                $abono,
                $resta,
                $codigo_cobrador,
                $cuenta_alta,
                $cuenta_cancelada,
                $cuenta_activa,
                $isNueva
            );
            $stmt->execute();
        }

        echo "Registro de venta exitoso.";
    } else {
        echo "No se enviaron datos para registrar.";
    }
}
?>
