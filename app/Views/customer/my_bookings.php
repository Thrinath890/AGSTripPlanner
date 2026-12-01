
<!DOCTYPE html>
<html>
<head>
    <title>My Bookings - AGS Trip Planner</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 30px 18px;
            color: #1e293b;
        }

        .container {
            max-width: 1100px;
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
            color: #1e3a8a;
            font-size: 27px;
            margin: 0;
        }

        .back {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 11px 18px;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
        }

        .back:hover {
            background: #1d4ed8;
        }

        .booking {
            background: white;
            padding: 25px;
            margin: 22px 0;
            border-radius: 13px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.06);
            border: 1px solid #e2e8f0;
        }

        .booking h3 {
            color: #1e40af;
            font-size: 21px;
            margin-top: 0;
            margin-bottom: 18px;
        }

        .booking-info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }

        .info-item {
            background: #f8fafc;
            padding: 13px;
            border-radius: 7px;
        }

        .info-label {
            display: block;
            color: #64748b;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .info-value {
            display: block;
            color: #334155;
            font-weight: bold;
            font-size: 15px;
            overflow-wrap: anywhere;
        }

        .amount {
            color: #15803d;
        }

        .status-section {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 20px;
            padding-top: 18px;
            border-top: 1px solid #e2e8f0;
        }

        .status-item {
            background: #eff6ff;
            padding: 10px 14px;
            border-radius: 7px;
            font-size: 14px;
        }

        .status-item strong {
            color: #1e40af;
        }

        .btn {
            display: inline-block;
            padding: 11px 17px;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 6px;
            margin: 18px 8px 0 0;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
        }

        .pay {
            background: #16a34a;
        }

        .pay:hover {
            background: #15803d;
        }

        .cancel {
            background: #dc2626;
        }

        .cancel:hover {
            background: #b91c1c;
        }

        .invoice {
            background: #7c3aed;
        }

        .invoice:hover {
            background: #6d28d9;
        }

        .message {
            background: #dcfce7;
            color: #166534;
            padding: 14px;
            border-radius: 7px;
            margin: 15px 0;
        }

        .error {
            background: #fee2e2;
            color: #b91c1c;
            padding: 14px;
            border-radius: 7px;
            margin: 15px 0;
        }

        .cancelled {
            color: #dc2626;
            font-weight: bold;
            margin-top: 18px;
        }

        .paid-message {
            color: #15803d;
            font-weight: bold;
            margin-top: 18px;
        }

        .empty {
            background: white;
            padding: 35px;
            border-radius: 12px;
            text-align: center;
            color: #64748b;
            margin-top: 20px;
        }

        .cancel-form {
            display: inline-block;
        }

        @media (max-width: 600px) {
            body {
                padding: 20px 14px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }

            h2 {
                font-size: 23px;
            }

            .booking {
                padding: 19px;
            }

            .booking-info {
                grid-template-columns: 1fr;
            }

            .cancel-form {
                display: block;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">

        <h2>My Bookings</h2>

        <a class="back" href="<?= site_url('customer/dashboard') ?>">
            Back to Dashboard
        </a>

    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="message">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="error">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($bookings)): ?>

        <?php foreach ($bookings as $booking): ?>

            <div class="booking">

                <h3><?= esc($booking['trip_name']) ?></h3>

                <div class="booking-info">

                    <div class="info-item">
                        <span class="info-label">Destination</span>
                        <span class="info-value">
                            <?= esc($booking['destination']) ?>
                        </span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Seats</span>
                        <span class="info-value">
                            <?= esc($booking['seats']) ?>
                        </span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Start Date</span>
                        <span class="info-value">
                            <?= esc($booking['start_date']) ?>
                        </span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">End Date</span>
                        <span class="info-value">
                            <?= esc($booking['end_date']) ?>
                        </span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Total Amount</span>
                        <span class="info-value amount">
                            Rs. <?= esc($booking['total_amount']) ?>
                        </span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Advance Amount</span>
                        <span class="info-value">
                            Rs. <?= esc($booking['advance_amount']) ?>
                        </span>
                    </div>

                    <div class="info-item">
                        <span class="info-label">Remaining Amount</span>
                        <span class="info-value">
                            Rs. <?= esc($booking['remaining_amount']) ?>
                        </span>
                    </div>

                </div>

                <div class="status-section">

                    <div class="status-item">
                        Booking Status:
                        <strong><?= esc($booking['booking_status']) ?></strong>
                    </div>

                    <div class="status-item">
                        Payment Status:
                        <strong><?= esc($booking['payment_status']) ?></strong>
                    </div>

                </div>

                <?php if (
                    $booking['booking_status'] === 'Pending' &&
                    $booking['payment_status'] === 'Unpaid'
                ): ?>

                    <a class="btn pay"
                       href="<?= site_url('customer/payment/' . $booking['id']) ?>">
                        Make Payment
                    </a>

                    <form class="cancel-form"
                          method="post"
                          action="<?= site_url('customer/cancel-booking/' . $booking['id']) ?>"
                          onsubmit="return confirm('Are you sure you want to cancel this booking?');">

                        <?= csrf_field() ?>

                        <button type="submit" class="btn cancel">
                            Cancel Booking
                        </button>

                    </form>

                <?php elseif ($booking['booking_status'] === 'Cancelled'): ?>

                    <p class="cancelled">
                        This booking has been cancelled.
                    </p>

                <?php elseif ($booking['payment_status'] === 'Advance Paid'): ?>

                    <a class="btn pay"
                       href="<?= site_url('customer/payment/' . $booking['id']) ?>">
                        Pay Remaining Amount
                    </a>

                <?php elseif ($booking['payment_status'] === 'Paid'): ?>

                    <p class="paid-message">
                        Payment Completed Successfully
                    </p>

                    <a class="btn invoice"
                       href="<?= site_url('customer/download-invoice/' . $booking['id']) ?>">
                        Download Invoice PDF
                    </a>

                <?php endif; ?>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="empty">
            <h3>No Bookings Found</h3>
            <p>You have no bookings yet. Explore available trips to get started.</p>
        </div>

    <?php endif; ?>

</div>

</body>
</html>
