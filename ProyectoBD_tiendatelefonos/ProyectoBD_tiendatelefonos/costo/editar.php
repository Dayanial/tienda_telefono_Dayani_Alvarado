<?php
include("../conexionBD.php");

$id = intval($_GET['id']);

$stmt = $conexion->prepare("SELECT * FROM costo WHERE id_precio = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();
$data = $resultado->fetch_assoc();

if(!$data){
    header("Location: lista.php");
    exit;
}

$marcas = $conexion->query("SELECT * FROM marca ORDER BY nombre_marca");
$modelos = $conexion->query("SELECT * FROM modelo ORDER BY nombre_modelo");
$colores = $conexion->query("SELECT * FROM color ORDER BY nombre_color");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Precio</title>
    <link rel="stylesheet" href="../css/estilos.css?v=3">
</head>
<body>

<div class="layout">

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
    </aside>

    <main class="main-content">

        <div class="topbar">
            <h1>Editar <span>Precio</span> ✏️</h1>
            <a href="lista.php" class="btn btn-outline">← Regresar</a>
        </div>

        <div class="panel" style="max-width:520px;">
            <div class="panel-header">
                <h2>Editar Precio</h2>
            </div>

            <div class="panel-body">

                <form action="actualizar.php" method="POST">

                    <input type="hidden" name="id_precio" value="<?= $data['id_precio'] ?>">

                    <!-- MARCA -->
                    <div class="form-group">
                        <label>Marca</label>
                        <select name="id_marca" required>
                            <?php while($m = $marcas->fetch_assoc()): ?>
                                <option value="<?= $m['id_marca'] ?>"
                                    <?= ($m['id_marca'] == $data['id_marca']) ? 'selected' : '' ?>>
                                    <?= $m['nombre_marca'] ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <!-- MODELO -->
                    <div class="form-group">
                        <label>Modelo</label>
                        <select name="id_modelo" required>
                            <?php while($mo = $modelos->fetch_assoc()): ?>
                                <option value="<?= $mo['id_modelo'] ?>"
                                    <?= ($mo['id_modelo'] == $data['id_modelo']) ? 'selected' : '' ?>>
                                    <?= $mo['nombre_modelo'] ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <!-- COLOR -->
                    <div class="form-group">
                        <label>Color</label>
                        <select name="id_color" required>
                            <?php while($c = $colores->fetch_assoc()): ?>
                                <option value="<?= $c['id_color'] ?>"
                                    <?= ($c['id_color'] == $data['id_color']) ? 'selected' : '' ?>>
                                    <?= $c['nombre_color'] ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <!-- PRECIO -->
                    <div class="form-group">
                        <label>Precio</label>
                        <input
                            type="number"
                            step="0.01"
                            name="precio"
                            value="<?= $data['precio'] ?>"
                            required>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            💾 Actualizar
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </main>

</div>

</body>
</html>