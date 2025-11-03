<?php include("config.php"); ?>
<?php
$id = $_GET['id'];
$sql = "DELETE FROM Producto WHERE idProducto=$id";
if($conn->query($sql)){
    header("Location: index.php");
} else {
    echo "Error: " . $conn->error;
}
?>
