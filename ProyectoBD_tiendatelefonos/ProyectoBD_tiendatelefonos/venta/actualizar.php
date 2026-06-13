<?php
include("../conexionBD.php");

$id = $_POST['id_venta'];
$imei = $_POST['imei'];
$precio = floatval($_POST['precio']);

// buscar telefono
$stmt = $conexion->prepare("
SELECT id_telefono 
FROM telefono 
WHERE IMEI = ?
");
$stmt->bind_param("s", $imei);
$stmt->execute();

$tel = $stmt->get_result()->fetch_assoc();

if(!$tel){
    die("IMEI no encontrado");
}

$id_telefono = $tel['id_telefono'];

// UPDATE correcto
$stmt2 = $conexion->prepare("
UPDATE venta 
SET id_telefono=?, precio=?, fecha_v=CURDATE()
WHERE id_venta=?
");

$stmt2->bind_param("idi", $id_telefono, $precio, $id);

$stmt2->execute();

header("Location: lista.php");
?>