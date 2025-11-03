<?php
require_once "conexion.php";

function obtenerProductos() {
    global $conexion;
    $sql = "SELECT * FROM Producto WHERE estadoProducto = 'Disponible'";
    return $conexion->query($sql);
}
?>
