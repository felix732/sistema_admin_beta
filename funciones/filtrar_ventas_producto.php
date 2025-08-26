<?php
include "../conexion.php";

// Verificar que el nombre del producto esté en la consulta
if (isset($_GET['nombre_producto'])) {
    $nombre_producto = $_GET['nombre_producto'];

    // Consulta para obtener productos que coincidan con el nombre ingresado
    $query = "SELECT nombre FROM inventario WHERE nombre LIKE ? LIMIT 10";
    $stmt = $conexion->prepare($query);
    $searchTerm = "%" . $nombre_producto . "%";
    $stmt->bind_param("s", $searchTerm);
    $stmt->execute();
    $result = $stmt->get_result();

    $productos = [];
    while ($producto = $result->fetch_assoc()) {
        $productos[] = $producto;
    }

    // Devolver los resultados como JSON
    echo json_encode($productos);
} else {
    echo json_encode([]);
}
?>
