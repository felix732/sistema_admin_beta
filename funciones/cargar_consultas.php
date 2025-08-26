<?php
include "../conexion.php";
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['codigo_cliente']) && isset($_GET['codigo_cobrador'])) {
    $codigo_cliente = $_GET['codigo_cliente'];
    $codigo_cobrador = $_GET['codigo_cobrador'];

    // Consulta para obtener las ventas del cliente con el cobrador específico
    $queryVentas = "
        SELECT 
            v.fecha, 
            v.producto, 
            v.cantidad, 
            v.precio, 
            (v.cantidad * v.precio) AS total, 
            v.abono, 
            v.resta
        FROM ventas v
        WHERE v.codigo_cliente = ? AND v.codigo_vendedor = ?
        ORDER BY v.fecha ASC";

    $stmtVentas = $conexion->prepare($queryVentas);
    $stmtVentas->bind_param("ss", $codigo_cliente, $codigo_cobrador);
    $stmtVentas->execute();
    $resultVentas = $stmtVentas->get_result();

    $ventas = [];
    while ($venta = $resultVentas->fetch_assoc()) {
        $ventas[] = $venta;
    }

    // Responder con JSON
    header('Content-Type: application/json');
    echo json_encode($ventas);
} else {
    http_response_code(400);
    echo json_encode(["error" => "Solicitud inválida."]);
}

?>
