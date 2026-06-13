<?php
include("../conexionBD.php");

$id = intval($_GET['id']);
$r = $conexion->query("SELECT * FROM baja WHERE id_baja=$id");
$data = $r->fetch_assoc();
?>

<form action="actualizar.php" method="POST">
  <input type="hidden" name="id_baja" value="<?= $data['id_baja'] ?>">

  <input type="text" name="motivo_baja" value="<?= $data['motivo_baja'] ?>">
  <input type="number" name="id_telefono" value="<?= $data['id_telefono'] ?>">

  <button>Actualizar</button>
</form>