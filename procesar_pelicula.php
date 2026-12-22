<?php
require 'conexion.php';
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}
$titulo      = trim($_POST['titulo'] ?? '');
$anio        = trim($_POST['anio'] ?? '');
$director_id = (int) ($_POST['director_id'] ?? 0);
$errores     = [];

if ($titulo === '' || mb_strlen($titulo) > 120) {
    $errores[] = 'El título es obligatorio y no puede superar los 120 caracteres.';
}
if (!ctype_digit($anio) || (int) $anio < 1950 || (int) $anio > 2026) {
    $errores[] = 'El año tiene que ser un número entre 1950 y 2026.';
}

$stmt = mysqli_prepare($conexion, 'SELECT 1 FROM directores WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'i', $director_id);
mysqli_stmt_execute($stmt);
if (!mysqli_stmt_get_result($stmt)->fetch_row()) {
    $errores[] = 'El director elegido no existe.';
}

if ($errores) {
    $_SESSION['errores'] = $errores;
    $_SESSION['viejo']   = ['titulo' => $titulo, 'anio' => $anio, 'director_id' => $director_id];
    header('Location: formulario.php');
    exit;
}

$stmt = mysqli_prepare($conexion,
    'INSERT INTO peliculas (titulo, anio, director_id) VALUES (?, ?, ?)');
mysqli_stmt_bind_param($stmt, 'sii', $titulo, $anio, $director_id);
mysqli_stmt_execute($stmt);

header('Location: cartelera.php?ok=guardado');
exit;