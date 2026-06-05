<?php
include '../../../includes/conn.php';
include '../../../includes/session.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasker</title>
    <link rel="stylesheet" href="../../../assets/css/style.css">
    <?php include '../../../includes/links.php'; ?>
</head>
<body>
    <?php include '../../../includes/navbar.php'; ?>
    <?php include '../../../includes/sidebar.php'; ?>
    <div class="main-content">
        <h1>Create User</h1>
        <form action="ctrlData/ctrl.create.user.php" method="POST" class="user-form">
            <div class="form-group">
                <label for="fullname">Full Name</label>
                <input type="text" id="fullname" name="fullname" placeholder="Full Name" required>
            </div>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Username" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Email" required> 
</body>
</html>