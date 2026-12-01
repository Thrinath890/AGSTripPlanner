
<!DOCTYPE html>
<html>
<head>
    <title>Admin Reports - AGS Trip Planner</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        h1 {
            color: #1e40af;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 25px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px #00000010;
        }

        .card h3 {
            color: #64748b;
            margin-top: 0;
        }

        .number {
            font-size: 28px;
            font-weight: bold;
            color: #1e40af;
        }

        .table-box {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-top: 30px;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th, td {
            padding: 14px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #1e40af;
            color: white;
        }

        .btn {
            display: inline-block;
            background: #1e40af;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 6px;
            margin-top: 25px;
        }

        .btn:hover {
            opacity: 0.85;
        }

        .pdf-btn {
            background: #dc2626;
            margin-right: 10px;
        }

        @media(max-width: 700px) {
            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h1>AGS Trip Planner</h1>
    <h2>Admin Reports</h2>

    <div class="cards">

        <div class="card">
            <h3>Total Bookings</h3>
            <div class="number">
                <?= esc($totalBookings) ?>
            </div>
        </div>

        <div class="card">
            <h3>Total Revenue</h3>
            <div class="number">
                Rs. <?= number_format((float)$totalRevenue, 2) ?>
            </div>
        </div>

        <div class="card">
            <h3>Total Customers</h3>
            <div class="number">
                <?= esc($totalCustomers) ?>
            </div>
        </div>

        <div class="card">
            <h3>Successful Payments</h3>
            <div class="number">
                <?= esc($successfulPayments) ?>
            </div>
        </div>

        <div class="card">
            <h3>Pending Payments</h3>
            <div class="number">
                <?= esc($pendingPayments) ?>
            </div>
        </div>

    </div>

    <div class="table-box">

        <h2>Trip-wise Booking Reports</h2>

        <table>
            <thead>
                <tr>
                    <th>Trip Name</th>
                    <th>Destination</th>
                    <th>Total Bookings</th>
                    <th>Booked Seats</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($tripReports)): ?>

                    <?php foreach ($tripReports as $trip): ?>

                        <tr>
                            <td><?= esc($trip['trip_name']) ?></td>

                            <td><?= esc($trip['destination']) ?></td>

                            <td><?= esc($trip['total_bookings']) ?></td>

                            <td><?= esc($trip['booked_seats']) ?></td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4">
                            No trip reports available.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>
        </table>

    </div>

    <a href="<?= site_url('admin/reports/download-pdf') ?>"
       class="btn pdf-btn">
        Download PDF Report
    </a>

    <a href="<?= site_url('admin/dashboard') ?>" class="btn">
        Back to Dashboard
    </a>

</div>

</body>
</html>
