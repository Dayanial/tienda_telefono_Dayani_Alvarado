<?php include("../conexionBD.php"); ?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registrar Venta</title>
<link rel="stylesheet" href="../css/estilos.css?v=3">
</head>

<body>

<div class="layout">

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
</aside>

<main class="main-content">

<div class="topbar">
  <h1>Nueva <span>Venta</span></h1>
  <a href="lista.php" class="btn btn-outline">← Ver lista</a>
</div>

<div class="panel" style="max-width:600px;">
<div class="panel-header">
  <h2>Registrar venta</h2>
</div>

<div class="panel-body">

<form action="guardar.php" method="POST">

<!-- IMEI -->
<div class="form-group">
  <label>IMEI</label>
  <input list="imei_list" name="imei" required>

  <datalist id="imei_list">
    <?php
    $q = $conexion->query("SELECT IMEI FROM telefono WHERE estado=1");
    while($r = $q->fetch_assoc()){
      echo "<option value='{$r['IMEI']}'></option>";
    }
    ?>
  </datalist>
</div>

<!-- PRECIO -->
<div class="form-group">
  <label>Precio</label>
  <input type="number" step="0.01" name="precio" required>
</div>

<div class="form-actions">
  <button type="submit" class="btn btn-primary">Guardar</button>
</div>

</form>

</div>
</div>

</main>

</div>

</body>
</html>