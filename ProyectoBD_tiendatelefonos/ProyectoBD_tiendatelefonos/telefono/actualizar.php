<?php
include("../conexionBD.php");

$id = $_POST['id_telefono'];

// aquí debes convertir nombres a IDs
$nombre_marca = $_POST['nombre_marca'];
$nombre_modelo = $_POST['nombre_modelo'];
$nombre_color = $_POST['nombre_color'];
$imei = $_POST['IMEI'];

// buscar IDs reales
$marca = $conexion->query("SELECT id_marca FROM marca WHERE nombre_marca='$nombre_marca'")->fetch_assoc()['id_marca'];

$modelo = $conexion->query("SELECT id_modelo FROM modelo WHERE nombre_modelo='$nombre_modelo'")->fetch_assoc()['id_modelo'];

$color = $conexion->query("SELECT id_color FROM color WHERE nombre_color='$nombre_color'")->fetch_assoc()['id_color'];

// UPDATE correcto
$stmt = $conexion->prepare("
UPDATE telefono 
SET id_marca=?, id_modelo=?, id_color=?, IMEI=?
WHERE id_telefono=?
");

$stmt->bind_param("iiisi", $marca, $modelo, $color, $imei, $id);

$stmt->execute();

header("Location: lista.php?msg=actualizado");
?>