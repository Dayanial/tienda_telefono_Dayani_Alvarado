<?php
include("../conexionBD.php");

$sql = "
SELECT 
venta.id_venta,
telefono.IMEI,
venta.precio,
venta.fecha_v
FROM venta
LEFT JOIN telefono 
ON venta.id_telefono = telefono.id_telefono
";

$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Lista de Ventas</title>
<link rel="stylesheet" href="../css/estilos.css?v=3">
</head>

<body>

<div class="layout">

<!-- SIDEBAR -->
<aside class="sidebar">
  <div class="sidebar-logo">
    <h2>Tienda de Teléfonos</h2>
    <span>Panel de control</span>
  </div>

  <nav>
  <a href="../index.php"><span class="icon">🏠</span> Inicio</a>
  <a href="../marca/lista.php"><span class="icon">🏷️</span> Marcas</a>
  <a href="../modelo/lista.php"><span class="icon">📋</span> Modelos</a>
  <a href="../color/lista.php"><span class="icon">🎨</span> Colores</a>
  <a href="../telefono/lista.php"><span class="icon">📱</span> Teléfonos</a>
  <a href="../venta/lista.php" class="active"><span class="icon">💰</span> Ventas</a>
  <a href="../baja/lista.php"><span class="icon">📵</span> Bajas</a>
  <a href="../costo/lista.php"><span class="icon">💸</span> Costos</a>
</nav>

  <div class="sidebar-footer">
    <a href="../index.php">🔙 Inicio</a>
  </div>
</aside>

<!-- MAIN -->
<main class="main-content">

<div class="topbar">
  <h1>Lista de <span>Ventas</span></h1>
  <a href="registrar.php" class="btn btn-primary">+ Nueva Venta</a>
</div>

<div class="panel">

  <div class="panel-header">
    <h2>Ventas registradas</h2>
  </div>

  <div class="panel-body">

    <div class="table-wrapper">

      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>IMEI</th>
            <th>Precio</th>
            <th>Fecha</th>
            <th>Acciones</th>
          </tr>
        </thead>

        <tbody>

        <?php while($fila = $resultado->fetch_assoc()) { ?>

          <tr>

  <td>
    <span class="badge-id">
      #<?= str_pad($fila['id_venta'], 4, '0', STR_PAD_LEFT) ?>
    </span>
  </td>

  <td>
    <?= $fila['IMEI'] ?? 'Sin asignar' ?>
  </td>

  <td>
    $<?= number_format($fila['precio'] ?? 0, 2) ?>
  </td>

  <td>
    <?= $fila['fecha_v'] ?>
  </td>

  <td class="td-actions">

    <a href="editar.php?id=<?= $fila['id_venta'] ?>"
       class="btn btn-warning btn-sm">
      ✏️ Editar
    </a>

    <a href="eliminar.php?id=<?= $fila['id_venta'] ?>"
       class="btn btn-danger btn-sm"
       onclick="return confirm('¿Eliminar venta?')">
      🗑️ Eliminar
    </a>

  </td>

</tr>

        <?php } ?>

        </tbody>
      </table>

    </div>

  </div>

</div>

</main>

</div>

</body>
</html>