<?php
    include "./conexion.php";
    try {
        // Crear la conexión
        $pdo = new PDO("mysql:host=$host;dbname=$db", $user);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("No se puede conectar a la base de datos: " . $e->getMessage());
    }
    $query = "SELECT * FROM compras WHERE comprado = 1";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $total_inversion = 0;
    foreach ($productos as $producto) {
        $total_inversion += $producto['precio']; 
    }
    if (isset($_GET['mensaje']) && $_GET['mensaje'] == 'exito') {
        echo "<script>alert('Los productos se han enviado al inventario exitosamente');</script>";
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
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            min-height: 100vh;
            background-color: #f7f7f7;
        }

        /* Estilos del menú de navegación */
        .navbar {
            width: 100%;
            max-width: 1200px;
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

        .container {
            width: 90%;
            max-width: 700px;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        h1 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        .mark-done-btn {
            background-color: #f44336; /* Color rojo */
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            padding: 8px 15px;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: background-color 0.3s;
        }

        .mark-done-btn:hover {
            background-color: #e53935;
        }

        .mark-done-btn i {
            font-size: 20px;
        }
        .realizadaa{
           background-color: #555;
           border-radius: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            background-color: #FFD700;
            color: #333;
            padding: 10px;
            text-align: left;
        }

        tbody td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        /* Estilo para los botones y contenedor de acciones */
        .action-buttons {
            display: flex;
            gap: 10px;
        }
    </style>
</head>
<body>
<nav class="navbar">
    <a href="calculadora.php"><i class="bx bx-calculator"></i>Calculadora</a>
    <a href="#ventas"><i class="bx bx-shopping-bag"></i>Ventas</a>
    <div class="pendiente">
        <a href="./index.php"><i class="bx bx-cart"></i>Compras</a>
    </div>
    <a href="./compras_realizadas.php"><i class="bx bx-check-circle"></i>Compras Hechas</a>
    <a href="./inventario.php"><i class="bx bx-archive"></i>Inventario</a>
    <a href="./proveedores.php"><i class="bx bx-user-circle"></i>Proveedores</a>
    <a href="./categorias.php"><i class="bx bx-list-ul"></i>Categorías</a>
    <a href="./cobradores.php"><i class="bx bx-group"></i>Cobradores</a>
    <a href="#salir"><i class="bx bx-log-out"></i>Salir</a>
</nav>

    <h1>Gestión de Compras - Realizadas</h1>
    <div class="container">
        <table>
            <thead>
                <tr>
                    <th>Código</th>
                    <th>Nombre del Producto</th>
                    <th>Cantidad</th>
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
                        <td><?php echo '$' . number_format($producto['precio'], 2); ?></td>
                        <td><?php echo '$' . number_format($producto['precio_venta'], 2); ?></td>
                        <td class="action-buttons">
    <button class="mark-done-btn" onclick="markAsPending('<?php echo htmlspecialchars($producto['codigo']); ?>', this)">
        <i class="bx bx-x"></i>
    </button>
    <a href="./funciones/enviar_inventario.php?codigo=<?php echo htmlspecialchars($producto['codigo']); ?>" class="mark-done-btn" onclick="return confirm('¿Estás seguro de que quieres enviar este producto al inventario?')">
        <i class="bx bx-transfer-alt"></i> Enviar al Inventario
    </a>
</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div style="text-align: right; font-weight: bold; margin-top: 20px;">
            <p>Total invertido: <span><?php echo '$' . number_format($total_inversion, 2); ?></span></p>
        </div>
    </div>
    <script>
        // Función para cambiar el estado de la compra a pendiente
        function markAsPending(codigo, button) {
            if (confirm("¿Estás seguro de que quieres marcar esta compra como pendiente nuevamente?")) {
                // Aquí puedes realizar una solicitud al servidor para actualizar el estado
                window.location.href = `./funciones/marcar_pendiente.php?codigo=${codigo}`;

                // Cambiar el ícono y el color del botón
                button.innerHTML = '<i class="bx bx-check-circle"></i>'; // Cambia a ícono de check
                button.style.backgroundColor = "#4CAF50"; // Cambia a color verde
            }
        }
    </script>
</body>
</html>
