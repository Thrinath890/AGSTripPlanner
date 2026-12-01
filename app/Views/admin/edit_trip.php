
<!DOCTYPE html>
<html>
<head>
    <title>Edit Trip</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }
        h2 {
            text-align: center;
            color: #1e3a8a;
        }
        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }
        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            box-sizing: border-box;
        }
        button {
            margin-top: 20px;
            padding: 12px;
            width: 100%;
            background: #1e40af;
            color: white;
            border: none;
            cursor: pointer;
        }
        .back {
            display: block;
            margin-top: 15px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Trip</h2>

    <form method="post"
          action="<?= site_url('admin/trips/update/' . $trip['id']) ?>">

        <?= csrf_field() ?>

        <label>Trip Name</label>
        <input type="text" name="trip_name"
               value="<?= esc($trip['trip_name']) ?>" required>

        <label>Destination</label>
        <input type="text" name="destination"
               value="<?= esc($trip['destination']) ?>" required>

        <label>Description</label>
        <textarea name="description" rows="4"><?= esc($trip['description']) ?></textarea>

        <label>Start Date</label>
        <input type="date" name="start_date"
               value="<?= esc($trip['start_date']) ?>" required>

        <label>End Date</label>
        <input type="date" name="end_date"
               value="<?= esc($trip['end_date']) ?>" required>

        <label>Price</label>
        <input type="number" name="price" min="0" step="0.01"
               value="<?= esc($trip['price']) ?>" required>

        <label>Advance Amount</label>
        <input type="number" name="advance_amount" min="0" step="0.01"
               value="<?= esc($trip['advance_amount']) ?>" required>

        <label>Total Seats</label>
        <input type="number" name="total_seats" min="1"
               value="<?= esc($trip['total_seats']) ?>" required>

        <button type="submit">Update Trip</button>
    </form>

    <a class="back" href="<?= site_url('admin/trips') ?>">Back to Trips</a>
</div>

</body>
</html>
