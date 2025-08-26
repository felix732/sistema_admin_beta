<?php
// Validar que `codigo_cobrador` esté definido
if (!isset($_GET['codigo_cobrador'])) {
    die('Error: Código de cobrador no definido');
} else {
    $codigo_cobrador = $_GET['codigo_cobrador'];
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Opciones del Cobrador</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }
        .navbar {
            width: 100%;
            max-width: 800px;
            background-color: #333;
            display: flex;
            justify-content: flex-start;
            align-items: center;
            padding: 10px;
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
        .navbar a i {
            font-size: 20px;
        }
        .cards-container {
            display: flex;
            justify-content: space-around;
            align-items: center;
            width: 100%;
            max-width: 800px;
            gap: 20px;
            flex-wrap: wrap;
        }
        .card {
            background-color: #fff;
            padding: 20px;
            width: 300px;
            text-align: center;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0px 6px 12px rgba(0, 0, 0, 0.2);
        }
        .card i {
            font-size: 40px;
            color: #007BFF;
            margin-bottom: 10px;
        }
        .card h3 {
            font-size: 20px;
            margin: 10px 0;
        }
        .card a {
            text-decoration: none;
            color: #007BFF;
            font-size: 16px;
            font-weight: bold;
            margin-top: 10px;
            display: inline-block;
            transition: color 0.3s;
        }
        .card a:hover {
            color: #0056b3;
        }
    </style>
</head>
<body>


<nav class="navbar">
    <a href="./perfil_cobradores.php?codigo_cobrador=<?php echo $codigo_cobrador; ?>"><i class="bx bx-arrow-back"></i>Atrás</a>
</nav>


<div class="cards-container">
    
    <div class="card">
        <i class="bx bx-user-plus"></i>
        <h3>Crear Nuevo Cliente</h3>
        <a href="./funciones/crear_cliente.php?codigo_cobrador=<?php echo $codigo_cobrador; ?>">Ir a Crear</a>
    </div>

    
    <div class="card">
        <i class="bx bx-map"></i>
        <h3>Crear Ruta</h3>
        <a href="./funciones/ventas.php?codigo_cobrador=<?php echo $codigo_cobrador; ?>">Ir a Crear</a>
    </div>

    
    <div class="card">
        <i class="bx bx-user-check"></i>
        <h3>Clientes Activos</h3>
        <a href="./clientes_activos.php?codigo_cobrador=<?php echo $codigo_cobrador; ?>">Ver Clientes</a>
    </div>
</div>

</body>
</html>
