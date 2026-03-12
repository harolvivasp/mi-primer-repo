<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>Editar curso</title>
</head>
<body>

<h1>Editar curso</h1>

<?php if ($error !== ''): ?>
  <p style="color:red"><?php echo $error; ?></p>
<?php endif; ?>

<form method="post" action="index.php?controller=curso&action=update">
  <input type="hidden" name="id" value="<?php echo (int)$curso['id']; ?>">

  <p>
    Nombre:<br>
    <input type="text" name="nombre" value="<?php echo isset($_POST['nombre']) ? $_POST['nombre'] : $curso['nombre']; ?>">
  </p>

  <p>
    Nivel:<br>
    <input type="text" name="nivel" value="<?php echo isset($_POST['nivel']) ? $_POST['nivel'] : $curso['nivel']; ?>">
  </p>

  <button type="submit">Actualizar</button>
</form>

<p><a href="index.php?controller=curso&action=index">Volver</a></p>

</body>
</html>