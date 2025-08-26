<?php
// Conexión a la base de datos
$servername = "localhost"; 
$username = "root";        
$password = "";            
$dbname = "inventario";    

$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar la conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Verificar si los datos fueron enviados mediante POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $categoryId = (int)$_POST['categoryId']; // ID de la categoría a eliminar
    
    // Eliminar la categoría de la base de datos
    $sql = "DELETE FROM categorias WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $categoryId);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Categoría eliminada con éxito, recargue pagina para visualizar los cambios.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error al eliminar la categoría']);
    }

    // Cerrar la sentencia y la conexión
    $stmt->close();
    $conn->close();
}
?>
