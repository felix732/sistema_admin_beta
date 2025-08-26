<?php
session_start(); 
include "./conexion.php";
try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("No se puede conectar a la base de datos: " . $e->getMessage());
}
if (!isset($_SESSION['admin_id']) || $_SESSION['admin_id'] != 1) {
    // Si no hay sesión activa, redirigir al usuario a iniciar_sesion.php
    header("Location: iniciar_sesion.php");
    exit;
}
$inventarioProductos = [];
$total_inversion = 0;

// Obtener el término de búsqueda (si existe)
$query = isset($_GET['query']) ? $_GET['query'] : '';

// Modificar la consulta para filtrar por nombre o código
try {
    $queryInventario = "SELECT * FROM inventario WHERE nombre LIKE :query OR codigo LIKE :query";
    $stmtInventario = $pdo->prepare($queryInventario);
    $stmtInventario->bindValue(':query', '%' . $query . '%');
    $stmtInventario->execute();
    $inventarioProductos = $stmtInventario->fetchAll(PDO::FETCH_ASSOC);

    foreach ($inventarioProductos as $producto) {
        $total_inversion += $producto['precio_venta'];
    }
} catch (PDOException $e) {
    echo "Error al obtener datos de inventario: " . $e->getMessage();
}
$queryCategorias = "SELECT * FROM categorias";
$stmtCategorias = $pdo->prepare($queryCategorias);
$stmtCategorias->execute();
$categorias = $stmtCategorias->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Inventario</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
    
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }


    body {
        background-color: var(--background-color);
        color: var(--text-color);
        display: flex;
        flex-direction: column;
        align-items: center;
        min-height: 100vh;
    }

    :root {
        --background-color: #f7f7f7;
        --text-color: #333;
        --card-bg: #fff;
        --navbar-bg: #000;
        --navbar-link: #FFC107;
        --navbar-hover: #FFC107;
        --action-hover: rgba(0, 0, 0, 0.1);
    }
    [data-theme="dark"] {
        --background-color: #121212;
        --text-color: #e0e0e0;
        --card-bg: #1e1e1e;
        --navbar-bg: #333;
        --navbar-link: #fff;
        --navbar-hover: #bb86fc;
        --action-hover: rgba(255, 255, 255, 0.1);
    }

    .navbar {
        width: 80%;
        display: flex;
        transform: translate(0, 20%);
        justify-content: space-around;
        align-items: center;
        padding: 10px 0;
        background-color: var(--navbar-bg);
        border-radius: 8px;
        margin-bottom: 20px;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
    }

    .navbar a {
        color: var(--navbar-link);
        text-decoration: none;
        font-size: 16px;
        padding: 8px 15px;
        border-radius: 5px;
        transition: all 0.3s;
    }

    .navbar a:hover {
        background-color: var(--navbar-hover);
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
    display: block; /* Muestra el submenú al pasar el cursor */
}

.navbar .dropdown:hover > a {
    background-color: #FFC107; /* Fondo amarillo */
    color: #000; /* Texto negro */
}

    .container {
        width: 90%;
        transform: translate(0, 10%);
        max-width: 1000px;
        padding: 20px;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 20px;
    }

    .product-card {
        background-color: var(--card-bg);
        border-radius: 10px;
        padding: 20px;
        text-align: center;
        transition: transform 0.3s, background-color 0.3s;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
    }


    .product-card:hover {
        transform: translateY(-5px);
    }


    .product-card h3 {
        font-size: 20px;
        margin-bottom: 10px;
        color: #333;
    }

    .product-info {
        font-size: 14px;
        color: #666;
    }

    .product-info span {
        font-weight: bold;
        color: #333;
    }

    .action-icons {
    display: flex;
    justify-content: center;
    gap: 10px;
    margin-top: 15px;
}

.action-icons a {
    color: var(--text-color);
    text-decoration: none;
    font-size: 1.2em;
    padding: 8px;
    border-radius: 50%;
    transition: background-color 0.3s, color 0.3s;
}

.action-icons a:hover {
    background-color: var(--action-hover);
    color: var(--navbar-hover);
}

.edit-icon {
    color: #4CAF50;
}

.delete-icon {
    color: #F44336;
}
    .withdraw-icon {
        background-color: #2196F3; /* Azul para retirar */
    }

    /* Modal */
    #retirarCantidadModal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0, 0, 0, 0.6);
        align-items: center;
        justify-content: center;
        z-index: 10;
    }

    #retirarCantidadModal .modal-content {
        background-color: #fff;
        padding: 30px;
        border-radius: 10px;
        width: 400px;
        text-align: center;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    #retirarCantidadModal h2 {
        margin-bottom: 20px;
        font-size: 24px;
        color: #333;
    }

    #retirarCantidadModal label {
        display: block;
        text-align: left;
        font-size: 14px;
        color: #666;
        margin-bottom: 5px;
    }

    #retirarCantidadModal input {
        width: 100%;
        padding: 10px;
        font-size: 16px;
        border-radius: 5px;
        border: 1px solid #ddd;
        outline: none;
        transition: border-color 0.3s;
        margin-bottom: 15px;
    }

    .modal-buttons {
        display: flex;
        justify-content: space-between;
        gap: 15px;
    }

    .modal-buttons button {
        padding: 10px 20px;
        font-size: 16px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        transition: background-color 0.3s;
    }

    .save-button {
        background-color: #FFC107; /* Amarillo */
        color: #000;
    }

    .cancel-button {
        background-color: #FF5252; /* Rojo */
        color: white;
    }
    #themeToggle {
        position: fixed;
        top: 20px;
        right: 20px;
        transform: translate(-400%, -30%);
        padding: 10px 15px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        background-color: var(--navbar-link);
        color: var(--navbar-bg);
        transition: all 0.3s;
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
    <button id="themeToggle"><i class="bx bx-moon" style="font-size: 20px; color: #FFF;"></i></button>
        <div class="dropdown">
        <a href="./inventario.php"><i class="bx bx-archive"></i>Inventario</a>
        <div class="dropdown-content">
        <a href="./categorias.php"><i class="bx bx-list-ul"></i>Categorías</a>
        </div>
    </div>
    <a href="cerrar_sesion.php"><i class="bx bx-log-out"></i>Salir</a>
</nav>

    <h1 style="transform: translate(10%, 50%);">Inventario</h1>
   
    <form method="GET" action="inventario.php" style="margin-bottom: 20px;">
    <input type="text" name="query" placeholder="Buscar por código o nombre" value="<?php echo htmlspecialchars($query); ?>" style="padding: 10px; font-size: 16px; border-radius: 5px; width: 300px; transform: translate(15%, 60%);">
    <button type="submit" style="padding: 10px; background-color: #FFC107; color: #000; border-radius: 5px; border: none; cursor: pointer; transform: translate(70%, 70%);">Buscar</button>
</form>
<div class="container">
    <?php foreach ($inventarioProductos as $producto): ?>
        <div class="product-card">
            <h3><?php echo htmlspecialchars($producto['nombre']); ?></h3>
            <p>Código: <?php echo htmlspecialchars($producto['codigo'] ?? 'No asignado'); ?></p>
            <p>Cantidad: <?php echo htmlspecialchars($producto['cantidad']); ?></p>
            <p>Precio: <?php echo isset($producto['precio_venta']) ? '$' . number_format($producto['precio_venta'], 2) : 'No asignado'; ?></p>
            
            <div class="action-icons">
                <!-- Editar producto -->
                <a href="./funciones/editar_producto.php?codigo=<?php echo $producto['codigo']; ?>" class="edit-icon">
                    <i class="bx bx-pencil"></i>
                </a>

                <!-- Retirar producto -->
                <!--<a href="javascript:void(0);" onclick="openRetirarModal('<?php echo $producto['codigo']; ?>', '<?php echo $producto['cantidad']; ?>')" class="delete-icon">
                    <i class="bx bx-minus"></i>
                </a>-->

                <!-- Eliminar producto -->
                <a href="funciones/eliminar_producto.php?codigo=<?php echo $producto['codigo']; ?>" onclick="return confirm('¿Estás seguro de eliminar este producto?')" class="delete-icon">
                    <i class="bx bx-trash"></i>
                </a>
            </div>
        </div>
    <?php endforeach; ?>
</div>
       
    </div>
           <!-- Modal para retirar cantidad -->
<div id="retirarCantidadModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.6); align-items: center; justify-content: center;">
    <div class="modal-content">
        <h2>Retirar Cantidad</h2>
        <form action="funciones/retirar_cantidad.php" method="POST">
            <label for="modalCantidad">Cantidad a Retirar:</label>
            <input type="number" name="cantidad_retirada" id="modalCantidad" required min="1">
            <input type="hidden" name="codigo" id="retirarCodigo">
            <input type="hidden" name="cantidad_actual" id="cantidadActual">
            <div class="modal-buttons">
                <button type="submit" class="save-button">Retirar</button>
                <button type="button" class="cancel-button" onclick="closeRetirarModal()">Cancelar</button>
            </div>
        </form>
    </div>
    
</div>

<script>
    // Función para abrir el modal
    function openRetirarModal(codigo, cantidadActual) {
        // Asignar valores a los campos ocultos del modal
        document.getElementById('retirarCodigo').value = codigo;
        document.getElementById('cantidadActual').value = cantidadActual;
        // Mostrar el modal
        document.getElementById('retirarCantidadModal').style.display = 'flex';
    }

    // Función para cerrar el modal
    function closeRetirarModal() {
        // Ocultar el modal
        document.getElementById('retirarCantidadModal').style.display = 'none';
    }
    document.addEventListener('DOMContentLoaded', () => {
        const body = document.body;
        const themeToggle = document.getElementById('themeToggle');
        const savedTheme = localStorage.getItem('theme') || 'light';

        body.setAttribute('data-theme', savedTheme);
        themeToggle.textContent = savedTheme === 'dark' ? '🌞' : '🌙';

        themeToggle.addEventListener('click', () => {
            const currentTheme = body.getAttribute('data-theme');
            const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
            body.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            themeToggle.textContent = newTheme === 'dark' ? '🌞' : '🌙';
        });
    });
</script>

</body>
</html>
