<?php
include "../conexion.php"; // Asegúrate de que $conexion esté definida como mysqli

// Verifica si hay un término de búsqueda
$query = isset($_GET['query']) ? $_GET['query'] : '';

// Consulta a la base de datos, buscando por código o nombre
$sql = "SELECT c.*, cat.nombre AS categoria_nombre
        FROM compras c
        LEFT JOIN categorias cat ON c.categoria = cat.id
        WHERE c.codigo LIKE ? OR c.nombre LIKE ?";

// Preparar la consulta
$stmt = $conexion->prepare($sql);

// Vincular los parámetros con el uso de ? en lugar de :query
$searchTerm = '%' . $query . '%';
$stmt->bind_param('ss', $searchTerm, $searchTerm); // 'ss' indica que ambos parámetros son de tipo string

// Ejecutar la consulta
$stmt->execute();

// Obtener los resultados
$result = $stmt->get_result();
$productos = $result->fetch_all(MYSQLI_ASSOC);

// Mostrar los productos en formato HTML
foreach ($productos as $producto) {
    echo '<tr>';
    echo '<td>' . htmlspecialchars($producto['codigo']) . '</td>';
    echo '<td>' . htmlspecialchars($producto['nombre']) . '</td>';
    echo '<td>' . htmlspecialchars($producto['cantidad']) . '</td>';
    echo '<td>' . htmlspecialchars($producto['unidad']) . '</td>';
    echo '<td>' . htmlspecialchars($producto['categoria_nombre']) . '</td>';
    echo '<td>' . '$' . number_format($producto['precio'], 2) . '</td>';
    echo '<td>' . '$' . number_format($producto['precio_venta'], 2) . '</td>';
    echo '<td class="action-buttons">';
    echo '<button class="edit-btn" onclick="editProduct(\'' . htmlspecialchars($producto['codigo']) . '\', \'' . htmlspecialchars($producto['nombre']) . '\', \'' . htmlspecialchars($producto['cantidad']) . '\', \'' . htmlspecialchars($producto['unidad']) . '\', \'' . htmlspecialchars($producto['precio']) . '\')"><i class="bx bx-edit-alt"></i></button>';
    echo '<button class="delete-btn" onclick="deleteProduct(\'' . htmlspecialchars($producto['codigo']) . '\')"><i class="bx bx-trash"></i></button>';
    echo '<button class="duplicate-btn" onclick="duplicateProduct(\'' . htmlspecialchars($producto['codigo']) . '\', \'' . htmlspecialchars($producto['cantidad']) . '\', \'' . htmlspecialchars($producto['precio']) . '\')"><i class="bx bx-copy"></i></button>';
    echo '<button class="mark-done-btn" onclick="markAsDone(\'' . htmlspecialchars($producto['codigo']) . '\')"><i class="bx bx-check-circle"></i></button>';
    echo '</td>';
    echo '</tr>';
}

// Cerrar la declaración
$stmt->close();
?>
