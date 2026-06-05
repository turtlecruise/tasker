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
        <h1>Users</h1>
        <table>
            <select id="role-filter" name="role-filter">
                <option value="">Filter by Role</option>
                <option value="1">Admin</option>
                <option value="2">Manager</option>
                <option value="3">Employee</option>
            </select>
            </form>
            <thead>
                <tr>
                    <th>Full Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Contact Number</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $users = mysqli_query($conn, "SELECT * FROM tbl_users");
                while ($user = mysqli_fetch_array($users)) {
                    echo "<tr>";
                    echo "<td>" . $user['fullname'] . "</td>";
                    echo "<td>" . $user['username'] . "</td>";
                    echo "<td>" . $user['email'] . "</td>";
                    echo "<td>" . $user['contactnumber'] . "</td>";
                    echo "<td><a href='edit.user.php?id=" . $user['user_id'] . "'>Edit</a> | <a href='delete.user.php?id=" . $user['user_id'] . "'>Delete</a></td>";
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