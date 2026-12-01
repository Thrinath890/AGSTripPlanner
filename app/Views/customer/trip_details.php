
<!DOCTYPE html>
<html>
<head>
    <title>Trip Details - AGS Trip Planner</title>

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
            max-width: 750px;
            margin: 30px auto;
        }

        .details {
            background: white;
            padding: 32px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.07);
            border: 1px solid #e2e8f0;
        }

        .heading {
            border-bottom: 1px solid #e2e8f0;
            padding-bottom: 20px;
            margin-bottom: 22px;
        }

        h2 {
            color: #1e3a8a;
            font-size: 27px;
            margin: 0 0 10px;
        }

        .destination {
            display: inline-block;
            background: #eff6ff;
            color: #1d4ed8;
            padding: 7px 14px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .description {
            color: #64748b;
            line-height: 1.7;
            margin: 20px 0;
        }

        .section-title {
            color: #334155;
            font-size: 17px;
            margin-bottom: 15px;
        }

        .info-box {
            background: #f8fafc;
            border-radius: 10px;
            padding: 18px;
            margin-bottom: 22px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 13px 0;
            border-bottom: 1px solid #e2e8f0;
            font-size: 15px;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: #64748b;
        }

        .info-value {
            font-weight: bold;
            color: #334155;
            text-align: right;
        }

        .price {
            color: #15803d;
            font-size: 17px;
        }

        .advance {
            color: #2563eb;
        }

        .seats {
            color: #15803d;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            margin-top: 25px;
        }

        .book {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 13px 22px;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
            text-align: center;
            transition: background 0.2s;
        }

        .book:hover {
            background: #1d4ed8;
        }

        .back {
            display: inline-block;
            background: #e2e8f0;
            color: #334155;
            padding: 13px 22px;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
            text-align: center;
        }

        .back:hover {
            background: #cbd5e1;
        }

        @media (max-width: 550px) {
            .details {
                padding: 22px 18px;
            }

            h2 {
                font-size: 23px;
            }

            .info-row {
                font-size: 14px;
            }

            .actions {
                flex-direction: column;
            }

            .book, .back {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="details">

        <div class="heading">

            <h2><?= esc($trip['trip_name']) ?></h2>

            <span class="destination">
                <?= esc($trip['destination']) ?>
            </span>

        </div>

        <p class="description">
            <?= esc($trip['description']) ?>
        </p>

        <h3 class="section-title">Trip Information</h3>

        <div class="info-box">

            <div class="info-row">
                <span class="info-label">Start Date</span>
                <span class="info-value">
                    <?= esc($trip['start_date']) ?>
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">End Date</span>
                <span class="info-value">
                    <?= esc($trip['end_date']) ?>
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Total Seats</span>
                <span class="info-value">
                    <?= esc($trip['total_seats']) ?>
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Available Seats</span>
                <span class="info-value seats">
                    <?= esc($trip['available_seats']) ?>
                </span>
            </div>

        </div>

        <h3 class="section-title">Trip Pricing</h3>

        <div class="info-box">

            <div class="info-row">
                <span class="info-label">Total Price</span>
                <span class="info-value price">
                    Rs. <?= esc($trip['price']) ?>
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Advance Amount</span>
                <span class="info-value advance">
                    Rs. <?= esc($trip['advance_amount']) ?>
                </span>
            </div>

        </div>

        <div class="actions">

            <a href="<?= site_url('customer/booking/' . $trip['id']) ?>"
               class="book">
                Continue to Booking
            </a>

            <a href="<?= site_url('customer/trips') ?>"
               class="back">
                Back to Trips
            </a>

        </div>

    </div>

</div>

</body>
</html>
