<?php
$conexion = new mysqli("localhost", "root", "Dayani2000", "tienda_telefonos");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>