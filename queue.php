<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Today's Queue - MediCare Delivery</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="app-container">
    <header class="top-header">
        <div class="header-top-row">
            <div class="header-subtitle">GOOD MORNING</div>
            <button type="button" class="back-btn" onclick="refreshQueueSummary()" title="Refresh">&#8635;</button>
        </div>
        <div class="header-bottom-row">
            <div class="header-title"><?= htmlspecialchars($deliveryman['name'] ?? 'Delivery Rider') ?></div>
            <span class="assigned-pill"><span id="totalAssigned"><?= (int)$summary['total'] ?></span> assigned</span>
        </div>
        <div class="header-subtitle" style="margin-top:8px;" id="queueSummaryText">
            <?= (int)$summary['shipping'] ?> shipping · <?= (int)$summary['delivered'] ?> delivered
        </div>
    </header>

    <main class="page-body">
        <div class="queue-label">TODAY'S QUEUE</div>
        <?php if ($lastDeliveryId > 0) { ?>
            <div class="card">
                <a class="view-link" href="index.php?page=details&amp;id=<?= $lastDeliveryId ?>">Continue last viewed delivery &rarr;</a>
            </div>
        <?php } ?>

        <?php if (count($deliveries) > 0) { ?>
            <?php foreach ($deliveries as $row) { ?>
                <div class="card">
                    <div class="card-top">
                        <div>
                            <div class="order-code">#<?= htmlspecialchars($row['order_code']) ?></div>
                            <div class="customer-name"><?= htmlspecialchars($row['customer_name']) ?></div>
                        </div>
                        <?php if ($row['status'] === 'Shipping') { ?>
                            <span class="badge badge-shipping">Shipping</span>
                        <?php } else { ?>
                            <span class="badge badge-delivered">delivered</span>
                        <?php } ?>
                    </div>
                    <div class="address-text"><?= htmlspecialchars($row['delivery_address']) ?></div>
                    <hr class="dashed-line">
                    <?php if ($row['status'] === 'Shipping') { ?>
                        <div class="card-bottom">
                            <span class="time-text">Drop-off ~ <?= htmlspecialchars($row['dropoff_time']) ?></span>
                            <a href="index.php?page=details&amp;id=<?= (int)$row['id'] ?>" class="view-link">View <span>&rarr;</span></a>
                        </div>
                    <?php } else { ?>
                        <div class="card-bottom">
                            <span class="time-text">Delivered ~ <?= !empty($row['delivered_at']) ? date('g:i A', strtotime($row['delivered_at'])) : htmlspecialchars($row['dropoff_time']) ?></span>
                            <a href="index.php?page=details&amp;id=<?= (int)$row['id'] ?>" class="receipt-link">Receipt</a>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>
        <?php } else { ?>
            <div class="card"><p>No assigned deliveries found.</p></div>
        <?php } ?>
    </main>
</div>
<script src="script.js"></script>
</body>
</html>
