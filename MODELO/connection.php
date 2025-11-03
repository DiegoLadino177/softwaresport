<?php
$host = "localhost";
$user = "root"; // cámbialo si tu usuario es diferente
$pass = "";     // cámbialo si tu usuario tiene contraseña
$db   = "TIENDA_BARRIO";

$conn = new mysqli($host, $user, $pass, $db);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>
