<?php include("config.php"); ?>
<?php
if(!isset($_SESSION['cliente_id'])){
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Cliente</title>
</head>
<body>
    <h2>Bienvenido <?php echo $_SESSION['cliente_nombre']; ?></h2>
    <a href="carrito.php">🛒 Ver Carrito (<?php echo count($_SESSION['carrito']); ?>)</a> |
    <a href="logout.php">🚪 Cerrar Sesión</a>
    <hr>
    <h3>Productos Disponibles</h3>
    <table border="1" cellpadding="10">
        <tr>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Estado</th>
            <th>Acción</th>
        </tr>
        <?php
        $sql = "SELECT * FROM Producto WHERE estadoProducto='Disponible'";
        $result = $conn->query($sql);
        while($row = $result->fetch_assoc()){
            echo "<tr>
                    <td>{$row['nombreProducto']}</td>
                    <td>{$row['descripcionProducto']}</td>
                    <td>{$row['estadoProducto']}</td>
                    <td>
                        <form method='POST' action='carrito.php'>
                            <input type='hidden' name='idProducto' value='{$row['idProducto']}'>
                            <input type='number' name='cantidad' value='1' min='1'>
                            <input type='submit' name='agregar' value='Agregar al Carrito'>
                        </form>
                    </td>
                  </tr>";
        }
        ?>
    </table>
</body>
</html>
