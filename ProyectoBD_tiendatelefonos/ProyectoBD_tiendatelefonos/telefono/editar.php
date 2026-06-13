<?php
include("../conexionBD.php");

$id = intval($_GET['id'] ?? 0);

if($id <= 0){
    header("Location: lista.php");
    exit;
}

$stmt = $conexion->prepare("
SELECT t.*, 
       ma.nombre_marca,
       mo.nombre_modelo,
       co.nombre_color
FROM telefono t
LEFT JOIN marca ma ON t.id_marca = ma.id_marca
LEFT JOIN modelo mo ON t.id_modelo = mo.id_modelo
LEFT JOIN color co ON t.id_color = co.id_color
WHERE t.id_telefono = ?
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
<title>Editar Teléfono — PhoneShop</title>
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

<main class="main-content">

    <div class="topbar">
        <h1>Editar <span>Teléfono</span> 📱</h1>

        <div class="topbar-actions">
            <a href="lista.php" class="btn btn-outline">
                ← Regresar
            </a>
        </div>
    </div>

    <div class="panel" style="max-width:700px;">
        <div class="panel-header">
            <h2>Editar Teléfono</h2>
        </div>

        <div class="panel-body">

            <form action="actualizar.php" method="POST">

                <input type="hidden"
                       name="id_telefono"
                       value="<?= $data['id_telefono'] ?>">

                <!-- MARCA -->
                <div class="form-group">
                    <label>Marca</label>

                    <input list="lista_marcas"
                           name="nombre_marca"
                           value="<?= htmlspecialchars($data['nombre_marca']) ?>"
                           required>

                    <datalist id="lista_marcas">
                        <?php
                        $marcas = $conexion->query("
                        SELECT nombre_marca
                        FROM marca
                        ORDER BY nombre_marca
                        ");

                        while($m = $marcas->fetch_assoc()){
                            echo "<option value='".$m['nombre_marca']."'>";
                        }
                        ?>
                    </datalist>
                </div>

                <!-- MODELO -->
                <div class="form-group">
                    <label>Modelo</label>

                    <input list="lista_modelos"
                           name="nombre_modelo"
                           value="<?= htmlspecialchars($data['nombre_modelo']) ?>"
                           required>

                    <datalist id="lista_modelos">
                        <?php
                        $modelos = $conexion->query("
                        SELECT nombre_modelo
                        FROM modelo
                        ORDER BY nombre_modelo
                        ");

                        while($m = $modelos->fetch_assoc()){
                            echo "<option value='".$m['nombre_modelo']."'>";
                        }
                        ?>
                    </datalist>
                </div>

                <!-- COLOR -->
                <div class="form-group">
                    <label>Color</label>

                    <input list="lista_colores"
                           name="nombre_color"
                           value="<?= htmlspecialchars($data['nombre_color']) ?>"
                           required>

                    <datalist id="lista_colores">
                        <?php
                        $colores = $conexion->query("
                        SELECT nombre_color
                        FROM color
                        ORDER BY nombre_color
                        ");

                        while($c = $colores->fetch_assoc()){
                            echo "<option value='".$c['nombre_color']."'>";
                        }
                        ?>
                    </datalist>
                </div>

                <!-- IMEI -->
                <div class="form-group">
                    <label>IMEI</label>

                    <input type="text"
                           name="IMEI"
                           maxlength="15"
                           value="<?= htmlspecialchars($data['IMEI']) ?>"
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