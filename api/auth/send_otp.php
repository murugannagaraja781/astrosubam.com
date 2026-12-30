<?php
// api/auth/send_otp.php - Request OTP via Ping4SMS
declare(strict_types=1);
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../helpers/Response.php';
require_once __DIR__ . '/../../helpers/SMS.php';

$input = Response::getJsonInput();
$phone = trim($input['phone'] ?? '');

if (empty($phone)) {
    Response::json(false, 'Mobile number is required.', null, 400);
}

// Clean phone number
$cleanPhone = preg_replace('/[^0-9]/', '', $phone);
if (strlen($cleanPhone) > 10 && str_starts_with($cleanPhone, '91')) {
    $cleanPhone = substr($cleanPhone, 2);
} elseif (strlen($cleanPhone) > 10 && str_starts_with($cleanPhone, '0')) {
    $cleanPhone = substr($cleanPhone, 1);
}

if (strlen($cleanPhone) !== 10) {
    Response::json(false, 'Please enter a valid 10-digit mobile number.', null, 400);
}

// Check for test number bypass
$isDevPhone = ($cleanPhone === '9876543210');
$isSuperAdmin = ($cleanPhone === '9944700648');
$isTestNumber = in_array($cleanPhone, SMS::TEST_NUMBERS, true);

if ($isDevPhone) {
    $isBypass = true;
    $otp = '6789'; // Super Admin OTP
} elseif ($isSuperAdmin) {
    $isBypass = false; // Send real SMS to Super Admin
    $otp = (string)mt_rand(1000, 9999);
} else {
    $isBypass = $isTestNumber;
    $otp = $isBypass ? SMS::STATIC_OTP : (string)mt_rand(1000, 9999);
}

$db = getDb();

// Ensure user_otps table exists (Dual-Database SQLite & MySQL support)
$driver = $db->getAttribute(PDO::ATTR_DRIVER_NAME);
if ($driver === 'sqlite') {
    $db->exec("CREATE TABLE IF NOT EXISTS `user_otps` (
        `id` INTEGER PRIMARY KEY AUTOINCREMENT,
        `phone` TEXT NOT NULL,
        `otp` TEXT NOT NULL,
        `expires_at` DATETIME NOT NULL,
        `verified` INTEGER DEFAULT 0,
        `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
} else {
    $db->exec("CREATE TABLE IF NOT EXISTS `user_otps` (
        `id` INT AUTO_INCREMENT PRIMARY KEY,
        `phone` VARCHAR(20) NOT NULL,
        `otp` VARCHAR(10) NOT NULL,
        `expires_at` DATETIME NOT NULL,
        `verified` TINYINT(1) DEFAULT 0,
        `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX (`phone`)
    ) ENGINE=InnoDB;");
}

// Save OTP valid for 10 minutes
$expiresAt = date('Y-m-d H:i:s', time() + 600);
$ins = $db->prepare("INSERT INTO user_otps (phone, otp, expires_at) VALUES (?, ?, ?)");
$ins->execute([$cleanPhone, $otp, $expiresAt]);

// Dispatch SMS
$smsResult = null;
if (!$isDevPhone && !$isBypass) {
    $smsResult = SMS::sendOtp($cleanPhone, $otp);
    if (empty($smsResult['success'])) {
        Response::json(false, 'SMS gateway error: ' . ($smsResult['error'] ?? $smsResult['response'] ?? 'Unable to send OTP'), [
            'phone' => $cleanPhone,
            'sms'   => $smsResult,
        ], 502);
    }
}

$respMessage = $isDevPhone ? 'Super Admin OTP ready. Use 6789' : ($isBypass ? 'Test OTP applied. Use ' . SMS::STATIC_OTP : 'OTP sent successfully to your mobile number.');

Response::json(true, $respMessage, [
    'phone'           => $cleanPhone,
    'bypass'          => $isBypass,
    'otp'             => $isDevPhone ? '6789' : ($isBypass ? SMS::STATIC_OTP : null),
    'sms_gateway_ref' => is_array($smsResult) ? trim((string)($smsResult['response'] ?? '')) : null,
    'expires_in'      => 600
]);

