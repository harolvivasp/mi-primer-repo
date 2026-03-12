<?php
// Aquí llega la variable $clientes desde el controlador (Cliente::all())
if (!isset($clientes)) {
    $clientes = [];
}
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>HuertaTech - Gestión de Clientes</title>
  <style>
      body { font-family: 'Segoe UI', Arial, sans-serif; padding: 20px; background-color: #f4f7f6; }
      h1 { color: #2e7d32; }
      table { width: 100%; border-collapse: collapse; background: white; margin-top: 20px; }
      th, td { padding: 12px; text-align: left; border-bottom: 1px solid #ddd; }
      th { background-color: #2e7d32; color: white; }
      tr:hover { background-color: #f1f1f1; }
      .btn-crear { background: #2e7d32; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; }
      .btn-editar { color: #1976d2; text-decoration: none; font-weight: bold; margin-right: 10px; }
      .btn-borrar { background: #d32f2f; color: white; border: none; padding: 5px 10px; border-radius: 3px; cursor: pointer; }
      .badge { padding: 4px 8px; border-radius: 4px; font-size: 0.85em; font-weight: bold; }
      .clinica { background: #e3f2fd; color: #1565c0; }
      .comercio { background: #fff3e0; color: #ef6c00; }
  </style>
</head>
<body>

<h1>Listado de Clientes en Murcia</h1>

<p style="margin-bottom: 30px;">
    <a href="index.php?action=create" class="btn-crear">+ Registrar Nuevo Cliente</a>
</p>

<?php if (count($clientes) === 0): ?>
  <p>No hay clientes registrados en el sistema de HuertaTech.</p>
<?php else: ?>
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Empresa</th>
        <th>Contacto</th>
        <th>Teléfono</th>
        <th>Tipo</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($clientes as $c): ?>
        <tr>
          <td><?php echo (int)$c['id_cliente']; ?></td>
          <td><strong><?php echo htmlspecialchars($c['nombre_empresa']); ?></strong></td>
          <td><?php echo htmlspecialchars($c['contacto_persona']); ?></td>
          <td><?php echo htmlspecialchars($c['telefono']); ?></td>
          <td>
            <span class="badge <?php echo ($c['tipo_cliente'] == 'Clínica') ? 'clinica' : 'comercio'; ?>">
                <?php echo $c['tipo_cliente']; ?>
            </span>
          </td>
          <td>
            <a href="index.php?action=edit&id=<?php echo (int)$c['id_cliente']; ?>" class="btn-editar">Editar</a>

            <form method="post" action="index.php?action=delete" style="display:inline" onsubmit="return confirm('¿Seguro que quieres eliminar este cliente?')">
              <input type="hidden" name="id" value="<?php echo (int)$c['id_cliente']; ?>">
              <button type="submit" class="btn-borrar">Borrar</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
<?php endif; ?>

</body>
</html>