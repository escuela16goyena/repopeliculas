<?php
session_start();

if (isset($_SESSION['usuario'])) {
    header('Location: bienvenido.php');
    exit;
}

$error = $_GET['error'] ?? '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Entrar — Cartelera</title>
<link rel="stylesheet" href="css/estilos.css">
</head>
<body class="login">
<main>
  <h1>Cartelera</h1>
  <p class="sub">Sistema base de películas y directores.</p>

  <?php if ($error === '1') { ?>
    <p class="aviso aviso-error">Usuario o clave incorrectos.</p>
  <?php } ?>

  <form method="post" action="procesar-login.php">
    <label>Usuario
      <input type="text" name="usuario" autocomplete="username">
    </label>
    <label>Clave
      <input type="password" name="clave" autocomplete="current-password">
    </label>
    <button type="submit">Entrar</button>
  </form>

  <p class="sub">Usuario de prueba: <code>admin</code> / <code>admin123</code></p>
</main>
</body>
</html>
