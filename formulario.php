<?php
require 'conexion.php';
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}

$directores = mysqli_query($conexion, 'SELECT id, nombre FROM directores ORDER BY nombre');

require 'includes/cabecera.php';
?>


<h1>Agregar película</h1>

<form method="post" action="procesar_pelicula.php">
<?php if (!empty($_SESSION['errores'])): ?>
  <ul class="aviso aviso-error">
    <?php foreach ($_SESSION['errores'] as $error): ?>
      <li><?php echo htmlspecialchars($error); ?></li>
    <?php endforeach; ?>
  </ul>
  <?php unset($_SESSION['errores']); ?>
<?php endif; ?>
<label>Titulo</label>
<input type="text" name="titulo"
       value="<?php echo htmlspecialchars($_SESSION['viejo']['titulo'] ?? ''); ?>">
<label>Año</label>
<input type="number" name="anio"
       value="<?php echo htmlspecialchars($_SESSION['viejo']['anio'] ?? ''); ?>">

<select name="director_id">
  <?php while ($d = mysqli_fetch_assoc($directores)) { ?>
    <option value="<?php echo $d['id']; ?>"
      <?php if ($d['id'] == ($_SESSION['viejo']['director_id'] ?? 0)) { echo 'selected'; } ?>>
      <?php echo htmlspecialchars($d['nombre']); ?>
    </option>
  <?php } ?>
</select>
  <button type="submit">Guardar</button>
</form>

<p><a href="cartelera.php">Volver al listado</a></p>

<?php require 'includes/pie.php'; ?>

