<?php
include '../../../includes/conn.php';
session_start();

if (isset($_POST['submit'])) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $assigned_to = mysqli_real_escape_string($conn, $_POST['assigned_to']);
    $created_by = $_SESSION['id'];
    $due_date = mysqli_real_escape_string($conn, $_POST['due_date']);

    $insert_task = mysqli_query($conn, "INSERT INTO tbl_tasks (title, description, status, assigned_to, created_by, created_date, due_date) VALUES ('$title', '$description', '$status', '$assigned_to', '$created_by', NOW(), '$due_date')");

    if ($insert_task) {
        header("location: ../create.task.php");
        $_SESSION['task_created'] = true;
    } else {
        header("location: ../create.task.php");
        $_SESSION['task_creation_failed'] = true;
    }
} else {
    header("location: ../create.task.php");
    $_SESSION['task_creation_failed'] = true;
}

?>