<?php
include "../conexion.php";

// Verificar si se pasó el código del producto
if (!isset($_GET['codigo'])) {
    die("No se especificó un código de producto.");
}

$codigo = $_GET['codigo'];

// Consultar los datos del producto
$queryProducto = "SELECT nombre, cantidad, precio_venta FROM inventario WHERE codigo = ?";
$stmtProducto = $conexion->prepare($queryProducto);
$stmtProducto->bind_param("s", $codigo);
$stmtProducto->execute();
$resultProducto = $stmtProducto->get_result();
$producto = $resultProducto->fetch_assoc();

if (!$producto) {
    die("Producto no encontrado.");
}

// Consultar el historial del producto
$queryHistorial = "SELECT fecha, cantidad, cantidad_retirada, editado, cantidad_actual, descripcion FROM historialinventario WHERE codigo = ? ORDER BY fecha DESC";
$stmtHistorial = $conexion->prepare($queryHistorial);
$stmtHistorial->bind_param("s", $codigo);
$stmtHistorial->execute();
$resultHistorial = $stmtHistorial->get_result();
$historial = $resultHistorial->fetch_all(MYSQLI_ASSOC);
$queryProducto = "
    SELECT 
        inventario.nombre, 
        inventario.cantidad,
        inventario.unidad, 
        inventario.precio_venta, 
        compras.categoria 
    FROM 
        inventario 
    LEFT JOIN 
        compras 
    ON 
        inventario.codigo = compras.codigo
    WHERE 
        inventario.codigo = ?";
$stmtProducto = $conexion->prepare($queryProducto);
$stmtProducto->bind_param("s", $codigo);
$stmtProducto->execute();
$resultProducto = $stmtProducto->get_result();
$producto = $resultProducto->fetch_assoc();

$queryCategorias = "SELECT id, nombre FROM categorias";
$stmtCategorias = $conexion->prepare($queryCategorias);
$stmtCategorias->execute();
$resultCategorias = $stmtCategorias->get_result();
$categorias = $resultCategorias->fetch_all(MYSQLI_ASSOC);


?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        .product-details {
            background-color: #f9f9f9;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            position: relative;
        }
        .product-details h2 {
            margin-bottom: 10px;
        }
        .product-details p {
            margin: 5px 0;
        }
        .edit-icon {
            position: absolute;
            top: 20px;
            right: 20px;
            cursor: pointer;
            font-size: 24px;
            color: #333;
        }
        .history-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .history-table th, .history-table td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        .history-table th {
            background-color: #f4f4f4;
        }
        /* Modal */
        #editModal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            justify-content: center;
            align-items: center;
        }
        #editModal .modal-content {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            width: 400px;
            text-align: center;
            position: relative;
        }
        #editModal .modal-content label {
            display: block;
            margin-bottom: 10px;
            font-size: 14px;
        }
        #editModal .modal-content input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            font-size: 14px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        #editModal .modal-content button {
            padding: 10px 20px;
            margin-top: 10px;
            border: none;
            border-radius: 5px;
            background-color: #4CAF50;
            color: white;
            cursor: pointer;
        }
        #editModal .modal-content .close {
            position: absolute;
            top: 10px;
            right: 10px;
            cursor: pointer;
            font-size: 18px;
            color: #aaa;
        }
        .navbar {
            transform: translate(32%, 0);
            width: 100%;
            max-width: 800px;
            background-color: #333;
            display: flex;
            justify-content: space-around;
            align-items: center;
            padding: 10px 0;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }

        .navbar a {
            color: #fff;
            text-decoration: none;
            font-size: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 15px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .navbar a:hover {
            background-color: #555;
        }
        /* Iconos en el menú */
        .navbar a i {
            font-size: 20px;
        }
        select {
        width: 100%;
        padding: 12px 15px;
        margin-bottom: 15px;
        font-size: 16px;
        border-radius: 8px;
        border: 1px solid #ddd;
        background-color: #f9f9f9;
        transition: border-color 0.3s, background-color 0.3s;
    }

    /* Cambiar el color de fondo y borde cuando el select tiene el foco */
    select:focus {
        border-color: #4CAF50; /* Color de borde cuando está en foco */
        background-color: #fff;
        outline: none;
    }

    /* Estilo de las opciones */
    option {
        padding: 10px;
        font-size: 16px;
        background-color: #fff;
    }

    /* Estilo para el select cuando tiene una opción seleccionada */
    select option:checked {
        background-color: #e0f7e0;
    }

    /* Añadir icono al select */
    select::-ms-expand {
        display: none; /* Elimina el icono por defecto en IE */
    }
    
    /* Mejorar la experiencia en dispositivos móviles con un mejor tamaño de fuente */
    @media (max-width: 600px) {
        select {
            font-size: 14px;
            padding: 10px;
        }
    }
    </style>
</head>
<body>
<nav class="navbar">
        <a href="../inventario.php"><i class="bx bx-archive"></i>Inventario</a>
    </nav>

    <div class="container">
        <div class="product-details">
            <h2>Detalles del Producto</h2>
            <i class="bx bx-pencil edit-icon" onclick="openModal()"></i>
            <p><strong>Nombre:</strong> <?php echo htmlspecialchars($producto['nombre']); ?></p>
            <p><strong>Cantidad:</strong> <?php echo htmlspecialchars($producto['cantidad']); ?><?php echo htmlspecialchars($producto['unidad']); ?></p>
            <p><strong>Precio de Venta:</strong> <?php echo '$' . number_format($producto['precio_venta'], 2); ?></p>
            <p><strong>Categoría:</strong> <?php echo htmlspecialchars($producto['categoria'] ?? 'Sin categoría'); ?></p>
        </div>

        <h2>Historial del Producto</h2>
        <table class="history-table">
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Cantidad Añadida</th>
                <th>Cantidad Retirada</th>
                <th>Cantidad Anterior</th>
                <th>Nota</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($historial)): ?>
                <tr>
                    <td colspan="5">No hay historial para este producto.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($historial as $registro): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($registro['fecha']); ?></td>
                        <td><?php echo htmlspecialchars($registro['cantidad']); ?></td>
                        <td><?php echo htmlspecialchars($registro['cantidad_retirada']); ?></td>
                        <td><?php echo htmlspecialchars($registro['cantidad_actual']); ?></td>
                        <td>
                            <?php echo $registro['editado'] == 1 ? "Editado desde formulario" : ""; ?> <?php echo htmlspecialchars($registro['descripcion']); ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
        </table>
    </div>

    <!-- Modal -->
<div id="editModal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <form action="guardar_cambios.php" method="POST">
            <input type="hidden" name="codigo" value="<?php echo htmlspecialchars($codigo); ?>">

            <label for="nombre">Nombre del Producto:</label>
            <input type="text" name="nombre" id="nombre" value="<?php echo htmlspecialchars($producto['nombre']); ?>" required>


            <label for="cantidad">Nueva Cantidad:</label>
            <input type="number" name="cantidad" id="cantidad" value="<?php echo htmlspecialchars($producto['cantidad']); ?>" required>

            <label for="precio">Nuevo Precio:</label>
            <input type="number" step="0.01" name="precio" id="precio" value="<?php echo htmlspecialchars($producto['precio_venta']); ?>" required>

            <?php
            $queryCategorias = "SELECT id, nombre FROM categorias";
            $stmtCategorias = $conexion->prepare($queryCategorias);
            $stmtCategorias->execute();
            $resultCategorias = $stmtCategorias->get_result();
            $categorias = $resultCategorias->fetch_all(MYSQLI_ASSOC);
            ?>
            <label for="categoria">Categoría:</label>
            <select name="categoria" id="categoria" required>
                <option value="NULL" <?php echo ($producto['categoria'] === NULL ? 'selected' : ''); ?>>Sin categoría</option>
                <?php foreach ($categorias as $categoria): ?>
                    <option value="<?php echo $categoria['id']; ?>" <?php echo ($producto['categoria'] == $categoria['id'] ? 'selected' : ''); ?>>
                        <?php echo htmlspecialchars($categoria['nombre']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit">Guardar Cambios</button>
        </form>
    </div>
</div>

    <script>
        function openModal() {
            document.getElementById("editModal").style.display = "flex";
        }

        function closeModal() {
            document.getElementById("editModal").style.display = "none";
        }

        // Toggle the input field for adding a new category
        function toggleCategoryInput() {
            const categoryInput = document.getElementById("nueva_categoria");
            categoryInput.style.display = categoryInput.style.display === "none" ? "block" : "none";
        }

        // Eliminar categoría
        function deleteCategory() {
            const categoriaSelect = document.getElementById("categoria");
            categoriaSelect.value = ''; // Selecciona la opción vacía (NULL)
        }
    </script>
</body>
</html>