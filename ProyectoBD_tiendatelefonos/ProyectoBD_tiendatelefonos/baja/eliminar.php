<?php
include("../conexionBD.php");

$id = intval($_GET['id']);

$conexion->query("DELETE FROM baja WHERE id_baja=$id");

header("Location: lista.php?msg=eliminado");
?>