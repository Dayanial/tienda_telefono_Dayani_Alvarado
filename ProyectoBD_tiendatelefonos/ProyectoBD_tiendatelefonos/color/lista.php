<?php
include("../conexionBD.php");

$resultado = $conexion->query("SELECT * FROM color ORDER BY id_color DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Colores</title>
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
  <a href="../modelo/lista.php"><span class="icon">📋</span> Modelos</a>
  <a href="../color/lista.php" class="active"><span class="icon">🎨</span> Colores</a>
  <a href="../telefono/lista.php"><span class="icon">📱</span> Teléfonos</a>
  <a href="../venta/lista.php"><span class="icon">💰</span> Ventas</a>
  <a href="../baja/lista.php"><span class="icon">📵</span> Bajas</a>
  <a href="../costo/lista.php"><span class="icon">💸</span> Costos</a>
</nav>
  </aside>

  <main class="main-content">

    <div class="topbar">
      <h1>Gestión de <span>Colores</span> </h1>
      <a href="registrar.php" class="btn btn-primary">＋ Nuevo Color</a>
    </div>

    <div class="panel">
      <div class="panel-body">

        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Color</th>
              <th>Acciones</th>
            </tr>
          </thead>

          <tbody>
            <?php while($fila = $resultado->fetch_assoc()): ?>
          <tr>
  <td>
    <span class="badge-id">
      #<?= str_pad($fila['id_color'], 4, '0', STR_PAD_LEFT) ?>
    </span>
  </td>

  <td><?= $fila['nombre_color'] ?></td>

  <td>
    <a class="btn btn-warning btn-sm"
       href="editar.php?id=<?= $fila['id_color'] ?>">
       ✏️ Editar
    </a>

    <a class="btn btn-danger btn-sm"
       href="eliminar.php?id=<?= $fila['id_color'] ?>"
       onclick="return confirm('¿Eliminar?')">
       🗑️ Eliminar
    </a>
  </td>
</tr>
            <?php endwhile; ?>
          </tbody>

        </table>

      </div>
    </div>

  </main>
</div>

</body>
</html>