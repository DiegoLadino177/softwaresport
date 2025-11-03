<?php
include "../MODELO/connection.php";

$id = $_POST['id'];
$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$telefono = $_POST['telefono'];
$correo = $_POST['correo'];
$direccion = $_POST['direccion'];
$estado = $_POST['estado'];

$sql = "UPDATE Usuario SET 
        nombreUsuario='$nombre', 
        apellidoUsuario='$apellido',
        telefonoUsuario='$telefono',
        correoUsuario='$correo',
        direccionUsuario='$direccion',
        estadoUsuario='$estado'
        WHERE idUsuario=$id";

if ($conn->query($sql) === TRUE) {
    header("Location: ../VISTA/indexadmin.php");
} else {
    echo "Error: " . $conn->error;
}
?>
