<?php 
include '../../../includes/conn.php';
session_start();

if (isset($_POST['button'])) {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $check_username = mysqli_query($conn, "SELECT * FROM tbl_users
    LEFT JOIN tbl_roles ON tbl_users.role_id = tbl_roles.role_id 
    WHERE username = '$username'");
    $result = mysqli_num_rows($check_username);

    if ($result > 0) {
        $fetch_user = mysqli_fetch_array($check_username);
        $db_password = $fetch_user['password'];
        

        if (password_verify($password, $db_password)) {
            $_SESSION['fullname'] = $fetch_user['fullname'];
            $_SESSION['username'] = $fetch_user['username'];
            $_SESSION['role_id'] = $fetch_user['role_id'];
            $_SESSION['id'] = $fetch_user['user_id'];
            $_SESSION['email'] = $fetch_user['email'];
            $_SESSION['contactnumber'] = $fetch_user['contactnumber'];
            $_SESSION['birthdate'] = $fetch_user['birthdate'];
            header("location: ../../../index.php");
            $_SESSION['login_success'] = true;
        } else {
            header("location: ../login.php");
            $_SESSION['login_failed_password'] = true;
        }
    } else {
        header("location: ../login.php");
        $_SESSION['login_failed_username'] = true;
    }

}


?>