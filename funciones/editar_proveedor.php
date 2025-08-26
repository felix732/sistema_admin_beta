<?php
include '../conexion.php';

// Verificar si el ID fue proporcionado
if (isset($_POST['codigo'])) {
    // Obtener los datos del formulario
    $codigo = $_POST['codigo'];
    $nombre = $_POST['nombre'];
    $nombree = $_POST['nombree'];
    $correo = $_POST['correo'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];
    $categoria = $_POST['categoria'];

    // Validación básica de los campos
    if (empty($codigo) || empty($nombre) || empty($nombree) || empty($correo) || empty($telefono) || empty($direccion) || empty($categoria)) {
        echo "Todos los campos son obligatorios.";
        exit();
    }

    // Consultar si el proveedor existe (opcional)
    $query = "SELECT * FROM proveedores WHERE codigo = ?";
    $stmt = $conexion->prepare($query);
    $stmt->bind_param("s", $codigo);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo "No se encontró el proveedor con el código proporcionado.";
        exit();
    }

    // Actualizar los datos del proveedor
    $query = "UPDATE proveedores 
              SET empresa = ?, nombre = ?, correo_electronico = ?, telefono = ?, direccion = ?, categoria = ? 
              WHERE codigo = ?";
    
    $stmt = $conexion->prepare($query);
    $stmt->bind_param("ssssssi", $nombre, $nombree, $correo, $telefono, $direccion, $categoria, $codigo);

    if ($stmt->execute()) {
        // Si la actualización fue exitosa, redirigir a la página de proveedores
        header("Location: ../proveedores.php");
        exit();
    } else {
        echo "Error al editar el proveedor: " . $conexion->error;
    }
} else {
    echo "No se proporcionó el código del proveedor.";
}
?>
