<?php
require 'conexion.php';

// Ejemplo: borrar.php?id=2
if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    if ($id <= 0) {
        die("ID de producto inválido.");
    }

    $sql = "DELETE FROM productos WHERE id_producto = ?";
    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        if ($stmt->rowCount() > 0) {
            echo "Producto eliminado con éxito.";
        } else {
            echo "No se encontró ningún producto con ese ID.";
        }
    } catch (PDOException $e) {
        echo "Error al eliminar el producto: " . $e->getMessage();
    }

} else {
    echo "ID de producto no especificado.";
}
?>