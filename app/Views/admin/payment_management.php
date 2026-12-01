
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Management - AGS Trip Planner</title>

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
            max-width: 1500px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        h2 {
            color: #1e40af;
            font-size: 27px;
        }

        .back-btn {
            display: inline-block;
            background: #1e40af;
            color: white;
            padding: 11px 17px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            white-space: nowrap;
        }

        .back-btn:hover {
            background: #1e3a8a;
        }

        .table-container {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            overflow-x: auto;
        }

        .table-heading {
            color: #334155;
            font-size: 17px;
            font-weight: bold;
            margin-bottom: 18px;
        }

        table {
            width: 100%;
            min-width: 1450px;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px 12px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            font-size: 14px;
            vertical-align: middle;
        }

        th {
            background: #1e40af;
            color: white;
            font-size: 13px;
            white-space: nowrap;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .payment-status {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .pending {
            background: #fef3c7;
            color: #92400e;
        }

        .failed {
            background: #fee2e2;
            color: #991b1b;
        }

        .other-status {
            background: #e2e8f0;
            color: #334155;
        }

        .transaction-id {
            color: #475569;
            font-size: 12px;
            overflow-wrap: anywhere;
            max-width: 180px;
        }

        .amount {
            font-weight: bold;
            color: #166534;
            white-space: nowrap;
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

        @media(max-width: 700px) {
            body {
                padding: 18px 12px;
            }

            .header {
                flex-direction: column;
                align-items: stretch;
            }

            h2 {
                font-size: 22px;
            }

            .back-btn {
                text-align: center;
            }

            .table-container {
                padding: 14px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h2>Admin Payment Management</h2>

        <a class="back-btn" href="<?= site_url('admin/dashboard') ?>">
            Back to Dashboard
        </a>
    </div>

    <div class="table-container">

        <p class="table-heading">
            All Payment Transactions
        </p>

        <table>

            <thead>
                <tr>
                    <th>Payment ID</th>
                    <th>Booking ID</th>
                    <th>Customer Name</th>
                    <th>Email</th>
                    <th>Trip Name</th>
                    <th>Destination</th>
                    <th>Seats</th>
                    <th>Amount</th>
                    <th>Payment Type</th>
                    <th>Payment Method</th>
                    <th>Transaction ID</th>
                    <th>Payment Status</th>
                    <th>Payment Date</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($payments)): ?>

                    <?php foreach ($payments as $payment): ?>

                        <?php
                            $status = strtolower(trim($payment['payment_status']));

                            if ($status === 'success' || $status === 'paid') {
                                $statusClass = 'success';
                            } elseif ($status === 'pending') {
                                $statusClass = 'pending';
                            } elseif ($status === 'failed') {
                                $statusClass = 'failed';
                            } else {
                                $statusClass = 'other-status';
                            }
                        ?>

                        <tr>

                            <td><?= esc($payment['id']) ?></td>

                            <td><?= esc($payment['booking_id']) ?></td>

                            <td><?= esc($payment['full_name']) ?></td>

                            <td><?= esc($payment['email']) ?></td>

                            <td><?= esc($payment['trip_name']) ?></td>

                            <td><?= esc($payment['destination']) ?></td>

                            <td><?= esc($payment['seats']) ?></td>

                            <td class="amount">
                                ₹<?= esc($payment['amount']) ?>
                            </td>

                            <td><?= esc($payment['payment_type']) ?></td>

                            <td><?= esc($payment['payment_method']) ?></td>

                            <td class="transaction-id">
                                <?= esc($payment['transaction_id'] ?? '-') ?>
                            </td>

                            <td>
                                <span class="payment-status <?= $statusClass ?>">
                                    <?= esc($payment['payment_status']) ?>
                                </span>
                            </td>

                            <td><?= esc($payment['created_at']) ?></td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="13" class="empty">
                            No payments found.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

        <p class="table-hint">
            Scroll horizontally to view all payment details.
        </p>

    </div>

</div>

</body>
</html>
