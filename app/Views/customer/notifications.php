
<!DOCTYPE html>
<html>
<head>
    <title>My Notifications - AGS Trip Planner</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 850px;
            margin: auto;
        }

        h2 {
            color: #222;
        }

        .notification {
            background: white;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 8px;
            border-left: 5px solid #007bff;
        }

        .unread {
            border-left-color: #e67e22;
            background: #fffaf2;
        }

        .notification h3 {
            margin-top: 0;
        }

        .date {
            color: #777;
            font-size: 13px;
        }

        .read-link {
            display: inline-block;
            margin-top: 10px;
            color: #007bff;
            text-decoration: none;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            background: #333;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<div class="container">

    <a href="<?= base_url('customer/dashboard') ?>" class="back">
        Back to Dashboard
    </a>

    <h2>My Notifications</h2>

    <?php if (!empty($notifications)): ?>

        <?php foreach ($notifications as $notification): ?>

            <div class="notification <?= $notification['is_read'] == 0 ? 'unread' : '' ?>">

                <h3><?= esc($notification['title']) ?></h3>

                <p><?= esc($notification['message']) ?></p>

                <div class="date">
                    <?= esc($notification['created_at']) ?>
                </div>

                <?php if ($notification['is_read'] == 0): ?>
                    <a class="read-link"
                       href="<?= base_url('customer/notifications/read/' . $notification['id']) ?>">
                        Mark as Read
                    </a>
                <?php else: ?>
                    <p>Read</p>
                <?php endif; ?>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <p>No notifications available.</p>

    <?php endif; ?>

</div>

</body>
</html>
