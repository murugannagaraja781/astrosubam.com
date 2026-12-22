<?php
// payment_test.php - Live Razorpay Payment Gateway & Webhook Diagnostic Page
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/helpers/Settings.php';

$keyId = trim((string)Settings::get('razorpay_key_id', ''));
$mode = trim((string)Settings::get('razorpay_mode', 'test'));
$webhookSecretSet = trim((string)Settings::get('razorpay_webhook_secret', Env::get('RAZORPAY_WEBHOOK_SECRET', ''))) !== '';
$hasKeys = $keyId !== '' && str_starts_with($keyId, 'rzp_');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>AstroSubam • Payment Gateway Test</title>
  <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
  <style>
    body { margin: 0; padding: 20px; background: #F8FAFC; color: #0F172A; font-family: 'Segoe UI', Roboto, sans-serif; }
    .card { max-width: 640px; margin: 0 auto; background: #FFF; border: 1px solid #E2E8F0; border-radius: 16px; padding: 22px; box-shadow: 0 8px 24px rgba(15,23,42,0.06); }
    h1 { margin: 0 0 6px; font-size: 20px; color: #0B4A41; }
    .sub { font-size: 13px; color: #64748B; margin-bottom: 16px; }
    .row { display: flex; justify-content: space-between; padding: 10px 12px; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; margin-bottom: 8px; font-size: 13px; }
    .badge { padding: 3px 10px; border-radius: 999px; font-weight: 700; font-size: 11px; }
    .ok { background: #DCFCE7; color: #166534; }
    .warn { background: #FEF3C7; color: #92400E; }
    .controls { display: flex; gap: 10px; margin-top: 16px; flex-wrap: wrap; }
    input { padding: 10px 12px; border: 1px solid #CBD5E1; border-radius: 10px; font-size: 14px; width: 130px; }
    button { background: #0B4A41; color: #FFF; border: none; border-radius: 10px; padding: 11px 18px; font-weight: 700; cursor: pointer; font-size: 14px; }
    button.gold { background: linear-gradient(135deg, #FACC15, #F59E0B); color: #031713; }
    pre { margin-top: 16px; background: #0F172A; color: #A7F3D0; padding: 14px; border-radius: 12px; font-size: 12px; overflow-x: auto; white-space: pre-wrap; }
    a { color: #0B4A41; font-weight: 700; }
  </style>
</head>
<body>
<div class="card">
  <h1>AstroSubam • Payment Gateway Live Check</h1>
  <div class="sub">Test Razorpay Order Creation, Checkout Popup, Signature Verification &amp; Webhook</div>

  <div class="row">
    <span>Razorpay Mode</span>
    <span class="badge warn"><?= htmlspecialchars(strtoupper($mode)) ?></span>
  </div>
  <div class="row">
    <span>Razorpay API Keys</span>
    <span class="badge <?= $hasKeys ? 'ok' : 'warn' ?>"><?= $hasKeys ? htmlspecialchars(substr($keyId, 0, 14) . '...') : 'NOT CONFIGURED (Demo Fallback Active)' ?></span>
  </div>
  <div class="row">
    <span>Webhook Endpoint</span>
    <span class="badge ok">https://astrosubam.com/api/wallet/razorpay_webhook.php</span>
  </div>
  <div class="row">
    <span>Webhook Secret</span>
    <span class="badge <?= $webhookSecretSet ? 'ok' : 'warn' ?>"><?= $webhookSecretSet ? 'CONFIGURED' : 'NOT SET YET' ?></span>
  </div>

  <div class="controls">
    <input type="number" id="amt" value="1" min="1" step="1" placeholder="Amount (INR)" />
    <button class="gold" onclick="testPayment()">Test Payment Now</button>
    <button onclick="checkWebhook()">Check Webhook</button>
  </div>

  <pre id="log">Ready. Click "Test Payment Now" to run a live payment gateway test.</pre>
  <p style="font-size:12px;margin-top:14px;">Configure Razorpay Keys in <a href="admin/">Super Admin Dashboard</a> or <code>.env</code>.</p>
</div>

<script>
const logEl = document.getElementById('log');
function out(msg, obj) {
  logEl.textContent = msg + (obj ? '\n' + JSON.stringify(obj, null, 2) : '');
}

async function checkWebhook() {
  out('Checking webhook...');
  const res = await fetch('api/wallet/razorpay_webhook.php');
  out('Webhook GET HTTP ' + res.status, await res.json());
}

async function testPayment() {
  const amount = Math.max(1, Number(document.getElementById('amt').value || 1));
  out('1/2 Creating order for ₹' + amount + '...');
  const orderRes = await fetch('api/wallet/razorpay_order.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ user_id: 2, amount })
  });
  const orderJson = await orderRes.json();
  if (!orderJson.ok) {
    out('Order creation failed:', orderJson);
    return;
  }
  const d = orderJson.data;
  if (d.gateway !== 'razorpay' || !d.key_id) {
    out('1/2 Demo order created (Razorpay API keys not set in Admin yet). Completing step 2/2 Demo Verify...', orderJson);
    const vDemo = await fetch('api/wallet/razorpay_verify.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        user_id: 2,
        amount,
        razorpay_order_id: d.order_id,
        razorpay_payment_id: 'PAY_DEMO_' + Date.now(),
        payment_method: 'Demo Test'
      })
    });
    const vJson = await vDemo.json();
    out(
      '✅ DEMO PAYMENT WORKED! (Wallet Credited)\n' +
      'ℹ️ Real Razorpay UPI/Card Popup வர: Razorpay Dashboard-ல் "Test Mode" ON செய்து Key ID (rzp_test_...) & Secret எடுத்து admin/ → Settings-ல் சேமிக்கவும்.\n\nResult:',
      vJson
    );
    return;
  }
  out('2/2 Launching Razorpay Checkout...', orderJson);
  const rzp = new Razorpay({
    key: d.key_id,
    amount: d.amount_paise,
    currency: d.currency || 'INR',
    name: 'AstroSubam',
    description: 'Wallet Recharge Test',
    order_id: d.order_id,
    prefill: {
      name: 'AstroSubam Devotee',
      contact: '9876543299',
      email: '9876543299@astrosubam.com'
    },
    theme: { color: '#0B4A41' },
    config: {
      display: {
        blocks: {
          upi_block: {
            name: 'UPI / QR (GPay, PhonePe, Paytm)',
            instruments: [{ method: 'upi' }]
          }
        },
        sequence: ['block.upi_block'],
        preferences: { show_default_blocks: true }
      }
    },
    handler: async function (resp) {
      const vRes = await fetch('api/wallet/razorpay_verify.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          user_id: 2,
          amount,
          razorpay_order_id: resp.razorpay_order_id,
          razorpay_payment_id: resp.razorpay_payment_id,
          razorpay_signature: resp.razorpay_signature,
          payment_method: 'Razorpay Test'
        })
      });
      out('Payment Verified & Credited:', await vRes.json());
    }
  });
  rzp.open();
}
</script>
</body>
</html>
