<?php
include './conexion.php';

$searchTerm = isset($_POST['search']) ? $_POST['search'] : ''; // Obtiene el término de búsqueda
$proveedores = [];

// Modifica la consulta SQL para permitir la búsqueda
$query = "SELECT * FROM proveedores WHERE empresa LIKE ? OR nombre LIKE ?";
$stmt = $conexion->prepare($query);
$searchTermWithWildcards = '%' . $searchTerm . '%';
$stmt->bind_param('ss', $searchTermWithWildcards, $searchTermWithWildcards);
$stmt->execute();
$result = $stmt->get_result();

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $proveedores[] = $row;
    }
} else {
    $proveedores = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Proveedores</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <style>
    /* Estilo general */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    body {
        background-color: #f7f7f7;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        padding: 20px;
    }

    /* Barra de navegación */
    .navbar {
        width: 100%;
        max-width: 1200px;
        background-color: #000;
        display: flex;
        transform: translate(0, -40%);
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
        background-color: #FFC107; /* Fondo amarillo */
        color: #000; /* Texto negro */
    }

    /* Estilo del encabezado */
    h1 {
        font-size: 28px;
        color: #333;
        margin-bottom: 20px;
    }

    /* Botón de registrar proveedor */
    .register-btn {
        background-color: #FFC107;
        color: #000;
        font-size: 16px;
        font-weight: bold;
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .register-btn:hover {
        background-color: #000;
        color: #FFC107;
    }

    /* Tabla */
    table {
        width: 100%;
        max-width: 1200px;
        border-collapse: collapse;
        margin-top: 20px;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
    }

    thead th {
        background-color: #FFC107; /* Amarillo */
        color: #000; /* Texto negro */
        padding: 10px;
        text-align: left;
        font-size: 16px;
    }

    tbody td {
        padding: 10px;
        border-bottom: 1px solid #ddd;
        font-size: 14px;
    }

    tbody tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    tbody tr:hover {
        background-color: #FFC10733; /* Sombra amarilla */
    }

    /* Botones de acción */
    .action-buttons button {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border: none;
        border-radius: 50%;
        cursor: pointer;
        font-size: 18px;
        transition: all 0.3s;
    }

    .edit-btn {
        background-color: #FFC107; /* Amarillo */
        color: #000; /* Negro */
    }

    .edit-btn:hover {
        transform: scale(1.1);
        background-color: #000; /* Negro */
        color: #FFC107;
    }

    .delete-btn {
        background-color: #FF5252; /* Rojo */
        color: #fff;
    }

    .delete-btn:hover {
        transform: scale(1.1);
        background-color: #E53935; /* Rojo más oscuro */
    }

    /* Modal */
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
        z-index: 10;
    }

    .modal-content {
        background-color: #fff;
        padding: 20px;
        border-radius: 8px;
        width: 400px;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.3);
        text-align: center;
    }

    .modal-header {
        font-size: 20px;
        color: #333;
        margin-bottom: 10px;
    }

    .modal-body input {
        width: 100%;
        padding: 10px;
        margin: 10px 0;
        border: 1px solid #ddd;
        border-radius: 5px;
    }

    .modal-footer button {
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
        transition: all 0.3s;
    }

    .modal-footer .save-btn {
        background-color: #FFC107;
        color: #000;
    }

    .modal-footer .cancel-btn {
        background-color: #FF5252;
        color: white;
    }

    .modal-footer button:hover {
        transform: scale(1.05);
    }
</style>

</head>
<body>
<nav class="navbar">
    <div class="pendiente">
        <a href="./index.php"><i class="bx bx-cart"></i>Compras</a>
    </div>>
</nav>

    <h1>Gestión de Proveedores</h1>
    <button onclick="openModal()" class="register-btn">Registrar Proveedor</button><br>
    <form method="POST" action="" style="margin-bottom: 20px;">
    <input type="text" name="search" placeholder="Buscar por nombre o empresa" value="<?php echo htmlspecialchars($searchTerm); ?>" style="padding: 8px; width: 300px; border-radius: 5px;">
    <button type="submit" style="padding: 8px 12px; border: none; background-color: #FFC107; color: #000; border-radius: 5px; cursor: pointer;">Buscar</button>
</form>

    <div class="container">
        <table>
            <thead>
                <tr>
                    <th>CODIGO</th>
                    <th>EMPRESA</th>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Teléfono</th>
                    <th>Fecha</th>
                    <th>Estatus</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (count($proveedores) > 0) {
                    foreach ($proveedores as $proveedor): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($proveedor['codigo']); ?></td>
                            <td><?php echo htmlspecialchars($proveedor['empresa']); ?></td>
                            <td><?php echo htmlspecialchars($proveedor['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($proveedor['correo_electronico']); ?></td>
                            <td><?php echo htmlspecialchars($proveedor['telefono']); ?></td>
                            <td><?php echo htmlspecialchars($proveedor['fecha_registro']); ?></td>
                            <td><?php echo htmlspecialchars($proveedor['estatus']); ?></td>
                            <td class="action-buttons">
                                <button class="edit-btn" onclick="editProvider('<?php echo htmlspecialchars($proveedor['codigo']); ?>', '<?php echo htmlspecialchars($proveedor['empresa']); ?>', '<?php echo htmlspecialchars($proveedor['nombre']); ?>', '<?php echo htmlspecialchars($proveedor['correo_electronico']); ?>', '<?php echo htmlspecialchars($proveedor['telefono']); ?>', '<?php echo htmlspecialchars($proveedor['direccion']); ?>', '<?php echo htmlspecialchars($proveedor['categoria']); ?>')">
                                    <i class="bx bx-edit-alt"></i>
                                </button>
                                <button class="delete-btn" onclick="deleteProvider('<?php echo htmlspecialchars($proveedor['codigo']); ?>')">
                                    <i class="bx bx-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach;
                } else {
                    echo "<tr><td colspan='8'>No hay proveedores registrados.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

<div id="modal" class="modal">
    <div class="modal-content">
        <div class="modal-header" id="modalHeader">Registrar Proveedor</div>
        <h6>Si es necesario, recargue la página</h6>
        <div class="modal-body">
            <form action="" method="POST" id="modalForm">
                <input type="text" name="nombre" id="nombre" placeholder="Nombre de la empresa" required>
                <input type="text" name="nombree" id="nombree" placeholder="Nombre del proveedor" required>
                <input type="email" name="correo" id="correo" placeholder="Correo electrónico" required>
                <input type="text" name="telefono" id="telefono" placeholder="Teléfono" required>
                <input type="text" name="direccion" id="direccion" placeholder="Dirección" required>
                <input type="text" name="categoria" id="categoria" placeholder="Categoría" required>
                <input type="hidden" name="codigo" id="codigo">
                <div class="modal-footer">
                    <button type="submit" id="modalSubmit">Guardar</button>
                    <button type="button" class="cancel" onclick="closeModal()">Cancelar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Función para abrir el modal en modo "crear"
    function openModal() {
        document.getElementById("modalForm").action = "./funciones/registro_proveedor.php";
        document.getElementById("modalHeader").innerText = "Registrar Proveedor";
        document.getElementById("modalSubmit").innerText = "Guardar";
        resetForm();
        document.getElementById("modal").style.display = "flex";
    }

    // Función para abrir el modal en modo "editar"
    function editProvider(codigo, empresa, nombre, correo, telefono, direccion, categoria) {
        document.getElementById("modalForm").action = "./funciones/editar_proveedor.php";
        document.getElementById("modalHeader").innerText = "Editar Proveedor";
        document.getElementById("modalSubmit").innerText = "Actualizar";

        // Carga los valores del proveedor en el formulario
        document.getElementById('codigo').value = codigo;
        document.getElementById('nombre').value = empresa;
        document.getElementById('nombree').value = nombre;
        document.getElementById('correo').value = correo;
        document.getElementById('telefono').value = telefono;
        document.getElementById('direccion').value = direccion;
        document.getElementById('categoria').value = categoria;

        document.getElementById("modal").style.display = "flex";
    }

    // Función para cerrar el modal
    function closeModal() {
        document.getElementById("modal").style.display = "none";
    }

    // Función para limpiar el formulario
    function resetForm() {
        document.getElementById("modalForm").reset();
        document.getElementById("codigo").value = "";
    }

    // Función para eliminar un proveedor
    function deleteProvider(id) {
        if (confirm("¿Estás seguro de que quieres eliminar este proveedor?")) {
            window.location.href = `./funciones/eliminar_proveedor.php?id=${id}`;
        }
    }
</script>

</body>
</html>
