<?php
// Conexión a la base de datos
include "./conexion.php";

// Consulta para obtener únicamente las ventas activas
$query = "
    SELECT 
        v.codigo_cliente, 
        c.nombre AS nombre_cliente, 
        c.apellido AS apellido_cliente, 
        c.ruta, 
        co.nombre AS nombre_cobrador, 
        co.apellido AS apellido_cobrador 
    FROM ventas v
    JOIN clientes c ON v.codigo_cliente = c.codigo
    JOIN cobradores co ON v.codigo_vendedor = co.codigo_cobrador
    WHERE v.resta = 0
";
$result = $conexion->query($query);

// Verificar si se obtuvieron datos
if (!$result) {
    die("Error en la consulta: " . $conexion->error);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <title>Ventas Canceladas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
            padding: 20px;
        }
        .card {
    display: flex;
    align-items: center;
    width: 320px;
    background: linear-gradient(90deg, #FFD700, #FFC107);
    padding: 15px;
    border-radius: 10px;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
    transition: all 0.3s ease;
}
.card:hover {
    transform: scale(1.05);
    box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.3);
}
        .card .image {
            width: 70px;
            height: 70px;
            background-color: #7f7f7f;
            border-radius: 10px;
            margin-right: 15px;
        }
        .card .details {
            flex-grow: 1;
            font-size: 14px;
        }
        .card .details div {
            margin: 5px 0;
        }
        .card .details button {
            background: #4CAF50;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
        }
        .card .details button a {
            color: white;
            text-decoration: none;
        }
        .navbar {
            max-width: 100%;
            width: 90%;
            position: relative;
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
            color: #FFC107;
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
        .navbar .dropdown {
            position: relative;
            display: inline-block;
        }
        .navbar .dropdown-content {
            display: none;
            position: absolute;
            background-color: #333;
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
            background-color: #FFC107;
            color: #000;
        }
    </style>
</head>
<body>
<?php if ($result->num_rows === 0): ?>
    <p>No hay ventas activas en este momento.</p>
<?php endif; ?>
<nav class="navbar">
<div class="dropdown">
        <a href="./registro_ventas.php"><i class="bx bx-shopping-bag"></i>Ventas</a>
</nav>
    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="card">
            <div class="image"></div>
            <div class="details">
                <div>Nombre y Apellido: <?php echo htmlspecialchars($row['nombre_cliente'] . " " . $row['apellido_cliente']); ?></div>
                <div>Cobrador: <?php echo htmlspecialchars($row['nombre_cobrador'] . " " . $row['apellido_cobrador']); ?></div>
                <div>Ruta: <?php echo htmlspecialchars($row['ruta']); ?></div>
                <button>
                    <a href="./perfil_cliente.php?codigo_cliente=<?php echo htmlspecialchars($row['codigo_cliente']); ?>">Detalles</a>
                </button>
            </div>
        </div>
    <?php endwhile; ?>
</body>
</html>
