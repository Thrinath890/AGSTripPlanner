
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Customers - AGS Trip Planner</title>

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
            max-width: 1200px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 25px;
        }

        h1 {
            color: #1e40af;
            font-size: 30px;
            margin-bottom: 8px;
        }

        h2 {
            color: #334155;
            font-size: 21px;
            font-weight: 600;
        }

        .back-btn {
            display: inline-block;
            background: #1e40af;
            color: white;
            padding: 12px 18px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            white-space: nowrap;
        }

        .back-btn:hover {
            background: #1e3a8a;
        }

        .table-box {
            background: white;
            padding: 23px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.05);
            overflow-x: auto;
        }

        .table-heading {
            color: #334155;
            font-size: 17px;
            font-weight: bold;
            margin-bottom: 18px;
        }

        table {
            width: 100%;
            min-width: 750px;
            border-collapse: collapse;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            font-size: 14px;
        }

        th {
            background: #1e40af;
            color: white;
            font-size: 14px;
            white-space: nowrap;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .customer-link {
            color: #1e40af;
            font-weight: bold;
            text-decoration: none;
        }

        .customer-link:hover {
            text-decoration: underline;
        }

        .customer-id {
            font-weight: bold;
            color: #475569;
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

            h1 {
                font-size: 25px;
            }

            h2 {
                font-size: 19px;
            }

            .back-btn {
                text-align: center;
            }

            .table-box {
                padding: 14px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>AGS Trip Planner</h1>
            <h2>Manage Customers</h2>
        </div>

        <a href="<?= site_url('admin/dashboard') ?>" class="back-btn">
            Back to Dashboard
        </a>
    </div>

    <div class="table-box">

        <p class="table-heading">
            Registered Customer Details
        </p>

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Registered Date</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($customers)): ?>

                    <?php foreach ($customers as $customer): ?>

                        <tr>

                            <td class="customer-id">
                                <?= esc($customer['id']) ?>
                            </td>

                            <td>
                                <a class="customer-link"
                                   href="<?= site_url('admin/customer-bookings/' . $customer['id']) ?>">
                                    <?= esc($customer['full_name']) ?>
                                </a>
                            </td>

                            <td><?= esc($customer['email']) ?></td>

                            <td><?= esc($customer['phone']) ?></td>

                            <td><?= esc($customer['created_at']) ?></td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5" class="empty">
                            No Customers Registered Yet
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

        <p class="table-hint">
            Click on a customer name to view their booking history.
        </p>

    </div>

</div>

</body>
</html>
