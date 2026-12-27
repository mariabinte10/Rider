<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Handoff - MediCare Delivery</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="app-container">
    <header class="top-header">
        <div class="header-top-row">
            <div class="header-subtitle">ORDER #<?= $delivery ? htmlspecialchars($delivery['order_code']) : 'NOT FOUND' ?></div>
            <a href="index.php?page=details&amp;id=<?= (int)$id ?>" class="back-btn" title="Back">&larr;</a>
        </div>
        <div class="header-title-serif">Confirm Handoff</div>
    </header>
    <main class="page-body">
        <?php if (!$delivery) { ?>
            <div class="card"><p>Delivery not found.</p></div>
            <a href="index.php" class="btn-green">Back to Queue</a>
        <?php } elseif ($delivery['status'] === 'Shipping') { ?>
            <p class="otp-notice">An OTP was sent to the customer's registered mobile number and email.</p>
            <div class="demo-otp-box">Customer OTP (<?= htmlspecialchars($delivery['customer_phone']) ?>): <strong><?= (int)$delivery['otp_code'] ?></strong></div>
            <?php if ($message !== '') { ?><div class="msg-success"><?= htmlspecialchars($message) ?></div><?php } ?>
            <?php if ($error !== '') { ?><div class="msg-error"><?= htmlspecialchars($error) ?></div><?php } ?>
            <form method="POST" action="" id="otpForm" onsubmit="return validateOtpForm()">
                <div class="card">
                    <div class="slip-title">ORDER PICKUP SLIP</div>
                    <div class="slip-order">#<?= htmlspecialchars($delivery['order_code']) ?> &nbsp;&middot;&nbsp; <?= htmlspecialchars($delivery['customer_name']) ?></div>
                    <hr class="dashed-line">
                    <div class="slip-title">ENTER 4-DIGIT OTP</div>
                    <div class="otp-inputs-row">
                        <input type="text" id="d1" name="d1" maxlength="1" inputmode="numeric" class="otp-box" oninput="onlyNumber(this, 'd2')">
                        <input type="text" id="d2" name="d2" maxlength="1" inputmode="numeric" class="otp-box" oninput="onlyNumber(this, 'd3')">
                        <input type="text" id="d3" name="d3" maxlength="1" inputmode="numeric" class="otp-box" oninput="onlyNumber(this, 'd4')">
                        <input type="text" id="d4" name="d4" maxlength="1" inputmode="numeric" class="otp-box" oninput="onlyNumber(this, '')">
                    </div>
                    <div class="resend-row">Didn't get it? <button type="button" class="resend-btn" onclick="document.getElementById('resendForm').submit()">Resend OTP</button></div>
                </div>
                <button type="submit" name="confirm_otp" class="btn-green">Confirm OTP</button>
            </form>
            <form method="POST" action="" id="resendForm"><input type="hidden" name="resend_otp" value="1"></form>
        <?php } else { ?>
            <?php if ($message !== '') { ?><div class="msg-success"><?= htmlspecialchars($message) ?></div><?php } ?>
            <div class="card" style="text-align:center;">
                <div class="slip-title">ORDER DELIVERED</div>
                <div class="customer-name" style="margin-top:6px;"><?= htmlspecialchars($delivery['customer_name']) ?></div>
                <div class="order-code">#<?= htmlspecialchars($delivery['order_code']) ?></div>
                <hr class="dashed-line">
                <div class="address-text">Delivered at <?= !empty($delivery['delivered_at']) ? date('d M Y, g:i A', strtotime($delivery['delivered_at'])) : 'Just now' ?></div>
            </div>
            <a href="index.php" class="btn-green">Back to Today's Queue</a>
        <?php } ?>
    </main>
</div>
<script src="script.js"></script>
</body>
</html>
