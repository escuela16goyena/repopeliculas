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
  <label>Título
    <input type="text" name="titulo">
  </label>

  <label>Año
    <input type="number" name="anio">
  </label>

  <label>Director
    <select name="director_id">
      <?php while ($d = mysqli_fetch_assoc($directores)) { ?>
        <option value="<?php echo $d['id']; ?>"><?php echo htmlspecialchars($d['nombre']); ?></option>
      <?php } ?>
    </select>
  </label>

  <button type="submit">Guardar</button>
</form>

<p><a href="cartelera.php">Volver al listado</a></p>

<?php require 'includes/pie.php'; ?>
