<?php 

session_start();

session_unset();
session_destroy();

session_start();
header("location: ../../../pages/login/login.php");
$_SESSION['logout_success'] = true;

?>