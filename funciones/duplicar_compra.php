<?php
include "../conexion.php"; // Verifica que este archivo establece la conexión $conexion

try {
    // Verifica que los datos requeridos están presentes
    if (isset($_GET['codigo']) && isset($_GET['cantidad']) && isset($_GET['precio'])) {
        $codigo = $_GET['codigo'];
        $nuevaCantidad = $_GET['cantidad'];
        $nuevaInversion = $_GET['precio'];

        // Asegúrate de que $conexion está definido
        if (!isset($conexion)) {
            throw new Exception("Error: No se pudo establecer la conexión a la base de datos.");
        }

        // Preparar y ejecutar la actualización
        $query = "UPDATE compras SET cantidad = ?, precio = ? WHERE codigo = ?";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param("ids", $nuevaCantidad, $nuevaInversion, $codigo);

        // Ejecuta la actualización
        if ($stmt->execute()) {
            echo "<script>alert('Cantidad e inversión duplicadas con éxito.'); window.location.href = '../index.php';</script>";
        } else {
            echo "<script>alert('Error al duplicar los valores.'); window.location.href = '../index.php';</script>";
        }

        // Cerrar la declaración
        $stmt->close();
    } else {
        echo "<script>alert('Datos incompletos.'); window.location.href = '../index.php';</script>";
    }
} catch (Exception $e) {
    echo "<script>alert('{$e->getMessage()}'); window.location.href = '../index.php';</script>";
}
?>
