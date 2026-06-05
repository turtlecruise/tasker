<?php 
include '../../includes/conn.php'; 
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasker | Login</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <?php include '../../includes/links.php'; ?>
</head>
<body>
    <div class="logincontainer">
        <p>Welcome back! Please login to your account.</p>
        <h1>Tasker</h1>
        <p>Welcome to Tasker, create and manage your team's tasks efficiently.</p>
        <form action="ctrlData/ctrl.login.php" method="POST" class="login-form">
            <div class="form-group">
                <input type="text" id="username" name="username" placeholder="Username" required>
            </div>
            <div class="form-group">
                <input type="password" id="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit" name="button">Login</button>
        </form>
        <p>Don't have an account? <a href="signup.php">Sign up</a></p>
    </div>
    <div class="footer-login">
        <p>&copy; 2026 Tasker. All rights reserved.</p>
        </div>
    </div>
</div>
</body>
</html>