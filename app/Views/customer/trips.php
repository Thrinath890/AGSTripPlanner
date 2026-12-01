
<!DOCTYPE html>
<html>
<head>
    <title>Available Trips - AGS Trip Planner</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 30px;
            color: #1e293b;
        }

        .container {
            max-width: 1250px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 15px;
        }

        .welcome {
            margin: 0;
            color: #1e3a8a;
            font-size: 28px;
        }

        .subtitle {
            color: #64748b;
            margin-top: 8px;
        }

        .logout {
            background: #dc2626;
            color: white;
            padding: 11px 20px;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
        }

        .logout:hover {
            background: #b91c1c;
        }

        .section-title {
            color: #1e3a8a;
            font-size: 25px;
            margin-bottom: 22px;
        }

        .trip-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 24px;
        }

        .trip {
            background: white;
            border-radius: 13px;
            padding: 24px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.07);
            border: 1px solid #e2e8f0;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .trip:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.10);
        }

        .trip h3 {
            color: #2563eb;
            font-size: 21px;
            margin: 0 0 18px;
        }

        .destination {
            display: inline-block;
            background: #eff6ff;
            color: #1d4ed8;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .description {
            color: #64748b;
            line-height: 1.6;
            min-height: 45px;
            margin-bottom: 18px;
        }

        .trip-info {
            border-top: 1px solid #e2e8f0;
            padding-top: 15px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 13px;
            font-size: 14px;
        }

        .info-label {
            color: #64748b;
        }

        .info-value {
            font-weight: bold;
            color: #334155;
            text-align: right;
        }

        .price-box {
            background: #f8fafc;
            padding: 14px;
            border-radius: 8px;
            margin: 18px 0;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 9px;
        }

        .price-row:last-child {
            margin-bottom: 0;
        }

        .total-price {
            color: #15803d;
            font-size: 18px;
            font-weight: bold;
        }

        .advance-price {
            color: #2563eb;
            font-weight: bold;
        }

        .seats {
            color: #15803d;
            font-weight: bold;
        }

        .book {
            display: block;
            width: 100%;
            background: #2563eb;
            color: white;
            padding: 13px;
            text-align: center;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
            margin-top: 18px;
            transition: background 0.2s;
        }

        .book:hover {
            background: #1d4ed8;
        }

        .empty {
            background: white;
            padding: 35px;
            text-align: center;
            border-radius: 12px;
            color: #64748b;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
        }

        @media (max-width: 600px) {
            body {
                padding: 18px;
            }

            .header {
                align-items: flex-start;
            }

            .welcome {
                font-size: 22px;
            }

            .section-title {
                font-size: 22px;
            }

            .trip-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h2 class="welcome">
                Welcome, <?= esc(session()->get('customer_name')) ?>
            </h2>
            <p class="subtitle">Explore your next trip with AGS Trip Planner</p>
        </div>

        <a class="logout" href="<?= site_url('customer/logout') ?>">
            Logout
        </a>
    </div>

    <h2 class="section-title">Available Trips</h2>

    <?php if (!empty($trips)): ?>

        <div class="trip-grid">

            <?php foreach ($trips as $trip): ?>

                <div class="trip">

                    <h3><?= esc($trip['trip_name']) ?></h3>

                    <div class="destination">
                        <?= esc($trip['destination']) ?>
                    </div>

                    <p class="description">
                        <?= esc($trip['description']) ?>
                    </p>

                    <div class="trip-info">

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
                            <span class="info-label">Available Seats</span>
                            <span class="seats">
                                <?= esc($trip['available_seats']) ?>
                            </span>
                        </div>

                    </div>

                    <div class="price-box">

                        <div class="price-row">
                            <span>Total Price</span>
                            <span class="total-price">
                                Rs. <?= esc($trip['price']) ?>
                            </span>
                        </div>

                        <div class="price-row">
                            <span>Advance Amount</span>
                            <span class="advance-price">
                                Rs. <?= esc($trip['advance_amount']) ?>
                            </span>
                        </div>

                    </div>

                    <a href="<?= site_url('customer/trip-details/' . $trip['id']) ?>"
                       class="book">
                        Book Now
                    </a>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="empty">
            <h3>No Trips Available</h3>
            <p>Please check again later for available trips.</p>
        </div>

    <?php endif; ?>

</div>

</body>
</html>
