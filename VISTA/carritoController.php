<?php
session_start();

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

if (isset($_POST['agregar'])) {
    $idProducto = $_POST['idProducto'];
    $cantidad = $_POST['cantidad'];

    $_SESSION['carrito'][$idProducto] = ($_SESSION['carrito'][$idProducto] ?? 0) + $cantidad;
}

header("Location: ../vista/carrito.php");
