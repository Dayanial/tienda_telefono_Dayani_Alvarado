<?php
include("../conexionBD.php");

$id = intval($_GET['id']);

$conexion->query("DELETE FROM modelo WHERE id_modelo=$id");

header("Location: lista.php?msg=eliminado");
?>