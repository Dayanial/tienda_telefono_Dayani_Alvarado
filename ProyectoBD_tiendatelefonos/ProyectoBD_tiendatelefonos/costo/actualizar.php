<?php
include("../conexionBD.php");

$id = $_POST['id_precio'];
$marca = $_POST['id_marca'];
$modelo = $_POST['id_modelo'];
$color = $_POST['id_color'];
$precio = $_POST['precio'];

$stmt = $conexion->prepare("
UPDATE costo 
SET id_marca=?, id_modelo=?, id_color=?, precio=? 
WHERE id_precio=?
");

$stmt->bind_param("iiidi", $marca, $modelo, $color, $precio, $id);

if($stmt->execute()){
  header("Location: lista.php?msg=actualizado");
} else {
  header("Location: lista.php?msg=error");
}
?>