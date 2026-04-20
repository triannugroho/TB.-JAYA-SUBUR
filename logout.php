//TODO 19. Menghapus Sesion Login
<?php
session_start();
session_destroy();
header('location:login.php');
?>