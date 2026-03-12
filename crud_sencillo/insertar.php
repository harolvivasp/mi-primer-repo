<?php
require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Recoger y limpiar datos
    $nombre = trim($_POST['nombre'] ?? '');
    $envase = trim($_POST['envase'] ?? '');
    $precio = $_POST['precio'] ?? null;
    $existencias = $_POST['existencias'] ?? null;

    // Validación básica
    if ($nombre === '') {
        die("Error: El nombre es obligatorio.");
    }

    if (!is_numeric($precio) || (float)$precio <= 0) {
        die("Error: El precio debe ser un número mayor que 0.");
    }

    if (!is_numeric($existencias) || (int)$existencias < 0) {
        die("Error: Las existencias deben ser un número entero igual o mayor que 0.");
    }

    // Normalizar tipos
    $precio = (float)$precio;
    $existencias = (int)$existencias;

    // Insert con prepared statement
    $sql = "INSERT INTO productos (nombre, envase, precio_unitario, existencias)
            VALUES (?, ?, ?, ?)";

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nombre, $envase, $precio, $existencias]);
        echo "Producto guardado con éxito en la base de datos.";
    } catch (PDOException $e) {
        echo "Error al guardar el producto: " . $e->getMessage();
    }
}
?>