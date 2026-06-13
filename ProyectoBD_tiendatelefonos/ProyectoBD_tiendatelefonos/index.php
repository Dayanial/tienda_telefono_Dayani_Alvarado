<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tienda de Teléfonos — Panel de Control</title>
  <link rel="stylesheet" href="css/estilos.css?v=3">
</head>
<body>
<div class="layout">

  <aside class="sidebar">
    <div class="sidebar-logo">
      <h2>Tienda de Teléfonos</h2>
      <span>Panel de Control</span>
    </div>
    <nav>
      <a href="index.php" class="active"><span class="icon">🏠</span> Inicio</a>
      <div class="sidebar-divider"></div>
      <a href="marca/lista.php"><span class="icon">🏷️</span> Marcas</a>
      <a href="modelo/lista.php"><span class="icon">📋</span> Modelos</a>
      <a href="color/lista.php"><span class="icon">🎨</span> Colores</a>
      <a href="telefono/lista.php"><span class="icon">📱</span> Teléfonos</a>
      <div class="sidebar-divider"></div>
      <a href="venta/lista.php"><span class="icon">💰</span> Ventas</a>
      <a href="baja/lista.php"><span class="icon">📵</span> Bajas</a>
      <a href="costo/lista.php"><span class="icon">💸</span> Costos</a>
    </nav>
    <div class="sidebar-footer">
      <a href="bienvenida.php">🔙 Bienvenida</a>
    </div>
  </aside>

  <main class="main-content">

    <div class="topbar">
      <div class="topbar-left">
        <h1>Panel Principal </h1>
        <p>Resumen general del sistema</p>
      </div>
    </div>

    <?php
    $con = new mysqli("localhost", "root", "Dayani2000", "tienda_telefonos");
    $modulos = [
      ['tabla'=>'marca',    'label'=>'Marcas',    'icon'=>'🏷️', 'reg'=>'marca/registrar.php',    'lista'=>'marca/lista.php'],
      ['tabla'=>'modelo',   'label'=>'Modelos',   'icon'=>'📋', 'reg'=>'modelo/registrar.php',   'lista'=>'modelo/lista.php'],
      ['tabla'=>'color',    'label'=>'Colores',   'icon'=>'🎨', 'reg'=>'color/registrar.php',    'lista'=>'color/lista.php'],
      ['tabla'=>'telefono', 'label'=>'Teléfonos', 'icon'=>'📱', 'reg'=>'telefono/registrar.php', 'lista'=>'telefono/lista.php'],
      ['tabla'=>'venta',    'label'=>'Ventas',    'icon'=>'💰', 'reg'=>'venta/registrar.php',    'lista'=>'venta/lista.php'],
      ['tabla'=>'baja',     'label'=>'Bajas',     'icon'=>'📵', 'reg'=>'baja/registrar.php',     'lista'=>'baja/lista.php'],
      ['tabla'=>'costo',    'label'=>'Costos',    'icon'=>'💸', 'reg'=>'costo/registrar.php',    'lista'=>'costo/lista.php'],
    ];
    ?>

    <!-- STATS -->
    <div class="stats-grid">
      <?php foreach($modulos as $m):
        $total = 0;
        $r = $con->query("SELECT COUNT(*) as total FROM {$m['tabla']}");
        if($r) $total = $r->fetch_assoc()['total'];
      ?>
      <div class="stat-card">
        <div class="stat-icon"><?= $m['icon'] ?></div>
        <div class="stat-info">
          <p><?= $m['label'] ?></p>
          <h3><?= $total ?></h3>
          
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- MÓDULOS -->
    <div class="panel">
      <div class="panel-header">
        <h2>Módulos del Sistema</h2>
        <span class="panel-badge">7 módulos activos</span>
      </div>
      <div class="cards-grid">
        <?php foreach($modulos as $m):
          $total = 0;
          $r = $con->query("SELECT COUNT(*) as total FROM {$m['tabla']}");
          if($r) $total = $r->fetch_assoc()['total'];
        ?>
        <div class="module-card">
          <div class="module-card-top">
            <div class="card-icon-wrap"><?= $m['icon'] ?></div>
            <div class="module-card-info">
              <h4><?= $m['label'] ?></h4>
              
            </div>
          </div>
          <div class="card-actions">
            <a href="<?= $m['reg'] ?>" class="btn btn-primary btn-sm">+ Registrar</a>
            <a href="<?= $m['lista'] ?>" class="btn btn-outline btn-sm">Ver lista</a>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

  </main>
</div>
</body>
</html>