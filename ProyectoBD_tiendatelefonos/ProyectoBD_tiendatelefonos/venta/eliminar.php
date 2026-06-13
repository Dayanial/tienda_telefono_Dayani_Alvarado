<?php
include("../conexionBD.php");

$id = intval($_GET['id']);

$conexion->query("DELETE FROM venta WHERE id_venta=$id");

header("Location: lista.php?msg=eliminado");
?>