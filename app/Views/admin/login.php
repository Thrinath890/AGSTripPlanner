
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login - AGS Trip Planner</title>
</head>
<body>

    <h2>AGS Trip Planner - Admin Login</h2>

    <?php if (session()->getFlashdata('error')): ?>
        <p style="color:red;">
            <?= esc(session()->getFlashdata('error')) ?>
        </p>
    <?php endif; ?>

    <form action="<?= site_url('admin/check-login') ?>" method="post">

        <?= csrf_field() ?>

        <label>Username</label><br>
        <input type="text" name="username" required>
        <br><br>

        <label>Password</label><br>
        <input type="password" name="password" required>
        <br><br>

        <button type="submit">Login</button>

    </form>

</body>
</html>
