<?php

include '../conexion.php'; 

function generarCodigoUnico($conexion) {
    $codigoValido = false;
    $codigo = '';

    while (!$codigoValido) {
        $codigo = str_pad(mt_rand(0, 9999999), 7, '0', STR_PAD_LEFT);


        $query = "SELECT COUNT(*) AS total FROM clientes WHERE codigo = ?";
        $stmt = $conexion->prepare($query);
        $stmt->bind_param("s", $codigo);
        $stmt->execute();
        $resultado = $stmt->get_result()->fetch_assoc();

        if ($resultado['total'] == 0) {
            $codigoValido = true;
        }
        $stmt->close();
    }

    return $codigo;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo = generarCodigoUnico($conexion);

    $nombre = isset($_POST['nombre']) ? $_POST['nombre'] : '';
    $apellido = isset($_POST['apellido']) ? $_POST['apellido'] : '';
    $ruta = isset($_POST['ruta']) ? $_POST['ruta'] : '';
    $calle = isset($_POST['calle']) ? $_POST['calle'] : '';
    $numero_casa = isset($_POST['numero_casa']) ? $_POST['numero_casa'] : '';
    $numero_telefono = isset($_POST['numero_telefono']) ? $_POST['numero_telefono'] : '';
    $otro_numero_telefono = isset($_POST['otro_numero_telefono']) ? $_POST['otro_numero_telefono'] : '';
    $descripcion = isset($_POST['descripcion']) ? $_POST['descripcion'] : '';
    $vendedor = isset($_POST['vendedor']) ? $_POST['vendedor'] : '';
    $barrio = isset($_POST['barrio']) ? $_POST['barrio'] : '';
    $fecha = isset($_POST['fecha']) ? $_POST['fecha'] : '';

    if (empty($nombre) || empty($apellido) || empty($calle) || empty($numero_casa) || empty($numero_telefono) || empty($vendedor) || empty($barrio) || empty($fecha)) {
        echo "Todos los campos son obligatorios.";
        exit;
    }

    $query = "INSERT INTO clientes (codigo, nombre, apellido, ruta, calle, numero_casa, numero_telefono, otro_numero_telefono, descripcion, vendedor, barrio, fecha) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    if ($stmt = $conexion->prepare($query)) {
        $stmt->bind_param('ssssssssssss', $codigo, $nombre, $apellido, $ruta, $calle, $numero_casa, $numero_telefono, $otro_numero_telefono, $descripcion, $vendedor, $barrio, $fecha);

        // Ejecutar la consulta
        if ($stmt->execute()) {
            // Si la inserción fue exitosa, redirigir a una página de éxito o mensaje
            echo "Cliente registrado exitosamente. Código asignado: $codigo";
            header("Location: ../cobradores.php");
        } else {
            echo "Error al registrar el cliente: " . $stmt->error;
        }

        // Cerrar la declaración
        $stmt->close();
    } else {
        echo "Error al preparar la consulta: " . $conexion->error;
    }

    // Cerrar la conexión a la base de datos
    $conexion->close();
} else {
    // Si el formulario no se ha enviado de manera POST
    echo "Método de solicitud no válido.";
}
?>
