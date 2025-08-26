<?php
include "../conexion.php";

if (isset($_GET['producto_id'])) {
    $productoId = $_GET['producto_id'];

    $query = "SELECT precio_venta FROM inventario WHERE codigo = ?";
    $stmt = $conexion->prepare($query);
    $stmt->bind_param("s", $productoId);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $producto = $result->fetch_assoc();
        echo json_encode(['precio' => $producto['precio_venta']]);
    } else {
        echo json_encode(['precio' => null]);
    }
} else {
    echo json_encode(['precio' => null]);
}
?>
