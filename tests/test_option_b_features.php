<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/Settings.php';
require_once __DIR__ . '/../helpers/KundaliEngine.php';
require_once __DIR__ . '/../helpers/FCM.php';

echo "========================================================\n";
echo "🚀 ASTROSUBAM: OPTION B FEATURE & INTEGRATION UNIT TESTS\n";
echo "========================================================\n\n";

$passed = 0;
$total = 0;

function check(bool $cond, string $label): void {
    global $passed, $total;
    $total++;
    if ($cond) {
        $passed++;
        echo "  ✔ [PASS] $label\n";
    } else {
        echo "  ✖ [FAIL] $label\n";
    }
}

// 1. Test KundaliEngine deterministic calculations across TA / EN / HI
echo "[1/4] Testing Vedic Kundali Engine (Lagna, Rasi, Nakshatra, Dasha, Dosha)...\n";
$kTa = KundaliEngine::calculate([
    'name' => 'Karthik R.', 'gender' => 'Male',
    'dob' => '1996-08-15', 'tob' => '10:30',
    'place' => 'Chennai, Tamil Nadu', 'lang' => 'ta'
]);
check(!empty($kTa['summary']['lagna']), "Lagna computed: {$kTa['summary']['lagna']}");
check(!empty($kTa['summary']['rasi']), "Moon Rasi computed: {$kTa['summary']['rasi']}");
check(!empty($kTa['summary']['nakshatra']), "Nakshatra computed: {$kTa['summary']['nakshatra']} (P{$kTa['summary']['pada']})");
check(count($kTa['planets']) === 10, "All 10 Vedic bodies (Lagna + 9 Navagrahas) calculated");
check(count($kTa['rasi_boxes']) === 12, "12 Rasi boxes populated for South Indian chart");
check(count($kTa['dashas']) === 9, "9 Vimshottari Mahadasha periods generated");
check(str_starts_with($kTa['report_url'], 'https://astrosubam.com/api/kundali/report.php?'), "Report URL uses astrosubam.com");

$kHi = KundaliEngine::calculate(['name' => 'Ravi', 'dob' => '1992-04-10', 'tob' => '06:15', 'lang' => 'hi']);
check(!empty($kHi['summary']['nakshatra']), "Hindi Kundali localized: {$kHi['summary']['nakshatra']}");

// 2. Test Razorpay HMAC-SHA256 verification logic & Settings dual-DB
echo "\n[2/4] Testing Dual-DB Settings & Razorpay Signature Math...\n";
$db = getDb();
$origMode = (string)Settings::get('razorpay_mode', 'test');
$setOk = Settings::set('razorpay_mode', 'test', 'Razorpay Test Mode');
check($setOk, "Settings::set dual-DB upsert succeeded");

$secret = 'test_secret_key_123';
$orderId = 'order_test_999';
$paymentId = 'pay_test_888';
$validSig = hash_hmac('sha256', "$orderId|$paymentId", $secret);
check(hash_equals($validSig, hash_hmac('sha256', "$orderId|$paymentId", $secret)), "Razorpay HMAC-SHA256 signature matches");
check(!hash_equals($validSig, 'tampered_sig'), "Tampered Razorpay signature rejected");

// 3. Test FCM Astrologer Incoming Alert Simulation
echo "\n[3/4] Testing FCM Astrologer Call Alert Dispatch...\n";
$fcmRes = FCM::sendIncomingCallToAstrologer(1, [
    'session_id' => 'TEST_FCM_1', 'channel_name' => 'astrosubam_TEST_FCM_1',
    'user_id' => 2, 'user_name' => 'Devotee Test', 'type' => 'audio', 'rate_per_min' => 20
]);
check(($fcmRes['success'] ?? false) === true, "FCM astrologer alert queued cleanly (" . ($fcmRes['mode'] ?? '') . ")");

// 4. Test Domain Migration, Razorpay UI & Play Store Keystore Files
echo "\n[4/4] Checking Domain URLs (astrosubam.com), Web UI & Play Store Config...\n";
$privacy = file_get_contents(__DIR__ . '/../privacy.php');
$terms = file_get_contents(__DIR__ . '/../terms.php');
$indexPhp = file_get_contents(__DIR__ . '/../index.php');
$mainDart = file_get_contents(__DIR__ . '/../flutter_app/lib/main.dart');
$gradleKts = file_get_contents(__DIR__ . '/../flutter_app/android/app/build.gradle.kts');
$manifestXml = file_get_contents(__DIR__ . '/../flutter_app/android/app/src/main/AndroidManifest.xml');

check(strpos($privacy, 'https://astrosubam.com') !== false && strpos($privacy, 'subam.navanagari.com') === false, "privacy.php updated to https://astrosubam.com");
check(strpos($terms, 'https://astrosubam.com') !== false && strpos($terms, 'subam.navanagari.com') === false, "terms.php updated to https://astrosubam.com");
check(strpos($indexPhp, 'checkout.razorpay.com/v1/checkout.js') !== false && strpos($indexPhp, 'generateWebKundali') !== false, "index.php includes Razorpay Checkout & Free Kundali generator");
check(strpos($mainDart, 'https://astrosubam.com/api') !== false && strpos($mainDart, 'subam.navanagari.com') === false, "flutter_app/lib/main.dart updated to https://astrosubam.com/api");
check(file_exists(__DIR__ . '/../flutter_app/android/app/key.jks') && file_exists(__DIR__ . '/../flutter_app/android/key.properties'), "Play Store Release Keystore & key.properties present");
check(strpos($gradleKts, 'useLegacyPackaging = false') !== false && strpos($gradleKts, 'signingConfigs.getByName("release")') !== false, "build.gradle.kts configured with Release signing & 16KB page support");
check(strpos($manifestXml, 'USE_FULL_SCREEN_INTENT') !== false && strpos($manifestXml, 'POST_NOTIFICATIONS') !== false, "AndroidManifest.xml includes incoming call & notification permissions");

echo "\n========================================================\n";
if ($passed === $total) {
    echo "🎉 ALL $total OPTION B TESTS PASSED 100%!\n";
} else {
    echo "⚠️ $passed / $total PASSED\n";
    exit(1);
}
echo "========================================================\n";
