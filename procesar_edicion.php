<?php
require 'conexion.php';
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}

$id          = (int) ($_POST['id'] ?? 0);
$titulo      = trim($_POST['titulo'] ?? '');
$anio        = $_POST['anio'] ?? '';
$director_id = (int) ($_POST['director_id'] ?? 0);

$stmt = mysqli_prepare($conexion,
    'UPDATE peliculas SET titulo = ?, anio = ?, director_id = ? WHERE id = ?');
mysqli_stmt_bind_param($stmt, 'siii', $titulo, $anio, $director_id, $id);
mysqli_stmt_execute($stmt);

header('Location: cartelera.php?ok=guardado');
exit;
