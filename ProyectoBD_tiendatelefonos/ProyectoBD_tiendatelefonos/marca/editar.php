<?php
include("../conexionBD.php");
$id = intval($_GET['id'] ?? 0);
if($id <= 0){ header("Location: lista.php"); exit; }
$stmt = $conexion->prepare("SELECT * FROM marca WHERE id_marca = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$marca = $stmt->get_result()->fetch_assoc();
if(!$marca){ header("Location: lista.php"); exit; }
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Editar Marca — PhoneShop</title>
 <link rel="stylesheet" href="../css/estilos.css?v=3">
</head>
<body>
<div class="layout">

  <aside class="sidebar">
    <div class="sidebar-logo">
      <h2>📱 PhoneShop</h2>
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
      <h1>Editar <span>Marca</span> ✏️</h1>
      <div class="topbar-actions">
        <a href="lista.php" class="btn btn-outline">← Regresar</a>
      </div>
    </div>

    <div class="panel" style="max-width:520px;">
      <div class="panel-header">
        <h2>Editando: <?= htmlspecialchars($marca['nombre_marca']) ?></h2>
      </div>
      <div class="panel-body">
        <form action="actualizar.php" method="POST">
          <input type="hidden" name="id_marca" value="<?= $marca['id_marca'] ?>">
          <div class="form-group">
            <label>Nombre de la Marca</label>
            <input type="text" name="nombre_marca"
                   value="<?= htmlspecialchars($marca['nombre_marca']) ?>"
                   required maxlength="100">
          </div>
          <div class="form-actions">
            <button type="submit" class="btn btn-primary">💾 Actualizar</button>
            <a href="lista.php" class="btn btn-outline">Cancelar</a>
          </div>
        </form>
      </div>
    </div>

  </main>
</div>
</body>
</html>