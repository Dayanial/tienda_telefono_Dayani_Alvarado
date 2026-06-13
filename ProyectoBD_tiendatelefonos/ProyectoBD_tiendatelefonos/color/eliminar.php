<?php
include("../conexionBD.php");

$id = intval($_GET['id']);

$conexion->query("DELETE FROM color WHERE id_color=$id");

header("Location: lista.php?msg=eliminado");
?>