<?php
    include "../conexion.php"; // Asegúrate de que la ruta a tu archivo de conexión sea correcta

    if (isset($_GET['codigo'])) {
        // Obtener el código del producto a eliminar
        $codigo = $_GET['codigo'];

        // Verificar que el código no esté vacío
        if (!empty($codigo)) {
            // Preparar la consulta para eliminar el producto
            $query = "DELETE FROM inventario WHERE codigo = ?";

            // Usar la conexión mysqli para preparar la consulta
            $stmt = $conexion->prepare($query);

            // Vincular el parámetro
            $stmt->bind_param("i", $codigo); // "i" para integer (código)

            // Ejecutar la consulta
            if ($stmt->execute()) {
                // Redirigir a la página principal (o inventario) después de eliminar el producto
                header("Location: ../inventario.php?mensaje=Producto eliminado correctamente");
                exit();
            } else {
                echo "Error al eliminar el producto.";
            }
        } else {
            echo "Código del producto no especificado.";
        }
    } else {
        echo "Acción no permitida.";
    }
?>
