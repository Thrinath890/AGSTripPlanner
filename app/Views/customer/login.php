
<!DOCTYPE html>
<html>
<head>
    <title>Customer Login - AGS Trip Planner</title>

    <style>
        body {
            font-family: Arial;
            background: #f1f5f9;
            padding: 40px 15px;
        }

        .container {
            max-width: 420px;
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
            margin-top: 20px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            box-sizing: border-box;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 13px;
            margin-top: 25px;
            background: #1e40af;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Customer Login</h2>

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

    <form action="<?= base_url('customer/login/check') ?>" method="post">

        <?= csrf_field() ?>

        <label>Email Address</label>
        <input type="email" name="email" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit">Login</button>

    </form>

    <p style="text-align:center;">
        Don't have an account?
        <a href="<?= base_url('customer/register') ?>">Register Here</a>
    </p>

</div>

</body>
</html>
