<?php
include("../conexionBD.php");

$id = intval($_POST['id_modelo'] ?? 0);
$nombre_marca = trim($_POST['nombre_marca'] ?? '');
$nombre_modelo = trim($_POST['nombre_modelo'] ?? '');

if($id <= 0 || empty($nombre_marca) || empty($nombre_modelo)){
    header("Location: lista.php?msg=error");
    exit;
}

/* Buscar ID de la marca */
$stmt = $conexion->prepare("
    SELECT id_marca
    FROM marca
    WHERE nombre_marca = ?
");
$stmt->bind_param("s", $nombre_marca);
$stmt->execute();

$resultado = $stmt->get_result();
$marca = $resultado->fetch_assoc();

if(!$marca){
    header("Location: lista.php?msg=marca_no_existe");
    exit;
}

$id_marca = $marca['id_marca'];

/* Actualizar modelo */
$stmt = $conexion->prepare("
    UPDATE modelo
    SET id_marca = ?, nombre_modelo = ?
    WHERE id_modelo = ?
");

$stmt->bind_param("isi", $id_marca, $nombre_modelo, $id);

if(!$stmt->execute()){
    echo "ERROR: " . $stmt->error;
    exit;
}

header("Location: lista.php?msg=actualizado");
exit;
?>