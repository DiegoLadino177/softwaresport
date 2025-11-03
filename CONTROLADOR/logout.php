<?php
session_start();
session_destroy();
header("Location: ../VISTA/login.php");
exit();
?>
