
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AGS Trip Planner - Customer Dashboard</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f1f5f9;
            color: #1e293b;
        }

        header {
            background: #123b65;
            color: white;
            padding: 18px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        header h2 {
            font-size: 25px;
        }

        .user-area {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .profile-link {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            text-decoration: none;
        }

        .profile-pic {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #e2e8f0;
            color: #123b65;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: bold;
            overflow: hidden;
        }

        .profile-pic img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .user-info {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .user-info strong {
            font-size: 15px;
        }

        .user-info small {
            color: #cbd5e1;
            font-size: 12px;
        }

        .welcome {
            padding: 35px 8%;
            background: white;
        }

        .welcome h1 {
            font-size: 30px;
            margin-bottom: 10px;
            color: #123b65;
        }

        .welcome p {
            color: #64748b;
        }

        .container {
            padding: 35px 8%;
        }

        .container h2 {
            margin-bottom: 22px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            padding: 28px 22px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            transition: 0.2s;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }

        .card h3 {
            margin-bottom: 12px;
            color: #123b65;
        }

        .card p {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .btn {
            display: inline-block;
            background: #1769aa;
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 6px;
            font-size: 14px;
            border: none;
        }

        .btn:hover {
            background: #0d4f85;
        }

        .logout {
            background: #dc3545;
        }

        .logout:hover {
            background: #b52a37;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #64748b;
            margin-top: 20px;
        }

        @media(max-width: 600px) {
            header {
                padding: 18px 20px;
            }

            header h2 {
                font-size: 21px;
            }

            .welcome, .container {
                padding: 25px 20px;
            }

            .welcome h1 {
                font-size: 24px;
            }
        }
    </style>
</head>

<body>

<header>

    <h2>AGS Trip Planner</h2>

    <div class="user-area">

        <?php if (session()->get('customer_logged_in')): ?>

            <a class="profile-link" href="<?= site_url('customer/profile') ?>">

                <div class="profile-pic">
                    <?php if (session()->get('customer_photo')): ?>
                        <img src="<?= base_url(session()->get('customer_photo')) ?>" alt="Profile Photo">
                    <?php else: ?>
                        <?= esc(strtoupper(substr((string) session()->get('customer_name'), 0, 1))) ?>
                    <?php endif; ?>
                </div>

                <div class="user-info">
                    <strong><?= esc(session()->get('customer_name')) ?></strong>
                    <small>Customer</small>
                </div>

            </a>

            <a class="btn logout" href="<?= site_url('customer/logout') ?>">
                Logout
            </a>

        <?php else: ?>

            <a class="btn" href="<?= site_url('customer/login') ?>">
                Login
            </a>

        <?php endif; ?>

    </div>

</header>

<section class="welcome">
    <h1>Welcome, <?= esc(session()->get('customer_name')) ?>!</h1>
    <p>Welcome to your customer dashboard. Manage your trips and bookings here.</p>
</section>

<div class="container">

    <h2>Manage Your Trips</h2>

    <div class="cards">

        <div class="card">
            <h3>View Trips</h3>
            <p>Explore available trips and choose your next destination.</p>
            <a class="btn" href="<?= site_url('customer/trips') ?>">View Trips</a>
        </div>

        <div class="card">
            <h3>My Bookings</h3>
            <p>Check your booking details and booking status.</p>
            <a class="btn" href="<?= site_url('customer/my-bookings') ?>">My Bookings</a>
        </div>

        <div class="card">
            <h3>Payment History</h3>
            <p>View your previous payments and transaction details.</p>
            <a class="btn" href="<?= site_url('customer/payment-history') ?>">Payment History</a>
        </div>

        <div class="card">
            <h3>My Profile</h3>
            <p>Update your personal details and profile picture.</p>
            <a class="btn" href="<?= site_url('customer/profile') ?>">My Profile</a>
        </div>

        <div class="card">
            <h3>My Notifications</h3>
            <p>Check booking updates and payment notifications.</p>
            <a class="btn" href="<?= site_url('customer/notifications') ?>">Notifications</a>
        </div>

    </div>

</div>

<footer>
    <p>AGS Trip Planner | Customer Portal</p>
</footer>

</body>
</html>
