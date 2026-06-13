<?php include("../conexionBD.php"); ?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registrar Color</title>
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
  <a href="../color/lista.php" class="active"><span class="icon">🎨</span> Colores</a>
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
      <h1>Nuevo <span>Color</span> 🎨</h1>
      <a href="lista.php" class="btn btn-outline">← Ver lista</a>
    </div>

    <div class="panel" style="max-width:500px;">
      <div class="panel-header">
        <h2>Registrar Color</h2>
      </div>

      <div class="panel-body">

        <?php if(isset($_GET['error'])): ?>
          <div class="alert alert-danger">❌ El color no puede estar vacío</div>
        <?php endif; ?>

        <?php if(isset($_GET['msg']) && $_GET['msg']=='duplicado'): ?>
          <div class="alert alert-warning">⚠️ Este color ya existe</div>
        <?php endif; ?>

        <form action="guardar.php" method="POST">

          <div class="form-group">
            <label>Nombre del Color</label>
            <input type="text" name="nombre_color" placeholder="Ej: Rojo, Azul, Negro..." required>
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