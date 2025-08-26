<?php
include "../conexion.php";

// Obtener el código del producto desde la URL
$codigo = $_GET['codigo'];

// Consulta para obtener los datos del producto
$sql = "SELECT nombre, precio, cantidad FROM productos WHERE codigo = ?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $codigo);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Obtener el producto
    $producto = $result->fetch_assoc();
    echo json_encode($producto); // Retorna el producto como JSON
} else {
    echo json_encode(["nombre" => "", "precio" => "", "cantidad" => ""]);
}

$stmt->close();
$conexion->close();
?>
