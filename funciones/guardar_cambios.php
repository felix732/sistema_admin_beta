<?php
include "../conexion.php";

// Verificar si se recibieron los datos
if (isset($_POST['codigo'], $_POST['cantidad'], $_POST['precio'], $_POST['categoria'], $_POST['nombre'])) {
    $codigo = $_POST['codigo'];
    $nuevaCantidad = $_POST['cantidad'];
    $nuevoPrecio = $_POST['precio'];
    $nuevaCategoria = $_POST['categoria'];
    $nuevoNombre = $_POST['nombre'];  // Nuevo nombre del producto

    // Obtener la cantidad actual del inventario
    $queryActual = "SELECT cantidad FROM inventario WHERE codigo = ?";
    $stmtActual = $conexion->prepare($queryActual);
    $stmtActual->bind_param("s", $codigo);
    $stmtActual->execute();
    $resultActual = $stmtActual->get_result();
    $productoActual = $resultActual->fetch_assoc();

    if (!$productoActual) {
        echo "Error: Producto no encontrado.";
        exit;
    }

    $cantidadActual = $productoActual['cantidad'];

    // Calcular la diferencia en la cantidad
    $cantidadAgregada = 0;
    $cantidadRetirada = 0;

    if ($nuevaCantidad > $cantidadActual) {
        $cantidadAgregada = $nuevaCantidad - $cantidadActual;
    } elseif ($nuevaCantidad < $cantidadActual) {
        $cantidadRetirada = $cantidadActual - $nuevaCantidad;
    }

    // Actualizar el producto en la tabla de inventario, incluyendo el nombre
    $queryUpdate = "UPDATE inventario SET nombre = ?, cantidad = ?, precio_venta = ? WHERE codigo = ?";
    $stmtUpdate = $conexion->prepare($queryUpdate);
    $stmtUpdate->bind_param("ssds", $nuevoNombre, $nuevaCantidad, $nuevoPrecio, $codigo);

    // Verificar si la actualización fue exitosa
    if ($stmtUpdate->execute()) {
        // Si la categoría es diferente de NULL, actualizarla en la tabla compras
        if ($nuevaCategoria !== 'NULL') {
            $queryCategoria = "UPDATE compras SET categoria = ? WHERE codigo = ?";
            $stmtCategoria = $conexion->prepare($queryCategoria);
            $stmtCategoria->bind_param("is", $nuevaCategoria, $codigo);
            $stmtCategoria->execute();
        } else {
            // Si la categoría es NULL, eliminarla (ponemos el valor en NULL)
            $queryCategoria = "UPDATE compras SET categoria = NULL WHERE codigo = ?";
            $stmtCategoria = $conexion->prepare($queryCategoria);
            $stmtCategoria->bind_param("s", $codigo);
            $stmtCategoria->execute();
        }

        // Insertar registro en el historial con la columna 'editado' y 'cantidad_actual'
        $queryHistorial = "INSERT INTO historialinventario (codigo, cantidad, cantidad_retirada, cantidad_actual, fecha, editado) 
                           VALUES (?, ?, ?, ?, NOW(), 1)";
        $stmtHistorial = $conexion->prepare($queryHistorial);
        $stmtHistorial->bind_param("siii", $codigo, $cantidadAgregada, $cantidadRetirada, $cantidadActual);

        // Verificar si el historial se inserta correctamente
        if ($stmtHistorial->execute()) {
            // Redirigir al formulario de edición
            header("Location: editar_producto.php?codigo=$codigo");
            exit;
        } else {
            echo "Error al guardar el historial.";
        }
    } else {
        echo "Error al actualizar el producto.";
    }
} else {
    echo "Error: Datos incompletos.";
}
?>
