<?php
session_start();
require_once "conexion.php";

$idUsuario = $_SESSION['idUsuario'] ?? 0; // Asegúrate de que el login guarde este valor
$carrito = $_SESSION['carrito'] ?? [];

if (isset($_POST['realizarPedido']) && !empty($carrito) && $idUsuario > 0) {
    $observaciones = isset($_POST['observaciones']) ? $conexion->real_escape_string($_POST['observaciones']) : '';

    foreach ($carrito as $idProducto => $cantidad) {
        $idProducto = (int)$idProducto;
        $cantidad = (int)$cantidad;

        if ($idProducto > 0 && $cantidad > 0) {
            // Simulación de precios de tienda
            $precio = 0;
            $sqlPrecio = "SELECT nombreProducto FROM Producto WHERE idProducto=$idProducto";
            $res = $conexion->query($sqlPrecio);
            if ($res && $row = $res->fetch_assoc()) {
                $nombre = $row['nombreProducto'];
                if (stripos($nombre, "Aceite") !== false) $precio = 8500;
                elseif (stripos($nombre, "Jabón") !== false) $precio = 2500;
                elseif (stripos($nombre, "Champú") !== false) $precio = 12000;
                elseif (stripos($nombre, "Coca") !== false) $precio = 3000;
                elseif (stripos($nombre, "Galletas") !== false) $precio = 2000;
                elseif (stripos($nombre, "Papas") !== false) $precio = 4500;
                elseif (stripos($nombre, "Leche") !== false) $precio = 4200;
                elseif (stripos($nombre, "Arroz") !== false) $precio = 3500;
                elseif (stripos($nombre, "Crema Dental") !== false) $precio = 6500;
                elseif (stripos($nombre, "Detergente") !== false) $precio = 15000;
                elseif (stripos($nombre, "Chocolate") !== false) $precio = 2800;
                elseif (stripos($nombre, "Agua") !== false) $precio = 1500;
                else $precio = 5000;
            }

            $valorTotal = $precio * $cantidad;

            // Insertar en Pedido
            $sqlPedido = "INSERT INTO Pedido (fechaPedido, horaPedido, cantidadPedido, observacionesPedido, 
                                              valorTotalPedido, totalPedido, pedidoDomicilio, estadoPedido, 
                                              idProducto, idUsuario)
                          VALUES (NOW(), HOUR(NOW()), $cantidad, '$observaciones', 
                                  $valorTotal, $valorTotal, 'S', 'Pendiente', 
                                  $idProducto, $idUsuario)";
            if ($conexion->query($sqlPedido)) {
                $idPedido = $conexion->insert_id;

                // Insertar en PedidoProducto
                $sqlPedidoProd = "INSERT INTO PedidoProducto (idPedido, idProducto, cantidad)
                                  VALUES ($idPedido, $idProducto, $cantidad)";
                $conexion->query($sqlPedidoProd);
            } else {
                die("❌ Error al insertar pedido: " . $conexion->error);
            }
        }
    }

    // Vaciar carrito
    unset($_SESSION['carrito']);
    header("Location: panelCliente.php?msg=Pedido generado con éxito");
    exit;
} else {
    header("Location: carrito.php?msg=Carrito vacío o usuario no válido");
    exit;
}
