<?php
include "connection.php";

$id = $_GET['id'];

// Borrar primero de las tablas hijas
$conn->query("DELETE FROM Administrador WHERE idUsuario = $id");
$conn->query("DELETE FROM Cliente WHERE idUsuario = $id");
$conn->query("DELETE FROM Domiciliario WHERE idUsuario = $id");

// Ahora sí eliminar de Usuario
$sql = "DELETE FROM Usuario WHERE idUsuario = $id";

if ($conn->query($sql) === TRUE) {
    header("Location: ../VISTA/indexadmin.php");
    exit();
} else {
    echo "Error: " . $conn->error;
}
?>
