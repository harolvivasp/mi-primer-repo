<?php
require 'conexion.php';

try {
    // Consulta
    $stmt = $pdo->query("SELECT id_producto, nombre, envase, precio_unitario, existencias FROM productos");

    echo "<h2>Inventario de Productos de la Huerta Murciana</h2>";
    echo "<table border='1' cellpadding='5' cellspacing='0'>";
    echo "<tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Envase</th>
        <th>Precio Unitario</th>
        <th>Existencias</th>
        <th>Acciones</th>
      </tr>";


    // Recorrer resultados
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $id = (int)$row['id_producto'];

        echo "<tr>";
        echo "<td>{$id}</td>";
        echo "<td>" . htmlspecialchars($row['nombre']) . "</td>";
        echo "<td>" . htmlspecialchars($row['envase'] ?? '') . "</td>";
        echo "<td>" . number_format((float)$row['precio_unitario'], 2, ',', '.') . "</td>";
        echo "<td>" . (int)$row['existencias'] . "</td>";
        echo "<td>
                <a href='borrar.php?id={$id}' onclick=\"return confirm('¿Seguro que deseas borrar este producto?');\">
                Borrar
                </a>
            </td>";
        echo "</tr>";
    }

    echo "</table>";

} catch (PDOException $e) {
    echo "Error al consultar los productos: " . $e->getMessage();
}
?>