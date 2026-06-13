<?php
include("../conexionBD.php");

$id = intval($_GET['id'] ?? 0);

if($id <= 0){
  header("Location: lista.php");
  exit;
}

$stmt = $conexion->prepare("
SELECT 
venta.id_venta,
venta.precio,
venta.fecha_v,
telefono.id_telefono,
telefono.IMEI
FROM venta
LEFT JOIN telefono 
ON venta.id_telefono = telefono.id_telefono
WHERE venta.id_venta = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$data = $stmt->get_result()->fetch_assoc();

if(!$data){
  header("Location: lista.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar Venta</title>
<link rel="stylesheet" href="../css/estilos.css?v=3">
</head>

<body>

<div class="layout">

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="sidebar-logo">
    <h2>Tienda de Teléfonos</h2>
    <span>Panel de control</span>
  </div>

  <nav>
  <a href="../index.php"><span class="icon">🏠</span> Inicio</a>
  <a href="../marca/lista.php"><span class="icon">🏷️</span> Marcas</a>
  <a href="../modelo/lista.php"><span class="icon">📋</span> Modelos</a>
  <a href="../color/lista.php"><span class="icon">🎨</span> Colores</a>
  <a href="../telefono/lista.php"><span class="icon">📱</span> Teléfonos</a>
  <a href="../venta/lista.php" class="active"><span class="icon">💰</span> Ventas</a>
  <a href="../baja/lista.php"><span class="icon">📵</span> Bajas</a>
  <a href="../costo/lista.php"><span class="icon">💸</span> Costos</a>
</nav>

  <div class="sidebar-footer">
    <a href="../index.php">🔙 Inicio</a>
  </div>
</aside>

<!-- MAIN -->
<main class="main-content">

<div class="topbar">
  <h1>Editar <span>Venta</span> 💰</h1>
  <a href="lista.php" class="btn btn-outline">← Regresar</a>
</div>

<div class="panel" style="max-width:600px;">
<div class="panel-header">
  <h2>Actualizar venta</h2>
</div>

<div class="panel-body">

<form action="actualizar.php" method="POST">

<input type="hidden" name="id_venta" value="<?= $data['id_venta'] ?>">

<!-- IMEI -->
<div class="form-group">
  <label>IMEI del teléfono</label>

  <input list="imei_list"
         name="imei"
         value="<?= htmlspecialchars($data['IMEI']) ?>"
         required>

  <datalist id="imei_list">
    <?php
    $q = $conexion->query("
      SELECT IMEI FROM telefono WHERE estado = 1
    ");

    while($r = $q->fetch_assoc()){
      echo "<option value='{$r['IMEI']}'></option>";
    }
    ?>
  </datalist>
</div>

<!-- PRECIO -->
<div class="form-group">
  <label>Precio</label>

  <input type="number"
         step="0.01"
         name="precio"
         value="<?= $data['precio'] ?>"
         required>
</div>

<!-- FECHA -->
<div class="form-group">
  <label>Fecha de venta</label>

  <input type="date"
         name="fecha_v"
         value="<?= $data['fecha_v'] ?>"
         required>
</div>

<div class="form-actions">

  <button type="submit" class="btn btn-primary">
    💾 Actualizar
  </button>

  <a href="lista.php" class="btn btn-outline">
    Cancelar
  </a>

</div>

</form>

</div>
</div>

</main>

</div>

</body>
</html>