
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Booking History - AGS Trip Planner</title>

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
            padding: 30px 20px;
        }

        .container {
            max-width: 1350px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        h1 {
            color: #1e40af;
            font-size: 29px;
            margin-bottom: 8px;
        }

        h2 {
            color: #334155;
            font-size: 21px;
        }

        h3 {
            color: #1e40af;
            font-size: 18px;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            background: #1e40af;
            color: white;
            padding: 12px 18px;
            text-decoration: none;
            border-radius: 7px;
            font-size: 14px;
            font-weight: bold;
            white-space: nowrap;
        }

        .btn:hover {
            background: #1e3a8a;
        }

        .customer-box,
        .table-box {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-top: 22px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .customer-details {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .detail-item {
            background: #f8fafc;
            padding: 16px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }

        .detail-label {
            display: block;
            color: #64748b;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .detail-value {
            color: #1e293b;
            font-size: 15px;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .table-box {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1150px;
        }

        th, td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
            vertical-align: middle;
        }

        th {
            background: #1e40af;
            color: white;
            white-space: nowrap;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .amount {
            font-weight: bold;
            white-space: nowrap;
        }

        .paid-amount {
            color: #15803d;
        }

        .remaining-amount {
            color: #c2410c;
        }

        .status {
            display: inline-block;
            padding: 7px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        .confirmed, .paid {
            background: #dcfce7;
            color: #166534;
        }

        .pending, .advance-paid {
            background: #fef3c7;
            color: #92400e;
        }

        .cancelled, .unpaid {
            background: #fee2e2;
            color: #991b1b;
        }

        .other-status {
            background: #e2e8f0;
            color: #334155;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #64748b;
        }

        .table-hint {
            color: #64748b;
            font-size: 12px;
            margin-top: 12px;
        }

        .bottom-action {
            margin-top: 22px;
        }

        @media(max-width: 750px) {
            body {
                padding: 18px 12px;
            }

            .header {
                flex-direction: column;
                align-items: stretch;
            }

            h1 {
                font-size: 24px;
            }

            h2 {
                font-size: 19px;
            }

            .btn {
                text-align: center;
            }

            .customer-details {
                grid-template-columns: 1fr;
            }

            .customer-box,
            .table-box {
                padding: 17px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>AGS Trip Planner</h1>
            <h2>Customer Booking History</h2>
        </div>

        <a href="<?= site_url('admin/customers') ?>" class="btn">
            Back to Customers
        </a>
    </div>

    <div class="customer-box">

        <h3>Customer Details</h3>

        <div class="customer-details">

            <div class="detail-item">
                <span class="detail-label">Customer Name</span>
                <span class="detail-value">
                    <?= esc($customer['full_name']) ?>
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Email Address</span>
                <span class="detail-value">
                    <?= esc($customer['email']) ?>
                </span>
            </div>

            <div class="detail-item">
                <span class="detail-label">Phone Number</span>
                <span class="detail-value">
                    <?= esc($customer['phone']) ?>
                </span>
            </div>

        </div>

    </div>

    <div class="table-box">

        <h3>Booking Details</h3>

        <table>

            <thead>
                <tr>
                    <th>Booking ID</th>
                    <th>Trip Name</th>
                    <th>Destination</th>
                    <th>Seats</th>
                    <th>Total Amount</th>
                    <th>Paid Amount</th>
                    <th>Remaining Amount</th>
                    <th>Booking Status</th>
                    <th>Payment Status</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($bookings)): ?>

                    <?php foreach ($bookings as $booking): ?>

                        <?php
                            $bookingStatus = strtolower(trim($booking['booking_status']));
                            $paymentStatus = strtolower(trim($booking['payment_status']));

                            $bookingClass = in_array($bookingStatus, ['confirmed'])
                                ? 'confirmed'
                                : ($bookingStatus === 'pending' ? 'pending'
                                : ($bookingStatus === 'cancelled' ? 'cancelled' : 'other-status'));

                            $paymentClass = in_array($paymentStatus, ['paid'])
                                ? 'paid'
                                : ($paymentStatus === 'advance paid' ? 'advance-paid'
                                : ($paymentStatus === 'unpaid' ? 'unpaid' : 'other-status'));
                        ?>

                        <tr>

                            <td><?= esc($booking['id']) ?></td>

                            <td><?= esc($booking['trip_name']) ?></td>

                            <td><?= esc($booking['destination']) ?></td>

                            <td><?= esc($booking['seats']) ?></td>

                            <td class="amount">
                                ₹<?= number_format((float)$booking['total_amount'], 2) ?>
                            </td>

                            <td class="amount paid-amount">
                                ₹<?= number_format((float)$booking['paid_amount'], 2) ?>
                            </td>

                            <td class="amount remaining-amount">
                                ₹<?= number_format(
                                    max(0, (float)$booking['total_amount'] - (float)$booking['paid_amount']),
                                    2
                                ) ?>
                            </td>

                            <td>
                                <span class="status <?= $bookingClass ?>">
                                    <?= esc($booking['booking_status']) ?>
                                </span>
                            </td>

                            <td>
                                <span class="status <?= $paymentClass ?>">
                                    <?= esc($booking['payment_status']) ?>
                                </span>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="9" class="empty">
                            This customer has no bookings yet.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

        <p class="table-hint">
            Scroll horizontally to view all booking details.
        </p>

    </div>

    <div class="bottom-action">
        <a href="<?= site_url('admin/customers') ?>" class="btn">
            Back to Customers
        </a>
    </div>

</div>

</body>
</html>
