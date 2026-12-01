
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - AGS Trip Planner</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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

        .header {
            background: #123b65;
            color: white;
            padding: 22px 6%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .header h1 {
            font-size: 25px;
        }

        .header p {
            margin-top: 5px;
            color: #dbeafe;
            font-size: 14px;
        }

        .admin-area {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .admin-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .admin-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: white;
            color: #123b65;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: bold;
            overflow: hidden;
        }

        .admin-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .admin-name {
            font-weight: bold;
            font-size: 15px;
        }

        .admin-role {
            font-size: 12px;
            color: #dbeafe;
            margin-top: 4px;
        }

        .container {
            max-width: 1250px;
            margin: auto;
            padding: 35px 25px;
        }

        .page-title {
            margin-bottom: 25px;
        }

        .page-title h2 {
            color: #123b65;
            font-size: 27px;
            margin-bottom: 8px;
        }

        .page-title p {
            color: #64748b;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .card {
            background: white;
            padding: 28px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 3px 10px rgba(0,0,0,0.04);
            transition: 0.2s;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
        }

        .card h3 {
            color: #64748b;
            font-size: 16px;
            margin-bottom: 18px;
        }

        .number {
            color: #1e40af;
            font-size: 36px;
            font-weight: bold;
        }

        .charts {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 22px;
            margin-top: 30px;
        }

        .chart-card {
            background: white;
            padding: 28px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 3px 10px rgba(0,0,0,0.04);
            min-width: 0;
        }

        .chart-card h3 {
            color: #1e40af;
            margin-bottom: 25px;
            font-size: 19px;
        }

        .chart-card canvas {
            width: 100% !important;
            max-height: 300px;
        }

        .buttons-section {
            margin-top: 35px;
            background: white;
            padding: 28px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }

        .buttons-section h2 {
            color: #123b65;
            margin-bottom: 22px;
            font-size: 21px;
        }

        .buttons {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            background: #1769aa;
            color: white;
            padding: 13px 20px;
            text-decoration: none;
            border-radius: 7px;
            font-size: 14px;
            transition: 0.2s;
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
            padding: 22px;
            color: #64748b;
            font-size: 14px;
        }

        @media(max-width: 750px) {
            .cards, .charts {
                grid-template-columns: 1fr;
            }

            .header {
                padding: 20px;
            }

            .container {
                padding: 25px 15px;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <div>
        <h1>AGS Trip Planner</h1>
        <p>Admin Management Portal</p>
    </div>

    <?php if (session()->get('admin_logged_in')): ?>
        <div class="admin-area">

            <div class="admin-info">
                <div class="admin-avatar">
                    <?= strtoupper(substr(session()->get('admin_username') ?? 'A', 0, 1)) ?>
                </div>

                <div>
                    <div class="admin-name">
                        <?= esc(session()->get('admin_username') ?? 'Admin') ?>
                    </div>
                    <div class="admin-role">Administrator</div>
                </div>
            </div>

            <a href="<?= site_url('admin/logout') ?>" class="btn logout">
                Logout
            </a>

        </div>
    <?php else: ?>
        <a href="<?= site_url('admin/login') ?>" class="btn">
            Login
        </a>
    <?php endif; ?>
</header>

<div class="container">

    <div class="page-title">
        <h2>Admin Dashboard</h2>
        <p>Manage trips, bookings, customers and payments.</p>
    </div>

    <div class="cards">

        <div class="card">
            <h3>Total Trips</h3>
            <div class="number"><?= esc($totalTrips) ?></div>
        </div>

        <div class="card">
            <h3>Total Seats</h3>
            <div class="number"><?= esc($totalSeats) ?></div>
        </div>

        <div class="card">
            <h3>Available Seats</h3>
            <div class="number"><?= esc($availableSeats) ?></div>
        </div>

    </div>

    <div class="charts">

        <div class="chart-card">
            <h3>Monthly Bookings</h3>
            <canvas id="bookingChart"></canvas>
        </div>

        <div class="chart-card">
            <h3>Monthly Revenue</h3>
            <canvas id="revenueChart"></canvas>
        </div>

        <div class="chart-card">
            <h3>Trip-wise Bookings</h3>
            <canvas id="tripChart"></canvas>
        </div>

    </div>

    <div class="buttons-section">

        <h2>Management Options</h2>

        <div class="buttons">

            <a href="<?= site_url('admin/trips') ?>" class="btn">Add New Trip</a>

            <a href="<?= site_url('admin/view-trips') ?>" class="btn">Manage Trips</a>

            <a href="<?= site_url('admin/bookings') ?>" class="btn">Manage Bookings</a>

            <a href="<?= site_url('admin/payments') ?>" class="btn">Manage Payments</a>

            <a href="<?= site_url('admin/customers') ?>" class="btn">Manage Customers</a>

            <a href="<?= site_url('admin/reports') ?>" class="btn">View Reports</a>

        </div>

    </div>

</div>

<footer>
    AGS Trip Planner | Admin Dashboard
</footer>

<script>

    new Chart(document.getElementById('bookingChart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($bookingMonths) ?>,
            datasets: [{
                label: 'Total Bookings',
                data: <?= json_encode($bookingCounts) ?>,
                backgroundColor: '#3b82f6',
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true
        }
    });

    new Chart(document.getElementById('revenueChart'), {
        type: 'line',
        data: {
            labels: <?= json_encode($revenueMonths) ?>,
            datasets: [{
                label: 'Revenue (Rs.)',
                data: <?= json_encode($revenueAmounts) ?>,
                borderColor: '#16a34a',
                backgroundColor: '#bbf7d0',
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true
        }
    });

    new Chart(document.getElementById('tripChart'), {
        type: 'pie',
        data: {
            labels: <?= json_encode($tripNames) ?>,
            datasets: [{
                label: 'Bookings',
                data: <?= json_encode($tripBookingCounts) ?>
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true
        }
    });

</script>

</body>
</html>
