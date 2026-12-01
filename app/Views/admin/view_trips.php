
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Trips - AGS Trip Planner</title>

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

        .top-bar {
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

        .btn {
            background: #1e40af;
            color: white;
            padding: 12px 18px;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
            white-space: nowrap;
        }

        .btn:hover {
            background: #1e3a8a;
        }

        .filter-box,
        .table-box {
            background: white;
            padding: 22px;
            border-radius: 12px;
            margin-bottom: 22px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
        }

        .filter-form {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: center;
        }

        .filter-form input,
        .filter-form select {
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 14px;
            min-width: 170px;
            flex: 1;
        }

        .filter-form input:focus,
        .filter-form select:focus,
        .status-form select:focus {
            outline: none;
            border-color: #2563eb;
        }

        .search-btn,
        .reset-btn {
            padding: 12px 20px;
            border: none;
            border-radius: 7px;
            color: white;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            text-align: center;
            white-space: nowrap;
        }

        .search-btn {
            background: #1e40af;
        }

        .search-btn:hover {
            background: #1e3a8a;
        }

        .reset-btn {
            background: #64748b;
        }

        .reset-btn:hover {
            background: #475569;
        }

        .result-count {
            color: #475569;
            font-size: 16px;
            margin-bottom: 18px;
            font-weight: bold;
        }

        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border-radius: 8px;
        }

        table {
            width: 100%;
            min-width: 1250px;
            border-collapse: collapse;
        }

        th, td {
            padding: 14px 12px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            font-size: 14px;
            white-space: nowrap;
        }

        th {
            background: #1e40af;
            color: white;
            font-size: 14px;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .status,
        .inactive-status {
            display: inline-block;
            padding: 7px 12px;
            border-radius: 6px;
            font-weight: bold;
        }

        .status {
            background: #dcfce7;
            color: #166534;
        }

        .inactive-status {
            background: #fee2e2;
            color: #991b1b;
        }

        .actions-cell {
            min-width: 220px;
            white-space: normal;
        }

        .action-buttons {
            display: flex;
            gap: 7px;
            flex-wrap: wrap;
            margin-bottom: 12px;
        }

        .edit-btn,
        .delete-btn {
            display: inline-block;
            color: white;
            padding: 8px 13px;
            text-decoration: none;
            border-radius: 5px;
            font-size: 13px;
        }

        .edit-btn {
            background: #16a34a;
        }

        .edit-btn:hover {
            background: #15803d;
        }

        .delete-btn {
            background: #dc2626;
        }

        .delete-btn:hover {
            background: #b91c1c;
        }

        .status-form {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .status-form select {
            width: 100%;
            padding: 9px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
        }

        .status-btn {
            background: #1e40af;
            color: white;
            border: none;
            padding: 9px 12px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }

        .status-btn:hover {
            background: #1e3a8a;
        }

        .message,
        .error-message {
            padding: 13px;
            border-radius: 7px;
            margin-bottom: 18px;
        }

        .message {
            background: #dcfce7;
            color: #166534;
        }

        .error-message {
            background: #fee2e2;
            color: #991b1b;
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

            .top-bar {
                flex-direction: column;
                align-items: stretch;
            }

            h2 {
                font-size: 22px;
            }

            .btn {
                text-align: center;
            }

            .filter-box,
            .table-box {
                padding: 15px;
            }

            .filter-form {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-form input,
            .filter-form select,
            .search-btn,
            .reset-btn {
                width: 100%;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="top-bar">
        <h2>AGS Trip Planner - All Trips</h2>

        <a href="<?= base_url('admin/trips') ?>" class="btn">
            + Add New Trip
        </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="message">
            <?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="error-message">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <div class="filter-box">

        <form method="get"
              action="<?= site_url('admin/view-trips') ?>"
              class="filter-form">

            <input type="text"
                   name="search"
                   placeholder="Search trip name or destination"
                   value="<?= esc($search ?? '') ?>">

            <select name="destination">
                <option value="">All Destinations</option>

                <?php if (!empty($destinations)): ?>
                    <?php foreach ($destinations as $destination): ?>
                        <option value="<?= esc($destination['destination']) ?>"
                            <?= ($selectedDestination ?? '') == $destination['destination'] ? 'selected' : '' ?>>
                            <?= esc($destination['destination']) ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>

            <select name="status">
                <option value="">All Status</option>

                <option value="Active"
                    <?= ($selectedStatus ?? '') == 'Active' ? 'selected' : '' ?>>
                    Active
                </option>

                <option value="Inactive"
                    <?= ($selectedStatus ?? '') == 'Inactive' ? 'selected' : '' ?>>
                    Inactive
                </option>
            </select>

            <button type="submit" class="search-btn">
                Search / Filter
            </button>

            <a href="<?= site_url('admin/view-trips') ?>" class="reset-btn">
                Reset
            </a>

        </form>

    </div>

    <div class="table-box">

        <p class="result-count">
            Total Trips Found: <?= count($trips) ?>
        </p>

        <div class="table-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Trip Name</th>
                        <th>Destination</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Total Price</th>
                        <th>Advance</th>
                        <th>Total Seats</th>
                        <th>Available Seats</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($trips)): ?>

                        <?php foreach ($trips as $trip): ?>

                            <tr>

                                <td><?= esc($trip['id']) ?></td>

                                <td><?= esc($trip['trip_name']) ?></td>

                                <td><?= esc($trip['destination']) ?></td>

                                <td><?= esc($trip['start_date']) ?></td>

                                <td><?= esc($trip['end_date']) ?></td>

                                <td>₹<?= esc($trip['price']) ?></td>

                                <td>₹<?= esc($trip['advance_amount']) ?></td>

                                <td><?= esc($trip['total_seats']) ?></td>

                                <td><?= esc($trip['available_seats']) ?></td>

                                <td>
                                    <?php if ($trip['status'] == 'Active'): ?>
                                        <span class="status">Active</span>
                                    <?php else: ?>
                                        <span class="inactive-status">Inactive</span>
                                    <?php endif; ?>
                                </td>

                                <td class="actions-cell">

                                    <div class="action-buttons">

                                        <a class="edit-btn"
                                           href="<?= site_url('admin/trips/edit/' . $trip['id']) ?>">
                                            Edit
                                        </a>

                                        <a class="delete-btn"
                                           href="<?= site_url('admin/trips/delete/' . $trip['id']) ?>"
                                           onclick="return confirm('Are you sure you want to delete this trip?')">
                                            Delete
                                        </a>

                                    </div>

                                    <form method="post"
                                          action="<?= site_url('admin/trips/change-status/' . $trip['id']) ?>"
                                          class="status-form">

                                        <?= csrf_field() ?>

                                        <select name="status" required>

                                            <option value="Active"
                                                <?= $trip['status'] == 'Active' ? 'selected' : '' ?>>
                                                Active
                                            </option>

                                            <option value="Inactive"
                                                <?= $trip['status'] == 'Inactive' ? 'selected' : '' ?>>
                                                Inactive
                                            </option>

                                        </select>

                                        <button type="submit" class="status-btn">
                                            Update Status
                                        </button>

                                    </form>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="11" class="empty">
                                No Trips Available
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

        <p class="table-hint">
            If all columns are not visible, scroll horizontally to view the remaining details.
        </p>

    </div>

</div>

</body>
</html>
