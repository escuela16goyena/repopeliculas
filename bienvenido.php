<?php
require 'conexion.php';
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}

require 'includes/cabecera.php';
?>

<h1>Hola, <?php echo htmlspecialchars($_SESSION['usuario']); ?></h1>

<p>Este es el sistema base de la cartelera. Desde el menú se puede recorrer el listado,
   consultar una ficha, agregar una película, editarla o borrarla.</p>

<p>El sistema funciona entero. Las partes que se pueden resolver mejor son las que se
   trabajan en la instancia de profundización.</p>

<ul>
  <li><a href="cartelera.php">Ver la cartelera</a></li>
  <li><a href="formulario.php">Agregar una película</a></li>
  <li><a href="directores.php">Ver los directores</a></li>
</ul>

<?php require 'includes/pie.php'; ?>
