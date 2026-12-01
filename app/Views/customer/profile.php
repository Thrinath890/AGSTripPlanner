
<!DOCTYPE html>
<html>
<head>
    <title>Customer Profile - AGS Trip Planner</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
        }

        h2, h3 {
            color: #1e3a8a;
        }

        .profile-photo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #1e3a8a;
        }

        .avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: #1e3a8a;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 45px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 7px;
            box-sizing: border-box;
        }

        button {
            background: #1e3a8a;
            color: white;
            padding: 11px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        hr {
            margin: 30px 0;
        }

        .success {
            color: green;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>My Profile</h2>

    <p>
        <a href="<?= site_url('customer/dashboard') ?>">Back to Dashboard</a>
    </p>

    <?php if (session()->getFlashdata('success')): ?>
        <p class="success">
            <?= esc(session()->getFlashdata('success')) ?>
        </p>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <p class="error">
            <?= esc(session()->getFlashdata('error')) ?>
        </p>
    <?php endif; ?>

    <hr>

    <h3>Profile Photo</h3>

    <?php if (!empty($customer['profile_photo'])): ?>
        <img
            src="<?= base_url($customer['profile_photo']) ?>"
            alt="Profile Photo"
            class="profile-photo"
        >
    <?php else: ?>
        <div class="avatar">
            <?= strtoupper(substr($customer['full_name'], 0, 1)) ?>
        </div>
    <?php endif; ?>

    <br><br>

    <form action="<?= site_url('customer/profile/upload-photo') ?>"
          method="post"
          enctype="multipart/form-data">

        <?= csrf_field() ?>

        <label>Select Profile Photo</label>
        <input type="file"
               name="profile_photo"
               accept="image/jpeg,image/png,image/webp"
               required>

        <br><br>

        <button type="submit">Upload Photo</button>
    </form>

    <hr>

    <h3>Update Profile Details</h3>

    <form action="<?= site_url('customer/profile/update') ?>" method="post">

        <?= csrf_field() ?>

        <label>Full Name</label>
        <input type="text"
               name="full_name"
               value="<?= esc($customer['full_name']) ?>"
               required>

        <br><br>

        <label>Email</label>
        <input type="email"
               name="email"
               value="<?= esc($customer['email']) ?>"
               required>

        <br><br>

        <label>Phone</label>
        <input type="text"
               name="phone"
               value="<?= esc($customer['phone']) ?>"
               required>

        <br><br>

        <button type="submit">Update Profile</button>

    </form>

    <hr>

    <h3>Change Password</h3>

    <form action="<?= site_url('customer/profile/change-password') ?>"
          method="post">

        <?= csrf_field() ?>

        <label>Current Password</label>
        <input type="password" name="current_password" required>

        <br><br>

        <label>New Password</label>
        <input type="password" name="new_password" minlength="8" required>

        <br><br>

        <label>Confirm New Password</label>
        <input type="password" name="confirm_password" minlength="8" required>

        <br><br>

        <button type="submit">Change Password</button>

    </form>

</div>

</body>
</html>
