<?php
include("../conexionBD.php");

$color = trim($_POST['nombre_color']);

if($color == ""){
  header("Location: registrar.php?error=vacio");
  exit;
}

/* validar duplicado */
$stmt = $conexion->prepare("SELECT id_color FROM color WHERE nombre_color = ?");
$stmt->bind_param("s", $color);
$stmt->execute();
$stmt->store_result();

if($stmt->num_rows > 0){
  header("Location: registrar.php?msg=duplicado");
  exit;
}
$stmt->close();

/* insertar */
$stmt = $conexion->prepare("INSERT INTO color (nombre_color) VALUES (?)");
$stmt->bind_param("s", $color);

if($stmt->execute()){
  header("Location: lista.php?msg=guardado");
} else {
  header("Location: registrar.php?error=db");
}

$stmt->close();
$conexion->close();
?>