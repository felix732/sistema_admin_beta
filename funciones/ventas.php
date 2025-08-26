<?php
// Conexión a la base de datos
include "../conexion.php";

// Validar que `codigo_cobrador` esté definido
if (!isset($_GET['codigo_cobrador'])) {
    die('Error: Código de cobrador no definido');
} else {
    $codigo_cobrador = $_GET['codigo_cobrador'];
}

// Consultar el nombre y apellido del cobrador
$queryCobrador = "SELECT nombre, apellido FROM cobradores WHERE codigo_cobrador = ?";
$stmtCobrador = $conexion->prepare($queryCobrador);
$stmtCobrador->bind_param("s", $codigo_cobrador);
$stmtCobrador->execute();
$resultCobrador = $stmtCobrador->get_result();
$cobrador = $resultCobrador->fetch_assoc();

// Consultar los clientes
$queryClientes = "SELECT id, codigo, nombre, apellido FROM clientes";
$resultClientes = $conexion->query($queryClientes);

// Consultar los productos de la tabla inventario
$queryProductos = "SELECT id, codigo, nombre FROM inventario";
$resultProductos = $conexion->query($queryProductos);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarjeta de Cliente</title>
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
            width: 1300px;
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
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
        }
        .details div {
            font-size: 14px;
            display: flex;
            flex-direction: column;
        }
        .details input {
            padding: 8px;
            font-size: 14px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .table-container {
            margin-top: 10px;
            
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
    border: 1px solid #ddd;
    text-align: center;
    padding: 4px; /* Reducir el padding */
    font-size: 12px; /* Reducir el tamaño de la fuente */
}

th {
    background-color: #f4f4f4;
    font-weight: bold;
    font-size: 13px; /* Tamaño ligeramente más grande para el encabezado */
}
        .signature {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            font-size: 14px;
        }
        .select-container {
            margin-bottom: 20px;
        }
        button {
            padding: 10px 15px;
            font-size: 14px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #218838;
        }
    </style>
   <script>
    // Función para autocompletar los datos del cliente
    function autocompletarCliente() {
        var select = document.getElementById('cliente');
        var clienteId = select.value;
        
        if (clienteId) {
            var xhr = new XMLHttpRequest();
            xhr.open("GET", "get_cliente_data.php?id_cliente=" + clienteId, true);
            xhr.onload = function() {
                if (xhr.status === 200) {
                    var cliente = JSON.parse(xhr.responseText);
                    document.getElementById('ruta').value = cliente.ruta || '';
                    document.getElementById('calle').value = cliente.calle || '';
                    document.getElementById('numero_casa').value = cliente.numero_casa || '';
                    document.getElementById('telefono_fijo').value = cliente.otro_numero_telefono || ''; 
                    document.getElementById('telefono_celular').value = cliente.numero_telefono || ''; 
                    document.getElementById('descripcion').value = cliente.descripcion || '';
                    document.getElementById('barrio').value = cliente.barrio || '';
                    document.getElementById('vendedor').value = cliente.vendedor || '';
                    document.getElementById('fecha').value = cliente.fecha || '';
                }
            };
            xhr.send();
        }
    }

    // Función para obtener el precio del producto seleccionado
    function obtenerPrecioProducto(select, precioInput) {
        var productoId = select.value;
        if (productoId) {
            var xhr = new XMLHttpRequest();
            xhr.open("GET", "get_precio_producto.php?producto_id=" + productoId, true);
            xhr.onload = function() {
                if (xhr.status === 200) {
                    var respuesta = JSON.parse(xhr.responseText);
                    precioInput.value = respuesta.precio || ''; // Asignar el precio
                }
            };
            xhr.send();
        } else {
            precioInput.value = ''; // Vaciar el campo si no hay selección
        }
    }
</script>
</head>
<body>
    <div class="card-container">
        <div class="card-header">COMERCIALIZADORA
        <a href="../clientes_opcion.php?codigo_cobrador=<?php echo $codigo_cobrador; ?>"><i class="bx bx-arrow-back"></i>Atrás</a>
        </div>

        <!-- Formulario -->
        <form action="procesar_registro_venta.php" method="POST">
            <!-- Cobrador -->
            <input type="hidden" name="codigo_cobrador" value="<?php echo $codigo_cobrador; ?>">

            <!-- Campo oculto para la descripción dinámica -->
            <input type="hidden" name="descripcion" id="descripcion" value="Cantidad retirada por <?php echo $cobrador['nombre'] . ' ' . $cobrador['apellido']; ?>">

            <div class="details">
                <div class="select-container">
                    <label for="cliente">Cliente:</label>
                     <select id="cliente" name="cliente" onchange="autocompletarCliente()">
                        <option value="">Seleccione un Cliente</option>
                        <?php while ($cliente = $resultClientes->fetch_assoc()): ?>
                            <option value="<?php echo $cliente['codigo']; ?>">
                                <?php echo $cliente['nombre'] . ' ' . $cliente['apellido']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div>
                    <label for="calle">Ruta:</label>
                    <input type="text" id="ruta" name="ruta" readonly>
                </div>
                <div>
                    <label for="calle">Calle:</label>
                    <input type="text" id="calle" name="calle" readonly>
                </div>
                <div>
                    <label for="numero_casa">No:</label>
                    <input type="text" id="numero_casa" name="numero_casa" readonly>
                </div>
                <div>
                    <label for="telefono_fijo">Teléfono fijo:</label>
                    <input type="text" id="telefono_fijo" name="telefono_fijo" readonly>
                </div>
                <div>
                    <label for="telefono_celular">Celular:</label>
                    <input type="text" id="telefono_celular" name="telefono_celular" readonly>
                </div>
                <div>
                    <label for="descripcion">Descripción:</label>
                    <input type="text" id="descripcion" name="descripcion" disabled>
                </div>
                <div>
                    <label for="barrio">Barrio:</label>
                    <input type="text" id="barrio" name="barrio" readonly>
                </div>
                <div>
                    <label for="vendedor">Vendedor:</label>
                    <input type="text" id="vendedor" name="vendedor" readonly>
                </div>
                <div>
                    <label for="fecha">Fecha:</label>
                    <input type="date" id="fecha" name="fecha" readonly>
                </div>
                <div>
                    <label for="cobrador">Cobrador:</label>
                    <input type="text" id="cobrador" value="<?php echo $cobrador['nombre'] . ' ' . $cobrador['apellido']; ?>" disabled>
                </div>
            </div>
            <div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Producto</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Total</th>
                <th>Abono</th>
                <th>Resta</th>
            </tr>
        </thead>
        <tbody>
            <?php for ($i = 0; $i < 11; $i++): ?>
                <tr>
                    <td><input type="date" name="fecha_producto[]"></td>
                    <td>
                        <select name="producto[]" onchange="obtenerPrecioProducto(this, this.parentElement.nextElementSibling.firstElementChild)">
                            <option value="">Seleccione un Producto</option>
                            <?php
                            $resultProductos->data_seek(0);
                            while ($producto = $resultProductos->fetch_assoc()):
                            ?>
                                <option value="<?php echo $producto['codigo']; ?>">
                                    <?php echo $producto['nombre']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </td>
                    <td><input type="text" name="precio[]" placeholder="$" readonly></td>
                    <td><input type="number" name="cantidad[]" min="0" oninput="calcularTotal(this)"></td>
                    <td><input type="text" name="total[]" readonly></td>
                    <td><input type="text" name="abono[]"></td>
                    <td><input type="text" name="resta[]"></td>
                </tr>
            <?php endfor; ?>
        </tbody>
    </table>
</div>
            <div class="btn-container" style="text-align: center; margin-top: 20px;">
                <button type="submit" class="btn-submit">Registrar Venta</button>
            </div>
        </form>
    </div>
    <script>
          function calcularTotal(inputCantidad) {
        const row = inputCantidad.closest('tr'); // Obtener la fila actual
        const precioInput = row.querySelector('input[name="precio[]"]'); // Campo de precio
        const totalInput = row.querySelector('input[name="total[]"]'); // Campo de total

        const precio = parseFloat(precioInput.value) || 0; // Asegurarse de que el precio sea numérico
        const cantidad = parseInt(inputCantidad.value) || 0; // Asegurarse de que la cantidad sea numérica

        totalInput.value = (precio * cantidad).toFixed(2); // Calcular y asignar el total
    }
    </script>
</body>
</html>
