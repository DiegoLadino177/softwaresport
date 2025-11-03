<?php include("config.php"); ?>
<?php
if(!isset($_SESSION['cliente_id'])){
    header("Location: login.php");
    exit;
}

// Agregar producto al carrito
if(isset($_POST['agregar'])){
    $idProducto = $_POST['idProducto'];
    $cantidad   = $_POST['cantidad'];

    if(isset($_SESSION['carrito'][$idProducto])){
        $_SESSION['carrito'][$idProducto] += $cantidad;
    } else {
        $_SESSION['carrito'][$idProducto] = $cantidad;
    }
}

// Eliminar del carrito
if(isset($_GET['eliminar'])){
    $id = $_GET['eliminar'];
    unset($_SESSION['carrito'][$id]);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carrito</title>
</head>
<body>
    <h2>Carrito de Compras</h2>
    <a href="panel_cliente.php">⬅️ Seguir comprando</a>
    <hr>
    <table border="1" cellpadding="10">
        <tr>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Acción</th>
        </tr>
        <?php
        foreach($_SESSION['carrito'] as $idProducto => $cantidad){
            $p = $conn->query("SELECT nombreProducto FROM Producto WHERE idProducto=$idProducto")->fetch_assoc();
            echo "<tr>
                    <td>{$p['nombreProducto']}</td>
                    <td>$cantidad</td>
                    <td><a href='carrito.php?eliminar=$idProducto'>❌ Eliminar</a></td>
                  </tr>";
        }
        ?>
    </table>
    <br>
    <form method="POST" action="procesar_pedido.php">
        Observaciones: <input type="text" name="observaciones"><br><br>
        ¿Domicilio?
        <select name="domicilio">
            <option value="S">Sí</option>
            <option value="N">No</option>
        </select><br><br>
        <input type="submit" name="finalizar" value="Confirmar Pedido">
    </form>
</body>
</html>
