<?php
require 'conexion.php';
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}

$resultado = mysqli_query($conexion, 'SELECT * FROM directores ORDER BY nombre');

require 'includes/cabecera.php';
?>

<h1>Directores</h1>

<table>
  <tr><th>id</th><th>Nombre</th><th>Nacionalidad</th></tr>

  <?php while ($fila = mysqli_fetch_assoc($resultado)) { ?>
    <tr>
      <td><?php echo $fila['id']; ?></td>
      <td><?php echo htmlspecialchars($fila['nombre']); ?></td>
      <td><?php echo htmlspecialchars($fila['nacionalidad']); ?></td>
    </tr>
  <?php } ?>
</table>

<?php require 'includes/pie.php'; ?>
