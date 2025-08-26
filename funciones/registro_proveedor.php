<?php
    include "../conexion.php"; // Asegúrate de incluir la conexión a la base de datos

    // Obtener los datos del formulario
    $nombre_empresa = $_POST['nombre'];
    $nombre_proveedor = $_POST['nombree'];
    $correo = $_POST['correo'];
    $telefono = $_POST['telefono'];
    $direccion = $_POST['direccion'];
    $categoria = $_POST['categoria'];

    // Generar un código único de 7 caracteres: 4 números seguidos de 3 letras mayúsculas
    $codigo = sprintf("%04d", rand(0, 9999)) . strtoupper(substr(md5(rand()), 0, 3));

    // Insertar en la base de datos utilizando mysqli
    try {
        // Preparar la consulta SQL con placeholders
        $query = "INSERT INTO proveedores (codigo, empresa, nombre, correo_electronico, telefono, direccion, categoria, fecha_registro, estatus) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), 'activo')";
        
        // Preparar la consulta
        if ($stmt = $conexion->prepare($query)) {
            // Vincular los parámetros a la consulta
            $stmt->bind_param("sssssss", $codigo, $nombre_empresa, $nombre_proveedor, $correo, $telefono, $direccion, $categoria);
            
            // Ejecutar la consulta
            $stmt->execute();
            echo "Proveedor registrado correctamente.";
            $stmt->close();
        } else {
            echo "Error al preparar la consulta.";
        }
    } catch (Exception $e) {
        echo "Error al registrar el proveedor: " . $e->getMessage();
    }
?>
