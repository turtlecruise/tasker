<?php 
include 'includes/conn.php';
include 'includes/session.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasker</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <?php include 'includes/links.php'; ?>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <?php include 'includes/sidebar.php'; ?>
    <div class="main-content">
        <h1>Tasker</h1>
        <p><?php if ($_SESSION['role_id'] == '3') { echo "Welcome, " . $_SESSION['fullname'] . "!"; } else if ($_SESSION['role_id'] == '1') { echo "Welcome to Tasker, create and manage your team's tasks efficiently."; } ?></p>
        <div class="dashboard">
            <?php if ($_SESSION['role_id'] == '1') { ?>
            <div class="tasks-card">
                <?php 
                $total_tasks = mysqli_query($conn, "SELECT COUNT(*) AS total FROM tbl_tasks");
                $total_tasks_result = mysqli_fetch_array($total_tasks);
                $_SESSION['total_tasks'] = $total_tasks_result['total'];
                ?>
                <h2>Total Tasks</h2>
                <p><?php echo $_SESSION['total_tasks']; ?></p>
            </div>
            <div class="tasks-card">
                <?php 
                $completed_tasks = mysqli_query($conn, "SELECT COUNT(*) AS completed FROM tbl_tasks WHERE status = '1'");
                $completed_tasks_result = mysqli_fetch_array($completed_tasks);
                $_SESSION['completed_tasks'] = $completed_tasks_result['completed'];
                ?>
                <h2>Completed Tasks</h2>
                <p><?php echo $_SESSION['completed_tasks']; ?></p>
            </div>
            <div class="tasks-card">
                <h2>Pending Tasks</h2>
                <?php 
                $pending_tasks = mysqli_query($conn, "SELECT COUNT(*) AS pending FROM tbl_tasks WHERE status = '2'");
                $pending_tasks_result = mysqli_fetch_array($pending_tasks);
                $_SESSION['pending_tasks'] = $pending_tasks_result['pending'];
                ?>
                <p><?php echo $_SESSION['pending_tasks']; ?></p>
            </div>
            <?php } else if ($_SESSION['role_id'] == '3') { ?>
            <div class="tasks-card">
                <h2>My Tasks</h2>
                <?php 
                $user_tasks = mysqli_query($conn, "SELECT COUNT(*) AS user_tasks FROM tbl_tasks WHERE assigned_to = '" . $_SESSION['id'] . "'");
                $user_tasks_result = mysqli_fetch_array($user_tasks);
                $_SESSION['user_tasks'] = $user_tasks_result['user_tasks'];
                ?>
                <p><?php echo $_SESSION['user_tasks']; ?></p>
            </div>
            <div class="tasks-card">
                <h2>My Completed Tasks</h2>
                <?php 
                $user_completed_tasks = mysqli_query($conn, "SELECT COUNT(*) AS user_completed FROM tbl_tasks WHERE assigned_to = '" . $_SESSION['id'] . "' AND status = '1'");
                $user_completed_tasks_result = mysqli_fetch_array($user_completed_tasks);
                $_SESSION['user_completed'] = $user_completed_tasks_result['user_completed'];
                ?>
                <p><?php echo $_SESSION['user_completed']; ?></p>
            </div>
            <div class="tasks-card">
                <h2>My Pending Tasks</h2>
                <?php 
                $user_pending_tasks = mysqli_query($conn, "SELECT COUNT(*) AS user_pending FROM tbl_tasks WHERE assigned_to = '" . $_SESSION['id'] . "' AND status = '2'");
                $user_pending_tasks_result = mysqli_fetch_array($user_pending_tasks);
                $_SESSION['user_pending'] = $user_pending_tasks_result['user_pending'];
                ?>
                <p><?php echo $_SESSION['user_pending']; ?></p>
            </div>
            <?php } ?>
        </div>
    <?php include 'includes/footer.php'; ?>
    <?php include 'includes/scripts.php'; ?>
</body>
</html>