<?php
include("../conexionBD.php");

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$imei = trim($_POST['imei'] ?? '');

if (empty($imei)) {
    header("Location: registrar.php?error=vacio");
    exit;
}

/* Buscar teléfono */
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

if (!$telefono) {
    header("Location: registrar.php?error=noexiste");
    exit;
}

$id_telefono = $telefono['id_telefono'];

$fecha_baja = date('Y-m-d');

$conexion->begin_transaction();

try {

    /* EVITAR DUPLICADO EN BAJA */
    $check = $conexion->prepare("
        SELECT id_baja FROM baja WHERE id_telefono = ?
    ");
    $check->bind_param("i", $id_telefono);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows == 0) {

        /* INSERT en baja */
        $stmt = $conexion->prepare("
            INSERT INTO baja (id_telefono, fecha_baja)
            VALUES (?, ?)
        ");

        $stmt->bind_param("is", $id_telefono, $fecha_baja);
        $stmt->execute();
        $stmt->close();
    }

    $check->close();

    /*  SIEMPRE actualizar estado */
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
    die("ERROR SQL: " . $e->getMessage());
}

$conexion->close();
?>