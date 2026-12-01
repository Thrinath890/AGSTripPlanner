
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Bookings - AGS Trip Planner</title>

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
            margin-bottom: 22px;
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

        .message {
            padding: 13px 16px;
            margin-bottom: 18px;
            border-radius: 7px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .table-container {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            overflow-x: auto;
        }

        .table-heading {
            margin-bottom: 18px;
            color: #334155;
            font-size: 17px;
            font-weight: bold;
        }

        table {
            width: 100%;
            min-width: 1500px;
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

        .booking-status,
        .payment-status {
            display: inline-block;
            padding: 7px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: bold;
            white-space: nowrap;
        }

        .pending {
            background: #fef3c7;
            color: #92400e;
        }

        .confirmed {
            background: #dcfce7;
            color: #166534;
        }

        .cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        .paid {
            background: #dcfce7;
            color: #166534;
        }

        .advance-paid {
            background: #dbeafe;
            color: #1e40af;
        }

        .unpaid {
            background: #fee2e2;
            color: #991b1b;
        }

        .update-form {
            display: flex;
            flex-direction: column;
            gap: 8px;
            min-width: 125px;
        }

        .update-form select {
            width: 100%;
            padding: 9px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            background: white;
            font-size: 13px;
        }

        .update-form button {
            width: 100%;
            padding: 9px;
            background: #1e40af;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        .update-form button:hover {
            background: #1e3a8a;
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
                padding: 13px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h2>All Customer Bookings</h2>

        <a class="back-btn" href="<?= site_url('admin/dashboard') ?>">
            Back to Dashboard
        </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="message success">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="message error">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <div class="table-container">

        <p class="table-heading">
            Customer Booking Details
        </p>

        <table>

            <thead>
                <tr>
                    <th>Booking ID</th>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Trip</th>
                    <th>Destination</th>
                    <th>Seats</th>
                    <th>Total Amount</th>
                    <th>Advance</th>
                    <th>Remaining</th>
                    <th>Booking Status</th>
                    <th>Payment Status</th>
                    <th>Booking Date</th>
                    <th>Update Status</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($bookings)): ?>

                    <?php foreach ($bookings as $booking): ?>

                        <tr>

                            <td><?= esc($booking['id']) ?></td>

                            <td><?= esc($booking['full_name']) ?></td>

                            <td><?= esc($booking['email']) ?></td>

                            <td><?= esc($booking['phone']) ?></td>

                            <td><?= esc($booking['trip_name']) ?></td>

                            <td><?= esc($booking['destination']) ?></td>

                            <td><?= esc($booking['seats']) ?></td>

                            <td>₹<?= esc($booking['total_amount']) ?></td>

                            <td>₹<?= esc($booking['advance_amount']) ?></td>

                            <td>₹<?= esc($booking['remaining_amount']) ?></td>

                            <td>
                                <?php
                                    $bookingStatus = $booking['booking_status'];
                                    $bookingClass = 'pending';

                                    if ($bookingStatus === 'Confirmed') {
                                        $bookingClass = 'confirmed';
                                    } elseif ($bookingStatus === 'Cancelled') {
                                        $bookingClass = 'cancelled';
                                    }
                                ?>

                                <span class="booking-status <?= $bookingClass ?>">
                                    <?= esc($bookingStatus) ?>
                                </span>
                            </td>

                            <td>
                                <?php
                                    $paymentStatus = $booking['payment_status'];
                                    $paymentClass = 'unpaid';

                                    if ($paymentStatus === 'Paid') {
                                        $paymentClass = 'paid';
                                    } elseif ($paymentStatus === 'Advance Paid') {
                                        $paymentClass = 'advance-paid';
                                    }
                                ?>

                                <span class="payment-status <?= $paymentClass ?>">
                                    <?= esc($paymentStatus) ?>
                                </span>
                            </td>

                            <td><?= esc($booking['created_at']) ?></td>

                            <td>

                                <form method="post"
                                      action="<?= site_url('admin/bookings/update-status') ?>"
                                      class="update-form">

                                    <?= csrf_field() ?>

                                    <input type="hidden"
                                           name="booking_id"
                                           value="<?= esc($booking['id']) ?>">

                                    <select name="booking_status" required>

                                        <option value="Pending"
                                            <?= $booking['booking_status'] === 'Pending' ? 'selected' : '' ?>>
                                            Pending
                                        </option>

                                        <option value="Confirmed"
                                            <?= $booking['booking_status'] === 'Confirmed' ? 'selected' : '' ?>>
                                            Confirmed
                                        </option>

                                        <option value="Cancelled"
                                            <?= $booking['booking_status'] === 'Cancelled' ? 'selected' : '' ?>>
                                            Cancelled
                                        </option>

                                    </select>

                                    <button type="submit">
                                        Update Status
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="14" class="empty">
                            No bookings found.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

        <p class="table-hint">
            Scroll horizontally to view all booking details and update options.
        </p>

    </div>

</div>

</body>
</html>
