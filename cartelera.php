<?php
require 'conexion.php';
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}

$resultado = mysqli_query($conexion,
    'SELECT peliculas.id, peliculas.titulo, peliculas.anio, directores.nombre
       FROM peliculas
       JOIN directores ON peliculas.director_id = directores.id
      ORDER BY peliculas.titulo');

require 'includes/cabecera.php';

$aviso = $_GET['ok'] ?? '';
?>

<h1>Cartelera</h1>

<?php if ($aviso === 'guardado') { ?>
  <p class="aviso">Los cambios se guardaron.</p>
<?php } ?>
<?php if ($aviso === 'borrado') { ?>
  <p class="aviso">La película se borró.</p>
<?php } ?>

<form class="buscador" method="get" action="cartelera.php">
  <input type="search" name="q" value="<?php echo $q; ?>" placeholder="Buscar por título">
  <button type="submit">Buscar</button>
  <a href="cartelera.php">Ver todas</a>
</form>

<?php if ($q !== '') { ?>
  <p>Resultados para «<?php echo $q; ?>».</p>
<?php } ?>

<table>
  <tr><th>Título</th><th>Año</th><th>Director</th><th>Acciones</th></tr>

  <?php while ($fila = mysqli_fetch_assoc($resultado)) { ?>
    <tr>
      <td><?php echo $fila['titulo']; ?></td>
      <td><?php echo $fila['anio']; ?></td>
      <td><?php echo htmlspecialchars($fila['nombre']); ?></td>
      <td class="acciones">
        <a href="ficha.php?id=<?php echo $fila['id']; ?>">Ver</a>
        <a href="editar.php?id=<?php echo $fila['id']; ?>">Editar</a>
        <a href="borrar.php?id=<?php echo $fila['id']; ?>">Borrar</a>
      </td>
    </tr>
  <?php } ?>
</table>

<?php require 'includes/pie.php'; ?>
