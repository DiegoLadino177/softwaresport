<?php include("config.php"); ?>
<?php
if(!isset($_SESSION['cliente_id'])){
    header("Location: login.php");
    exit;
}

if(isset($_POST['finalizar'])){
    $idUsuario = $_SESSION['cliente_id'];
    $obs = $_POST['observaciones'];
    $domicilio = $_POST['domicilio'];

    // Creamos el pedido
    foreach($_SESSION['carrito'] as $idProducto => $cantidad){
        // insertar pedido
        $sql = "INSERT INTO Pedido (fechaPedido,horaPedido,cantidadPedido,observacionesPedido,
                                    valorTotalPedido,totalPedido,pedidoDomicilio,estadoPedido,
                                    idProducto,idUsuario)
                VALUES (NOW(), HOUR(NOW()), $cantidad, '$obs', 5000*$cantidad, 5000*$cantidad,
                        '$domicilio', 'Pendiente', $idProducto, $idUsuario)";
        $conn->query($sql);

        $idPedido = $conn->insert_id;

        // insertar en PedidoProducto
        $sql2 = "INSERT INTO PedidoProducto (idPedido, idProducto, cantidad)
                 VALUES ($idPedido, $idProducto, $cantidad)";
        $conn->query($sql2);
    }

    $_SESSION['carrito'] = []; // vaciar carrito
    echo "<h2>✅ Pedido realizado con éxito</h2>";
    echo "<a href='panel_cliente.php'>⬅️ Volver al Panel</a>";
}
?>
