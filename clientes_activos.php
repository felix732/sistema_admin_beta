<?php
// Conexión a la base de datos
include "./conexion.php";

// Validar que codigo_cobrador esté definido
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


// Consultar los clientes que tienen ventas asociadas con el código de cobrador
$queryClientes = "
SELECT DISTINCT c.id, c.codigo, c.nombre, c.apellido
FROM clientes c
INNER JOIN ventas v ON c.codigo = v.codigo_cliente
WHERE v.codigo_vendedor = ?";
$stmtClientes = $conexion->prepare($queryClientes);
$stmtClientes->bind_param("s", $codigo_cobrador);
$stmtClientes->execute();
$resultClientes = $stmtClientes->get_result();


?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <title>Tarjeta de Cliente</title>
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            background-color: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .navbar {
            width: 100%;
            max-width: 1150px;
            background-color: #007bff;
            display: flex;
            justify-content: flex-start;
            align-items: center;
            padding: 10px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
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
            background-color: #0056b3;
        }

        .navbar a i {
            font-size: 20px;
        }

        .card-container {
            width: 100%;
            max-width: 1200px;
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .card-header {
            text-align: center;
            font-weight: bold;
            font-size: 24px;
            margin-bottom: 20px;
            color: #343a40;
        }

        .details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .details div {
            font-size: 14px;
            display: flex;
            flex-direction: column;
        }

        .details label {
            margin-bottom: 8px;
            font-weight: 500;
            color: #495057;
        }

        .details select,
        .details input {
            padding: 10px;
            font-size: 14px;
            border-radius: 5px;
            border: 1px solid #ced4da;
            transition: border-color 0.3s;
        }

        .details input:focus,
        .details select:focus {
            border-color: #007bff;
            outline: none;
        }

        .table-container {
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th, td {
            border: 1px solid #dee2e6;
            text-align: center;
            padding: 8px;
        }

        th {
            background-color: #f8f9fa;
            font-weight: 500;
        }

        .btn-container {
            text-align: center;
            margin-top: 20px;
        }

        button {
            padding: 12px 20px;
            font-size: 16px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #218838;
        }

        .btn-add {
            margin: 10px 0;
            background-color: #007bff;
            border-radius: 5px;
        }

        button.btn-add:hover {
            background-color: #0056b3;
        }
        .search-container input {
        width: 50%;
        padding: 10px;
        font-size: 14px;
        border-radius: 5px;
        border: 1px solid #ced4da;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        transition: border-color 0.3s;
    }
    .search-container input:focus {
        border-color: #007bff;
        outline: none;
    }
    </style>
   <script>
        // Función para autocompletar datos del cliente
        function autocompletarCliente() {
            const select = document.getElementById('selectCliente');
            const clienteId = select.value;

            if (clienteId) {
                fetch(`./funciones/get_cliente_data.php?id_cliente=${clienteId}`)
                    .then(response => response.json())
                    .then(cliente => {
                        document.getElementById('ruta').value = cliente.ruta || '';
                        document.getElementById('calle').value = cliente.calle || '';
                        document.getElementById('numero_casa').value = cliente.numero_casa || '';
                        document.getElementById('telefono_fijo').value = cliente.otro_numero_telefono || '';
                        document.getElementById('telefono_celular').value = cliente.numero_telefono || '';
                        document.getElementById('descripcion').value = cliente.descripcion || '';
                        document.getElementById('barrio').value = cliente.barrio || '';
                        document.getElementById('vendedor').value = cliente.vendedor || '';
                        document.getElementById('fecha').value = cliente.fecha || '';
                    })
                    .catch(error => console.error('Error al cargar datos del cliente:', error));
            }
        }

        // Función para obtener el precio del producto
        function obtenerPrecioProducto(select, precioInput) {
            const productoNombre = select.value;

            if (productoNombre) {
                fetch(`./funciones/get_precioo_producto.php?producto_nombre=${encodeURIComponent(productoNombre)}`)
                    .then(response => response.json())
                    .then(data => {
                        precioInput.value = data.precio || '';
                    })
                    .catch(error => console.error('Error al obtener el precio del producto:', error));
            } else {
                precioInput.value = '';
            }
        }

        // Función para calcular total y resta
        function calcularTotalYRestar(row) {
            const precio = parseFloat(row.querySelector('input[name="precio[]"]').value) || 0;
            const cantidad = parseFloat(row.querySelector('input[name="cantidad[]"]').value) || 0;
            const abono = parseFloat(row.querySelector('input[name="abono[]"]').value) || 0;

            const total = precio * cantidad;
            const resta = total - abono;

            row.querySelector('input[name="total[]"]').value = total.toFixed(2);
            row.querySelector('input[name="resta[]"]').value = resta.toFixed(2);
        }

        // Función para agregar una nueva fila a la tabla
        function agregarFila() {
            const tbody = document.querySelector('#tablaVentas tbody');
            const nuevaFila = document.createElement('tr');

            nuevaFila.innerHTML = `
                <td><input type="date" name="fecha[]" required></td>
                <td>
                    <select name="producto[]" onchange="obtenerPrecioProducto(this, this.closest('tr').querySelector('input[name=\'precio[]\']))" required>
                        <option value="">Seleccione un Producto</option>
                        <?php
                        $resultProductos->data_seek(0);
                        while ($producto = $resultProductos->fetch_assoc()):
                        ?>
                            <option value="<?php echo htmlspecialchars($producto['nombre']); ?>">
                                <?php echo htmlspecialchars($producto['nombre']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </td>
                <td><input type="text" name="precio[]" readonly></td>
                <td><input type="number" name="cantidad[]" oninput="calcularTotalYRestar(this.closest('tr'))" required></td>
                <td><input type="number" name="abono[]" oninput="calcularTotalYRestar(this.closest('tr'))" required></td>
                <td><input type="text" name="resta[]" readonly></td>
            `;

            tbody.appendChild(nuevaFila);
        }

        // Cargar ventas del cliente seleccionado
        document.getElementById('selectCliente').addEventListener('change', function() {
            autocompletarCliente();

            const clienteId = this.value;
            if (clienteId) {
                fetch(`./funciones/cargar_ventas.php?codigo_cliente=${clienteId}`)
                    .then(response => response.json())
                    .then(ventas => {
                        const tbody = document.querySelector('#tablaVentas tbody');
                        tbody.innerHTML = '';

                        ventas.forEach(venta => {
                            const fila = `
                                <tr>
                                    <td>${venta.fecha}</td>
                                    <td>${venta.producto}</td>
                                    <td>${venta.precio}</td>
                                    <td>${venta.cantidad}</td>
                                    <td>${venta.abono}</td>
                                    <td>${venta.resta}</td>
                                </tr>
                            `;
                            tbody.innerHTML += fila;
                        });
                    })
                    .catch(error => console.error('Error al cargar ventas:', error));
            }
        });
    </script>
</head>
<body>
    <div class="card-container">
    <nav class="navbar">
    <a href="./clientes_opcion.php?codigo_cobrador=<?php echo $codigo_cobrador; ?>"><i class="bx bx-arrow-back"></i>Atrás</a>
</nav>

        <!-- Formulario -->
        <form action="./funciones/procesar_registroo_venta.php" method="POST">
            <!-- Cobrador -->
            <input type="hidden" name="codigo_cobrador" value="<?php echo $codigo_cobrador; ?>">

            <!-- Campo oculto para la descripción dinámica -->
            <input type="hidden" name="descripcion" id="descripcion" value="Cantidad retirada por <?php echo $cobrador['nombre'] . ' ' . $cobrador['apellido']; ?>">

            <div class="details">
            <div>
    <label for="selectCliente">Seleccione un Cliente:</label>
    <select id="selectCliente" name="codigo_cliente">
        <option value="">Seleccione...</option>
        <?php while ($cliente = $resultClientes->fetch_assoc()): ?>
            <option value="<?php echo $cliente['codigo']; ?>">
                <?php echo htmlspecialchars($cliente['nombre'] . ' ' . $cliente['apellido']); ?>
            </option>
        <?php endwhile; ?>
    </select>
</div>
<div>
                    <label for="cobrador">Cobrador:</label>
                    <input type="text" id="cobrador" value="<?php echo $cobrador['nombre'] . ' ' . $cobrador['apellido']; ?>" disabled>
                </div>
            </div>
            <div class="table-container">
    <h2>Registrar Nueva Venta
    <div class="search-container" style="text-align: center; margin: 20px 0;">
    <input type="text" id="buscarProducto" placeholder="Buscar producto..." oninput="buscarProductoEnTabla()">
</div>
    <div style="text-align: center; margin-top: 10px;">
        <button type="button" onclick="agregarFila()">Agregar Fila</button>
    </div>
    </h2>
    <table id="tablaVentas">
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
        <!-- Las filas de la tabla se cargarán dinámicamente aquí -->
    </tbody>
</table>
</div>
            <div class="btn-container" style="text-align: center; margin-top: 20px;">
                <button type="submit" class="btn-submit">Registrar Venta</button>
            </div>
        </form>
    </div>
    <script>
    // Función para calcular el total basado en la cantidad y el precio
    function calcularTotal(inputCantidad) {
        const row = inputCantidad.closest('tr');
        const precioInput = row.querySelector('input[name="precio[]"]');
        const totalInput = row.querySelector('input[name="total[]"]');
        const restaInput = row.querySelector('input[name="resta[]"]');

        const precio = parseFloat(precioInput.value) || 0;
        const cantidad = parseInt(inputCantidad.value) || 0;

        const total = precio * cantidad;
        totalInput.value = total.toFixed(2);
        restaInput.value = total.toFixed(2); // Inicialmente igual al total
    }

    // Función para calcular el monto restante
    function calcularResta(row) {
        const precio = parseFloat(row.querySelector('input[name="precio[]"]').value) || 0;
        const cantidad = parseFloat(row.querySelector('input[name="cantidad[]"]').value) || 0;
        const abono = parseFloat(row.querySelector('input[name="abono[]"]').value) || 0;

        const total = precio * cantidad;
        const resta = total - abono;

        row.querySelector('input[name="total[]"]').value = total.toFixed(2);
        row.querySelector('input[name="resta[]"]').value = resta.toFixed(2);
    }

    // Función para agregar una nueva fila a la tabla
    function agregarFila() {
        const tbody = document.querySelector('#tablaVentas tbody');
        const nuevaFila = document.createElement('tr');

        nuevaFila.innerHTML = `
            <td><input type="date" name="fecha[]" required></td>
            <td>
                <select name="producto[]" onchange="obtenerPrecioProducto(this, this.closest('tr').querySelector('input[name=\\'precio[]\\']'))" required>
                    <option value="">Seleccione un Producto</option>
                    <?php
                    $resultProductos->data_seek(0); 
                    while ($producto = $resultProductos->fetch_assoc()):
                    ?>
                        <option value="<?php echo htmlspecialchars($producto['nombre']); ?>">
                            <?php echo htmlspecialchars($producto['nombre']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </td>
            <td><input type="text" name="precio[]" readonly></td>
            <td><input type="number" name="cantidad[]" oninput="calcularResta(this.closest('tr'))" required></td>
            <td><input type="number" name="abono[]" oninput="calcularResta(this.closest('tr'))" required></td>
            <td><input type="text" name="resta[]"></td>
        `;

        tbody.appendChild(nuevaFila);
    }

    // Cargar ventas cuando cambia el cliente seleccionado
    document.getElementById('selectCliente').addEventListener('change', function() {
        const clienteCodigo = this.value;

        if (clienteCodigo) {
            fetch(`./funciones/cargar_ventas.php?codigo_cliente=${clienteCodigo}`)
                .then(response => response.json())
                .then(ventas => {
                    const tbody = document.querySelector('#tablaVentas tbody');
                    tbody.innerHTML = '';

                    if (ventas.length > 0) {
                        ventas.forEach(venta => {
                            const fila = `
                                <tr>
                                    <td>${venta.fecha}</td>
                                    <td>${venta.producto}</td>
                                    <td>${venta.precio}</td>
                                    <td>${venta.cantidad}</td>
                                    <td>${venta.abono}</td>
                                    <td>${venta.resta}</td>
                                </tr>
                            `;
                            tbody.innerHTML += fila;
                        });
                    } else {
                        tbody.innerHTML = '<tr><td colspan="6">No se encontraron ventas para este cliente</td></tr>';
                    }
                })
                .catch(error => {
                    console.error('Error al cargar las ventas:', error);
                });
        } else {
            const tbody = document.querySelector('#tablaVentas tbody');
            tbody.innerHTML = '<tr><td colspan="6">Seleccione un cliente para ver las ventas</td></tr>';
        }
    });
    function buscarProductoEnTabla() {
        const input = document.getElementById('buscarProducto');
        const filtro = input.value.toLowerCase(); // Texto en minúsculas para comparar
        const filas = document.querySelectorAll('#tablaVentas tbody tr');

        filas.forEach(fila => {
            const columnaProducto = fila.children[1]; // Columna del producto
            if (columnaProducto) {
                const textoProducto = columnaProducto.textContent || columnaProducto.innerText;
                if (textoProducto.toLowerCase().includes(filtro)) {
                    fila.style.display = ''; // Mostrar la fila
                } else {
                    fila.style.display = 'none'; // Ocultar la fila
                }
            }
        });
    }
</script>

</body>
</html>