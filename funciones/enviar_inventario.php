<?php
    include "../conexion.php";

    if (isset($_GET['codigo'])) {
        $codigo = $_GET['codigo'];

        try {
            // Crear la conexión
            $pdo = new PDO("mysql:host=$host;dbname=$db", $user);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Verificar si el producto ya existe en el inventario
            $query = "SELECT * FROM inventario WHERE codigo = :codigo";
            $stmt = $pdo->prepare($query);
            $stmt->bindParam(':codigo', $codigo);
            $stmt->execute();

            // Si el producto existe en el inventario
            if ($stmt->rowCount() > 0) {
                // Obtener los detalles del producto
                $producto = $stmt->fetch(PDO::FETCH_ASSOC);
                $cantidad_actual = $producto['cantidad'];

                // Obtener la cantidad comprada
                $query_compra = "SELECT cantidad FROM compras WHERE codigo = :codigo";
                $stmt_compra = $pdo->prepare($query_compra);
                $stmt_compra->bindParam(':codigo', $codigo);
                $stmt_compra->execute();
                $compra = $stmt_compra->fetch(PDO::FETCH_ASSOC);

                // Calcular nueva cantidad
                $nueva_cantidad = $cantidad_actual + $compra['cantidad'];

                // Actualizar el inventario
                $update_query = "UPDATE inventario SET cantidad = :cantidad WHERE codigo = :codigo";
                $stmt_update = $pdo->prepare($update_query);
                $stmt_update->bindParam(':cantidad', $nueva_cantidad);
                $stmt_update->bindParam(':codigo', $codigo);
                $stmt_update->execute();

                
            } else {
                // Si el producto no existe en el inventario, insertarlo
                $query_compra = "SELECT * FROM compras WHERE codigo = :codigo";
                $stmt_compra = $pdo->prepare($query_compra);
                $stmt_compra->bindParam(':codigo', $codigo);
                $stmt_compra->execute();
                $compra = $stmt_compra->fetch(PDO::FETCH_ASSOC);

                $insert_query = "INSERT INTO inventario (codigo, nombre, cantidad, unidad, categoria, precio, precio_venta) VALUES (:codigo, :nombre, :cantidad, :unidad, :categoria, :precio, :precio_venta)";
                $stmt_insert = $pdo->prepare($insert_query);
                $stmt_insert->bindParam(':codigo', $codigo);
                $stmt_insert->bindParam(':nombre', $compra['nombre']);
                $stmt_insert->bindParam(':cantidad', $compra['cantidad']);
                $stmt_insert->bindParam(':unidad', $compra['unidad']);
                $stmt_insert->bindParam(':categoria', $compra['categoria']);
                $stmt_insert->bindParam(':precio', $compra['precio']);
                $stmt_insert->bindParam(':precio_venta', $compra['precio_venta']);
                $stmt_insert->execute();

                
            }

            // Redirigir de nuevo al inventario
            header("Location: ../inventario.php");
        } catch (PDOException $e) {
            die("Error: " . $e->getMessage());
        }
    }
?>
