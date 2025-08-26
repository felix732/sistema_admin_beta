<?php
// Conexion a la base de datos
include '../conexion.php';

// Verificar si se pasó el ID del cliente
if (isset($_GET['id_cliente'])) {
    $id_cliente = $_GET['id_cliente'];

    // Consulta para obtener los datos del cliente
    $query = "SELECT * FROM clientes WHERE codigo = ?";
    $stmt = $conexion->prepare($query);
    $stmt->bind_param("i", $id_cliente);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Obtener el primer cliente (por ID)
        $cliente = $result->fetch_assoc();
        echo json_encode($cliente); // Enviar los datos en formato JSON
    } else {
        echo json_encode([]); // Si no se encuentra el cliente
    }
}
?>
