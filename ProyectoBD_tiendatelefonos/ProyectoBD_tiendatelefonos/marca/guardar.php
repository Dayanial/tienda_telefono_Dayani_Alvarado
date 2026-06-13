<?php
include("../conexionBD.php");

$nombre = trim($_POST['nombre_marca'] ?? '');

if(empty($nombre)){
  header("Location: registrar.php?error=vacio");
  exit;
}

$stmt = $conexion->prepare("SELECT id_marca FROM marca WHERE nombre_marca = ?");
$stmt->bind_param("s", $nombre);
$stmt->execute();
$stmt->store_result();

if($stmt->num_rows > 0){
  header("Location: lista.php?msg=duplicado");
  exit;
}
$stmt->close();

$stmt = $conexion->prepare("INSERT INTO marca (nombre_marca) VALUES (?)");
$stmt->bind_param("s", $nombre);

if($stmt->execute()){
  header("Location: lista.php?msg=guardado");
} else {
  header("Location: registrar.php?error=db");
}
$stmt->close();
$conexion->close();
?>