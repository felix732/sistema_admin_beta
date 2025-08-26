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
    $categoryId = (int)$_POST['categoryId']; // ID de la categoría a editar
    $categoryName = trim($_POST['categoryName']); // Nombre de la categoría a actualizar
    
    // Validar que el nombre no esté vacío
    if (empty($categoryName)) {
        echo json_encode(['status' => 'error', 'message' => 'El nombre de la categoría no puede estar vacío']);
        exit();
    }

    // Actualizar la categoría en la base de datos
    $sql = "UPDATE categorias SET nombre = ? WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $categoryName, $categoryId);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Categoría actualizada con éxito, reacargue la pagina']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Error al actualizar la categoría']);
    }

    // Cerrar la sentencia y la conexión
    $stmt->close();
    $conn->close();
}
?>
