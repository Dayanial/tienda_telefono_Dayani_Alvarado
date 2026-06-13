<?php
include("../conexionBD.php");

$id = intval($_GET['id'] ?? 0);

if($id <= 0){
  header("Location: lista.php");
  exit;
}

$stmt = $conexion->prepare("DELETE FROM marca WHERE id_marca = ?");
$stmt->bind_param("i", $id);

if($stmt->execute()){
  header("Location: lista.php?msg=eliminado");
} else {
  header("Location: lista.php?msg=error");
}
$stmt->close();
$conexion->close();
?>