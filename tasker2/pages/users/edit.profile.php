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
        <h1>Edit My Profile</h1>
        <form action="ctrlData/ctrl.update.profile.php" method="POST" enctype="multipart/form-data">
        <label for="profile_picture">Profile Picture:</label>
        <input type="file" id="profile_picture" name="profile_picture">
        <label for="fullname">Full Name:</label>
        <input type="text" id="fullname" name="fullname" value="<?php echo $_SESSION['fullname']; ?>" required>
        <br>
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" value="<?php echo $_SESSION['username']; ?>" required>
        <br>
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" value="<?php echo $_SESSION['email']; ?>" required>
        <br>
        <label for="contactnumber">Contact Number:</label>
        <input type="text" id="contactnumber" name="contactnumber" value="<?php echo $_SESSION['contactnumber']; ?>" required>
        <br>
        <label for="birthdate">Birth Date:</label>
        <input type="date" id="birthdate" name="birthdate" value="<?php echo $_SESSION['birthdate']; ?>" required>
        <br>
        <label for="password">New Password:</label>
        <input type="password" id="password" name="password" placeholder="Leave blank to keep current password">
        <br>
                <button type="submit" name="submit">Update Profile</button>
        </form>
    <?php include '../../includes/footer.php'; ?>
    </div>
    <?php include '../../includes/scripts.php'; ?>
</body>
</html>