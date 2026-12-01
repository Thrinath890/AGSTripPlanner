
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>AGS Trip Planner Invoice</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #333;
            font-size: 13px;
        }

        .header {
            background: #1e3a8a;
            color: white;
            padding: 20px;
            text-align: center;
        }

        .header h1 {
            margin: 0;
        }

        .invoice-title {
            text-align: center;
            margin: 25px 0;
            color: #1e3a8a;
        }

        .details {
            margin-bottom: 25px;
        }

        .details p {
            margin: 8px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #e2e8f0;
        }

        .total {
            background: #dcfce7;
            font-weight: bold;
        }

        .footer {
            text-align: center;
            margin-top: 40px;
            color: #555;
        }
    </style>
</head>

<body>

<div class="header">
    <h1>AGS TRIP PLANNER</h1>
    <p>Travel Booking Invoice</p>
</div>

<h2 class="invoice-title">BOOKING INVOICE</h2>

<div class="details">
    <p><b>Invoice Number:</b> AGS-<?= esc($booking['id']) ?></p>
    <p><b>Customer Name:</b> <?= esc($booking['full_name']) ?></p>
    <p><b>Email:</b> <?= esc($booking['email']) ?></p>
    <p><b>Phone:</b> <?= esc($booking['phone']) ?></p>
    <p><b>Booking Date:</b> <?= esc($booking['created_at']) ?></p>
</div>

<h3>Trip Details</h3>

<table>
    <tr>
        <th>Trip Name</th>
        <td><?= esc($booking['trip_name']) ?></td>
    </tr>

    <tr>
        <th>Destination</th>
        <td><?= esc($booking['destination']) ?></td>
    </tr>

    <tr>
        <th>Start Date</th>
        <td><?= esc($booking['start_date']) ?></td>
    </tr>

    <tr>
        <th>End Date</th>
        <td><?= esc($booking['end_date']) ?></td>
    </tr>

    <tr>
        <th>Number of Seats</th>
        <td><?= esc($booking['seats']) ?></td>
    </tr>
</table>

<h3>Payment Details</h3>

<table>
    <tr>
        <th>Description</th>
        <th>Amount</th>
    </tr>

    <tr>
        <td>Total Amount</td>
        <td>Rs. <?= number_format((float)$booking['total_amount'], 2) ?></td>
    </tr>

    <tr>
        <td>Advance Amount</td>
        <td>Rs. <?= number_format((float)$booking['advance_amount'], 2) ?></td>
    </tr>

    <tr>
        <td>Remaining Amount</td>
        <td>Rs. <?= number_format((float)$booking['remaining_amount'], 2) ?></td>
    </tr>

    <tr class="total">
        <td>Payment Status</td>
        <td><?= esc($booking['payment_status']) ?></td>
    </tr>
</table>

<div class="footer">
    <h3>Thank You for Choosing AGS Trip Planner!</h3>
    <p>This is a computer-generated invoice.</p>
</div>

</body>
</html>
