<?php
$conexion = new mysqli("localhost", "root", "", "TIENDA_BARRIO");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
?>
