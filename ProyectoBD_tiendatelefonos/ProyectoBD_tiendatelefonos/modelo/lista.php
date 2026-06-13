<?php
include("../conexionBD.php");

$resultado = $conexion->query("
SELECT
    mo.id_modelo,
    mo.nombre_modelo,
    ma.nombre_marca
FROM modelo mo
LEFT JOIN marca ma
ON mo.id_marca = ma.id_marca
ORDER BY mo.id_modelo DESC
");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Modelos</title>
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
  <a href="../marca/lista.php"><span class="icon">🏷️</span> Marcas</a>
  <a href="../modelo/lista.php" class="active"><span class="icon">📋</span> Modelos</a>
  <a href="../color/lista.php"><span class="icon">🎨</span> Colores</a>
  <a href="../telefono/lista.php"><span class="icon">📱</span> Teléfonos</a>
  <a href="../venta/lista.php"><span class="icon">💰</span> Ventas</a>
  <a href="../baja/lista.php"><span class="icon">📵</span> Bajas</a>
  <a href="../costo/lista.php"><span class="icon">💸</span> Costos</a>
</nav>
  </aside>

  <main class="main-content">

    <div class="topbar">
      <h1>Gestión de <span>Modelos</span> </h1>
      <a href="registrar.php" class="btn btn-primary">＋ Nuevo Modelo</a>
    </div>

    <div class="panel">

      <div class="panel-body">

        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Marca</th>
              <th>Modelo</th>
              <th>Acciones</th>
            </tr>
          </thead>

          <tbody>

            <?php if($resultado && $resultado->num_rows > 0): ?>
              <?php while($fila = $resultado->fetch_assoc()): ?>
              <tr>

                <td>
                  <span class="badge-id">
                    #<?= $fila['id_modelo'] ?>
                  </span>
                </td>

                <td>
                  <?= htmlspecialchars($fila['nombre_marca']) ?>
                </td>

                <td>
                  <?= htmlspecialchars($fila['nombre_modelo']) ?>
                </td>

                <td>
                  <div class="td-actions">

                    <a class="btn btn-warning btn-sm"
                       href="editar.php?id=<?= $fila['id_modelo'] ?>">
                       ✏️ Editar
                    </a>

                    <a class="btn btn-danger btn-sm"
                       href="eliminar.php?id=<?= $fila['id_modelo'] ?>"
                       onclick="return confirm('¿Eliminar este modelo?')">
                       🗑️ Eliminar
                    </a>

                  </div>
                </td>

              </tr>
              <?php endwhile; ?>
            <?php else: ?>
              <tr>
                <td colspan="4">
                  <div class="empty-state">
                    <div class="empty-icon">📋</div>
                    <p>No hay modelos registrados.</p>
                  </div>
                </td>
              </tr>
            <?php endif; ?>

          </tbody>

        </table>

      </div>

    </div>

  </main>

</div>

</body>
</html>