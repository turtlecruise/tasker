<?php
include '../../includes/conn.php';
include '../../includes/session.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasker</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <?php include '../../includes/links.php'; ?>
</head>
<body>
    <?php include '../../includes/navbar.php'; ?>
    <?php include '../../includes/sidebar.php'; ?>
    <div class="main-content">
        <h1>My Task</h1>
        <div class="task-details">
        <form action="ctrlData/ctrl.complete.task.php" method="POST">
        <?php
        if (isset($_GET['id'])) {
            $task_id = $_GET['id'];
            $task_query = mysqli_query($conn, "SELECT * FROM tbl_tasks WHERE task_id = '$task_id' AND assigned_to = '" . $_SESSION['id'] . "'");
            if (mysqli_num_rows($task_query) > 0) {
                $task = mysqli_fetch_array($task_query);
                echo "<h2>" . $task['title'] . "</h2>";
                echo "<p><strong>Description:</strong> " . $task['description'] . "</p>";
                echo "<p><strong>Status:</strong> " . ($task['status'] == '1' ? 'Completed' : 'Pending') . "</p>";
                echo "<p><strong>Since:</strong> " . $task['created_date'] . "</p>";
                echo "<p><strong>Due Date:</strong> " . $task['due_date'] . "</p>";
                ?>
                <button type="submit" name="submit">Task Done</button>
                <a class="btn-link" href="my.tasks.php">Back to My Tasks</a>
                <?php 
            } else {
                echo "<p>Task not found or you don't have permission to view this task.</p>";
            }
        } else {
            echo "<p>No task ID provided.</p>";
        } ?>
        </div>
    
    <?php include '../../includes/footer.php'; ?>
    </div>
    <?php include '../../includes/scripts.php'; ?>
</body>
</html>