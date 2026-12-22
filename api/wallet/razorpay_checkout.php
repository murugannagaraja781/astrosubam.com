<?php
// api/wallet/razorpay_checkout.php - Hosted Razorpay Checkout for Mobile App & Web
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/Settings.php';

$orderId = trim((string)($_GET['order_id'] ?? ''));
$userId  = (int)($_GET['user_id'] ?? 0);
$amount  = (float)($_GET['amount'] ?? 0);
$keyId   = trim((string)Settings::get('razorpay_key_id', ''));

if ($orderId === '' || $userId <= 0 || $amount < 1 || $keyId === '') {
    http_response_code(400);
    echo '<!DOCTYPE html><html><body style="font-family:sans-serif;padding:24px;text-align:center;"><h3>Invalid or unconfigured Razorpay checkout session.</h3></body></html>';
    exit;
}

$amountPaise = (int)round($amount * 100);
$userName  = trim((string)($_GET['name'] ?? 'AstroSubam Devotee'));
$userPhone = preg_replace('/[^0-9]/', '', (string)($_GET['phone'] ?? ''));

try {
    $db = getDb();
    $uStmt = $db->prepare("SELECT name, phone FROM users WHERE id = ? LIMIT 1");
    $uStmt->execute([$userId]);
    $uRow = $uStmt->fetch(PDO::FETCH_ASSOC);
    if ($uRow) {
        if (!empty($uRow['name'])) $userName = (string)$uRow['name'];
        if (!empty($uRow['phone'])) $userPhone = preg_replace('/[^0-9]/', '', (string)$uRow['phone']);
    }
} catch (\Throwable $e) {}

if (strlen($userPhone) > 10 && str_starts_with($userPhone, '91')) {
    $userPhone = substr($userPhone, 2);
}
if (strlen($userPhone) !== 10) {
    $userPhone = '9876543299';
}
$userEmail = $userPhone . '@astrosubam.com';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>AstroSubam • Secure Razorpay Payment</title>
  <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
  <style>
    body { margin: 0; padding: 24px; background: #031713; color: #fff; font-family: 'Segoe UI', Roboto, sans-serif; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
    .box { max-width: 420px; width: 100%; background: #06261F; border: 1px solid #34D399; border-radius: 18px; padding: 24px; text-align: center; }
    h2 { margin: 0 0 8px; color: #FACC15; }
    p { color: #A7F3D0; font-size: 14px; }
    button { margin-top: 14px; width: 100%; padding: 13px; border: none; border-radius: 10px; background: #FACC15; color: #031713; font-weight: 800; font-size: 15px; cursor: pointer; }
  </style>
</head>
<body>
<div class="box">
  <h2>AstroSubam Wallet Recharge</h2>
  <p id="status">Opening Razorpay Checkout for ₹<?= htmlspecialchars((string)$amount) ?>...</p>
  <button id="payBtn" onclick="launchRzp()">Pay ₹<?= htmlspecialchars((string)$amount) ?> Now</button>
</div>
<script>
function launchRzp() {
  var options = {
    key: <?= json_encode($keyId) ?>,
    amount: <?= $amountPaise ?>,
    currency: 'INR',
    name: 'AstroSubam',
    description: 'Wallet Recharge',
    order_id: <?= json_encode($orderId) ?>,
    prefill: {
      name: <?= json_encode($userName, JSON_UNESCAPED_UNICODE) ?>,
      contact: <?= json_encode($userPhone) ?>,
      email: <?= json_encode($userEmail) ?>
    },
    theme: {
      color: '#0B4A41'
    },
    config: {
      display: {
        blocks: {
          upi_block: {
            name: 'UPI / QR (GPay, PhonePe, Paytm)',
            instruments: [{ method: 'upi' }]
          }
        },
        sequence: ['block.upi_block'],
        preferences: {
          show_default_blocks: true
        }
      }
    },
    modal: {
      ondismiss: function () {
        if (window.AndroidPayment && typeof window.AndroidPayment.onCancel === 'function') {
          window.AndroidPayment.onCancel();
        }
      }
    },
    handler: async function (resp) {
      document.getElementById('status').textContent = 'Verifying payment...';
      var vRes = await fetch('razorpay_verify.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          user_id: <?= $userId ?>,
          amount: <?= $amount ?>,
          razorpay_order_id: resp.razorpay_order_id,
          razorpay_payment_id: resp.razorpay_payment_id,
          razorpay_signature: resp.razorpay_signature,
          payment_method: 'Razorpay App'
        })
      });
      var vJson = await vRes.json();
      if (vJson.ok) {
        var newBal = Number(vJson.data.new_balance);
        var pid = String(resp.razorpay_payment_id || '');
        var deepLink = 'astrosubam://payment-done?paid=1&new_balance=' + encodeURIComponent(newBal) + '&payment_id=' + encodeURIComponent(pid);
        document.getElementById('status').textContent = '✅ Payment Successful! New Wallet Balance: ₹' + newBal + '. Returning to AstroSubam...';
        var btn = document.getElementById('payBtn');
        btn.textContent = 'Return to AstroSubam App';
        btn.onclick = function () { window.location.href = deepLink; };
        if (window.AndroidPayment && typeof window.AndroidPayment.onSuccess === 'function') {
          window.AndroidPayment.onSuccess(newBal, pid);
        } else {
          setTimeout(function () { window.location.href = deepLink; }, 500);
        }
      } else {
        document.getElementById('status').textContent = '❌ Verification failed: ' + (vJson.message || 'Unknown error');
      }
    }
  };
  new Razorpay(options).open();
}
window.addEventListener('load', launchRzp);
</script>
</body>
</html>
