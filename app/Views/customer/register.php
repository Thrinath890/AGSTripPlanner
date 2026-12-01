
<!DOCTYPE html>
<html>
<head>
    <title>Customer Registration - AGS Trip Planner</title>
    <style>
        body {
            font-family: Arial;
            background: #f1f5f9;
            padding: 40px 15px;
        }
        .container {
            max-width: 450px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }
        h2 {
            text-align: center;
            color: #1e40af;
        }
        label {
            display: block;
            margin-top: 18px;
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            margin-top: 25px;
            padding: 13px;
            background: #1e40af;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .message {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Customer Registration</h2>

    <?php if (session()->getFlashdata('success')): ?>
        <p class="message">
            <?= esc(session()->getFlashdata('success')) ?>
        </p>
    <?php endif; ?>

    <form action="<?= base_url('customer/register/save') ?>" method="post">
        <?= csrf_field() ?>

        <label>Full Name</label>
        <input type="text" name="full_name" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Phone Number</label>
        <input type="tel" name="phone" required>

        <label>Password</label>
        <input type="password" name="password" minlength="8" required>

        <button type="submit">Register</button>
    </form>
</div>

</body>
</html>
