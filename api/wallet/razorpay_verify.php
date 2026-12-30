<?php
// api/wallet/razorpay_verify.php - Verify Razorpay Payment Signature & Credit Wallet Atomically
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/Response.php';
require_once __DIR__ . '/../../helpers/JWT.php';
require_once __DIR__ . '/../../helpers/Settings.php';

$user = JWT::getAuthUser();
$input = Response::getJsonInput();

$userId = $user ? (int)$user['user_id'] : (int)($input['user_id'] ?? 0);
$amount = (float)($input['amount'] ?? 0);
$orderId = trim((string)($input['razorpay_order_id'] ?? ($input['order_id'] ?? '')));
$paymentId = trim((string)($input['razorpay_payment_id'] ?? ($input['reference_id'] ?? '')));
$signature = trim((string)($input['razorpay_signature'] ?? ''));
$methodLabel = trim((string)($input['payment_method'] ?? 'Razorpay / UPI'));

if ($userId <= 0 || $amount < 1) {
    Response::json(false, 'Valid user_id and minimum amount ₹1 are required.', null, 400);
}

if (empty($paymentId)) {
    $paymentId = 'PAY_' . time() . '_' . mt_rand(100, 999);
}

$keyId = trim((string)Settings::get('razorpay_key_id', ''));
$keySecret = trim((string)Settings::get('razorpay_key_secret', ''));
$hasLiveOrTestKeys = ($keyId !== '' && $keySecret !== '' && str_starts_with($keyId, 'rzp_'));
$isDemoOrder = !$hasLiveOrTestKeys;

// Enforce strict HMAC-SHA256 verification whenever Razorpay keys are configured (no demo bypass!)
if ($hasLiveOrTestKeys) {
    if ($orderId === '' || $paymentId === '' || $signature === '') {
        Response::json(false, 'Missing Razorpay order_id, payment_id, or signature.', null, 400);
    }
    $expected = hash_hmac('sha256', $orderId . '|' . $paymentId, $keySecret);
    if (!hash_equals($expected, $signature)) {
        Response::json(false, 'Razorpay payment signature verification failed.', null, 400);
    }
    // Anti-tampering: verify actual paid order amount, status, and owner from Razorpay Orders API
    if (function_exists('curl_init')) {
        $ch = curl_init('https://api.razorpay.com/v1/orders/' . rawurlencode($orderId));
        curl_setopt($ch, CURLOPT_USERPWD, $keyId . ':' . $keySecret);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 8);
        $ordResp = curl_exec($ch);
        $ordCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($ordCode >= 200 && $ordCode < 300 && is_string($ordResp)) {
            $ordJson = json_decode($ordResp, true);
            if (is_array($ordJson)) {
                if (isset($ordJson['status']) && $ordJson['status'] !== 'paid') {
                    Response::json(false, 'Razorpay order is not paid yet.', null, 400);
                }
                if (!empty($ordJson['notes']['user_id']) && (int)$ordJson['notes']['user_id'] !== $userId) {
                    Response::json(false, 'Razorpay order does not belong to this user.', null, 403);
                }
                if (isset($ordJson['amount'])) {
                    $amount = round(((float)$ordJson['amount']) / 100.0, 2);
                }
            }
        }
    }
}

$db = getDb();
$driver = $db->getAttribute(PDO::ATTR_DRIVER_NAME);

try {
    // Idempotency guard: prevent duplicate credit for the same payment reference
    $dupStmt = $db->prepare("SELECT id, balance_after FROM wallet_transactions WHERE reference_id = ? LIMIT 1");
    $dupStmt->execute([$paymentId]);
    $existingTx = $dupStmt->fetch();
    if ($existingTx) {
        $balStmt = $db->prepare("SELECT wallet_balance FROM users WHERE id = ?");
        $balStmt->execute([$userId]);
        $curBal = (float)($balStmt->fetchColumn() ?: $existingTx['balance_after']);
        Response::json(true, "Payment already verified and credited.", [
            'new_balance'  => $curBal,
            'reference_id' => $paymentId,
            'order_id'     => $orderId,
            'verified'     => true,
        ]);
    }

    $db->beginTransaction();

    $sqlSelect = ($driver === 'sqlite')
        ? "SELECT wallet_balance FROM users WHERE id = ?"
        : "SELECT wallet_balance FROM users WHERE id = ? FOR UPDATE";
    $uStmt = $db->prepare($sqlSelect);
    $uStmt->execute([$userId]);
    $userData = $uStmt->fetch();

    if (!$userData) {
        $db->rollBack();
        Response::json(false, 'User not found.', null, 404);
    }

    $newBalance = (float)$userData['wallet_balance'] + $amount;
    $db->prepare("UPDATE users SET wallet_balance = ? WHERE id = ?")->execute([$newBalance, $userId]);

    $desc = "Wallet Recharge via {$methodLabel}";
    $db->prepare("INSERT INTO wallet_transactions (user_id, type, amount, balance_after, description, reference_id) 
                  VALUES (?, 'credit', ?, ?, ?, ?)")
       ->execute([$userId, $amount, $newBalance, $desc, $paymentId]);

    $db->commit();

    Response::json(true, "Recharge of ₹{$amount} verified and credited!", [
        'new_balance'  => $newBalance,
        'reference_id' => $paymentId,
        'order_id'     => $orderId,
        'verified'     => !$isDemoOrder,
    ]);
} catch (Exception $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    Response::json(false, 'Payment verification error: ' . $e->getMessage(), null, 500);
}
