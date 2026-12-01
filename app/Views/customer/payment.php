
<!DOCTYPE html>
<html>
<head>
    <title>Trip Payment - AGS Trip Planner</title>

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

        .payment-container {
            max-width: 600px;
            margin: 30px auto;
        }

        .payment-box {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        h2 {
            text-align: center;
            color: #1e3a8a;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: #64748b;
            margin-bottom: 25px;
        }

        .details {
            background: #eff6ff;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .details h3 {
            margin-top: 0;
            color: #1e40af;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid #dbeafe;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-row span:first-child {
            color: #475569;
        }

        .detail-row strong {
            text-align: right;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
            color: #334155;
        }

        select {
            width: 100%;
            padding: 13px;
            margin-top: 8px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 15px;
            background: white;
        }

        select:focus {
            outline: none;
            border-color: #2563eb;
        }

        .amount-box {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            padding: 18px;
            border-radius: 9px;
            margin-top: 22px;
            text-align: center;
        }

        .amount-title {
            color: #166534;
            font-size: 14px;
        }

        .amount {
            font-size: 25px;
            color: #15803d;
            font-weight: bold;
            margin-top: 8px;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 7px;
            margin-top: 22px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
        }

        button:hover {
            background: #1d4ed8;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 22px;
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
        }

        .back:hover {
            text-decoration: underline;
        }

        .secure-note {
            text-align: center;
            color: #64748b;
            font-size: 13px;
            margin-top: 20px;
        }

        @media (max-width: 480px) {
            .payment-box {
                padding: 20px;
            }

            .detail-row {
                font-size: 14px;
            }
        }
    </style>
</head>

<body>

<div class="payment-container">

    <div class="payment-box">

        <h2>Trip Payment</h2>

        <p class="subtitle">
            Review your booking details and complete your payment.
        </p>

        <div class="details">

            <h3>Booking Summary</h3>

            <div class="detail-row">
                <span>Booking ID</span>
                <strong><?= esc($booking['id']) ?></strong>
            </div>

            <div class="detail-row">
                <span>Total Amount</span>
                <strong>Rs. <?= esc($booking['total_amount']) ?></strong>
            </div>

            <div class="detail-row">
                <span>Advance Amount</span>
                <strong>Rs. <?= esc($booking['advance_amount']) ?></strong>
            </div>

            <div class="detail-row">
                <span>Remaining Amount</span>
                <strong>Rs. <?= esc($booking['remaining_amount']) ?></strong>
            </div>

            <div class="detail-row">
                <span>Payment Status</span>
                <strong><?= esc($booking['payment_status']) ?></strong>
            </div>

        </div>

        <form action="<?= site_url('customer/payment/process') ?>" method="post">

            <?= csrf_field() ?>

            <input
                type="hidden"
                name="booking_id"
                value="<?= esc($booking['id']) ?>"
            >

            <label for="payment_type">Select Payment Type</label>

            <select name="payment_type" id="payment_type" required>

                <option value="">Select Payment</option>

                <option value="Advance">Advance Payment</option>

                <option value="Remaining">Remaining Payment</option>

            </select>

            <div class="amount-box">

                <div class="amount-title">Payment Amount</div>

                <div class="amount">
                    Rs. <span id="payment_amount">0.00</span>
                </div>

            </div>

            <button type="submit">
                Pay Now
            </button>

        </form>

        <a class="back" href="<?= site_url('customer/my-bookings') ?>">
            Back to My Bookings
        </a>

        <p class="secure-note">
            AGS Trip Planner - Demo Payment
        </p>

    </div>

</div>

<script>

    const paymentType = document.getElementById('payment_type');
    const paymentAmount = document.getElementById('payment_amount');

    const advanceAmount = <?= json_encode((float) $booking['advance_amount']) ?>;
    const remainingAmount = <?= json_encode((float) $booking['remaining_amount']) ?>;

    paymentType.addEventListener('change', function () {

        if (this.value === 'Advance') {
            paymentAmount.textContent = advanceAmount.toFixed(2);
        }
        else if (this.value === 'Remaining') {
            paymentAmount.textContent = remainingAmount.toFixed(2);
        }
        else {
            paymentAmount.textContent = '0.00';
        }

    });

</script>

</body>
</html>
