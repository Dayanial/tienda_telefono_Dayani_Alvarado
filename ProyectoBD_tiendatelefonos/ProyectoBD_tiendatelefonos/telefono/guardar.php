<?php
include("../conexionBD.php");

$marca  = trim($_POST['nombre_marca']);
$modelo = trim($_POST['nombre_modelo']);
$color  = trim($_POST['nombre_color']);
$imei   = trim($_POST['imei']);

$fecha  = date("Y-m-d");
$estado = 1;

/* VALIDACIÓN BÁSICA */
if($marca == "" || $modelo == "" || $color == "" || $imei == ""){
  header("Location: registrar.php?error=vacio");
  exit;
}

/* MARCA (BUSCAR O CREAR) */
$stmt = $conexion->prepare("SELECT id_marca FROM marca WHERE nombre_marca = ?");
$stmt->bind_param("s", $marca);
$stmt->execute();
$result = $stmt->get_result();

if($row = $result->fetch_assoc()){
  $id_marca = $row['id_marca'];
} else {
  $stmt = $conexion->prepare("INSERT INTO marca (nombre_marca) VALUES (?)");
  $stmt->bind_param("s", $marca);
  $stmt->execute();
  $id_marca = $conexion->insert_id;
}

/* MODELO */
$stmt = $conexion->prepare("SELECT id_modelo FROM modelo WHERE nombre_modelo = ?");
$stmt->bind_param("s", $modelo);
$stmt->execute();
$result = $stmt->get_result();

if($row = $result->fetch_assoc()){
  $id_modelo = $row['id_modelo'];
} else {
  $stmt = $conexion->prepare("INSERT INTO modelo (nombre_modelo, id_marca) VALUES (?, ?)");
  $stmt->bind_param("si", $modelo, $id_marca);
  $stmt->execute();
  $id_modelo = $conexion->insert_id;
}

/* COLOR */
$stmt = $conexion->prepare("SELECT id_color FROM color WHERE nombre_color = ?");
$stmt->bind_param("s", $color);
$stmt->execute();
$result = $stmt->get_result();

if($row = $result->fetch_assoc()){
  $id_color = $row['id_color'];
} else {
  $stmt = $conexion->prepare("INSERT INTO color (nombre_color) VALUES (?)");
  $stmt->bind_param("s", $color);
  $stmt->execute();
  $id_color = $conexion->insert_id;
}

/*  VALIDAR IMEI*/
$stmt = $conexion->prepare("SELECT id_telefono FROM telefono WHERE IMEI = ?");
$stmt->bind_param("s", $imei);
$stmt->execute();
$stmt->store_result();

if($stmt->num_rows > 0){
  header("Location: registrar.php?msg=duplicado");
  exit;
}

/*  INSERT TELEFONO */
$stmt = $conexion->prepare("
INSERT INTO telefono (id_marca, id_modelo, id_color, IMEI, fecha_r, estado)
VALUES (?, ?, ?, ?, ?, ?)
");

$stmt->bind_param("iiissi", $id_marca, $id_modelo, $id_color, $imei, $fecha, $estado);

/* DEBUG IMPORTANTE */
if(!$stmt->execute()){
  echo "ERROR AL GUARDAR: " . $stmt->error;
  exit;
}

/* OK */
header("Location: lista.php?msg=guardado");

$conexion->close();
?>