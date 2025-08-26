<?php
include "../conexion.php";

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['codigo_cliente'])) {
    $codigo_cliente = $_GET['codigo_cliente'];

    // Consulta para obtener las ventas del cliente
    $queryVentas = "
        SELECT 
            v.fecha, 
            v.producto, 
            v.cantidad, 
            v.precio, 
            (v.cantidad * v.precio) AS total, 
            v.abono, 
            v.resta,
            v.precio 
        FROM ventas v
        WHERE v.codigo_cliente = ?
        ORDER BY v.fecha ASC";
    
    $stmtVentas = $conexion->prepare($queryVentas);
    $stmtVentas->bind_param("s", $codigo_cliente);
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
    // Si no se encuentra el cliente o el método es incorrecto
    http_response_code(400);
    echo json_encode(["error" => "Solicitud inválida."]);
}
?>
