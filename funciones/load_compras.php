<?php
$host = 'localhost';
$dbname = 'inventario';
$user = 'root';
$pass = '';

// Intenta crear una conexión PDO
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Activar excepciones
} catch (PDOException $e) {
    // Si ocurre un error, se captura y muestra
    die("No se puede conectar a la base de datos: " . $e->getMessage());
}

// Verifica si hay un término de búsqueda
$query = isset($_GET['query']) ? $_GET['query'] : '';

// Consulta a la base de datos, buscando por código o nombre
$sql = "SELECT c.*, cat.nombre AS categoria_nombre
        FROM compras c
        LEFT JOIN categorias cat ON c.categoria = cat.id
        WHERE c.codigo LIKE :query OR c.nombre LIKE :query";

// Preparar la consulta con PDO
$stmt = $pdo->prepare($sql);

// Vincular el parámetro
$stmt->bindValue(':query', '%' . $query . '%', PDO::PARAM_STR);

// Ejecutar la consulta
$stmt->execute();

// Obtener los resultados
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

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
?>
