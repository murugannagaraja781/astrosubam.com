<?php
// api/wallet/razorpay_order.php - Create Razorpay Order or Signed Checkout Intent
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/Response.php';
require_once __DIR__ . '/../../helpers/JWT.php';
require_once __DIR__ . '/../../helpers/Settings.php';

$user = JWT::getAuthUser();
$input = Response::getJsonInput();

$userId = (int)($user['user_id'] ?? ($input['user_id'] ?? 2));
$amount = (float)($input['amount'] ?? 0);

if ($userId <= 0 || $amount < 50) {
    Response::json(false, 'Minimum recharge amount is ₹50.', null, 400);
}

$amountPaise = (int)round($amount * 100);
$receipt = 'AS_RCPT_' . time() . '_' . $userId;

$keyId = trim((string)Settings::get('razorpay_key_id', ''));
$keySecret = trim((string)Settings::get('razorpay_key_secret', ''));
$mode = trim((string)Settings::get('razorpay_mode', 'test'));

$hasRazorpayKeys = !empty($keyId) && !empty($keySecret) && str_starts_with($keyId, 'rzp_');

if ($hasRazorpayKeys && function_exists('curl_init')) {
    $ch = curl_init('https://api.razorpay.com/v1/orders');
    curl_setopt($ch, CURLOPT_USERPWD, $keyId . ':' . $keySecret);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
        'amount'          => $amountPaise,
        'currency'        => 'INR',
        'receipt'         => $receipt,
        'payment_capture' => 1,
        'notes'           => [
            'user_id'  => (string)$userId,
            'platform' => 'AstroSubam',
        ],
    ]));
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);

    $resp = curl_exec($ch);
    $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr = curl_error($ch);
    curl_close($ch);

    $decoded = is_string($resp) ? json_decode($resp, true) : null;
    if ($httpCode >= 200 && $httpCode < 300 && is_array($decoded) && !empty($decoded['id'])) {
        Response::json(true, 'Razorpay order created.', [
            'gateway'      => 'razorpay',
            'mode'         => $mode,
            'key_id'       => $keyId,
            'order_id'     => $decoded['id'],
            'amount'       => $amount,
            'amount_paise' => $amountPaise,
            'currency'     => 'INR',
            'receipt'      => $receipt,
        ]);
    }

    Response::json(false, 'Razorpay order creation failed: ' . ($decoded['error']['description'] ?? $curlErr ?: 'Gateway error'), null, 502);
}

// Fallback Demo Checkout Order when Razorpay keys are not yet configured
$demoOrderId = 'order_demo_' . time() . '_' . mt_rand(100, 999);
Response::json(true, 'Checkout order ready (Demo / Test mode).', [
    'gateway'      => 'astrosubam_checkout',
    'mode'         => 'demo',
    'key_id'       => '',
    'order_id'     => $demoOrderId,
    'amount'       => $amount,
    'amount_paise' => $amountPaise,
    'currency'     => 'INR',
    'receipt'      => $receipt,
]);
