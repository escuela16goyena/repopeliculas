<?php
require 'conexion.php';

$titulo      = $_POST['titulo'];
$anio        = $_POST['anio'];
$director_id = $_POST['director_id'];

$stmt = mysqli_prepare($conexion,
    'INSERT INTO peliculas (titulo, anio, director_id) VALUES (?, ?, ?)');
mysqli_stmt_bind_param($stmt, 'sii', $titulo, $anio, $director_id);
mysqli_stmt_execute($stmt);

header('Location: cartelera.php?ok=guardado');
exit;
