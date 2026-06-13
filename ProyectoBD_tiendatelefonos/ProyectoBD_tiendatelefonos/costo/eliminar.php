<?php
include("../conexionBD.php");

if(isset($_GET['id'])){

    $id = intval($_GET['id']);

    $stmt = $conexion->prepare("DELETE FROM costo WHERE id_precio = ?");
    $stmt->bind_param("i", $id);

    if($stmt->execute()){
        header("Location: lista.php?msg=eliminado");
    }else{
        echo "Error al eliminar: " . $conexion->error;
    }

}else{
    header("Location: lista.php");
}

exit;
?>