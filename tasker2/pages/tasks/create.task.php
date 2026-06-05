<?php 
include '../../includes/conn.php';
session_start();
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
        <div class="create-task-container">
            <h1>Create Task</h1>
            <form action="ctrlData/ctrl.create.task.php" method="POST">
                <label for="title">Title:</label>
                <input type="text" id="title" name="title" required>
                <br>
            <label for="description">Description:</label>
            <textarea id="description" name="description"></textarea>
            <br>
            <label for="assigned_to">Assign To:</label>
            <select id="assigned_to" name="assigned_to">
                <option value="">Select User</option>
                <?php 
                $users = mysqli_query($conn, "SELECT * FROM tbl_users");
                while ($user = mysqli_fetch_array($users)) {
                    echo "<option value='" . $user['user_id'] . "'>" . $user['fullname'] . "</option>";
                }
                ?>
            </select>
            <label for="status">Status:</label>
            <select id="status" name="status">
                <option value="2">Pending</option>
                <option value="1">Completed</option>
            </select>
            <br>
            <label for="due_date">Due Date:</label>
            <input type="date" id="due_date" name="due_date">
            <button type="submit" name="submit">Create Task</button>
        </form>
        </div>
        
    <?php include '../../includes/footer.php'; ?>
    </div>
    <?php include '../../includes/scripts.php'; ?>
</body>
</html>