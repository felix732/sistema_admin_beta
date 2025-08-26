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
    <title>Registro de Cliente</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .card-container {
            transform: translate(-40%, 0);
            width: 800px;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);
        }
        .card-header {
            text-align: center;
            font-weight: bold;
            font-size: 18px;
            margin-bottom: 20px;
        }
        .details {
            display: grid;
            grid-template-columns: 1fr;
            gap: 10px;
            margin-bottom: 20px;
        }
        .details div {
            font-size: 14px;
        }
        .input-line {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .input-line input {
            width: 100%;
            border: none;
            border-bottom: 1px solid #000;
            outline: none;
            padding: 5px 0;
            font-size: 14px;
        }
        .btn-container {
            text-align: center;
            margin-top: 20px;
        }
        .btn-submit {
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .btn-submit:hover {
            background-color: #218838;
        }
        .navbar {
            width: 50%;
            max-width: 800px;
            background-color: #333;
            display: flex;
            justify-content: flex-start;
            align-items: center;
            padding: 10px;
            transform: translate(60%, -545%);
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
    </style>
</head>
<body>
<nav class="navbar">
    <a href="../clientes_opcion.php?codigo_cobrador=<?php echo $codigo_cobrador; ?>"><i class="bx bx-arrow-back"></i>Atrás</a>
</nav>
    <div class="card-container">
        <div class="card-header">Registro de Cliente</div>
        
        <form action="procesar_registro_cliente.php" method="POST">
            <input type="hidden" name="codigo_cobrador" value="<?php echo $codigo_cobrador; ?>">


            <div class="details">
                <div class="input-line">
                    <label for="nombre">Nombre:</label>
                    <input type="text" id="nombre" name="nombre" required>
                </div>
                <div class="input-line">
                    <label for="apellido">Apellido:</label>
                    <input type="text" id="apellido" name="apellido" required>
                </div>
                <div class="input-line">
                    <label for="calle">Ruta:</label>
                    <input type="text" id="calle" name="ruta" required>
                </div>
                <div class="input-line">
                    <label for="calle">Calle:</label>
                    <input type="text" id="calle" name="calle" required>
                </div>
                <div class="input-line">
                    <label for="numero_casa">Número de Casa/Edificio:</label>
                    <input type="text" id="numero_casa" name="numero_casa" required>
                </div>
                <div class="input-line">
                    <label for="numero_telefono">Número de Teléfono:</label>
                    <input type="text" id="numero_telefono" name="numero_telefono">
                </div>
                <div class="input-line">
                    <label for="otro_numero_telefono">Otro Número de Teléfono:</label>
                    <input type="text" id="otro_numero_telefono" name="otro_numero_telefono">
                </div>
                <div class="input-line">
                    <label for="descripcion">Descripción:</label>
                    <input type="text" id="descripcion" name="descripcion" required>
                </div>
                <div class="input-line">
                    <label for="vendedor">Vendedor:</label>
                    <input type="text" id="vendedor" name="vendedor" required>
                </div>
                <div class="input-line">
                    <label for="barrio">Barrio:</label>
                    <input type="text" id="barrio" name="barrio">
                </div>
                <div class="input-line">
                    <label for="fecha">Fecha:</label>
                    <input type="date" id="fecha" name="fecha" required>
                </div>
            </div>
            
            <div class="btn-container">
                <button type="submit" class="btn-submit">Registrar Cliente</button>
            </div>
        </form>
    </div>
</body>
</html>
