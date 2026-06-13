<?php
include("../conexionBD.php");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Registrar Baja</title>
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
      <a href="../telefono/lista.php"><span class="icon">📱</span> Teléfonos</a>
      <a href="../venta/lista.php"><span class="icon">💰</span> Ventas</a>
      <a href="../baja/lista.php" class="active"><span class="icon">📵</span> Bajas</a>
      <a href="../costo/lista.php"><span class="icon">💸</span> Costos</a>
    </nav>

    <div class="sidebar-footer">
      <a href="../index.php">🔙 Inicio</a>
    </div>
  </aside>

  <!-- CONTENIDO -->
  <main class="main-content">

    <div class="topbar">
      <h1>Nueva <span>Baja</span> 📵</h1>
      <a href="lista.php" class="btn btn-outline">← Ver lista</a>
    </div>

    <div class="panel" style="max-width:600px;">

      <div class="panel-header">
        <h2>Registrar Baja</h2>
      </div>

      <div class="panel-body">

        <!-- MENSAJES -->
        <?php if(isset($_GET['error'])): ?>

          <?php if($_GET['error'] == 'vacio'): ?>
            <div class="alert alert-warning">
              ⚠️ Debes seleccionar un IMEI.
            </div>
          <?php endif; ?>

          <?php if($_GET['error'] == 'noexiste'): ?>
            <div class="alert alert-danger">
              ❌ El IMEI no existe.
            </div>
          <?php endif; ?>

          <?php if($_GET['error'] == 'ocupado'): ?>
            <div class="alert alert-danger">
              ❌ Este teléfono ya fue vendido o dado de baja.
            </div>
          <?php endif; ?>

          <?php if($_GET['error'] == 'general'): ?>
            <div class="alert alert-danger">
              ❌ Ocurrió un error al registrar la baja.
            </div>
          <?php endif; ?>

        <?php endif; ?>

        <!-- FORMULARIO -->
        <form action="guardar.php" method="POST">

          <div class="form-group">
            <label>Selecciona o escribe IMEI</label>

            <input
              list="telefonos"
              name="imei"
              placeholder="Ej: 123456789012345"
              required>

            <datalist id="telefonos">
              <?php
              $q = $conexion->query("
                SELECT IMEI
                FROM telefono
                WHERE estado = 1
              ");

              while($r = $q->fetch_assoc()){
                echo "<option value='{$r['IMEI']}'>";
              }
              ?>
            </datalist>

          </div>

          <div class="form-actions">
            <button type="submit" class="btn btn-danger">
              📵 Dar de baja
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