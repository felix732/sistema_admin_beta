<?php
include "../conexion.php";

if (isset($_GET['codigo'])) {
    $codigo = $_GET['codigo'];

    try {
        // Crear la conexión
        $pdo = new PDO("mysql:host=$host;dbname=$db", $user);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Actualizar el estado de la compra
        $query = "UPDATE compras SET comprado = 1 WHERE codigo = :codigo";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':codigo', $codigo);
        $stmt->execute();

        // Redirigir al listado de compras
        header("Location: ../index.php");
    } catch (PDOException $e) {
        die("Error al actualizar el estado de la compra: " . $e->getMessage());
    }
}
?>
