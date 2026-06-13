<?php
include("../conexionBD.php");

$sql = "
SELECT 
  b.id_baja,
  t.IMEI,
  b.fecha_baja
FROM baja b
INNER JOIN telefono t ON b.id_telefono = t.id_telefono
ORDER BY b.id_baja DESC
";

$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Bajas</title>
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
      <h1>Gestión de <span>Bajas</span> </h1>
      <a href="registrar.php" class="btn btn-primary">+ Nueva Baja</a>
    </div>

    <div class="panel">

      <div class="panel-header">
        <h2>Listado de Bajas</h2>
      </div>

      <div class="panel-body">

        <div class="table-wrapper">

          <table>

            <thead>
              <tr>
                <th>ID Baja</th>
                <th>IMEI</th>
                <th>Fecha de Baja</th>
              </tr>
            </thead>

            <tbody>

              <?php if($resultado && $resultado->num_rows > 0): ?>
                <?php while($f = $resultado->fetch_assoc()): ?>

                <tr>

                  <td>
                    <span class="badge-id">#<?= str_pad($f['id_baja'],4,'0',STR_PAD_LEFT) ?></span>
                  </td>

                  <td><?= $f['IMEI'] ?></td>

                  <td><?= $f['fecha_baja'] ?></td>

                </tr>

                <?php endwhile; ?>
              <?php else: ?>
                <tr>
                  <td colspan="3">
                    <div class="empty-state">
                      <div class="empty-icon">📵</div>
                      <p>No hay bajas registradas.</p>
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