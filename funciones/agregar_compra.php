<?php
// Incluir archivo de conexión
include '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Obtener los datos del formulario
    $codigo = $_POST['codigo'];
    $nombre = $_POST['nombre'];
    $cantidad = $_POST['cantidad'];
    $precio = $_POST['precio'];
    $unidad = $_POST['unidad'];
    $categoria = $_POST['categoria'];
    $precio_venta = $_POST['precio_venta'];

    // Procesar la imagen
    $img = null;
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
        // Ruta de la carpeta de destino
        $uploadDir = '../img/';
        // Nombre único para el archivo
        $img = $uploadDir . uniqid() . '_' . basename($_FILES['imagen']['name']);
        
        // Mover el archivo subido a la carpeta 'img'
        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $img)) {
            // Guardar solo el nombre relativo de la imagen en la base de datos
            $img = str_replace('../', '', $img);
        } else {
            echo "Error al subir la imagen";
            exit();
        }
    }

    try {
        // Crear conexión con PDO
        $pdo = new PDO("mysql:host=$host;dbname=$db", $user);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Verificar si el producto ya existe
        $checkQuery = "SELECT COUNT(*) FROM compras WHERE codigo = ?";
        $stmt = $pdo->prepare($checkQuery);
        $stmt->execute([$codigo]);
        $existe = $stmt->fetchColumn();

        if ($existe) {
            // Actualizar producto existente
            $updateQuery = "UPDATE compras SET nombre = ?, cantidad = ?, precio = ?, unidad = ?, categoria = ?, precio_venta = ?, img = ? WHERE codigo = ?";
            $stmt = $pdo->prepare($updateQuery);
            $stmt->execute([$nombre, $cantidad, $precio, $unidad, $categoria, $precio_venta, $img, $codigo]);
            echo "Producto actualizado exitosamente";
        } else {
            // Insertar nuevo producto
            $insertQuery = "INSERT INTO compras (codigo, nombre, cantidad, precio, unidad, categoria, precio_venta, img) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($insertQuery);
            $stmt->execute([$codigo, $nombre, $cantidad, $precio, $unidad, $categoria, $precio_venta, $img]);
            echo "Producto agregado exitosamente";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }

    $pdo = null; // Cerrar conexión

    // Redireccionar a la página principal o mostrar un mensaje
    header("Location: ../index.php");
    exit();
}
?>
