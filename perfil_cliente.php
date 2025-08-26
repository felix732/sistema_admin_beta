<?php
// Conexión a la base de datos
include "./conexion.php";

// Validar que `codigo_cliente` esté definido
if (!isset($_GET['codigo_cliente'])) {
    die('Error: Código de cliente no definido');
} else {
    $codigo_cliente = $_GET['codigo_cliente'];
}

// Consultar los datos del cliente
$queryCliente = "SELECT nombre, apellido, ruta, calle, numero_casa, otro_numero_telefono, numero_telefono, descripcion, barrio, vendedor, fecha 
                 FROM clientes WHERE codigo = ?";
$stmtCliente = $conexion->prepare($queryCliente);
$stmtCliente->bind_param("s", $codigo_cliente);
$stmtCliente->execute();
$resultCliente = $stmtCliente->get_result();
$cliente = $resultCliente->fetch_assoc();

if (!$cliente) {
    die('Error: Cliente no encontrado');
}

$queryRegistros = "SELECT fecha, producto, precio, cantidad, abono, resta 
                   FROM ventas WHERE codigo_cliente = ?";
$stmtRegistros = $conexion->prepare($queryRegistros);
$stmtRegistros->bind_param("s", $codigo_cliente);
$stmtRegistros->execute();
$resultRegistros = $stmtRegistros->get_result();

// Consultar los productos disponibles
$queryProductos = "SELECT DISTINCT producto, precio, cantidad FROM ventas";
$resultProductos = $conexion->query($queryProductos);

// Convertir los productos a un array para usarlo en JavaScript
$productos = [];
while ($row = $resultProductos->fetch_assoc()) {
    $productos[] = $row;
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil del Cliente</title>
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
            color: #343a40;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            width: 90%;
            max-width: 1200px;
        }
        h1 {
            text-align: center;
            font-size: 24px;
            color: #007bff;
            margin-bottom: 20px;
        }
        .details {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 20px;
            row-gap: 15px;
        }
        .details div {
            width: 50%;
            padding: 5px 10px;
        }
        .details label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
            color: #495057;
        }
        .details span {
            display: block;
            font-size: 14px;
            color: #6c757d;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #ffffff;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e9ecef;
        }
        th {
            background-color: #f1f3f5;
            color: #495057;
        }
        tr:hover {
            background-color: #f8f9fa;
        }
        .btn-back, button {
            display: inline-block;
            padding: 10px 20px;
            margin-top: 20px;
            font-size: 14px;
            color: #ffffff;
            background-color: #007bff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            text-align: center;
        }
        .btn-back:hover, button:hover {
            background-color: #0056b3;
        }
        button {
            margin-right: 10px;
        }
        @media (max-width: 600px) {
            .details div {
                width: 100%;
            }
            h1 {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Perfil del Cliente</h1>
        <div class="details">
    <table style="width: 100%; border-collapse: collapse;">
        <tbody>
            <tr>
                <td><label>Nombre:</label> <?php echo htmlspecialchars($cliente['nombre']); ?></td>
                <td><label>Apellido:</label> <?php echo htmlspecialchars($cliente['apellido']); ?></td>
            </tr>
            <tr>
                <td><label>Ruta:</label> <?php echo htmlspecialchars($cliente['ruta']); ?></td>
                <td><label>Calle:</label> <?php echo htmlspecialchars($cliente['calle']); ?></td>
            </tr>
            <tr>
                <td><label>Número de Casa:</label> <?php echo htmlspecialchars($cliente['numero_casa']); ?></td>
                <td>
                    <label>Teléfonos:</label>
                    <ul style="list-style-type: none; margin: 0; padding: 0;">
                        <?php if (!empty($cliente['numero_telefono'])): ?>
                            <li>Celular: <?php echo htmlspecialchars($cliente['numero_telefono']); ?></li>
                        <?php endif; ?>
                        <?php if (!empty($cliente['otro_numero_telefono'])): ?>
                            <li>Fijo: <?php echo htmlspecialchars($cliente['otro_numero_telefono']); ?></li>
                        <?php endif; ?>
                    </ul>
                </td>
            </tr>
            <tr>
                <td><label>Barrio:</label> <?php echo htmlspecialchars($cliente['barrio']); ?></td>
                <td><label>Vendedor:</label> <?php echo htmlspecialchars($cliente['vendedor']); ?></td>
            </tr>
            <tr>
                <td><label>Fecha de Registro:</label> <?php echo htmlspecialchars($cliente['fecha']); ?></td>
                <td><label>Descripción:</label> <?php echo htmlspecialchars($cliente['descripcion']); ?></td>
            </tr>
        </tbody>
    </table>
</div>


        <h2>Registros Asociados</h2>
        <form action="./funciones/guardar_registros.php" method="POST">
            <input type="hidden" name="codigo_cliente" value="<?php echo htmlspecialchars($codigo_cliente); ?>">
            <table id="tabla-registros">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Producto</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Abono</th>
                        <th>Resta</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($resultRegistros->num_rows > 0): ?>
                        <?php while ($registro = $resultRegistros->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($registro['fecha']); ?></td>
                                <td><?php echo htmlspecialchars($registro['producto']); ?></td>
                                <td><?php echo htmlspecialchars($registro['precio']); ?></td>
                                <td><?php echo htmlspecialchars($registro['cantidad']); ?></td>
                                <td><?php echo htmlspecialchars($registro['abono']); ?></td>
                                <td><?php echo htmlspecialchars($registro['resta']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" style="text-align: center;">No hay registros asociados</td>
                        </tr>
                    <?php endif; ?>
                    
                </tbody>
            </table>
        </form>
        <a href="registro_ventas.php" class="btn-back">Volver a la lista de clientes</a>
    </div>

    <script>
        function agregarFila() {
    const table = document.querySelector("#tabla-registros tbody");
    const newRow = `
        <tr>
            <td><input type="date" name="fecha[]"></td>
            <td>
        <select name="producto[]" onchange="autocompletarProducto(this)">
            <option value="">Seleccione un producto</option>
            <?php foreach ($productos as $producto): ?>
                <option value="<?php echo htmlspecialchars($producto['producto']); ?>">
                    <?php echo htmlspecialchars($producto['producto']); ?>
                </option>
            <?php endforeach; ?>
        </select>
    </td>
            <td><input type="number" step="0.01" name="precio[]"></td>
            <td><input type="number" name="cantidad[]"></td>
            <td><input type="number" step="0.01" name="abono[]"></td>
            <td><input type="number" step="0.01" name="resta[]"></td>
        </tr>`;
    table.insertAdjacentHTML("beforeend", newRow);
}
const productosData = <?php echo json_encode($productos); ?>;

function agregarFila() {
    const table = document.querySelector("#tabla-registros tbody");
    const newRow = document.createElement('tr');
    newRow.innerHTML = `
        <td><input type="date" name="fecha[]"></td>
        <td>
            <select name="producto[]" onchange="autocompletarProducto(this)">
                <option value="">Seleccione un producto</option>
                <?php foreach ($productos as $producto): ?>
                    <option value="<?php echo htmlspecialchars($producto['producto']); ?>">
                        <?php echo htmlspecialchars($producto['producto']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </td>
        <td><input type="number" step="0.01" name="precio[]" oninput="calcularResta(this)"></td>
        <td><input type="number" name="cantidad[]"></td>
        <td><input type="number" step="0.01" name="abono[]" oninput="calcularResta(this)"></td>
        <td><input type="number" step="0.01" name="resta[]" readonly></td>
    `;
    table.appendChild(newRow);
}

function calcularResta(inputElement) {
    const fila = inputElement.closest('tr');
    const precio = parseFloat(fila.querySelector('input[name="precio[]"]').value) || 0;
    const abono = parseFloat(fila.querySelector('input[name="abono[]"]').value) || 0;

    // Calcular resta como (precio - abono)
    fila.querySelector('input[name="resta[]"]').value = (precio - abono).toFixed(2);
}

function autocompletarProducto(selectElement) {
    const productoSeleccionado = selectElement.value;
    const fila = selectElement.closest('tr');

    const producto = productosData.find(p => p.producto === productoSeleccionado);

    if (producto) {
        fila.querySelector('input[name="precio[]"]').value = producto.precio;
        fila.querySelector('input[name="cantidad[]"]').value = producto.cantidad;
    } else {
        fila.querySelector('input[name="precio[]"]').value = '';
        fila.querySelector('input[name="cantidad[]"]').value = '';
    }

    calcularResta(fila.querySelector('input[name="abono[]"]'));
}


document.addEventListener('change', event => {
    if (event.target.name === 'producto[]') {
        evitarDuplicados(event.target);
    }
});
document.querySelector('form').addEventListener('submit', event => {
    const filas = document.querySelectorAll('#tabla-registros tbody tr');
    let esValido = true;

    filas.forEach(fila => {
        const inputs = fila.querySelectorAll('input, select');
        inputs.forEach(input => {
            if (input.name && !input.value) {
                esValido = false;
                input.style.borderColor = 'red';
            } else {
                input.style.borderColor = '';
            }
        });
    });

    if (!esValido) {
        event.preventDefault();
        alert('Por favor, complete todos los campos obligatorios.');
    }
});

    </script>
</body>
</html>

