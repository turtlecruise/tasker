<script>
    <script src="../assets/vendors/toastr/build/toastr.min.js">
</script>
<script>
document.getElementById('role-filter').addEventListener('change', function () {
    let role = this.value;

    fetch('fetch_users.php?role=' + role)
        .then(response => response.text())
        .then(data => {
            document.getElementById('userTable').innerHTML = data;
        });
});
    $(document).ready(function() {
        toastr.options = {
            "closeButton": true,
            "progressBar": true,
            "positionClass": "toast-top-center",
            "timeOut": "3000",
        }
        <?php
        if (isset($_SESSION['register_success'])) {
        ?>
        toastr.success('Registration successful! You can now log in.', 'Success');
        <?php
        } elseif (isset($_SESSION['register_error'])) {
        ?>
        toastr.error('Username or email or contact number already exists.', 'User not added!');
        <?php
        } elseif (isset($_SESSION['task_created'])) {
        ?>
        toastr.success('Task created successfully!', 'Success');
        <?php
        } elseif (isset($_SESSION['task_creation_failed'])) {
        ?>
        toastr.error('Failed to create task.', 'Error');
        <?php
        }


            unset($_SESSION['register_success']);
            unset($_SESSION['register_error']);
            unset($_SESSION['task_created']);
            unset($_SESSION['task_creation_failed']);
            ?>
    });
</script>