<?php
require 'conexion.php';
session_start();

$usuario = trim($_POST['usuario'] ?? '');
$clave   = $_POST['clave'] ?? '';

$stmt = mysqli_prepare($conexion, 'SELECT id, usuario, clave FROM usuarios WHERE usuario = ?');
mysqli_stmt_bind_param($stmt, 's', $usuario);
mysqli_stmt_execute($stmt);
$fila = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if ($fila && $fila['clave'] === $clave) {
    $_SESSION['usuario'] = $fila['usuario'];
    header('Location: bienvenido.php');
    exit;
}

header('Location: index.php?error=1');
exit;
