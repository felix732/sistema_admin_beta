<?php
session_start(); 

include "./conexion.php";

try {
    // Crear la conexión
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("No se puede conectar a la base de datos: " . $e->getMessage());
}

// Verificar si hay una sesión activa para el admin con ID 1
if (!isset($_SESSION['admin_id']) || $_SESSION['admin_id'] != 1) {
    // Si no hay sesión activa, redirigir al usuario a iniciar_sesion.php
    header("Location: iniciar_sesion.php");
    exit;
}

// Obtener las categorías
$queryCategorias = "SELECT * FROM categorias";
$stmtCategorias = $pdo->prepare($queryCategorias);
$stmtCategorias->execute();
$categorias = $stmtCategorias->fetchAll(PDO::FETCH_ASSOC);

// Obtener los productos con la categoría (JOIN)
$queryProductos = "
    SELECT c.*, cat.nombre AS categoria_nombre
    FROM compras c
    LEFT JOIN categorias cat ON c.categoria = cat.id
";
$stmt = $pdo->prepare($queryProductos);
$stmt->execute();
$productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

$total_inversion = 0;
foreach ($productos as $producto) {
    $total_inversion += $producto['precio'];
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Compras</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
    body {
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        min-height: 100vh;
        background: linear-gradient(135deg, #f7f7f7, #ececec);
        font-family: 'Roboto', sans-serif;
    }
    body.night-mode {
    background-color: #121212;
    color: #f5f5f5;
}

body.night-mode .navbar {
    background-color: #333;
    color: #f5f5f5;
}

body.night-mode .navbar a {
    color: #FFF;
}

body.night-mode .navbar a:hover {
    color: #FFF;
    background-color: #FFC107;
}

body.night-mode .container {
    background-color: #1f1f1f;
    color: #f5f5f5;
    box-shadow: none;
}

body.night-mode table {
    background-color: #1f1f1f;
    color: #f5f5f5;
}

body.night-mode thead th {
    background-color: #333;
    color: #FFC107;
}

body.night-mode tbody tr:hover {
    background-color: #333;
}

body.night-mode .add-product-btn {
    background: linear-gradient(90deg, #333, #555);
    color: #fff;
}

body.night-mode .add-product-btn:hover {
    background: #666;
}

body.night-mode input, body.night-mode select {
    background-color: #333;
    color: #f5f5f5;
    border-color: #444;
}


    .navbar {
    position: relative;
    width: 80%;
    background-color: #000;
    display: flex;
    justify-content: space-around;
    align-items: center;
    padding: 10px 0;
    border-radius: 8px;
    margin-bottom: 20px;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
}

.navbar a {
    color: #FFC107; /* Amarillo */
    text-decoration: none;
    font-size: 16px;
    padding: 8px 15px;
    border-radius: 5px;
    transition: all 0.3s;
}

.navbar a:hover {
    background-color: #FFC107;
    color: #000;
}

/* Submenú para Inventario */
.navbar .dropdown {
    position: relative;
    display: inline-block;
}

.navbar .dropdown-content {
    display: none;
    position: absolute;
    background-color: #333; /* Fondo oscuro */
    min-width: 200px;
    transform: translate(0, 20%);
    border-radius: 8px;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
    z-index: 1;
    flex-direction: column;
}

.navbar .dropdown-content a {
    color: #FFC107;
    padding: 8px 15px;
    text-decoration: none;
    display: block;
    font-size: 14px;
    border-bottom: 1px solid #444;
}

.navbar .dropdown-content a:hover {
    background-color: #FFC107;
    color: #000;
}

.navbar .dropdown:hover .dropdown-content {
    display: block; 
}

.navbar .dropdown:hover > a {
    background-color: #FFC107; /* Fondo amarillo */
    color: #000; /* Texto negro */
}

    .container {
        width: 90%;
        max-width: 1200px;
        background-color: #fff;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1);
    }

    h1 {
        text-align: center;
        margin-bottom: 20px;
        color: #333;
        font-weight: bold;
    }

    .add-product-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: 100%;
        max-width: 250px;
        padding: 12px;
        background: linear-gradient(90deg, #FFD700, #FFC107);
        color: #000;
        font-size: 18px;
        border: none;
        border-radius: 50px;
        cursor: pointer;
        margin-bottom: 20px;
        transition: all 0.3s;
    }

    .add-product-btn:hover {
        background: #FFC107;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        border-radius: 10px;
        overflow: hidden;
    }

    thead th {
        background: #FFD700;
        color: #333;
        padding: 15px;
        text-align: left;
        font-size: 16px;
        border-bottom: 2px solid #e6e6e6;
    }

    tbody td {
        padding: 12px;
        border-bottom: 1px solid #ddd;
    }

    tbody tr:hover {
        background: #f9f9f9;
    }

    .action-buttons button {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border: none;
        border-radius: 50%;
        cursor: pointer;
        font-size: 18px;
        transition: all 0.3s;
    }

    .action-buttons button:hover {
        transform: scale(1.1);
    }

    .edit-btn {
        background: #4CAF50;
        color: white;
    }

    .delete-btn {
        background: #f44336;
        color: white;
    }

    .duplicate-btn {
        background: #FF9800;
        color: white;
    }

    .mark-done-btn {
        background: #555;
        color: white;
    }
</style>

</head>
<body>
<nav class="navbar">
<div class="dropdown">
        <a href="./registro_ventas.php"><i class="bx bx-shopping-bag"></i>Ventas</a>
        <div class="dropdown-content">
        <a href="./cobradores.php"><i class="bx bx-group"></i>Cobradores</a>
        </div>
    </div>
    <div class="dropdown">
    <a href="./index.php"><i class="bx bx-cart"></i>Compras</a>
        <div class="dropdown-content">
        <a href="./proveedores.php"><i class="bx bx-user-circle"></i>Proveedores</a>
        </div>
    </div>
        <div class="dropdown">
        <a href="./inventario.php"><i class="bx bx-archive"></i>Inventario</a>
        <div class="dropdown-content">
        <a href="./categorias.php"><i class="bx bx-list-ul"></i>Categorías</a>
        </div>
    </div>
    <a href="javascript:void(0);" onclick="toggleNightMode()" id="night-mode-toggle" title="Modo nocturno">
    <i class="bx bx-moon" style="font-size: 20px; color: #FFF;"></i>
</a>
<a href="cerrar_sesion.php"><i class="bx bx-log-out"></i>Salir</a>
</nav>


        <h1>Gestión de Compras</h1>
    <div class="container">
        <button class="add-product-btn"><i class="bx bx-plus"></i>Agregar Compra</button>
        <div style="text-align: right; font-weight: bold; margin-top: 20px;">
        <div style="text-align: right; margin-bottom: 20px;">
    <input type="text" id="search-input" placeholder="Buscar por Código o Nombre" style="padding: 8px; font-size: 14px; border-radius: 5px; border: 1px solid #ddd;">
</div>
    <p>Total de compra: <span><?php echo '$' . number_format($total_inversion, 2); ?></span></p>

</div>
        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Nombre</th>
                    <th>Cantidad</th>
                    <th>Unidad</th>
                    <th>Categoría</th>
                    <th>Precio de Compra</th>
                    <th>Precio de Venta</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productos as $producto): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($producto['codigo']); ?></td>
                        <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($producto['cantidad']); ?></td>
                        <td><?php echo htmlspecialchars($producto['unidad']); ?></td>
                        <td><?php echo htmlspecialchars($producto['categoria_nombre']); ?></td>
                        <td><?php echo '$' . number_format($producto['precio'], 2); ?></td>
                        <td><?php echo '$' . number_format($producto['precio_venta'], 2); ?></td>
                        <td class="action-buttons">
                            <button class="edit-btn" onclick="editProduct('<?php echo htmlspecialchars($producto['codigo']); ?>', '<?php echo htmlspecialchars($producto['nombre']); ?>', '<?php echo htmlspecialchars($producto['cantidad']); ?>', '<?php echo htmlspecialchars($producto['unidad']); ?>', '<?php echo htmlspecialchars($producto['precio']); ?>')">
                                <i class="bx bx-edit-alt"></i>
                            </button>
                            <button class="delete-btn" onclick="deleteProduct('<?php echo htmlspecialchars($producto['codigo']); ?>')">
                                <i class="bx bx-trash"></i>
                            </button>
                            <button class="duplicate-btn" onclick="duplicateProduct('<?php echo htmlspecialchars($producto['codigo']); ?>', '<?php echo htmlspecialchars($producto['cantidad']); ?>', '<?php echo htmlspecialchars($producto['precio']); ?>')">
                                <i class="bx bx-copy"></i>
                            </button>
                            <button class="mark-done-btn" onclick="markAsDone('<?php echo htmlspecialchars($producto['codigo']); ?>')">
                            <i class="bx bx-check-circle"></i>
                        </button>

                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>


    <div id="addProductModal" style="display:none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.6); align-items: center; justify-content: center;">
    <div style="background-color: #fff; padding: 20px; border-radius: 10px; width: 320px; text-align: center; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);">
        <h2 style="margin-bottom: 15px; font-size: 20px; color: #333;">Agregar Compras</h2>
        <form id="addProductForm" method="POST" autocomplete="off" action="./funciones/agregar_compra.php" enctype="multipart/form-data" style="display: flex; flex-direction: column; gap: 10px;">
            <input type="hidden" name="codigo" id="codigo" value="">

            <label for="nombre" style="text-align: left; font-size: 13px; color: #666;">Nombre del Producto</label>
            <input type="text" name="nombre" id="nombre" required style="padding: 8px; font-size: 14px; border-radius: 5px; border: 1px solid #ddd; outline: none; transition: border-color 0.3s;">

            <div style="display: flex; gap: 10px;">
                <div style="flex: 1;">
                    <label for="cantidad" style="text-align: left; font-size: 13px; color: #666;">Cantidad</label>
                    <input type="number" name="cantidad" id="cantidad" required style="padding: 8px; font-size: 14px; border-radius: 5px; border: 1px solid #ddd; outline: none; transition: border-color 0.3s; width: 70%;">
                </div>
                <div style="flex: 1;">
                <?php
                    $unidades = ['kg', 'g', 'litros', 'ml', 'm', 'cm', 'pieza'];
                    ?>
                    <label for="unidad" style="text-align: left; font-size: 13px; color: #666;">Unidad</label>
                    <select name="unidad" id="unidad" required style="padding: 8px; font-size: 14px; border-radius: 5px; border: 1px solid #ddd; outline: none; transition: border-color 0.3s; width: 70%;">
                        <option value="">Selecciona una unidad</option>
                        <?php foreach ($unidades as $unidad): ?>
                            <option value="<?php echo htmlspecialchars($unidad); ?>"><?php echo htmlspecialchars($unidad); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <label for="categoria" style="text-align: left; font-size: 13px; color: #666;">Categoría</label>
<select name="categoria" id="categoria" required style="padding: 8px; font-size: 14px; border-radius: 5px; border: 1px solid #ddd; outline: none; transition: border-color 0.3s;">
    <option value="">Selecciona una categoría</option>
    <?php foreach ($categorias as $categoria): ?>
        <option value="<?php echo htmlspecialchars($categoria['id']); ?>">
            <?php echo htmlspecialchars($categoria['nombre']); ?>
        </option>
    <?php endforeach; ?>
</select>

            <label for="precio" style="text-align: left; font-size: 13px; color: #666;">Precio de Compra</label>
            <input type="number" step="0.01" name="precio" id="precio" required style="padding: 8px; font-size: 14px; border-radius: 5px; border: 1px solid #ddd; outline: none; transition: border-color 0.3s;">

            <label for="precio_venta" style="text-align: left; font-size: 13px; color: #666;">Precio de Venta</label>
            <input type="number" step="0.01" name="precio_venta" id="precio_venta" required style="padding: 8px; font-size: 14px; border-radius: 5px; border: 1px solid #ddd; outline: none; transition: border-color 0.3s;">
            <div style="display: flex; justify-content: space-between; gap: 10px;">
                <button type="submit" style="padding: 8px 15px; font-size: 14px; background-color: #4CAF50; color: white; border: none; border-radius: 5px; cursor: pointer; transition: background-color 0.3s;">Agregar</button>
                <button type="button" onclick="closeModal()" style="padding: 8px 15px; font-size: 14px; background-color: #f44336; color: white; border: none; border-radius: 5px; cursor: pointer; transition: background-color 0.3s;">Cancelar</button>
            </div>
        </form>
    </div>
</div>





<script>
    // Función para abrir el modal
    document.querySelector('.add-product-btn').addEventListener('click', () => {
        document.getElementById('codigo').value = generarCodigo();
        document.getElementById('addProductModal').style.display = 'flex';
    });

    // Función para cerrar el modal
    function closeModal() {
        document.getElementById('addProductModal').style.display = 'none';
    }

    // Función para generar un código aleatorio de 4 dígitos y 3 letras mayúsculas
    function generarCodigo() {
        const letras = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        const numeros = Math.floor(1000 + Math.random() * 9000); // Genera 4 dígitos
        const letra1 = letras.charAt(Math.floor(Math.random() * letras.length));
        const letra2 = letras.charAt(Math.floor(Math.random() * letras.length));
        const letra3 = letras.charAt(Math.floor(Math.random() * letras.length));
        return `${numeros}${letra1}${letra2}${letra3}`;
    }

    // Función para abrir el modal de edición y cargar los datos
function editProduct(codigo, nombre, cantidad, precio) {
    // Abre el modal
    document.getElementById('addProductModal').style.display = 'flex';

    // Llena los campos del formulario con los datos del producto
    document.getElementById('codigo').value = codigo;
    document.getElementById('nombre').value = nombre;
    document.getElementById('cantidad').value = cantidad;
    document.getElementById('precio').value = precio;

    // Cambiar el título del modal a "Editar Producto"
    document.querySelector('#editProductModal h2').textContent = 'Editar Producto';
    document.querySelector('#editProductForm button[type="submit"]').textContent = 'Actualizar';
}

// Función para eliminar un producto
function deleteProduct(codigo) {
    if (confirm("¿Estás seguro de que quieres eliminar este producto?-Si va hacerlo hay riesgo de duplicado del mismo producto ya que el codigo es UNICO. Se recomienda que no tenga este producto en INVENTARIO si va a eliminar.")) {
        // Redirige a un archivo PHP para eliminar el producto
        window.location.href = `./funciones/eliminar_compra.php?codigo=${codigo}`;
    }
}
function markAsDone(codigo) {
    if (confirm("¿Estás seguro de que quieres enviar esta compra al inventario?")) {
        // Redirige a un archivo PHP que maneja el envío al inventario
        window.location.href = `./funciones/enviar_inventario.php?codigo=${codigo}`;
    }
}


// Función para duplicar cantidad e inversión
function duplicateProduct(codigo, cantidad, precio) {
    // Convierte a números los valores actuales de cantidad y precio y los duplica
    let nuevaCantidad = parseInt(cantidad) * 2;
    let nuevaInversion = parseFloat(precio) * 2;

    // Confirmación de duplicado
    if (confirm("¿Deseas duplicar la cantidad e inversión de este producto?")) {
        // Enviar los datos actualizados a un archivo PHP para actualizar la base de datos
        window.location.href = `./funciones/duplicar_compra.php?codigo=${codigo}&cantidad=${nuevaCantidad}&precio=${nuevaInversion}`;
    }
}
document.getElementById('search-input').addEventListener('input', function() {
    const searchQuery = this.value.trim();
    if (searchQuery.length > 0) {
        searchProducts(searchQuery);
    } else {
        // Si el campo de búsqueda está vacío, recargar los productos
        loadProducts();
    }
});

function searchProducts(query) {
    const xhr = new XMLHttpRequest();
    xhr.open('GET', './funciones/search_compras.php?query=' + encodeURIComponent(query), true);
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            // Actualizar la tabla con los resultados
            document.querySelector('tbody').innerHTML = xhr.responseText;
        }
    };
    xhr.send();
}

function loadProducts() {
    // Función para cargar los productos completos (si es necesario)
    const xhr = new XMLHttpRequest();
    xhr.open('GET', './funciones/load_compras.php', true);
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            // Actualizar la tabla con todos los productos
            document.querySelector('tbody').innerHTML = xhr.responseText;
        }
    };
    xhr.send();
}
// Función para alternar entre modo nocturno y claro
function toggleNightMode() {
    document.body.classList.toggle('night-mode');

    // Cambia el icono entre luna y sol
    const icon = document.getElementById('night-mode-toggle').querySelector('i');
    if (document.body.classList.contains('night-mode')) {
        icon.classList.replace('bx-moon', 'bx-sun');
        icon.style.color = '#FFC107';
    } else {
        icon.classList.replace('bx-sun', 'bx-moon');
        icon.style.color = '#FFF';
    }
}

// Almacena el modo seleccionado en el almacenamiento local
window.addEventListener('load', () => {
    if (localStorage.getItem('nightMode') === 'enabled') {
        document.body.classList.add('night-mode');
        document.getElementById('night-mode-toggle').querySelector('i').classList.replace('bx-moon', 'bx-sun');
    }
});

document.body.addEventListener('classlistchange', () => {
    localStorage.setItem('nightMode', document.body.classList.contains('night-mode') ? 'enabled' : 'disabled');
});

</script>

</body>
</html>
