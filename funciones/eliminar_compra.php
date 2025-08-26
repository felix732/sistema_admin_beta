<?php
// Este archivo elimina un producto de la base de datos

include "../conexion.php";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("No se puede conectar a la base de datos: " . $e->getMessage());
}

if (isset($_GET['codigo'])) {
    $codigo = $_GET['codigo'];

    $query = "DELETE FROM compras WHERE codigo = :codigo";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':codigo', $codigo);

    if ($stmt->execute()) {
        echo "Producto eliminado correctamente.";
        header('Location: ../index.php'); // Redirigir a la página principal
    } else {
        echo "Error al eliminar el producto.";
    }
}
