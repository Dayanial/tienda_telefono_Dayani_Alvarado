<?php
include("../conexionBD.php");

$marca  = $_POST['nombre_marca'];
$modelo = $_POST['nombre_modelo'];
$color  = $_POST['nombre_color'];
$precio = $_POST['precio'];

/* MARCA */
$q = $conexion->query("SELECT id_marca FROM marca WHERE nombre_marca='$marca'");

if($q->num_rows > 0){
    $id_marca = $q->fetch_assoc()['id_marca'];
} else {
    $conexion->query("INSERT INTO marca (nombre_marca) VALUES ('$marca')");
    $id_marca = $conexion->insert_id;
}

/* MODELO */
$q = $conexion->query("SELECT id_modelo FROM modelo WHERE nombre_modelo='$modelo'");

if($q->num_rows > 0){
    $id_modelo = $q->fetch_assoc()['id_modelo'];
} else {
    $conexion->query("INSERT INTO modelo (nombre_modelo) VALUES ('$modelo')");
    $id_modelo = $conexion->insert_id;
}

/* COLOR */
$q = $conexion->query("SELECT id_color FROM color WHERE nombre_color='$color'");

if($q->num_rows > 0){
    $id_color = $q->fetch_assoc()['id_color'];
} else {
    $conexion->query("INSERT INTO color (nombre_color) VALUES ('$color')");
    $id_color = $conexion->insert_id;
}

/* INSERTAR COSTO */
$stmt = $conexion->prepare("
    INSERT INTO costo (id_marca, id_modelo, id_color, precio)
    VALUES (?, ?, ?, ?)
");

$stmt->bind_param("iiid", $id_marca, $id_modelo, $id_color, $precio);
$stmt->execute();

header("Location: lista.php?msg=guardado");
exit;
?>