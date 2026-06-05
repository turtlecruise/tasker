<?php 
include '../../includes/conn.php'; 
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasker | Sign Up</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <?php include '../../includes/links.php'; ?>
</head>
<body>
        <div class="logincontainer">
        <p>Create a new account to get started.</p>
        <h1>Tasker</h1>
        <p>Welcome to Tasker, create and manage your team's tasks efficiently.</p>
        <div class="login-form-container">
        <form action="ctrlData/ctrl.signup.php" method="POST" class="login-form">
            <div class="form-group">
                <label for="full_name">Full Name</label>
                <input type="text" id="fullname" name="fullname" placeholder="Full Name" required>
            </div>
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Username" required>
            </div>
            <div class="form-group dob-g">
                <div class="field">
                <label 
                for="birthdate">Birthdate</label>
                <input type="date" id="birthdate" name="birthdate" placeholder="Birthdate" required>
                </div>
                <div class="field">
                <label for="gender">Gender</label>
                <select id="gender" name="gender" required>
                    <option value="" disabled selected>Gender</option>
                <option value="1">Male</option>
                <option value="2">Female</option>
            </select>
            </div>
            </div>
            <div class="form-group ec">
                <div class="contact-email">
                    <label for="contact_number">Contact Number</label>
                    <input type="text" id="contactnumber" name="contactnumber" placeholder="Contact Number" required>
                </div>
                <div class="contact-email">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Email" required>
                </div>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit" name="button">Sign Up</button>
        </form>
        </div>
        <p>Already have an account? <a href="login.php">Login</a></p>
    </div>
    <div class="footer-login">
        <p>&copy; 2026 Tasker. All rights reserved.</p>
        </div>
    </div>
    <?php include '../../includes/scripts.php'; ?>
</body>
</html>