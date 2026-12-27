<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details - MediCare Delivery</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="app-container">
    <header class="top-header">
        <div class="header-top-row">
            <div class="header-subtitle">ORDER #<?= $delivery ? htmlspecialchars($delivery['order_code']) : 'NOT FOUND' ?></div>
            <a href="index.php" class="back-btn" title="Back to Queue">&larr;</a>
        </div>
        <div class="header-title"><?= $delivery ? strtoupper(htmlspecialchars($delivery['customer_name'])) : 'DELIVERY NOT FOUND' ?></div>
    </header>
    <main class="page-body">
        <?php if ($delivery) { ?>
            <div class="map-box" onclick="getDirections(<?= htmlspecialchars(json_encode($delivery['delivery_address']), ENT_QUOTES) ?>)">
                <svg width="36" height="46" viewBox="0 0 24 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 0C5.37 0 0 5.37 0 12C0 21 12 32 12 32C12 32 24 21 24 12C24 5.37 18.63 0 12 0Z" fill="#C44536"/>
                    <circle cx="12" cy="12" r="4.5" fill="#F8EFE6"/>
                </svg>
                <span class="map-hint">Get Directions</span>
            </div>
            <div class="card">
                <div class="info-row"><span class="info-label">Address</span><span class="info-value"><?= htmlspecialchars($delivery['delivery_address']) ?></span></div>
                <div class="info-row"><span class="info-label">Phone</span><span class="info-value"><?= htmlspecialchars($delivery['customer_phone']) ?></span></div>
                <div class="info-row"><span class="info-label">Items</span><span class="info-value"><?= htmlspecialchars($delivery['items']) ?></span></div>
            </div>
            <div class="status-heading">STATUS</div>
            <?php if ($delivery['status'] === 'Shipping') { ?>
                <span class="badge badge-shipping">Shipping</span>
            <?php } else { ?>
                <span class="badge badge-delivered">delivered</span>
            <?php } ?>
            <button type="button" class="btn-outline" onclick="callCustomer(<?= htmlspecialchars(json_encode($delivery['customer_phone']), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($delivery['customer_name']), ENT_QUOTES) ?>)">Call Customer</button>
            <?php if ($delivery['status'] === 'Shipping') { ?>
                <a href="index.php?page=confirm&amp;id=<?= (int)$delivery['id'] ?>" class="btn-green">Confirm Delivery &rarr;</a>
            <?php } else { ?>
                <div class="msg-success">Delivered on <?= !empty($delivery['delivered_at']) ? date('d M Y, g:i A', strtotime($delivery['delivered_at'])) : 'Completed' ?></div>
                <a href="index.php" class="btn-green">Back to Queue</a>
            <?php } ?>
        <?php } else { ?>
            <div class="card"><p>Delivery not found.</p></div>
            <a href="index.php" class="btn-green">Back to Queue</a>
        <?php } ?>
    </main>
    <div class="bottom-strip"></div>
</div>
<script src="script.js"></script>
</body>
</html>
