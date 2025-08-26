<?php
include '../conexion.php';

// Verificar si el ID del proveedor fue pasado por GET
if (isset($_GET['id'])) {
    $codigo = $_GET['id'];

    // Eliminar el proveedor con el ID especificado
    $query = "DELETE FROM proveedores WHERE codigo = ?";
    
    $stmt = $conexion->prepare($query);
    $stmt->bind_param("i", $codigo);
    
    if ($stmt->execute()) {
        // Si la eliminación fue exitosa, redirigir a la página de proveedores
        header("Location: ../proveedores.php");
        exit();
    } else {
        echo "Error al eliminar el proveedor: " . $conexion->error;
    }
}
?>
