<?php
include("../conexionBD.php");

$sql = "
SELECT 
    c.id_precio,
    m.nombre_marca,
    mo.nombre_modelo,
    co.nombre_color,
    c.precio
FROM costo c
LEFT JOIN marca m ON c.id_marca = m.id_marca
LEFT JOIN modelo mo ON c.id_modelo = mo.id_modelo
LEFT JOIN color co ON c.id_color = co.id_color
ORDER BY c.id_precio DESC
";

$resultado = $conexion->query($sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Lista de Costos</title>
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
  <a href="../venta/lista.php"><span class="icon">💰</span> Ventas</a>
  <a href="../baja/lista.php"><span class="icon">📵</span> Bajas</a>
  <a href="../costo/lista.php" class="active"><span class="icon">💸</span> Costos</a>
</nav>

        <div class="sidebar-footer">
            <a href="../index.php">🔙 Inicio</a>
        </div>
    </aside>

    <!-- MAIN -->
    <main class="main-content">

        <div class="topbar">
            <h1>Lista de <span>Costos</span></h1>

            <a href="registrar.php" class="btn btn-primary">
                + Nuevo Costo
            </a>
        </div>

        <div class="panel">

            <div class="panel-header">
                <h2>Costos registrados</h2>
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
                                <th>Precio</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if($resultado && $resultado->num_rows > 0): ?>

                            <?php while($f = $resultado->fetch_assoc()): ?>

                                <tr>

                                    <td>
                                        <span class="badge-id">
                                            #<?= str_pad($f['id_precio'], 4, '0', STR_PAD_LEFT) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= $f['nombre_marca'] ?? 'Sin marca' ?>
                                    </td>

                                    <td>
                                        <?= $f['nombre_modelo'] ?? 'Sin modelo' ?>
                                    </td>

                                    <td>
                                        <?= $f['nombre_color'] ?? 'Sin color' ?>
                                    </td>

                                    <td>
                                        $<?= number_format($f['precio'], 2) ?>
                                    </td>

                                    <td class="td-actions">

                                        <a href="editar.php?id=<?= $f['id_precio'] ?>"
                                           class="btn btn-warning btn-sm">
                                            ✏️ Editar
                                        </a>

                                        <a href="eliminar.php?id=<?= $f['id_precio'] ?>"
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('¿Eliminar este costo?')">
                                            🗑️ Eliminar
                                        </a>

                                    </td>

                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="6">

                                    <div class="empty-state">
                                        <div class="empty-icon">💸</div>
                                        <p>No hay costos registrados.</p>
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