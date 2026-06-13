<?php include("../conexionBD.php"); ?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registrar Modelo</title>
 <link rel="stylesheet" href="../css/estilos.css?v=3">
<body>

<div class="layout">

  <!-- SIDEBAR -->
  <aside class="sidebar">
    <div class="sidebar-logo">
      <h2>Tienda de Teléfonos</h2>
      <span>Panel de Control</span>
    </div>

    <nav>
  <a href="../index.php"><span class="icon">🏠</span> Inicio</a>
  <a href="../marca/lista.php"><span class="icon">🏷️</span> Marcas</a>
  <a href="../modelo/lista.php" class="active"><span class="icon">📋</span> Modelos</a>
  <a href="../color/lista.php"><span class="icon">🎨</span> Colores</a>
  <a href="../telefono/lista.php"><span class="icon">📱</span> Teléfonos</a>
  <a href="../venta/lista.php"><span class="icon">💰</span> Ventas</a>
  <a href="../baja/lista.php"><span class="icon">📵</span> Bajas</a>
  <a href="../costo/lista.php"><span class="icon">💸</span> Costos</a>
</nav>

    <div class="sidebar-footer">
      <a href="../index.php">🔙 Inicio</a>
    </div>
  </aside>

  <!-- CONTENIDO -->
  <main class="main-content">

    <div class="topbar">
      <h1>Nuevo <span>Modelo</span> 📋</h1>
      <a href="lista.php" class="btn btn-outline">← Ver lista</a>
    </div>

    <div class="panel" style="max-width:600px;">
      <div class="panel-header">
        <h2>Registrar Modelo</h2>
      </div>

      <div class="panel-body">

        <?php if(isset($_GET['msg']) && $_GET['msg']=='duplicado'): ?>
          <div class="alert alert-warning">⚠️ Este modelo ya existe</div>
        <?php endif; ?>

        <?php if(isset($_GET['error'])): ?>
          <div class="alert alert-danger">❌ Error en el formulario</div>
        <?php endif; ?>

        <form action="guardar.php" method="POST">

          <!-- MARCA MIXTA -->
          <div class="form-group">
            <label>Marca</label>

            <input list="marcas" name="nombre_marca" placeholder="Ej: Samsung, Apple..." required>

            <datalist id="marcas">
              <?php
              $q = $conexion->query("SELECT nombre_marca FROM marca");
              while($r = $q->fetch_assoc()){
                echo "<option value='{$r['nombre_marca']}'>";
              }
              ?>
            </datalist>

          </div>

          <!-- MODELO MIXTO -->
          <div class="form-group">
            <label>Modelo</label>

            <input list="modelos" name="nombre_modelo" placeholder="Ej: A56, iPhone 15..." required>

            <datalist id="modelos">
              <?php
              $q = $conexion->query("SELECT nombre_modelo FROM modelo");
              while($r = $q->fetch_assoc()){
                echo "<option value='{$r['nombre_modelo']}'>";
              }
              ?>
            </datalist>

          </div>

          <div class="form-actions">
            <button class="btn btn-primary">💾 Guardar</button>
            <a href="lista.php" class="btn btn-outline">Cancelar</a>
          </div>

        </form>

      </div>
    </div>

  </main>
</div>

</body>
</html>