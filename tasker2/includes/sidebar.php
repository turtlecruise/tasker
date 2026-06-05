<div class="sidebar">
    <div class="profile">
        <img class="profileimg" src="/tasker2/assets/images/profile.jpg" alt="Profile Picture">
        <p><?php echo isset($_SESSION['username']) ? $_SESSION['username'] : 'John Doe'; ?></p>
    </div>
    <ul>
        <li><a href="/tasker2/index.php">Dashboard</a></li>
        <?php if ($_SESSION['role_id'] == '1') { ?>
        <li><a href="/tasker2/pages/tasks/list.task.php">Tasks</a></li>
        <li><a href="/tasker2/pages/users/list.users.php">User Management</a></li>
        <?php } ?>
        <?php if ($_SESSION['role_id'] == '3') { ?>
        <li><a href="/tasker2/pages/tasks/my.tasks.php">My Tasks</a></li>
        <li><a href="/tasker2/pages/tasks/my.team.php">My Team</a></li>
        <?php } ?>
        <li><a href="/tasker2/pages/users/my.profile.php">My Profile</a></li>
    </ul>
    <div class="logout">
        <a href="/tasker2/pages/login/ctrlData/ctrl.logout.php">Logout</a>
    </div>
</div>