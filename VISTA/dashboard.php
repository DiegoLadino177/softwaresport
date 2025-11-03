<?php
session_start();
if (!isset($_SESSION['idUsuario'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel de Usuario</title>
</head>
<body>
    <h2>Hola, <?php echo $_SESSION['nombre']; ?>!</h2>
    <p>Bienvenido a tu panel de usuario.</p>
    <a href="logout.php">Cerrar sesión</a>
</body>
</html>
