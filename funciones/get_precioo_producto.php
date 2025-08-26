<?php
// Conexión a la base de datos
include "../conexion.php";

// Validar que se haya proporcionado el nombre del producto
if (!isset($_GET['producto_nombre'])) {
    echo json_encode(['error' => 'Nombre de producto no proporcionado']);
    exit;
}

$producto_nombre = $_GET['producto_nombre'];

// Consultar el precio del producto
$query = "SELECT precio_venta FROM inventario WHERE nombre = ?";
$stmt = $conexion->prepare($query);
$stmt->bind_param("s", $producto_nombre);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $producto = $result->fetch_assoc();
    echo json_encode(['precio' => $producto['precio_venta']]);
} else {
    echo json_encode(['precio' => null]); // Producto no encontrado
}
?>
