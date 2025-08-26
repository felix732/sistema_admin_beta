<?php
    include "../conexion.php"; // Asegúrate de que la ruta a tu archivo de conexión sea correcta

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Verificar que el precio y código están presentes en el formulario
        $precio = isset($_POST['precio']) ? $_POST['precio'] : null;
        $codigo = isset($_POST['codigo']) ? $_POST['codigo'] : null;

        if ($precio !== null && $codigo !== null) {
            try {
                // Preparar la consulta SQL para actualizar el precio del producto usando mysqli
                $query = "UPDATE inventario SET precio_venta = ? WHERE codigo = ?";
                
                // Usar la conexión $conexion para preparar la consulta
                $stmt = $conexion->prepare($query);
                
                // Vincular los parámetros a la consulta
                $stmt->bind_param("di", $precio, $codigo); // "d" para double (precio), "i" para integer (codigo)
                
                // Ejecutar la consulta
                if ($stmt->execute()) {
                    // Redirigir a la página de inventario después de actualizar el precio
                    header("Location: ../inventario.php?mensaje=Precio actualizado correctamente");
                    exit();
                } else {
                    echo "Error al actualizar el precio.";
                }
            } catch (Exception $e) {
                // Manejar errores de la base de datos
                echo "Error al actualizar el precio: " . $e->getMessage();
            }
        } else {
            echo "Faltan datos necesarios para actualizar el precio.";
        }
    } else {
        echo "Método no permitido.";
    }
?>
