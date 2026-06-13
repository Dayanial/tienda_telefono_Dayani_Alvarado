<?php
include("../conexionBD.php");

$sql = "
SELECT 
  t.id_telefono,
  m.nombre_marca,
  mo.nombre_modelo,
  c.nombre_color,
  t.IMEI,
  t.fecha_r,
  t.estado
FROM telefono t
INNER JOIN marca m ON t.id_marca = m.id_marca
INNER JOIN modelo mo ON t.id_modelo = mo.id_modelo
INNER JOIN color c ON t.id_color = c.id_color
";

$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Teléfonos</title>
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
      <h1>Gestión de <span>Teléfonos</span> </h1>
      <div class="topbar-actions">
        <a href="registrar.php" class="btn btn-primary">＋ Nuevo Teléfono</a>
      </div>
    </div>

    <div class="panel">

      <div class="panel-header">
        <h2>Listado de Teléfonos</h2>
      </div>

      <div class="panel-body">

        <div class="table-wrapper">

          <table>

            <thead>
              <tr>
                <th>ID</th>
                <th>Marca</th>
                <th>Modelo</th>
                <th>Color</th>
                <th>IMEI</th>
                <th>Fecha</th>
                <th>Estado</th>
                <th>Acciones</th>
              </tr>
            </thead>

            <tbody>

              <?php if($resultado && $resultado->num_rows > 0): ?>
                <?php while($f = $resultado->fetch_assoc()): ?>

                <tr>
                  <td>
                    <span class="badge-id">#<?= str_pad($f['id_telefono'],4,'0',STR_PAD_LEFT) ?></span>
                  </td>

                  <td><?= $f['nombre_marca'] ?></td>
                  <td><?= $f['nombre_modelo'] ?></td>
                  <td><?= $f['nombre_color'] ?></td>
                  <td><?= $f['IMEI'] ?></td>
                  <td><?= $f['fecha_r'] ?></td>

                  <td>
                    <?php if($f['estado'] == 1): ?>
                      <span class="btn btn-primary btn-sm">Disponible</span>
                    <?php else: ?>
                      <span class="btn btn-danger btn-sm">Baja</span>
                    <?php endif; ?>
                  </td>

                  <td class="td-actions">

                    <a href="editar.php?id=<?= $f['id_telefono'] ?>"
                       class="btn btn-warning btn-sm">
                       ✏️ Editar
                    </a>

                    <a href="eliminar.php?id=<?= $f['id_telefono'] ?>"
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('¿Eliminar teléfono?')">
                       🗑️Eliminar
                    </a>

                  </td>
                </tr>

                <?php endwhile; ?>
              <?php else: ?>
                <tr>
                  <td colspan="8">
                    <div class="empty-state">
                      <div class="empty-icon">📱</div>
                      <p>No hay teléfonos registrados.</p>
                    </div>
                  </td>
                </tr>
              <?php endif; ?>

            </tbody>

          </table>

        </div>

      </div>
    </div>

  </main>
</div>

</body>
</html>