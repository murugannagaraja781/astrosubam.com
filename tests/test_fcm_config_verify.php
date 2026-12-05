<?php
declare(strict_types=1);

echo "========================================================\n";
echo "🔔 ASTROSUBAM: COMPLETE FCM CONFIGURATION AUDIT & TEST\n";
echo "========================================================\n\n";

$passed = 0;
$total = 0;

function verify(bool $cond, string $label): void {
    global $passed, $total;
    $total++;
    if ($cond) {
        $passed++;
        echo "  ✔ [PASS] $label\n";
    } else {
        echo "  ✖ [FAIL] $label\n";
    }
}

function b64u(string $data): string {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

// 1. Android google-services.json check
echo "[1/5] Checking Flutter Android google-services.json...\n";
$gsPath = __DIR__ . '/../flutter_app/android/app/google-services.json';
$gsJson = file_exists($gsPath) ? json_decode((string)file_get_contents($gsPath), true) : null;
verify(is_array($gsJson), "google-services.json exists & is valid JSON");
verify(($gsJson['project_info']['project_id'] ?? '') === 'astroluna-76da1', "Firebase project_id matches 'astroluna-76da1'");

$hasPkg = false;
foreach (($gsJson['client'] ?? []) as $cl) {
    if (($cl['client_info']['android_client_info']['package_name'] ?? '') === 'com.astrosubam.astrosubam_app') {
        $hasPkg = true;
    }
}
verify($hasPkg, "Client entry registered for 'com.astrosubam.astrosubam_app'");

// 2. Gradle, Manifest, Pubspec & Dart wiring
echo "\n[2/5] Checking Gradle, AndroidManifest, Pubspec & Dart FCM wiring...\n";
$settingsKts = (string)file_get_contents(__DIR__ . '/../flutter_app/android/settings.gradle.kts');
$appKts = (string)file_get_contents(__DIR__ . '/../flutter_app/android/app/build.gradle.kts');
$manifest = (string)file_get_contents(__DIR__ . '/../flutter_app/android/app/src/main/AndroidManifest.xml');
$pubspec = (string)file_get_contents(__DIR__ . '/../flutter_app/pubspec.yaml');
$mainDart = (string)file_get_contents(__DIR__ . '/../flutter_app/lib/main.dart');

verify(strpos($settingsKts, 'com.google.gms.google-services') !== false, "settings.gradle.kts declares google-services plugin");
verify(strpos($appKts, 'com.google.gms.google-services') !== false && strpos($appKts, 'firebase-messaging') !== false, "app/build.gradle.kts applies google-services & firebase-messaging");
verify(strpos($manifest, 'astro_consultation_calls') !== false && strpos($manifest, 'POST_NOTIFICATIONS') !== false, "AndroidManifest.xml configures astro_consultation_calls channel & notifications");
verify(strpos($pubspec, 'firebase_core:') !== false && strpos($pubspec, 'firebase_messaging:') !== false, "pubspec.yaml includes firebase_core & firebase_messaging");
verify(strpos($mainDart, 'FcmPushService') !== false && strpos($mainDart, '_firebaseMessagingBackgroundHandler') !== false, "main.dart implements FcmPushService & background handler");

// 3. Backend Service Account JSON & OpenSSL Key check
echo "\n[3/5] Checking Backend Service Account JSON & Google OAuth2 Token Minting...\n";
$saPath = __DIR__ . '/../config/firebase-service-account.json';
$sa = file_exists($saPath) ? json_decode((string)file_get_contents($saPath), true) : null;
verify(is_array($sa) && ($sa['project_id'] ?? '') === 'astroluna-76da1', "config/firebase-service-account.json present for 'astroluna-76da1'");

$privKeyOk = is_array($sa) && !empty($sa['private_key']) && @openssl_pkey_get_private($sa['private_key']) !== false;
verify($privKeyOk, "Service Account RSA Private Key is valid & readable by OpenSSL");

// Live OAuth2 Bearer Token Exchange with Google
$oauthOk = false;
if ($privKeyOk) {
    $now = time();
    $hdr = b64u(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
    $clm = b64u(json_encode([
        'iss' => $sa['client_email'],
        'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
        'aud' => $sa['token_uri'] ?? 'https://oauth2.googleapis.com/token',
        'iat' => $now,
        'exp' => $now + 3600,
    ]));
    $sig = '';
    if (@openssl_sign("$hdr.$clm", $sig, $sa['private_key'], OPENSSL_ALGO_SHA256)) {
        $jwt = "$hdr.$clm." . b64u($sig);
        $ch = curl_init($sa['token_uri'] ?? 'https://oauth2.googleapis.com/token');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion'  => $jwt,
        ]));
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        $tokResp = json_decode((string)curl_exec($ch), true);
        curl_close($ch);
        $oauthOk = is_array($tokResp) && !empty($tokResp['access_token']) && ($tokResp['token_type'] ?? '') === 'Bearer';
    }
}
verify($oauthOk, "Live Google OAuth2 minted real FCM Bearer Access Token (firebase.messaging scope)");

// 4. Security check: .gitignore & live HTTP 403 block
echo "\n[4/5] Checking Secret Protection (.gitignore & Live HTTP 403 Block)...\n";
$gitignore = (string)file_get_contents(__DIR__ . '/../.gitignore');
verify(strpos($gitignore, 'google-services.json') !== false && strpos($gitignore, 'firebase-service-account.json') !== false, ".gitignore excludes both Firebase credential JSON files");

$chSec = curl_init('https://astrosubam.com/config/firebase-service-account.json');
curl_setopt($chSec, CURLOPT_RETURNTRANSFER, true);
curl_setopt($chSec, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($chSec, CURLOPT_TIMEOUT, 10);
curl_exec($chSec);
$secCode = (int)curl_getinfo($chSec, CURLINFO_HTTP_CODE);
curl_close($chSec);
verify($secCode === 403, "Live server blocks public access to service account JSON (HTTP {$secCode})");

// 5. Live End-to-End Server FCM HTTP v1 Endpoint Verification
echo "\n[5/5] Checking Live Server (https://astrosubam.com/api) HTTP v1 FCM Dispatch...\n";
$chFcm = curl_init('https://astrosubam.com/api/sessions/request.php');
curl_setopt($chFcm, CURLOPT_POST, true);
curl_setopt($chFcm, CURLOPT_RETURNTRANSFER, true);
curl_setopt($chFcm, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($chFcm, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($chFcm, CURLOPT_POSTFIELDS, json_encode([
    'user_id' => 2,
    'astrologer_id' => 1,
    'type' => 'audio',
    'user_name' => 'FCM Config Verifier',
    'user_phone' => '8000000001'
]));
curl_setopt($chFcm, CURLOPT_TIMEOUT, 15);
// Ensure astro 1 available first
$chSt = curl_init('https://astrosubam.com/api/astrologers/update_status.php');
curl_setopt($chSt, CURLOPT_POST, true);
curl_setopt($chSt, CURLOPT_RETURNTRANSFER, true);
curl_setopt($chSt, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($chSt, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($chSt, CURLOPT_POSTFIELDS, json_encode(['astrologer_id' => 1, 'status' => 'available']));
curl_exec($chSt);
curl_close($chSt);

$reqJson = json_decode((string)curl_exec($chFcm), true);
curl_close($chFcm);

$sid = $reqJson['data']['session_id'] ?? '';
$fcmMode = $reqJson['data']['fcm']['mode'] ?? '';
$googleHttp = (int)($reqJson['data']['fcm']['http'] ?? 0);

verify($sid !== '', "Live session created cleanly ({$sid})");
verify($fcmMode === 'http_v1', "Live server dispatched via modern FCM 'http_v1' mode");
verify($googleHttp === 400 || $googleHttp === 200, "Live server reached Google fcm.googleapis.com/v1 endpoint (HTTP {$googleHttp})");

// Cleanup test session & restore offline status
if ($sid !== '') {
    $chEnd = curl_init('https://astrosubam.com/api/sessions/end.php');
    curl_setopt($chEnd, CURLOPT_POST, true);
    curl_setopt($chEnd, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($chEnd, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($chEnd, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($chEnd, CURLOPT_POSTFIELDS, json_encode(['session_id' => $sid]));
    curl_exec($chEnd);
    curl_close($chEnd);
}
$chOff = curl_init('https://astrosubam.com/api/astrologers/update_status.php');
curl_setopt($chOff, CURLOPT_POST, true);
curl_setopt($chOff, CURLOPT_RETURNTRANSFER, true);
curl_setopt($chOff, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($chOff, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($chOff, CURLOPT_POSTFIELDS, json_encode(['astrologer_id' => 1, 'status' => 'offline']));
curl_exec($chOff);
curl_close($chOff);

echo "\n========================================================\n";
if ($passed === $total) {
    echo "🎉 ALL {$total} FCM CONFIGURATION CHECKS PASSED 100%!\n";
} else {
    echo "⚠️ {$passed} / {$total} PASSED\n";
    exit(1);
}
echo "========================================================\n";
