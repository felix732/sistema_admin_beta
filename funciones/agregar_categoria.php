<?php
// Conexión a la base de datos
$servername = "localhost"; // Cambiar según tu configuración
$username = "root";        // Cambiar según tu configuración
$password = "";            // Cambiar según tu configuración
$dbname = "inventario";    // Cambiar según tu base de datos

$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar la conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Verificar si los datos fueron enviados mediante POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Obtener el nombre de la categoría desde el formulario
    $categoryName = trim($_POST['categoryName']);
    
    // Validar que el nombre no esté vacío
    if (empty($categoryName)) {
        echo json_encode(['status' => 'error', 'message' => 'El nombre de la categoría no puede estar vacío']);
        exit();
    }

    // Insertar la categoría en la base de datos
    $sql = "INSERT INTO categorias (nombre) VALUES (?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $categoryName);

    if ($stmt->execute()) {
        // Redirigir al archivo categorias.php con un mensaje de éxito
        header("Location: ../categorias.php?status=success&message=Categoría%20agregada%20con%20éxito");
        exit();
    } else {
        // Redirigir al archivo categorias.php con un mensaje de error
        header("Location: ../categorias.php?status=error&message=Error%20al%20agregar%20la%20categoría");
        exit();
    }

    // Cerrar la sentencia y la conexión
    $stmt->close();
    $conn->close();
}
?>
