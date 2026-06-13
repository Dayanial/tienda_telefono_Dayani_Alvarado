<?php
include("../conexionBD.php");

$id     = intval($_POST['id_marca'] ?? 0);
$nombre = trim($_POST['nombre_marca'] ?? '');

if($id <= 0 || empty($nombre)){
  header("Location: lista.php");
  exit;
}

$stmt = $conexion->prepare("SELECT id_marca FROM marca WHERE nombre_marca = ? AND id_marca != ?");
$stmt->bind_param("si", $nombre, $id);
$stmt->execute();
$stmt->store_result();

if($stmt->num_rows > 0){
  header("Location: lista.php?msg=duplicado");
  exit;
}
$stmt->close();

$stmt = $conexion->prepare("UPDATE marca SET nombre_marca = ? WHERE id_marca = ?");
$stmt->bind_param("si", $nombre, $id);

if($stmt->execute()){
  header("Location: lista.php?msg=actualizado");
} else {
  header("Location: lista.php?msg=error");
}
$stmt->close();
$conexion->close();
?>