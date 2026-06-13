<?php
include("../conexionBD.php");

$imei   = trim($_POST['imei'] ?? '');
$precio = trim($_POST['precio'] ?? '');

if(empty($imei) || empty($precio)){
    die("Faltan datos.");
}

$fecha_v = date('Y-m-d');

/* Buscar teléfono por IMEI */
$stmt = $conexion->prepare("
SELECT id_telefono, estado
FROM telefono
WHERE IMEI = ?
");

$stmt->bind_param("s", $imei);
$stmt->execute();

$resultado = $stmt->get_result();
$telefono = $resultado->fetch_assoc();

$stmt->close();

if(!$telefono){
    die("El IMEI no existe.");
}

$id_telefono = $telefono['id_telefono'];

if($telefono['estado'] == 0){
    die("Este teléfono ya fue vendido o dado de baja.");
}

/* INICIAR TRANSACCIÓN */
$conexion->begin_transaction();

try {

    /* Registrar venta */
    $stmt = $conexion->prepare("
    INSERT INTO venta (id_telefono, precio, fecha_v)
    VALUES (?, ?, ?)
    ");

    $stmt->bind_param(
        "ids",
        $id_telefono,
        $precio,
        $fecha_v
    );

    $stmt->execute();
    $stmt->close();

    /* Marcar teléfono como no disponible */
    $stmt = $conexion->prepare("
    UPDATE telefono
    SET estado = 0
    WHERE id_telefono = ?
    ");

    $stmt->bind_param("i", $id_telefono);
    $stmt->execute();
    $stmt->close();

    $conexion->commit();

    header("Location: lista.php?msg=guardado");
    exit;

} catch (Exception $e) {

    $conexion->rollback();

    die("Error: " . $e->getMessage());
}

$conexion->close();
?>