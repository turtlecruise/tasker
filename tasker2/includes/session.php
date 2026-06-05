<?php 

session_start();

if (isset($_SESSION['username'])) {
} else {
    header("location: ../tasker2/pages/login/login.php");
}


?>