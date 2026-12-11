<?php
require 'conexion.php';
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}

$id = (int) ($_GET['id'] ?? 0);

$stmt = mysqli_prepare($conexion, 'SELECT * FROM peliculas WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$pelicula = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$pelicula) {
    die('No existe esa película.');
}

$directores = mysqli_query($conexion, 'SELECT id, nombre FROM directores ORDER BY nombre');

require 'includes/cabecera.php';
?>

<h1>Editar película</h1>

<form method="post" action="procesar_edicion.php">
  <input type="hidden" name="id" value="<?php echo $pelicula['id']; ?>">

  <label>Título
    <input type="text" name="titulo"
           value="<?php echo htmlspecialchars($pelicula['titulo']); ?>">
  </label>

  <label>Año
    <input type="number" name="anio" value="<?php echo $pelicula['anio']; ?>">
  </label>

  <label>Director
    <select name="director_id">
      <?php while ($d = mysqli_fetch_assoc($directores)) { ?>
        <option value="<?php echo $d['id']; ?>"
          <?php if ($d['id'] == $pelicula['director_id']) { echo 'selected'; } ?>>
          <?php echo htmlspecialchars($d['nombre']); ?>
        </option>
      <?php } ?>
    </select>
  </label>

  <button type="submit">Guardar cambios</button>
</form>

<p><a href="cartelera.php">Cancelar</a></p>

<?php require 'includes/pie.php'; ?>
