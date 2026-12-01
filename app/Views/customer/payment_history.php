
<!DOCTYPE html>
<html>
<head>
    <title>Payment History - AGS Trip Planner</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 30px 15px;
            color: #1e293b;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        h2 {
            color: #1e3a8a;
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

        .payment {
            background: white;
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
            border-left: 5px solid #16a34a;
        }

        .payment-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 18px;
        }

        .payment h3 {
            color: #1e40af;
            margin: 0;
            font-size: 20px;
        }

        .success {
            display: inline-block;
            background: #dcfce7;
            color: #166534;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .payment-details {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .detail {
            background: #f8fafc;
            padding: 14px;
            border-radius: 8px;
        }

        .detail span {
            display: block;
            color: #64748b;
            font-size: 13px;
            margin-bottom: 7px;
        }

        .detail strong {
            color: #1e293b;
            font-size: 15px;
            overflow-wrap: anywhere;
        }

        .amount {
            color: #15803d !important;
            font-size: 18px !important;
        }

        .empty {
            background: white;
            padding: 40px 20px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .empty h3 {
            color: #1e3a8a;
            margin-top: 0;
        }

        .empty p {
            color: #64748b;
        }

        @media (max-width: 600px) {
            body {
                padding: 20px 12px;
            }

            .payment {
                padding: 18px;
            }

            .payment-details {
                grid-template-columns: 1fr;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h2>Payment History</h2>

        <a class="back" href="<?= site_url('customer/my-bookings') ?>">
            Back to My Bookings
        </a>
    </div>

    <?php if (!empty($payments)): ?>

        <?php foreach ($payments as $payment): ?>

            <div class="payment">

                <div class="payment-header">

                    <h3><?= esc($payment['trip_name']) ?></h3>

                    <span class="success">
                        <?= esc($payment['payment_status']) ?>
                    </span>

                </div>

                <div class="payment-details">

                    <div class="detail">
                        <span>Payment ID</span>
                        <strong><?= esc($payment['id']) ?></strong>
                    </div>

                    <div class="detail">
                        <span>Booking ID</span>
                        <strong><?= esc($payment['booking_id']) ?></strong>
                    </div>

                    <div class="detail">
                        <span>Payment Amount</span>
                        <strong class="amount">
                            Rs. <?= esc($payment['amount']) ?>
                        </strong>
                    </div>

                    <div class="detail">
                        <span>Payment Type</span>
                        <strong><?= esc($payment['payment_type']) ?></strong>
                    </div>

                    <div class="detail">
                        <span>Payment Method</span>
                        <strong><?= esc($payment['payment_method']) ?></strong>
                    </div>

                    <div class="detail">
                        <span>Transaction ID</span>
                        <strong><?= esc($payment['transaction_id'] ?: 'N/A') ?></strong>
                    </div>

                    <div class="detail">
                        <span>Payment Date</span>
                        <strong><?= esc($payment['created_at']) ?></strong>
                    </div>

                </div>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="empty">
            <h3>No Payment History Found</h3>
            <p>Your completed payments will appear here.</p>
        </div>

    <?php endif; ?>

</div>

</body>
</html>
