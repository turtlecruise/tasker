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
        <h1>My Tasks</h1>
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Since</th>
                    <th>Due Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $tasks = mysqli_query($conn, "SELECT * FROM tbl_tasks WHERE assigned_to = '" . $_SESSION['id'] . "'");
                while ($task = mysqli_fetch_array($tasks)) {
                    echo "<tr>";
                    echo "<td>" . $task['title'] . "</td>";
                    echo "<td>" . $task['description'] . "</td>";
                    echo "<td>" . ($task['status'] == '1' ? 'Completed' : 'Pending') . "</td>";
                    echo "<td>" . $task['created_date'] . "</td>";
                    echo "<td>" . $task['due_date'] . "</td>";
                    echo "<td><a href='view.task.php?id=" . $task['task_id'] . "'>View</a></td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    <?php include '../../includes/footer.php'; ?>
    </div>
    <?php include '../../includes/scripts.php'; ?>
</body>
</html>