
<!DOCTYPE html>
<html>
<head>
    <title>Seat Booking - AGS Trip Planner</title>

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
            max-width: 650px;
            margin: 25px auto;
        }

        .booking {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.07);
            border: 1px solid #e2e8f0;
        }

        h2 {
            color: #1e3a8a;
            margin-top: 0;
            font-size: 26px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 25px;
        }

        .trip-card {
            background: #eff6ff;
            padding: 18px;
            border-radius: 9px;
            margin-bottom: 25px;
        }

        .trip-card h3 {
            color: #1d4ed8;
            margin-top: 0;
        }

        .trip-info {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 9px 0;
            border-bottom: 1px solid #dbeafe;
            font-size: 14px;
        }

        .trip-info:last-child {
            border-bottom: none;
        }

        .trip-label {
            color: #64748b;
        }

        .trip-value {
            font-weight: bold;
            text-align: right;
        }

        .form-section {
            margin-top: 25px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 10px;
            color: #334155;
        }

        input[type="number"] {
            width: 100%;
            padding: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 16px;
            outline: none;
        }

        input[type="number"]:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px #dbeafe;
        }

        .hint {
            color: #64748b;
            font-size: 13px;
            margin-top: 8px;
        }

        .summary {
            background: #f8fafc;
            padding: 20px;
            margin-top: 25px;
            border-radius: 9px;
            border: 1px solid #e2e8f0;
        }

        .summary h3 {
            color: #1e3a8a;
            margin-top: 0;
            margin-bottom: 18px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 15px;
            font-size: 15px;
        }

        .summary-row:last-child {
            margin-bottom: 0;
        }

        .summary-label {
            color: #64748b;
        }

        .summary-value {
            font-weight: bold;
            color: #334155;
        }

        .total {
            color: #15803d;
            font-size: 18px;
        }

        .advance {
            color: #2563eb;
        }

        .remaining {
            color: #c2410c;
        }

        .error {
            background: #fee2e2;
            color: #b91c1c;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        button {
            width: 100%;
            background: #2563eb;
            color: white;
            padding: 14px;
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
            color: #2563eb;
            text-decoration: none;
            margin-top: 20px;
            font-weight: bold;
        }

        .back:hover {
            text-decoration: underline;
        }

        @media (max-width: 550px) {
            .booking {
                padding: 22px 18px;
            }

            h2 {
                font-size: 23px;
            }

            .trip-info,
            .summary-row {
                font-size: 14px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="booking">

        <h2>Seat Booking</h2>

        <p class="subtitle">
            Select your seats and review your booking amount.
        </p>

        <?php if (session()->getFlashdata('error')): ?>
            <p class="error">
                <?= esc(session()->getFlashdata('error')) ?>
            </p>
        <?php endif; ?>

        <div class="trip-card">

            <h3><?= esc($trip['trip_name']) ?></h3>

            <div class="trip-info">
                <span class="trip-label">Destination</span>
                <span class="trip-value">
                    <?= esc($trip['destination']) ?>
                </span>
            </div>

            <div class="trip-info">
                <span class="trip-label">Price Per Seat</span>
                <span class="trip-value">
                    Rs. <?= esc($trip['price']) ?>
                </span>
            </div>

            <div class="trip-info">
                <span class="trip-label">Advance Per Seat</span>
                <span class="trip-value">
                    Rs. <?= esc($trip['advance_amount']) ?>
                </span>
            </div>

            <div class="trip-info">
                <span class="trip-label">Available Seats</span>
                <span class="trip-value">
                    <?= esc($trip['available_seats']) ?>
                </span>
            </div>

        </div>

        <form action="<?= site_url('customer/booking/save') ?>"
              method="post"
              onsubmit="return validateBooking()">

            <?= csrf_field() ?>

            <input type="hidden" name="trip_id"
                   value="<?= esc($trip['id']) ?>">

            <div class="form-section">

                <label for="seats">Select Number of Seats</label>

                <input
                    type="number"
                    name="seats"
                    id="seats"
                    min="1"
                    max="<?= (int)$trip['available_seats'] ?>"
                    value="1"
                    required
                    onfocus="this.select()"
                    oninput="calculateAmount()"
                >

                <p class="hint">
                    Maximum <?= (int)$trip['available_seats'] ?> seats available.
                </p>

            </div>

            <div class="summary">

                <h3>Booking Summary</h3>

                <div class="summary-row">
                    <span class="summary-label">Total Amount</span>
                    <span class="summary-value total">
                        Rs. <span id="total"></span>
                    </span>
                </div>

                <div class="summary-row">
                    <span class="summary-label">Advance Amount</span>
                    <span class="summary-value advance">
                        Rs. <span id="advance"></span>
                    </span>
                </div>

                <div class="summary-row">
                    <span class="summary-label">Remaining Amount</span>
                    <span class="summary-value remaining">
                        Rs. <span id="remaining"></span>
                    </span>
                </div>

            </div>

            <button type="submit">
                Confirm Booking
            </button>

        </form>

        <a href="<?= site_url('customer/trips') ?>" class="back">
            Back to Trips
        </a>

    </div>

</div>

<script>

    const price = <?= json_encode((float)$trip['price']) ?>;
    const advance = <?= json_encode((float)$trip['advance_amount']) ?>;
    const maxSeats = <?= (int)$trip['available_seats'] ?>;

    function calculateAmount() {

        let input = document.getElementById('seats');
        let seats = parseInt(input.value);

        if (isNaN(seats) || input.value === '') {
            document.getElementById('total').innerText = '0.00';
            document.getElementById('advance').innerText = '0.00';
            document.getElementById('remaining').innerText = '0.00';
            return;
        }

        if (seats < 1) seats = 1;
        if (seats > maxSeats) seats = maxSeats;

        input.value = seats;

        let total = price * seats;
        let advanceAmount = advance * seats;
        let remaining = total - advanceAmount;

        document.getElementById('total').innerText = total.toFixed(2);
        document.getElementById('advance').innerText = advanceAmount.toFixed(2);
        document.getElementById('remaining').innerText = remaining.toFixed(2);
    }

    function validateBooking() {

        let seats = parseInt(document.getElementById('seats').value);

        if (isNaN(seats) || seats < 1 || seats > maxSeats) {
            alert('Please select valid number of seats!');
            return false;
        }

        return confirm('Are you sure you want to confirm this booking?');
    }

    calculateAmount();

</script>

</body>
</html>
