<?php
include '../conexion.php'; // Cambia la ruta si es necesario

if (isset($_GET['action']) && $_GET['action'] === 'delete_cobrador' && isset($_GET['id'])) {
    $id = intval($_GET['id']); // Sanitizar el ID recibido

    // Consulta para eliminar el cobrador
    $query = "DELETE FROM cobradores WHERE id = ?";
    $stmt = $conexion->prepare($query);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: ../cobradores.php?status=deleted"); 
    } else {
        echo "Error al eliminar el cobrador: " . $conexion->error;
    }
    exit();
}

// Manejo de otras acciones (agregar, editar)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];

    if ($_POST['action'] === 'add_cobrador') {
        $codigo_cobrador = str_pad(rand(0, 9999999), 7, '0', STR_PAD_LEFT); // Código aleatorio
        $query = "INSERT INTO cobradores (codigo_cobrador, nombre, apellido) VALUES (?, ?, ?)";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param("sss", $codigo_cobrador, $nombre, $apellido);
    } elseif ($_POST['action'] === 'edit_cobrador') {
        $id = intval($_POST['id']);
        $query = "UPDATE cobradores SET nombre = ?, apellido = ? WHERE id = ?";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param("ssi", $nombre, $apellido, $id);
    }

    if ($stmt->execute()) {
        header("Location: ../cobradores.php?status=success");
    } else {
        echo "Error: " . $conexion->error;
    }
    exit();
}
?>
