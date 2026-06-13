<?php
include("../conexionBD.php");

$busqueda = isset($_GET['buscar']) ? $conexion->real_escape_string(trim($_GET['buscar'])) : '';
$por_pagina = 8;
$pagina = isset($_GET['pagina']) ? max(1, intval($_GET['pagina'])) : 1;
$offset = ($pagina - 1) * $por_pagina;
$where = $busqueda ? "WHERE nombre_marca LIKE '%$busqueda%'" : '';
$total = $conexion->query("SELECT COUNT(*) as total FROM marca $where")->fetch_assoc()['total'];
$total_paginas = ceil($total / $por_pagina);
$resultado = $conexion->query("SELECT * FROM marca $where ORDER BY id_marca DESC LIMIT $por_pagina OFFSET $offset");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Marcas — PhoneShop</title>
 <link rel="stylesheet" href="../css/estilos.css?v=3">
</head>
<body>
<div class="layout">

  <aside class="sidebar">
    <div class="sidebar-logo">
      <h2>Tienda de Teléfonos</h2>
      <span>Panel de Control</span>
    </div>
    <nav>
      <a href="../index.php"><span class="icon">🏠</span> Inicio</a>
      <a href="../marca/lista.php" class="active"><span class="icon">🏷️</span> Marcas</a>
      <a href="../modelo/lista.php"><span class="icon">📋</span> Modelos</a>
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

  <main class="main-content">

    <div class="topbar">
      <h1>Gestión de <span>Marcas</span> </h1>
      <div class="topbar-actions">
        <a href="registrar.php" class="btn btn-primary">＋ Nueva Marca</a>
      </div>
    </div>

    <?php if(isset($_GET['msg'])): ?>
      <?php if($_GET['msg']=='guardado'): ?>
        <div class="alert alert-success">✅ Marca registrada correctamente.</div>
      <?php elseif($_GET['msg']=='actualizado'): ?>
        <div class="alert alert-success">✅ Marca actualizada correctamente.</div>
      <?php elseif($_GET['msg']=='eliminado'): ?>
        <div class="alert alert-danger">🗑️ Marca eliminada.</div>
      <?php elseif($_GET['msg']=='duplicado'): ?>
        <div class="alert alert-warning">⚠️ Esa marca ya existe.</div>
      <?php endif; ?>
    <?php endif; ?>

    <div class="panel">
      <div class="panel-header">
        <h2>Listado de Marcas <small style="font-size:.8rem;font-weight:400;color:#9E6B85;">(<?= $total ?> registros)</small></h2>
        <form method="GET" style="display:flex;gap:8px;align-items:center;">
          <div class="search-bar">
            <span class="search-icon">🔍</span>
            <input type="text" name="buscar" placeholder="Buscar marca..." value="<?= htmlspecialchars($busqueda) ?>">
          </div>
          <button type="submit" class="btn btn-primary btn-sm">Buscar</button>
          <?php if($busqueda): ?>
            <a href="lista.php" class="btn btn-outline btn-sm">✕ Limpiar</a>
          <?php endif; ?>
        </form>
      </div>

      <div class="panel-body">
        <div class="table-wrapper">
          <table>
            <thead>
              <tr>
                <th>ID</th>
                <th>Nombre de la Marca</th>
                <th>Acciones</th>
              </tr>
            </thead>
            <tbody>
              <?php if($resultado && $resultado->num_rows > 0): ?>
                <?php while($fila = $resultado->fetch_assoc()): ?>
                <tr>
                  <td><span class="badge-id">#<?= str_pad($fila['id_marca'],4,'0',STR_PAD_LEFT) ?></span></td>
                  <td><?= htmlspecialchars($fila['nombre_marca']) ?></td>
                  <td>
                    <div class="td-actions">
                      <a href="editar.php?id=<?= $fila['id_marca'] ?>" class="btn btn-warning btn-sm">✏️ Editar</a>
                      <a href="eliminar.php?id=<?= $fila['id_marca'] ?>"
                         class="btn btn-danger btn-sm"
                         onclick="return confirm('¿Eliminar <?= htmlspecialchars($fila['nombre_marca']) ?>?')">
                         🗑️ Eliminar
                      </a>
                    </div>
                  </td>
                </tr>
                <?php endwhile; ?>
              <?php else: ?>
                <tr><td colspan="3">
                  <div class="empty-state">
                    <div class="empty-icon">🔍</div>
                    <p>No hay marcas registradas aún.</p>
                  </div>
                </td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <?php if($total_paginas > 1): ?>
        <div class="pagination">
          <?php if($pagina > 1): ?>
            <a href="?pagina=<?= $pagina-1 ?>&buscar=<?= urlencode($busqueda) ?>">‹</a>
          <?php endif; ?>
          <?php for($i=1; $i<=$total_paginas; $i++): ?>
            <?php if($i==$pagina): ?>
              <span class="current"><?= $i ?></span>
            <?php else: ?>
              <a href="?pagina=<?= $i ?>&buscar=<?= urlencode($busqueda) ?>"><?= $i ?></a>
            <?php endif; ?>
          <?php endfor; ?>
          <?php if($pagina < $total_paginas): ?>
            <a href="?pagina=<?= $pagina+1 ?>&buscar=<?= urlencode($busqueda) ?>">›</a>
          <?php endif; ?>
        </div>
        <?php endif; ?>

      </div>
    </div>

  </main>
</div>
</body>
</html>