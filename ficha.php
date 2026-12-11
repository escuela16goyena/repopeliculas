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

require 'includes/cabecera.php';
?>

<h1><?php echo htmlspecialchars($pelicula['titulo']); ?></h1>
<p>Año: <?php echo $pelicula['anio']; ?></p>
<p>Director (id): <?php echo $pelicula['director_id']; ?></p>

<p>
  <a href="editar.php?id=<?php echo $pelicula['id']; ?>">Editar</a> ·
  <a href="cartelera.php">Volver al listado</a>
</p>

<?php require 'includes/pie.php'; ?>
