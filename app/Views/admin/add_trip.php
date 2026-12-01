
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Trip - AGS Trip Planner</title>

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
            padding: 35px 15px;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.07);
            border: 1px solid #e2e8f0;
        }

        .heading {
            text-align: center;
            margin-bottom: 30px;
        }

        .heading h2 {
            color: #123b65;
            font-size: 27px;
            margin-bottom: 9px;
        }

        .heading p {
            color: #64748b;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 19px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #334155;
            font-size: 14px;
        }

        input, textarea {
            width: 100%;
            padding: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
            background: #fff;
        }

        input:focus, textarea:focus {
            border-color: #1769aa;
            box-shadow: 0 0 0 3px rgba(23,105,170,0.1);
        }

        textarea {
            resize: vertical;
        }

        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        button {
            width: 100%;
            padding: 14px;
            margin-top: 12px;
            background: #1769aa;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
        }

        button:hover {
            background: #0d4f85;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 22px;
            color: #1769aa;
            text-decoration: none;
            font-size: 14px;
        }

        .back:hover {
            text-decoration: underline;
        }

        @media(max-width: 600px) {
            .container {
                padding: 23px 18px;
            }

            .row {
                grid-template-columns: 1fr;
                gap: 0;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="heading">
        <h2>Add New Trip</h2>
        <p>Enter the trip details to create a new trip.</p>
    </div>

    <form action="<?= base_url('admin/trips/save') ?>" method="post">

        <?= csrf_field() ?>

        <div class="form-group">
            <label>Trip Name</label>
            <input type="text" name="trip_name" placeholder="Enter trip name" required>
        </div>

        <div class="form-group">
            <label>Destination</label>
            <input type="text" name="destination" placeholder="Enter destination" required>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="4" placeholder="Enter trip description"></textarea>
        </div>

        <div class="row">
            <div class="form-group">
                <label>Start Date</label>
                <input type="date" name="start_date" required>
            </div>

            <div class="form-group">
                <label>End Date</label>
                <input type="date" name="end_date" required>
            </div>
        </div>

        <div class="row">
            <div class="form-group">
                <label>Total Price (₹)</label>
                <input type="number" name="price" min="1" step="0.01" placeholder="Enter total price" required>
            </div>

            <div class="form-group">
                <label>Advance Amount (₹)</label>
                <input type="number" name="advance_amount" min="1" step="0.01" placeholder="Enter advance amount" required>
            </div>
        </div>

        <div class="form-group">
            <label>Total Seats</label>
            <input type="number" name="total_seats" min="1" placeholder="Enter total seats" required>
        </div>

        <button type="submit">Add Trip</button>

    </form>

    <a href="<?= site_url('admin/dashboard') ?>" class="back">
        Back to Dashboard
    </a>

</div>

</body>
</html>
