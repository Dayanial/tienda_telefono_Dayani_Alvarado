<?php include("../conexionBD.php"); ?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registrar Teléfono</title>
 <link rel="stylesheet" href="../css/estilos.css?v=3">
</head>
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
  <a href="../modelo/lista.php"><span class="icon">📋</span> Modelos</a>
  <a href="../color/lista.php"><span class="icon">🎨</span> Colores</a>
  <a href="../telefono/lista.php" class="active"><span class="icon">📱</span> Teléfonos</a>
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
      <h1>Nuevo <span>Teléfono</span> 📱</h1>
      <a href="lista.php" class="btn btn-outline">← Ver lista</a>
    </div>

    <div class="panel" style="max-width:650px;">
      <div class="panel-header">
        <h2>Registrar Teléfono</h2>
      </div>

      <div class="panel-body">

        <form action="guardar.php" method="POST">

          <!-- MARCA -->
          <div class="form-group">
            <label>Marca</label>

            <input list="marcas"
                   name="nombre_marca"
                   placeholder="Ej: Samsung, Apple, Xiaomi..."
                   required>

            <datalist id="marcas">
              <?php
              $q = $conexion->query("SELECT nombre_marca FROM marca");
              while($r = $q->fetch_assoc()){
                echo "<option value='{$r['nombre_marca']}'>";
              }
              ?>
            </datalist>
          </div>

          <!-- MODELO -->
          <div class="form-group">
            <label>Modelo</label>

            <input list="modelos"
                   name="nombre_modelo"
                   placeholder="Ej: A56, iPhone 15, Redmi Note 13..."
                   required>

            <datalist id="modelos">
              <?php
              $q = $conexion->query("SELECT nombre_modelo FROM modelo");
              while($r = $q->fetch_assoc()){
                echo "<option value='{$r['nombre_modelo']}'>";
              }
              ?>
            </datalist>
          </div>

          <!-- COLOR -->
          <div class="form-group">
            <label>Color</label>

            <input list="colores"
                   name="nombre_color"
                   placeholder="Ej: Negro, Azul, Verde pastel..."
                   required>

            <datalist id="colores">
              <?php
              $q = $conexion->query("SELECT nombre_color FROM color");
              while($r = $q->fetch_assoc()){
                echo "<option value='{$r['nombre_color']}'>";
              }
              ?>
            </datalist>
          </div>

          <!-- IMEI -->
          <div class="form-group">
            <label>IMEI</label>

            <input type="text"
                   name="imei"
                   placeholder="Ej: 123456789012345"
                   maxlength="15"
                   required>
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