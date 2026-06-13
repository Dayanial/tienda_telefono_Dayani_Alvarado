<?php
include("../conexionBD.php");

$marca  = trim($_POST['nombre_marca']);
$modelo = trim($_POST['nombre_modelo']);

if($marca == "" || $modelo == ""){
  header("Location: registrar.php?error=vacio");
  exit;
}

/* BUSCAR O CREAR MARCA */
$q = $conexion->query("SELECT id_marca FROM marca WHERE nombre_marca = '$marca'");
if($q->num_rows > 0){
  $id_marca = $q->fetch_assoc()['id_marca'];
} else {
  $conexion->query("INSERT INTO marca (nombre_marca) VALUES ('$marca')");
  $id_marca = $conexion->insert_id;
}

/* VALIDAR MODELO DUPLICADO POR MARCA */
$stmt = $conexion->prepare("SELECT id_modelo FROM modelo WHERE nombre_modelo = ? AND id_marca = ?");
$stmt->bind_param("si", $modelo, $id_marca);
$stmt->execute();
$stmt->store_result();

if($stmt->num_rows > 0){
  header("Location: registrar.php?msg=duplicado");
  exit;
}
$stmt->close();

/* INSERT MODELO */
$stmt = $conexion->prepare("
INSERT INTO modelo (id_marca, nombre_modelo)
VALUES (?, ?)
");

$stmt->bind_param("is", $id_marca, $modelo);

if($stmt->execute()){
  header("Location: lista.php?msg=guardado");
} else {
  header("Location: registrar.php?error=db");
}

$stmt->close();
$conexion->close();
?>