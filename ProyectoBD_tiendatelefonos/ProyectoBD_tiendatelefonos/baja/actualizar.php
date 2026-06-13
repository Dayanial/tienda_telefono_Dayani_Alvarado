<?php
include("../conexionBD.php");

$id = $_POST['id_baja'];
$motivo = $_POST['motivo_baja'];
$id_tel = $_POST['id_telefono'];

$stmt = $conexion->prepare("UPDATE baja SET motivo_baja=?, id_telefono=? WHERE id_baja=?");
$stmt->bind_param("sii", $motivo, $id_tel, $id);

$stmt->execute();

header("Location: lista.php?msg=actualizado");
?>