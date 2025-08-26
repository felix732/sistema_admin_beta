<?php
include "../conexion.php";

if (!isset($_GET['codigo_cliente'])) {
    echo json_encode([]);
    exit;
}

$codigo_cliente = $_GET['codigo_cliente'];

// Consultar las ventas asociadas al cliente
$queryVentas = "
    SELECT fecha, producto, precio, cantidad, (precio * cantidad) AS total, abono, (precio * cantidad) - abono AS resta 
    FROM ventas 
    WHERE codigo_cliente = ?";
$stmtVentas = $conexion->prepare($queryVentas);
$stmtVentas->bind_param("s", $codigo_cliente);
$stmtVentas->execute();
$resultVentas = $stmtVentas->get_result();

$ventas = [];
while ($row = $resultVentas->fetch_assoc()) {
    $ventas[] = $row;
}

echo json_encode($ventas);
