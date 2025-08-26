<?php
include "./conexion.php";

// Obtener el código del cobrador desde la URL o alguna variable previa
$codigo_cobrador = isset($_GET['codigo_cobrador']) ? $_GET['codigo_cobrador'] : 1; // Asume un código predeterminado si no se pasa

// Consultar los detalles del cobrador (nombre, apellido, etc.)
$queryCobrador = "SELECT nombre, apellido FROM cobradores WHERE codigo_cobrador = ?";
$stmtCobrador = $conexion->prepare($queryCobrador);
$stmtCobrador->bind_param("s", $codigo_cobrador);
$stmtCobrador->execute();
$resultCobrador = $stmtCobrador->get_result();
$cobrador = $resultCobrador->fetch_assoc();

$queryResumenVentas = "
    SELECT 
        COUNT(*) AS total_ventas,
        SUM(v.precio) AS total_mercancia,
        SUM(v.abono) AS total_abonos,
        SUM(v.resta) AS total_resta,
        SUM(v.cuentas_altas) AS total_cuentas_altas,
        SUM(v.cuentas_activas) AS total_cuentas_activas,
        SUM(v.cuentas_canceladas) AS total_cuentas_canceladas,
        SUM(v.cuentas_nuevas) AS total_cuentas_nuevas
    FROM ventas v
    WHERE v.codigo_vendedor = ?";
$stmtResumenVentas = $conexion->prepare($queryResumenVentas);
$stmtResumenVentas->bind_param("s", $codigo_cobrador);
$stmtResumenVentas->execute();
$resultResumenVentas = $stmtResumenVentas->get_result();
$resumen = $resultResumenVentas->fetch_assoc();

$saldo = $resumen['total_abonos'] - $resumen['total_resta'];

$queryVentasPorFecha = "
    SELECT 
        v.fecha,
        COUNT(*) AS total_ventas,
        SUM(v.precio) AS total_mercancia,
        SUM(v.abono) AS total_abonos,
        SUM(v.resta) AS total_resta,
        SUM(v.cuentas_altas) AS total_cuentas_altas,
        SUM(v.cuentas_activas) AS total_cuentas_activas,
        SUM(v.cuentas_canceladas) AS total_cuentas_canceladas,
        SUM(v.cuentas_nuevas) AS total_cuentas_nuevas
    FROM ventas v
    WHERE v.codigo_vendedor = ?
    GROUP BY v.fecha
    ORDER BY v.fecha ASC";

$stmtVentasPorFecha = $conexion->prepare($queryVentasPorFecha);
$stmtVentasPorFecha->bind_param("s", $codigo_cobrador);
$stmtVentasPorFecha->execute();
$resultVentasPorFecha = $stmtVentasPorFecha->get_result();
$ventasPorFecha = $resultVentasPorFecha->fetch_all(MYSQLI_ASSOC);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resumen de Ventas - Cobrador</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
        }
        .product-details, .sales-table {
            margin-bottom: 20px;
            padding: 20px;
            border-radius: 10px;
            background-color: #f9f9f9;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
        }
        th {
            background-color: #f4f4f4;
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
        .icon-create {
            display: inline-flex;
            align-items: center;
            margin-left: 10px;
            font-size: 16px;
            color: #007BFF;
            text-decoration: none;
            cursor: pointer;
        }
        .icon-create:hover {
            color: #0056b3;
        }
        .icon-create i {
            margin-right: 5px;
            font-size: 20px;
        }
    </style>
</head>
<body>
<nav class="navbar">
        <a href="./cobradores.php"><i class="bx bx-archive"></i>Atras</a>
    </nav>
<div class="container">
    <!-- Información del Cobrador -->
    <div class="product-details">
        <h2>Detalles del Cobrador
        <a href="./clientes_opcion.php?codigo_cobrador=<?php echo $codigo_cobrador; ?>" class="icon-create">
                <i class="bx bx-plus-circle"></i> Crear Ventas
            </a>
        </h2>
        <p><strong>Nombre:</strong> <?php echo htmlspecialchars($cobrador['nombre']); ?> <?php echo htmlspecialchars($cobrador['apellido']); ?></p>
    </div>

    <div class="sales-table">
    <h2>Resumen de Ventas
    <a href="./consulta.php?codigo_cobrador=<?php echo $codigo_cobrador; ?>" class="icon-create">
                <i class="bx bx-plus-circle"></i> Consultar Ventas
            </a>
    </h2>
    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Total Ventas</th>
                <th>Total Mercancía</th>
                <th>Cuentas Altas</th>
                <th>Cuentas Activas</th>
                <th>Cuentas Canceladas</th>
                <th>Cuentas Nuevas</th>
                <th>Total Abonos</th>
                <th>Total Restas</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ventasPorFecha as $venta): ?>
            <?php 
                // Calcular el saldo específico para esta fecha
                $saldoPorFecha = $venta['total_abonos'] - $venta['total_resta'];
            ?>
            <tr>
                <td><?php echo htmlspecialchars($venta['fecha']); ?></td>
                <td><?php echo $venta['total_ventas']; ?></td>
                <td>$<?php echo number_format($venta['total_mercancia'], 2); ?></td>
                <td><?php echo $venta['total_cuentas_altas']; ?></td>
                <td><?php echo $venta['total_cuentas_activas']; ?></td>
                <td><?php echo $venta['total_cuentas_canceladas']; ?></td>
                <td><?php echo $venta['total_cuentas_nuevas']; ?></td>
                <td>$<?php echo number_format($venta['total_abonos'], 2); ?></td>
                <td>$<?php echo number_format($venta['total_resta'], 2); ?></td>
                <td>$<?php echo number_format($saldoPorFecha, 2); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>



</div>

</body>
</html>
