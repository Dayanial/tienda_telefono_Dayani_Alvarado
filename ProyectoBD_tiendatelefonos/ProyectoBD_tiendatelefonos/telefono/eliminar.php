<?php
include("../conexionBD.php");

$id = intval($_GET['id']);

$conexion->query("DELETE FROM telefono WHERE id_telefono=$id");

header("Location: lista.php?msg=eliminado");
?>