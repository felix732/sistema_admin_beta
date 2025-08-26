<?php
include 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $codigo = $_POST['codigo'];
    $nombre = $_POST['nombre'];
    $cantidad = $_POST['cantidad'];
    $precio = $_POST['precio'];
    $inversion = $_POST['inversion'];
    $ganancia = $_POST['ganancia'];

    $query = "INSERT INTO calculadora (codigo, nombre, cantidad, precio, inversion, ganancia) VALUES (:codigo, :nombre, :cantidad, :precio, :inversion, :ganancia)";
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':codigo', $codigo);
    $stmt->bindParam(':nombre', $nombre);
    $stmt->bindParam(':cantidad', $cantidad);
    $stmt->bindParam(':precio', $precio);
    $stmt->bindParam(':inversion', $inversion);
    $stmt->bindParam(':ganancia', $ganancia);

    if ($stmt->execute()) {
        echo "Datos guardados en la calculadora correctamente.";
    } else {
        echo "Error al guardar en la calculadora.";
    }
}
?>
