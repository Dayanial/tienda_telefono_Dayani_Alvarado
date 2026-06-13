<?php
include("../conexionBD.php");

$id = intval($_GET['id'] ?? 0);

if($id <= 0){
    header("Location: lista.php");
    exit;
}

$stmt = $conexion->prepare("
    SELECT mo.*, ma.nombre_marca
    FROM modelo mo
    LEFT JOIN marca ma ON mo.id_marca = ma.id_marca
    WHERE mo.id_modelo = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();

$data = $stmt->get_result()->fetch_assoc();

if(!$data){
    header("Location: lista.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Modelo — PhoneShop</title>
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
            <a href="../marca/lista.php"><span class="icon">🏷️</span> Marcas</a>
            <a href="../modelo/lista.php" class="active"><span class="icon">📋</span> Modelos</a>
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
            <h1>Editar <span>Modelo</span> ✏️</h1>

            <div class="topbar-actions">
                <a href="lista.php" class="btn btn-outline">← Regresar</a>
            </div>
        </div>

        <div class="panel" style="max-width:600px;">
            <div class="panel-header">
                <h2>Editar Modelo</h2>
            </div>

            <div class="panel-body">

                <form action="actualizar.php" method="POST">

                    <input type="hidden"
                           name="id_modelo"
                           value="<?= $data['id_modelo'] ?>">

                    <div class="form-group">
                        <label>Marca</label>

                        <input
                            list="lista_marcas"
                            name="nombre_marca"
                            value="<?= htmlspecialchars($data['nombre_marca']) ?>"
                            placeholder="Ej: Samsung, Apple, Xiaomi..."
                            required>

                        <datalist id="lista_marcas">
                            <?php
                            $marcas = $conexion->query("
                                SELECT nombre_marca
                                FROM marca
                                ORDER BY nombre_marca
                            ");

                            while($m = $marcas->fetch_assoc()){
                                echo "<option value='".htmlspecialchars($m['nombre_marca'])."'>";
                            }
                            ?>
                        </datalist>
                    </div>

                    <div class="form-group">
                        <label>Nombre del Modelo</label>

                        <input type="text"
                               name="nombre_modelo"
                               value="<?= htmlspecialchars($data['nombre_modelo']) ?>"
                               placeholder="Ej: Galaxy S24"
                               required>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            💾 Actualizar
                        </button>

                        <a href="lista.php" class="btn btn-outline">
                            Cancelar
                        </a>
                    </div>

                </form>

            </div>
        </div>

    </main>

</div>

</body>
</html>