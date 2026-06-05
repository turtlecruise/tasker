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
        <h1>My Profile</h1>
        <table>
            <tr>
                <th>Profile Picture</th>
                <td><img src="../../assets/images/profile.jpg" alt="Profile Picture" class="profile-picture"></td>
            <tr>
                <th>Full Name</th>
                <td><?php echo $_SESSION['fullname']; ?></td>
            </tr>
            <tr>
                <th>Username</th>
                <td><?php echo $_SESSION['username']; ?></td>
            </tr>
            <tr>
                <th>Email</th>
                <td><?php echo $_SESSION['email']; ?></td>
            </tr>
            <tr>
                <th>Contact Number</th>
                <td><?php echo $_SESSION['contactnumber']; ?></td>
            </tr>
            <tr>
                <th>Birth Date</th>
                <td><?php echo $_SESSION['birthdate']; ?></td>
            </tr>
            <tr>
                <th>Role</th>
                <td><?php 
                if ($_SESSION['role_id'] == '1') {
                    echo "Admin";
                } else if ($_SESSION['role_id'] == '2') {
                    echo "Manager";
                } else if ($_SESSION['role_id'] == '3') {
                    echo "Employee";
                }
                ?></td>
            </tr>
            <tr>
                <td class="edit-profile-cell" colspan="2"><a href="edit.profile.php" class="edit-profile-btn">Edit Profile</a></td>
            </tr>
        </table>
    <?php include '../../includes/footer.php'; ?>
    </div>
    <?php include '../../includes/scripts.php'; ?>
</body>
</html>