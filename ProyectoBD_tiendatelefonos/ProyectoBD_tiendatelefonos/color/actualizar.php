<?php
include("../conexionBD.php");

$id = $_POST['id_color'];
$nombre = $_POST['nombre_color'];

$stmt = $conexion->prepare("UPDATE color SET nombre_color=? WHERE id_color=?");
$stmt->bind_param("si", $nombre, $id);

$stmt->execute();

header("Location: lista.php?msg=actualizado");
?>