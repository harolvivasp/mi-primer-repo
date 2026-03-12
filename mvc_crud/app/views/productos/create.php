<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>HuertaTech - Alta de Cliente</title>
  <style>
      body { font-family: sans-serif; padding: 20px; line-height: 1.6; }
      .error { color: red; background: #fee; padding: 10px; border-radius: 5px; }
      .campo { margin-bottom: 15px; }
      label { display: block; font-weight: bold; }
      input, select { width: 300px; padding: 5px; }
      button { background: #2e7d32; color: white; border: none; padding: 10px 20px; cursor: pointer; }
  </style>
</head>
<body>

<h1>Registrar Nuevo Cliente</h1>

<?php if (isset($error) && $error !== ''): ?>
  <div class="error">
      <strong>⚠️ Error:</strong> <?php echo $error; ?>
  </div>
<?php endif; ?>

<form method="post" action="index.php?action=store">
  
  <div class="campo">
    <label>Nombre de la Empresa / Clínica:</label>
    <input type="text" name="nombre_empresa" value="<?php echo $_POST['nombre_empresa'] ?? ''; ?>">
  </div>

  <div class="campo">
    <label>Persona de Contacto:</label>
    <input type="text" name="contacto_persona" value="<?php echo $_POST['contacto_persona'] ?? ''; ?>">
  </div>

  <div class="campo">
    <label>Teléfono (9 dígitos):</label>
    <input type="text" name="telefono" value="<?php echo $_POST['telefono'] ?? ''; ?>">
  </div>

  <div class="campo">
    <label>Correo Electrónico:</label>
    <input type="email" name="email" value="<?php echo $_POST['email'] ?? ''; ?>">
  </div>

  <div class="campo">
    <label>Dirección completa:</label>
    <input type="text" name="direccion" value="<?php echo $_POST['direccion'] ?? ''; ?>">
  </div>

  <div class="campo">
    <label>Tipo de Cliente:</label>
    <select name="tipo_cliente">
        <option value="Clínica" <?php echo (isset($_POST['tipo_cliente']) && $_POST['tipo_cliente'] == 'Clínica') ? 'selected' : ''; ?>>Clínica</option>
        <option value="Comercio" <?php echo (isset($_POST['tipo_cliente']) && $_POST['tipo_cliente'] == 'Comercio') ? 'selected' : ''; ?>>Comercio</option>
        <option value="Particular" <?php echo (isset($_POST['tipo_cliente']) && $_POST['tipo_cliente'] == 'Particular') ? 'selected' : ''; ?>>Particular</option>
    </select>
  </div>

  <button type="submit">Guardar Cliente</button>
</form>

<p><a href="index.php?action=index">⬅️ Volver al listado</a></p>

</body>
</html>