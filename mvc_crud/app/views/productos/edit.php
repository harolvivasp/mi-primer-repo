<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>HuertaTech - Editar Cliente</title>
  <style>
      body { font-family: sans-serif; padding: 20px; line-height: 1.6; }
      .error { color: red; background: #fee; padding: 10px; border-radius: 5px; }
      .campo { margin-bottom: 15px; }
      label { display: block; font-weight: bold; }
      input, select { width: 320px; padding: 6px; border: 1px solid #ccc; }
      button { background: #1976d2; color: white; border: none; padding: 10px 20px; cursor: pointer; border-radius: 4px; }
      button:hover { background: #1565c0; }
  </style>
</head>
<body>

<h1>Editar Datos del Cliente</h1>

<?php if (isset($error) && $error !== ''): ?>
  <div class="error">
      <strong>⚠️ Error:</strong> <?php echo $error; ?>
  </div>
<?php endif; ?>

<form method="post" action="index.php?action=update">
  
  <input type="hidden" name="id_cliente" value="<?php echo (int)$cliente['id_cliente']; ?>">

  <div class="campo">
    <label>Nombre de la Empresa / Clínica:</label>
    <input type="text" name="nombre_empresa" value="<?php 
        echo htmlspecialchars($_POST['nombre_empresa'] ?? $cliente['nombre_empresa']); 
    ?>">
  </div>

  <div class="campo">
    <label>Persona de Contacto:</label>
    <input type="text" name="contacto_persona" value="<?php 
        echo htmlspecialchars($_POST['contacto_persona'] ?? $cliente['contacto_persona']); 
    ?>">
  </div>

  <div class="campo">
    <label>Teléfono:</label>
    <input type="text" name="telefono" value="<?php 
        echo htmlspecialchars($_POST['telefono'] ?? $cliente['telefono']); 
    ?>">
  </div>

  <div class="campo">
    <label>Correo Electrónico:</label>
    <input type="email" name="email" value="<?php 
        echo htmlspecialchars($_POST['email'] ?? $cliente['email']); 
    ?>">
  </div>

  <div class="campo">
    <label>Dirección:</label>
    <input type="text" name="direccion" value="<?php 
        echo htmlspecialchars($_POST['direccion'] ?? $cliente['direccion']); 
    ?>">
  </div>

  <div class="campo">
    <label>Tipo de Cliente:</label>
    <?php $tipoActual = $_POST['tipo_cliente'] ?? $cliente['tipo_cliente']; ?>
    <select name="tipo_cliente">
        <option value="Clínica" <?php echo ($tipoActual == 'Clínica') ? 'selected' : ''; ?>>Clínica</option>
        <option value="Comercio" <?php echo ($tipoActual == 'Comercio') ? 'selected' : ''; ?>>Comercio</option>
        <option value="Particular" <?php echo ($tipoActual == 'Particular') ? 'selected' : ''; ?>>Particular</option>
    </select>
  </div>

  <button type="submit">Actualizar Información</button>
</form>

<p><a href="index.php?action=index">⬅️ Cancelar y volver</a></p>

</body>
</html>