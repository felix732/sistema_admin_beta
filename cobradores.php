<?php
include './conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        $nombre = $_POST['nombre'];
        $apellido = $_POST['apellido'];
        $codigo_cobrador = str_pad(rand(0, 9999999), 7, '0', STR_PAD_LEFT);
        $dia_cobro = $_POST['dia_cobro'];

        // Agregar un nuevo cobrador
        if ($_POST['action'] === 'add_cobrador') {
            // Verificar si ya existe un cobrador con el mismo día de cobro
            $query_check = "SELECT COUNT(*) FROM cobradores WHERE dia_cobro = ?";
            $stmt_check = $conexion->prepare($query_check);
            $stmt_check->bind_param("s", $dia_cobro);
            $stmt_check->execute();
            $stmt_check->bind_result($count);
            $stmt_check->fetch();
            $stmt_check->close();

            if ($count > 0) {
                // El cobrador ya existe para el día, pero igual agregamos
                $query = "INSERT INTO cobradores (codigo_cobrador, nombre, apellido, dia_cobro) VALUES (?, ?, ?, ?)";
                $stmt = $conexion->prepare($query);
                $stmt->bind_param("ssss", $codigo_cobrador, $nombre, $apellido, $dia_cobro);
                $mensaje = $stmt->execute() ? "Cobrador agregado correctamente." : "Error al agregar el cobrador.";
            } else {
                // Agregar nuevo cobrador sin ningún problema
                $query = "INSERT INTO cobradores (codigo_cobrador, nombre, apellido, dia_cobro) VALUES (?, ?, ?, ?)";
                $stmt = $conexion->prepare($query);
                $stmt->bind_param("ssss", $codigo_cobrador, $nombre, $apellido, $dia_cobro);
                $mensaje = $stmt->execute() ? "Cobrador agregado correctamente." : "Error al agregar el cobrador.";
            }

            // Redirigir a la misma página para reiniciar la URL
            header("Location: cobradores.php");
            exit();
        }

        // Editar un cobrador existente
        if ($_POST['action'] === 'edit_cobrador') {
            $id = $_POST['id'];
            $query = "UPDATE cobradores SET nombre = ?, apellido = ?, dia_cobro = ? WHERE id = ?";
            $stmt = $conexion->prepare($query);
            $stmt->bind_param("sssi", $nombre, $apellido, $dia_cobro, $id);
            $mensaje = $stmt->execute() ? "Cobrador editado correctamente." : "Error al editar el cobrador.";
        }
    }
}


if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    // Verificar si el cobrador tiene ventas pendientes
    $query_check_ventas = "SELECT COUNT(*) FROM ventas WHERE codigo_vendedor = ? AND resta > 0";
    $stmt_check_ventas = $conexion->prepare($query_check_ventas);
    $stmt_check_ventas->bind_param("i", $id);
    $stmt_check_ventas->execute();
    $stmt_check_ventas->bind_result($ventas_pendientes);
    $stmt_check_ventas->fetch();
    $stmt_check_ventas->close();

    if ($ventas_pendientes > 0) {
        // Si tiene ventas pendientes, mostrar un mensaje en un alert y no eliminar
        echo "<script>alert('Este Cobrador tiene ventas pendientes'); window.location.href = 'cobradores.php';</script>";
    } else {
        // Si no tiene ventas pendientes, eliminar el cobrador
        $query = "DELETE FROM cobradores WHERE id = ?";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        header("Location: cobradores.php?status=deleted");
        exit();
    }
}

$search_query = '';
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search_term = $_GET['search'];
    $search_query = "WHERE nombre LIKE ? OR apellido LIKE ? OR codigo_cobrador LIKE ?";
}

$query = "SELECT * FROM cobradores " . $search_query . " ORDER BY FIELD(dia_cobro, 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo')";
$stmt = $conexion->prepare($query);
if ($search_query) {
    $search_term = "%" . $search_term . "%";
    $stmt->bind_param("sss", $search_term, $search_term, $search_term);
}


$stmt->execute();
$result = $stmt->get_result();
$cobradores = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

// Agrupar los cobradores por día de cobro
$cobradores_por_dia = [];
foreach ($cobradores as $cobrador) {
    $cobradores_por_dia[$cobrador['dia_cobro']][] = $cobrador;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Cobradores</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
        /* Agregar estilos existentes aquí */
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f9fafc;
        }

        h1 {
            text-align: center;
            margin: 20px 0;
            color: #333;
        }

        .navbar {
    max-width: 50%;
    position: relative;
    background-color: #000; 
    display: flex;
    transform: translate(50%, 10%);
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
    display: block; /* Muestra el submenú al pasar el cursor */
}

.navbar .dropdown:hover > a {
    background-color: #FFC107; /* Fondo amarillo */
    color: #000; /* Texto negro */
}


        .btn-add {
            display: block;
            margin: 20px auto;
            background-color: #FFC107;
            color: #000;
            padding: 12px 20px;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-add:hover {
            background-color: #000;
            color: #FFC107;
            transform: translateY(-3px);
        }

        .semana-container {
            display: flex;
            justify-content: space-between;
            margin: 20px 0;
            gap: 10px;
            flex-wrap: wrap;
        }

        .dia-column {
            width: 13%;
            background-color: #f9fafc;
            border: 1px solid #ccc;
            border-radius: 10px;
            padding: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            box-sizing: border-box;
        }

        .dia-title {
            text-align: center;
            font-weight: bold;
            margin-bottom: 10px;
            font-size: 16px;
            color: #333;
        }

        .cobrador-card-container {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .cobrador-card {
            background-color: white;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.2s;
            box-sizing: border-box;
        }

        .cobrador-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.2);
        }

        .cobrador-card h3 {
            color: #333;
            font-size: 18px;
            margin: 0;
        }

        .cobrador-card p {
            font-size: 14px;
            color: #555;
            margin: 10px 0;
        }

        .actions {
            display: flex;
            justify-content: space-around;
            margin-top: 15px;
        }

        .actions button {
            background-color: #f1f1f1;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            padding: 8px 12px;
            font-size: 14px;
            transition: background-color 0.3s;
        }

        .actions button:hover {
            background-color: #ddd;
        }

        .actions button.btn-edit {
            background-color: #4CAF50;
            color: white;
        }

        .actions button.btn-delete {
            background-color: #dc3545;
            color: white;
        }

        .actions button.assign {
            background-color: #17a2b8;
            color: white;
        }

        .actions button i {
            margin-right: 8px;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 10px;
            width: 350px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            animation: fadeIn 0.3s ease-out;
        }

        .modal-content h2 {
            margin-top: 0;
            color: #333;
            text-align: center;
        }

        .modal-content input {
            width: 100%;
            padding: 10px;
            margin: 15px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .modal-content select {
            width: 100%;
            padding: 10px;
            margin: 15px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .modal-content button {
            width: 48%;
            padding: 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.3s;
        }

        .modal-content .btn-submit {
            background-color: #4CAF50;
            color: white;
        }

        .modal-content .btn-cancel {
            background-color: #dc3545;
            color: white;
        }

        .modal-content .btn-submit:hover {
            background-color: #45a049;
        }

        .modal-content .btn-cancel:hover {
            background-color: #c82333;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>
</head>
<body>
<nav class="navbar">
    <a href="./registro_ventas.php"><i class="bx bx-shopping-bag"></i>Ventas</a>
</nav>

    <h1>Gestión de Cobradores</h1>
    <div class="search-container" style="text-align: center; margin-bottom: 20px;">
        <button class="btn-add" onclick="openModal('add')">Agregar Cobrador</button>
        <form action="" method="GET">
        <input type="text" name="search" placeholder="Buscar cobrador..." value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>" style="padding: 8px; font-size: 16px; width: 300px; border-radius: 5px; border: 1px solid #ccc;">
        <button type="submit" style="padding: 8px 12px; font-size: 16px; background-color: #FFC107; border: none; border-radius: 5px; cursor: pointer;">Buscar</button>
        </form>
    </div>

    <div class="semana-container">
    <?php foreach (['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'] as $dia): ?>
        <div class="dia-column">
            <div class="dia-title"><?php echo $dia; ?></div>
            <div class="cobrador-card-container">
                <?php if (isset($cobradores_por_dia[$dia])): ?>
                    <?php foreach ($cobradores_por_dia[$dia] as $cobrador): ?>
                        <div class="cobrador-card">
                            <h3><?php echo htmlspecialchars($cobrador['nombre']) . " " . htmlspecialchars($cobrador['apellido']); ?></h3>
                            <p>Código: <?php echo htmlspecialchars($cobrador['codigo_cobrador']); ?></p>
                            <div class="actions">
                                <button class="btn-edit" onclick="openModal('edit', <?php echo $cobrador['id']; ?>)"><i class="bx bx-edit"></i></button>
                                <a href="?delete=<?php echo $cobrador['id']; ?>" class="btn-delete" onclick="return confirm('¿Seguro que deseas eliminar este cobrador?')"><i class="bx bx-trash"></i></a>
                                <button class="assign" onclick="redirectToPerfilCobrador('<?php echo $cobrador['codigo_cobrador']; ?>')">
    <i class="bx bx-map"></i>
</button>

                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
    </div>

    <div id="modal" class="modal">
        <div class="modal-content">
            <h2 id="modal-title">Agregar Cobrador</h2>
            <form action="" method="POST" autocomplete="off">
                <input type="hidden" name="action" id="action">
                <input type="hidden" name="id" id="id">
                <input type="text" name="nombre" id="nombre" placeholder="Nombre" required>
                <input type="text" name="apellido" id="apellido" placeholder="Apellido" required>
                <select name="dia_cobro" id="dia_cobro" required>
                    <option value="">Seleccione un día</option>
                    <?php foreach (['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo'] as $dia): ?>
                        <option value="<?php echo $dia; ?>"><?php echo $dia; ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn-submit">Guardar</button>
                <button type="button" class="btn-cancel" onclick="closeModal()">Cancelar</button>
            </form>
        </div>
    </div>


    <script>
        function openModal(action, id = null) {
            document.getElementById('modal').style.display = 'flex';
            if (action === 'add') {
                document.getElementById('modal-title').textContent = 'Agregar Cobrador';
                document.getElementById('action').value = 'add_cobrador';
                clearModal();
            } else if (action === 'edit' && id) {
                document.getElementById('modal-title').textContent = 'Editar Cobrador';
                document.getElementById('action').value = 'edit_cobrador';
                document.getElementById('id').value = id;
                
                // Cargar datos del cobrador para editar
                fetchCobradorData(id);
            }
        }

        function fetchCobradorData(id) {
            fetch('./funciones/get_cobrador.php?id=' + id)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('nombre').value = data.nombre;
                    document.getElementById('apellido').value = data.apellido;
                    document.getElementById('dia_cobro').value = data.dia_cobro;
                })
                .catch(error => console.error('Error al cargar los datos:', error));
        }

        function closeModal() {
            document.getElementById('modal').style.display = 'none';
        }

        function clearModal() {
            document.getElementById('codigo_cobrador').value = '';
            document.getElementById('nombre').value = '';
            document.getElementById('apellido').value = '';
            document.getElementById('dia_cobro').value = '';
        }
        document.getElementById('dia_cobro').addEventListener('change', function() {
            const dia = this.value;
            const fechaInput = document.getElementById('fecha_cobro');
            const today = new Date();
            const diaSemana = today.getDay();  

            let diasValidos = [];
            switch(dia) {
                case 'Lunes': diasValidos = [1]; break;
                case 'Martes': diasValidos = [2]; break;
                case 'Miércoles': diasValidos = [3]; break;
                case 'Jueves': diasValidos = [4]; break;
                case 'Viernes': diasValidos = [5]; break;
                case 'Sábado': diasValidos = [6]; break;
                case 'Domingo': diasValidos = [0]; break;
                default: diasValidos = [];
            }

            if (diasValidos.length > 0) {
                // Permitir solo seleccionar el día correspondiente
                let diaLimite = today.getDate() + diasValidos[0] - diaSemana;
                fechaInput.setAttribute('min', today.toISOString().split('T')[0]);
            } else {
                fechaInput.setAttribute('min', today.toISOString().split('T')[0]);
            }
        });
        function redirectToPerfilCobrador(codigo_cobrador) {
    window.location.href = 'perfil_cobradores.php?codigo_cobrador=' + codigo_cobrador;
}

    </script>
</body>
</html>
