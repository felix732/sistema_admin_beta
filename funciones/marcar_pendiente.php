<?php
    // Incluir la conexión a la base de datos
    include "../conexion.php";
    
    // Verificar si se pasó el parámetro 'codigo' en la URL
    if (isset($_GET['codigo'])) {
        $codigo = $_GET['codigo'];

        try {
            // Crear la conexión a la base de datos
            $pdo = new PDO("mysql:host=$host;dbname=$db", $user);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Preparar la consulta SQL para actualizar el estado de la compra
            $query = "UPDATE compras SET comprado = 0 WHERE codigo = :codigo";
            $stmt = $pdo->prepare($query);
            $stmt->bindParam(':codigo', $codigo);

            // Ejecutar la consulta
            if ($stmt->execute()) {
                // Redirigir de nuevo a la página de compras
                header("Location: ../compras_realizadas.php"); // Cambiar 'index.php' por la página que corresponda
                exit;
            } else {
                echo "Error al actualizar el estado de la compra.";
            }
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    } else {
        echo "Código de compra no válido.";
    }
?>
