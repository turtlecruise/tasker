<?php
include '../../../includes/conn.php';
session_start();


if (isset($_POST['button'])) {

    $fullname = mysqli_real_escape_string($conn, $_POST['fullname']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $birthdate = mysqli_real_escape_string($conn, $_POST['birthdate']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $contactnumber = mysqli_real_escape_string($conn, $_POST['contactnumber']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $check_username = mysqli_query($conn, "SELECT * FROM tbl_users WHERE username= '$username'");
    $result_username = mysqli_num_rows($check_username);

    $check_email = mysqli_query($conn, "SELECT * FROM tbl_users WHERE email= '$email'");
    $result_email = mysqli_num_rows($check_email);

    $check_contact = mysqli_query($conn, "SELECT * FROM tbl_users WHERE contactnumber= '$contactnumber'");
    $result_contact = mysqli_num_rows($check_contact);

    if ($result_username == 0 && $result_email == 0 && $result_contact == 0) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $insert_user = mysqli_query($conn, "INSERT INTO tbl_users (fullname, username, birthdate, gender_id, contactnumber, email, role_id, password) VALUES ('$fullname', '$username', '$birthdate', '$gender', '$contactnumber', '$email', '3', '$hashed_password')");
        header("location: ../signup.php");
        $_SESSION['register_success'] = true;

    } else {
        header("location: ../signup.php");
        $_SESSION['register_error'] = true;
    }
}


?>