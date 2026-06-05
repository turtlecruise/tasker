<?php 
include '../../../includes/conn.php';
session_start();

if (isset($_POST['submit'])) {
    $task_id = mysqli_real_escape_string($conn, $_POST['task_id']);

    $update_task = mysqli_query($conn, "UPDATE tbl_tasks SET status = 'Completed' WHERE task_id = '$task_id'");

    if ($update_task) {
        header("location: ../my.tasks.php");
        $_SESSION['task_completed'] = true;
    } else {
        header("location: ../my.tasks.php");
        $_SESSION['task_completion_failed'] = true;
    }
} else {
    header("location: ../my.tasks.php");
    $_SESSION['task_completion_failed'] = true;
}

?>