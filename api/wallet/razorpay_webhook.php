<?php
// api/wallet/razorpay_webhook.php - Razorpay Server-to-Server Webhook Handler
declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/Response.php';
require_once __DIR__ . '/../../helpers/Settings.php';
require_once __DIR__ . '/../../helpers/Env.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
    Response::json(true, 'AstroSubam Razorpay Webhook endpoint is active.', [
        'endpoint' => 'https://astrosubam.com/api/wallet/razorpay_webhook.php',
        'events'   => ['payment.captured', 'order.paid', 'payment.failed'],
    ]);
}

$rawBody = file_get_contents('php://input') ?: '';
$sigHeader = $_SERVER['HTTP_X_RAZORPAY_SIGNATURE'] ?? '';
$webhookSecret = trim((string)Settings::get('razorpay_webhook_secret', Env::get('RAZORPAY_WEBHOOK_SECRET', '')));

if ($webhookSecret === '') {
    Response::json(false, 'Webhook secret is not configured; unsigned webhooks are rejected.', null, 403);
}
if ($sigHeader === '') {
    Response::json(false, 'Missing X-Razorpay-Signature header.', null, 400);
}
$expected = hash_hmac('sha256', $rawBody, $webhookSecret);
if (!hash_equals($expected, $sigHeader)) {
    Response::json(false, 'Invalid Razorpay webhook signature.', null, 400);
}

$payload = json_decode($rawBody, true);
if (!is_array($payload) || empty($payload['event'])) {
    Response::json(false, 'Invalid webhook JSON payload.', null, 400);
}

$event = (string)$payload['event'];
if (!in_array($event, ['payment.captured', 'order.paid'], true)) {
    Response::json(true, "Event '{$event}' acknowledged.", ['event' => $event]);
}

$paymentEntity = $payload['payload']['payment']['entity'] ?? [];
$orderEntity = $payload['payload']['order']['entity'] ?? [];

$paymentId = trim((string)($paymentEntity['id'] ?? ''));
$orderId = trim((string)($paymentEntity['order_id'] ?? ($orderEntity['id'] ?? '')));
$amountPaise = (int)($paymentEntity['amount'] ?? ($orderEntity['amount'] ?? 0));
$amountInr = round($amountPaise / 100.0, 2);
$notes = $paymentEntity['notes'] ?? ($orderEntity['notes'] ?? []);
$userId = (int)(is_array($notes) ? ($notes['user_id'] ?? 0) : 0);

if ($paymentId === '' || $userId <= 0 || $amountInr <= 0) {
    Response::json(true, 'Webhook acknowledged (missing user_id or payment_id).', [
        'event' => $event,
    ]);
}

$db = getDb();
$driver = $db->getAttribute(PDO::ATTR_DRIVER_NAME);

try {
    $dupStmt = $db->prepare("SELECT id FROM wallet_transactions WHERE reference_id = ? LIMIT 1");
    $dupStmt->execute([$paymentId]);
    if ($dupStmt->fetch()) {
        Response::json(true, 'Payment already credited.', ['reference_id' => $paymentId]);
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
        Response::json(true, 'User not found; webhook skipped.', ['user_id' => $userId]);
    }

    $newBalance = (float)$userData['wallet_balance'] + $amountInr;
    $db->prepare("UPDATE users SET wallet_balance = ? WHERE id = ?")->execute([$newBalance, $userId]);

    $method = (string)($paymentEntity['method'] ?? 'Razorpay');
    $desc = "Wallet Recharge via Razorpay Webhook ({$method})";
    $db->prepare("INSERT INTO wallet_transactions (user_id, type, amount, balance_after, description, reference_id) VALUES (?, 'credit', ?, ?, ?, ?)")
       ->execute([$userId, $amountInr, $newBalance, $desc, $paymentId]);

    $db->commit();
    Response::json(true, 'Wallet credited via Razorpay webhook.', [
        'user_id'      => $userId,
        'reference_id' => $paymentId,
        'order_id'     => $orderId,
        'amount'       => $amountInr,
        'new_balance'  => $newBalance,
    ]);
} catch (Throwable $e) {
    if ($db->inTransaction()) {
        $db->rollBack();
    }
    Response::json(false, 'Webhook processing error: ' . $e->getMessage(), null, 500);
}
