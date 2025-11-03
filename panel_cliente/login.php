<?php include("config.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login Cliente</title>
</head>
<body>
    <h2>Iniciar Sesión</h2>
    <form method="POST">
        Correo: <input type="email" name="correo" required><br><br>
        Clave: <input type="password" name="clave" required><br><br>
        <input type="submit" name="login" value="Entrar">
    </form>
</body>
</html>

<?php
if(isset($_POST['login'])){
    $correo = $_POST['correo'];
    $clave  = $_POST['clave'];

    $sql = "SELECT * FROM Usuario WHERE correoUsuario='$correo' AND claveUsuario='$clave' AND idRol=2";
    $result = $conn->query($sql);

    if($result->num_rows == 1){
        $user = $result->fetch_assoc();
        $_SESSION['cliente_id'] = $user['idUsuario'];
        $_SESSION['cliente_nombre'] = $user['nombreUsuario'];
        $_SESSION['carrito'] = []; // inicializa carrito vacío
        header("Location: panel_cliente.php");
    } else {
        echo "Credenciales inválidas o no es cliente.";
    }
}
?>
