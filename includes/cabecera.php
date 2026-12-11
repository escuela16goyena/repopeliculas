<?php
$usuario = $_SESSION['usuario'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Cartelera</title>
<link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<header class="cabecera">
  <h1><a href="bienvenido.php">Cartelera</a></h1>
  <nav>
    <a href="cartelera.php">Películas</a>
    <a href="directores.php">Directores</a>
    <a href="formulario.php">Agregar película</a>
    <span class="usuario"><?php echo htmlspecialchars($usuario); ?></span>
    <a href="logout.php">Salir</a>
  </nav>
</header>
<main>
