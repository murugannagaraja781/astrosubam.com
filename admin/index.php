<?php
// admin/index.php - Super Admin Visual Dashboard for AstroSubam
// Password Protected: Admin@2026
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    if (ini_get('session.cookie_path') !== '/') {
        session_set_cookie_params(['path' => '/', 'samesite' => 'Lax']);
    }
    session_start();
}
$_SERVER['REQUEST_METHOD'] = $_SERVER['REQUEST_METHOD'] ?? 'GET';

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/Settings.php';
require_once __DIR__ . '/../helpers/AgoraToken.php';

$ADMIN_PASSWORD = 'Admin@2026';
$ADMIN_USER = 'admin';

// Auto-ensure admins table exists & default seed
function ensureAdminsTable(PDO $db): void {
    static $ensured = false;
    if ($ensured) return;
    $driver = $db->getAttribute(PDO::ATTR_DRIVER_NAME);
    if ($driver === 'sqlite') {
        $db->exec("CREATE TABLE IF NOT EXISTS `admins` (
            `id` INTEGER PRIMARY KEY AUTOINCREMENT,
            `username` TEXT UNIQUE NOT NULL,
            `email` TEXT,
            `phone` TEXT NULL,
            `password` TEXT NOT NULL,
            `name` TEXT NOT NULL,
            `role` TEXT DEFAULT 'super_admin',
            `status` TEXT DEFAULT 'active',
            `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
            `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP
        )");
    } else {
        $db->exec("CREATE TABLE IF NOT EXISTS `admins` (
            `id` INT AUTO_INCREMENT PRIMARY KEY,
            `username` VARCHAR(100) UNIQUE NOT NULL,
            `email` VARCHAR(150) NULL,
            `phone` VARCHAR(20) NULL,
            `password` VARCHAR(255) NOT NULL,
            `name` VARCHAR(150) NOT NULL,
            `role` VARCHAR(50) DEFAULT 'super_admin',
            `status` VARCHAR(20) DEFAULT 'active',
            `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            INDEX (`username`),
            INDEX (`status`),
            INDEX (`phone`)
        ) ENGINE=InnoDB");
    }

    // Ensure phone column exists if table existed previously without it
    try {
        $db->query("SELECT phone FROM admins LIMIT 1");
    } catch (\Throwable $e) {
        try {
            $db->exec("ALTER TABLE admins ADD COLUMN phone VARCHAR(20) NULL");
        } catch (\Throwable $e2) {}
    }

    $st = $db->query("SELECT COUNT(*) FROM admins");
    if ((int)$st->fetchColumn() === 0) {
        $hashed = password_hash('Admin@2026', PASSWORD_BCRYPT);
        $ins = $db->prepare("INSERT INTO admins (username, email, phone, password, name, role, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $ins->execute(['admin', 'admin@astrosubam.com', '9944700648', $hashed, 'Master Super Admin', 'super_admin', 'active']);
    }

    // Ensure +91 99447 00648 Super Admin exists
    $st2 = $db->prepare("SELECT id FROM admins WHERE phone = '9944700648' OR username = 'superadmin_9944700648' LIMIT 1");
    $st2->execute();
    if (!$st2->fetch()) {
        $hashed = password_hash('Admin@2026', PASSWORD_BCRYPT);
        $ins2 = $db->prepare("INSERT INTO admins (username, email, phone, password, name, role, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $ins2->execute(['superadmin_9944700648', 'superadmin@astrosubam.com', '9944700648', $hashed, 'Super Admin', 'super_admin', 'active']);
    }

    // Ensure Developer Super Admin (9876543210) exists
    $st3 = $db->prepare("SELECT id FROM admins WHERE phone = '9876543210' OR username = 'dev_admin_9876543210' LIMIT 1");
    $st3->execute();
    if (!$st3->fetch()) {
        $hashed = password_hash('Admin@2026', PASSWORD_BCRYPT);
        $ins3 = $db->prepare("INSERT INTO admins (username, email, phone, password, name, role, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $ins3->execute(['dev_admin_9876543210', 'developer@astrosubam.com', '9876543210', $hashed, 'Developer Super Admin', 'super_admin', 'active']);
    }
    $ensured = true;
}

// Handle Logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    unset($_SESSION['astro_admin_logged']);
    unset($_SESSION['astro_admin_id']);
    unset($_SESSION['astro_admin_user']);
    unset($_SESSION['astro_admin_name']);
    unset($_SESSION['astro_admin_role']);
    unset($_SESSION['astro_admin_email']);
    session_destroy();
    header('Location: index.php');
    exit;
}

// Handle Login
$loginError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_submit'])) {
    $inputUser = trim($_POST['username'] ?? '');
    $inputPass = trim($_POST['password'] ?? '');

    $adminFound = null;

    try {
        $db = getDb();
        ensureAdminsTable($db);
        $st = $db->prepare("SELECT * FROM admins WHERE (LOWER(username) = LOWER(?) OR LOWER(email) = LOWER(?)) AND status = 'active' LIMIT 1");
        $st->execute([$inputUser, $inputUser]);
        $row = $st->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            if (password_verify($inputPass, $row['password']) || $row['password'] === $inputPass) {
                $adminFound = $row;
            }
        }
    } catch (\Throwable $e) {
        // Fallback to hardcoded master credentials below
    }

    // Master Failsafe Fallback
    if (!$adminFound && ($inputUser === $ADMIN_USER || $inputUser === 'admin@astrosubam.com') && $inputPass === $ADMIN_PASSWORD) {
        $adminFound = [
            'id' => 1,
            'username' => 'admin',
            'name' => 'Master Super Admin',
            'role' => 'super_admin',
            'email' => 'admin@astrosubam.com'
        ];
    }

    if ($adminFound) {
        $_SESSION['astro_admin_logged'] = true;
        $_SESSION['astro_admin_id'] = (int)$adminFound['id'];
        $_SESSION['astro_admin_user'] = $adminFound['username'];
        $_SESSION['astro_admin_name'] = $adminFound['name'];
        $_SESSION['astro_admin_role'] = $adminFound['role'] ?? 'super_admin';
        $_SESSION['astro_admin_email'] = $adminFound['email'] ?? '';
        header('Location: index.php');
        exit;
    } else {
        $loginError = 'தவறான பயனர் பெயர் அல்லது கடவுச்சொல் (Invalid Credentials)!';
    }
}

// Check Login Status
$isLoggedIn = !empty($_SESSION['astro_admin_logged']);

// If not logged in, render the Login Screen
if (!$isLoggedIn) {
?>
<!DOCTYPE html>
<html lang="ta-IN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AstroSubam | Super Admin Login</title>
    <link rel="icon" href="../assets/logo.jpg">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Plus+Jakarta+Sans:wght@400;600;700;800&family=Mukta+Malar:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        astro: {
                            base: '#041611',
                            surface: '#08231B',
                            card: '#0C2D23',
                            border: 'rgba(16, 185, 129, 0.25)',
                            emerald: '#10B981',
                            gold: '#FACC15',
                            goldAmber: '#F59E0B',
                            textMint: '#A7F3D0',
                        }
                    },
                    fontFamily: {
                        cinzel: ['Cinzel', 'serif'],
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        tamil: ['"Mukta Malar"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="min-h-screen bg-astro-base text-white flex items-center justify-center p-4" style="background-image: radial-gradient(circle at 50% 20%, rgba(16, 185, 129, 0.12) 0%, transparent 60%);">
    
    <div class="w-full max-w-md p-8 rounded-3xl bg-astro-surface/90 border-2 border-astro-gold/40 shadow-2xl backdrop-blur-xl relative">
        <div class="text-center mb-8">
            <div class="w-16 h-16 rounded-2xl overflow-hidden mx-auto mb-4 border-2 border-astro-gold shadow-lg shadow-astro-gold/30">
                <img src="../assets/logo.jpg" alt="Logo" class="w-full h-full object-cover">
            </div>
            <h1 class="font-cinzel text-2xl font-bold tracking-wider text-astro-gold">ASTROSUBAM</h1>
            <p class="text-xs text-astro-textMint uppercase tracking-widest mt-1">Super Admin Control Center</p>
        </div>

        <?php if (!empty($loginError)): ?>
        <div class="mb-5 p-3.5 rounded-xl bg-red-500/20 border border-red-500/40 text-red-300 text-xs flex items-center gap-2">
            <i data-lucide="alert-circle" class="w-4 h-4 flex-shrink-0"></i>
            <span><?= htmlspecialchars($loginError) ?></span>
        </div>
        <?php endif; ?>

        <!-- Segmented Tab Switcher: Mobile OTP vs Password -->
        <div class="flex rounded-xl bg-astro-card p-1 mb-5 border border-astro-border">
            <button type="button" onclick="switchLoginTab('otp')" id="tabBtnOtp" class="flex-1 py-2 rounded-lg text-xs font-bold transition flex items-center justify-center gap-1.5 bg-astro-gold text-astro-base shadow">
                <i data-lucide="smartphone" class="w-3.5 h-3.5"></i> மொபைல் OTP
            </button>
            <button type="button" onclick="switchLoginTab('password')" id="tabBtnPass" class="flex-1 py-2 rounded-lg text-xs font-bold transition flex items-center justify-center gap-1.5 text-white/60 hover:text-white">
                <i data-lucide="lock" class="w-3.5 h-3.5"></i> கடவுச்சொல்
            </button>
        </div>

        <!-- 1. MOBILE OTP LOGIN TAB -->
        <div id="otpLoginForm" class="space-y-4">
            <div id="otpStatusMsg" class="hidden p-3 rounded-xl text-xs flex items-center gap-2"></div>

            <div>
                <label class="block text-xs font-semibold text-white/70 mb-1.5">சூப்பர் அட்மின் மொபைல் எண் (Mobile)</label>
                <div class="relative">
                    <input type="tel" id="adminOtpPhone" value="" placeholder="10-இலக்க மொபைல் எண்" class="w-full bg-astro-base border border-astro-emerald/30 rounded-xl px-4 py-3 pl-10 text-xs text-white focus:outline-none focus:border-astro-gold transition">
                    <i data-lucide="phone" class="w-4 h-4 text-white/40 absolute left-3.5 top-3.5"></i>
                </div>
            </div>

            <button type="button" id="btnSendAdminOtp" onclick="sendAdminOtp()" class="w-full py-2.5 rounded-xl bg-astro-emerald/20 hover:bg-astro-emerald/30 border border-astro-emerald/50 text-astro-textMint font-semibold text-xs transition flex items-center justify-center gap-1.5">
                <i data-lucide="send" class="w-3.5 h-3.5"></i> OTP அனுப்புக (Send OTP SMS)
            </button>

            <div id="adminOtpSection" class="space-y-3">
                <div>
                    <label class="block text-xs font-semibold text-white/70 mb-1.5">4-இலக்க OTP குறியீடு (OTP Code)</label>
                    <div class="relative">
                        <input type="text" id="adminOtpCode" maxlength="6" value="" placeholder="••••" class="w-full bg-astro-base border border-astro-gold/50 rounded-xl px-4 py-3 pl-10 text-sm tracking-widest font-mono text-center text-astro-gold focus:outline-none focus:border-astro-gold transition">
                        <i data-lucide="key" class="w-4 h-4 text-white/40 absolute left-3.5 top-3.5"></i>
                    </div>
                </div>

                <button type="button" id="btnVerifyAdminOtp" onclick="verifyAdminOtp()" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-astro-gold to-astro-goldAmber text-astro-base font-bold text-sm hover:opacity-95 transition shadow-lg shadow-astro-gold/20 flex items-center justify-center gap-2">
                    <i data-lucide="shield-check" class="w-4 h-4"></i> சரிபார்த்து Dashboard திறக்க (Verify & Open)
                </button>
            </div>
        </div>

        <!-- 2. PASSWORD LOGIN TAB -->
        <form id="passLoginForm" method="POST" action="index.php" class="space-y-4 hidden">
            <div>
                <label class="block text-xs font-semibold text-white/70 mb-1.5">பயனர் பெயர் (Username)</label>
                <div class="relative">
                    <input type="text" name="username" value="" placeholder="Username" required class="w-full bg-astro-base border border-astro-emerald/30 rounded-xl px-4 py-3 pl-10 text-xs text-white focus:outline-none focus:border-astro-gold transition">
                    <i data-lucide="user" class="w-4 h-4 text-white/40 absolute left-3.5 top-3.5"></i>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-white/70 mb-1.5">கடவுச்சொல் (Password)</label>
                <div class="relative">
                    <input type="password" name="password" placeholder="••••••••••••" required class="w-full bg-astro-base border border-astro-emerald/30 rounded-xl px-4 py-3 pl-10 text-xs text-white focus:outline-none focus:border-astro-gold transition">
                    <i data-lucide="lock" class="w-4 h-4 text-white/40 absolute left-3.5 top-3.5"></i>
                </div>
            </div>

            <button type="submit" name="login_submit" class="w-full py-3.5 rounded-xl bg-gradient-to-r from-astro-gold to-astro-goldAmber text-astro-base font-bold text-sm hover:opacity-95 transition shadow-lg shadow-astro-gold/20 flex items-center justify-center gap-2 mt-2">
                <i data-lucide="log-in" class="w-4 h-4"></i> உள்நுழைக (Login to Admin)
            </button>
        </form>

        <div class="text-center mt-6">
            <a href="../index.php" class="text-xs text-white/50 hover:text-astro-gold flex items-center justify-center gap-1 transition">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> இணையதளத்திற்கு திரும்புக (Back to Website)
            </a>
        </div>
    </div>

    <script>
        lucide.createIcons();

        function switchLoginTab(mode) {
            const otpForm = document.getElementById('otpLoginForm');
            const passForm = document.getElementById('passLoginForm');
            const tabOtp = document.getElementById('tabBtnOtp');
            const tabPass = document.getElementById('tabBtnPass');

            if (mode === 'otp') {
                otpForm.classList.remove('hidden');
                passForm.classList.add('hidden');
                tabOtp.className = 'flex-1 py-2 rounded-lg text-xs font-bold transition flex items-center justify-center gap-1.5 bg-astro-gold text-astro-base shadow';
                tabPass.className = 'flex-1 py-2 rounded-lg text-xs font-bold transition flex items-center justify-center gap-1.5 text-white/60 hover:text-white';
            } else {
                otpForm.classList.add('hidden');
                passForm.classList.remove('hidden');
                tabPass.className = 'flex-1 py-2 rounded-lg text-xs font-bold transition flex items-center justify-center gap-1.5 bg-astro-gold text-astro-base shadow';
                tabOtp.className = 'flex-1 py-2 rounded-lg text-xs font-bold transition flex items-center justify-center gap-1.5 text-white/60 hover:text-white';
            }
        }

        function showStatus(msg, isSuccess = true) {
            const el = document.getElementById('otpStatusMsg');
            el.className = isSuccess 
                ? 'p-3 rounded-xl text-xs flex items-center gap-2 bg-emerald-500/20 border border-emerald-500/40 text-emerald-300'
                : 'p-3 rounded-xl text-xs flex items-center gap-2 bg-red-500/20 border border-red-500/40 text-red-300';
            el.innerHTML = isSuccess ? '✅ ' + msg : '❌ ' + msg;
            el.classList.remove('hidden');
        }

        async function sendAdminOtp() {
            const phone = document.getElementById('adminOtpPhone').value.trim();
            const btn = document.getElementById('btnSendAdminOtp');
            if (!phone) {
                showStatus('மொபைல் எண்ணை உள்ளிடவும்', false);
                return;
            }
            btn.disabled = true;
            btn.innerHTML = '<span class="inline-block animate-spin mr-1">⏳</span> OTP அனுப்பப்படுகிறது...';
            try {
                const res = await fetch('../api/auth/send_otp.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ phone: phone })
                });
                const data = await res.json();
                if (data.ok || data.success) {
                    showStatus('OTP உங்கள் எண்ணிற்கு (' + phone + ') அனுப்பப்பட்டது! (அல்லது 0101 பயன்படுத்தவும்)');
                    document.getElementById('adminOtpCode').focus();
                } else {
                    showStatus(data.message || 'OTP அனுப்ப முடியவில்லை', false);
                }
            } catch (e) {
                showStatus('இணைப்பு பிழை: ' + e.message, false);
            } finally {
                btn.disabled = false;
                btn.innerHTML = '🔄 மீண்டும் OTP அனுப்புக';
            }
        }

        async function verifyAdminOtp() {
            const phone = document.getElementById('adminOtpPhone').value.trim();
            const otp = document.getElementById('adminOtpCode').value.trim();
            const btn = document.getElementById('btnVerifyAdminOtp');

            if (!phone || !otp) {
                showStatus('மொபைல் எண் மற்றும் OTP குறியீடு தேவை', false);
                return;
            }

            btn.disabled = true;
            btn.innerHTML = '<span class="inline-block animate-spin mr-1">⏳</span> சரிபார்க்கப்படுகிறது...';

            try {
                const res = await fetch('../api/auth/verify_otp.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ phone: phone, otp: otp })
                });
                const data = await res.json();
                if (data.ok || data.success) {
                    showStatus('உள்நுழைவு வெற்றிகரமாக முடிந்தது! Dashboard திறக்கப்படுகிறது...', true);
                    setTimeout(() => {
                        window.location.href = (data.data && data.data.redirect) ? data.data.redirect : 'index.php';
                    }, 500);
                } else {
                    showStatus(data.message || 'தவறான OTP குறியீடு', false);
                    btn.disabled = false;
                    btn.innerHTML = '<i data-lucide="shield-check" class="w-4 h-4"></i> சரிபார்த்து Dashboard திறக்க';
                    lucide.createIcons();
                }
            } catch (e) {
                showStatus('இணைப்பு பிழை: ' + e.message, false);
                btn.disabled = false;
                btn.innerHTML = '<i data-lucide="shield-check" class="w-4 h-4"></i> சரிபார்த்து Dashboard திறக்க';
                lucide.createIcons();
            }
        }
    </script>
</body>
</html>
<?php
exit;
}

// ==============================================================================
// LOGGED IN SUPER ADMIN DASHBOARD LOGIC
// ==============================================================================

$db = getDb();
$toastMessage = '';
$toastType = 'success';

// 1. Action: Update Agora RTC & Gateway Settings
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_agora'])) {
    $appId = trim($_POST['agora_app_id'] ?? '');
    $appCert = trim($_POST['agora_app_certificate'] ?? '');
    $expire = trim($_POST['agora_token_expire_seconds'] ?? '3600');
    $prefix = trim($_POST['agora_channel_prefix'] ?? 'astrosubam_');

    $rzpKey = trim($_POST['razorpay_key_id'] ?? '');
    $rzpSecret = trim($_POST['razorpay_key_secret'] ?? '');
    $rzpMode = trim($_POST['razorpay_mode'] ?? 'test');
    $fcmServerKey = trim($_POST['firebase_server_key'] ?? '');
    $astroApiUid = trim($_POST['astrologyapi_user_id'] ?? '');
    $astroApiKey = trim($_POST['astrologyapi_key'] ?? '');

    if (!empty($appId)) {
        Settings::set('agora_app_id', $appId, 'Agora RTC App ID');
        if (!empty($appCert)) {
            Settings::set('agora_app_certificate', $appCert, 'Agora Certificate');
        }
        Settings::set('agora_token_expire_seconds', $expire, 'Token Expiry');
        Settings::set('agora_channel_prefix', $prefix, 'Channel Prefix');

        if ($rzpKey !== '') Settings::set('razorpay_key_id', $rzpKey, 'Razorpay Key ID');
        if ($rzpSecret !== '') Settings::set('razorpay_key_secret', $rzpSecret, 'Razorpay Key Secret');
        Settings::set('razorpay_mode', in_array($rzpMode, ['test', 'live'], true) ? $rzpMode : 'test', 'Razorpay Mode');
        if ($fcmServerKey !== '') Settings::set('firebase_server_key', $fcmServerKey, 'Firebase FCM Server Key');
        $saRaw = trim($_POST['firebase_service_account_json'] ?? '');
        if ($saRaw !== '') {
            $saDecoded = json_decode($saRaw, true);
            if (is_array($saDecoded) && !empty($saDecoded['project_id']) && !empty($saDecoded['private_key'])) {
                @file_put_contents(dirname(__DIR__) . '/config/firebase-service-account.json', json_encode($saDecoded, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
            }
        }
        if ($astroApiUid !== '') Settings::set('astrologyapi_user_id', $astroApiUid, 'AstrologyAPI User ID');
        if ($astroApiKey !== '') Settings::set('astrologyapi_key', $astroApiKey, 'AstrologyAPI Key');

        $toastMessage = '✅ Agora RTC, Razorpay & System அமைப்புகள் வெற்றிகரமாக சேமிக்கப்பட்டன!';
    } else {
        $toastMessage = '❌ Agora App ID அவசியமானது.';
        $toastType = 'error';
    }
}

// 2. Action: Toggle Astrologer Status
if (isset($_GET['toggle_astro_id'])) {
    $astroId = (int)$_GET['toggle_astro_id'];
    $currentStatus = $_GET['status'] ?? 'available';
    $newStatus = ($currentStatus === 'available') ? 'busy' : 'available';
    $db->prepare("UPDATE astrologers SET call_status = ? WHERE id = ?")->execute([$newStatus, $astroId]);
    header('Location: index.php?tab=astrologers');
    exit;
}

// 2B. Action: Toggle Video Call Permission for Astrologer (Super Admin Discretion)
if (isset($_GET['toggle_video_id'])) {
    $astroId = (int)$_GET['toggle_video_id'];
    $currentVideo = (int)($_GET['video_status'] ?? 1);
    $newVideo = ($currentVideo === 1) ? 0 : 1;
    $db->prepare("UPDATE astrologers SET is_video_enabled = ? WHERE id = ?")->execute([$newVideo, $astroId]);
    header('Location: index.php?tab=astrologers');
    exit;
}

// 3. Action: Add New Astrologer
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_astrologer'])) {
    $name = trim($_POST['name'] ?? '');
    $phone = preg_replace('/[^0-9]/', '', trim($_POST['phone'] ?? ''));
    if (strlen($phone) > 10 && str_starts_with($phone, '91')) $phone = substr($phone, 2);
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? 'subam123');
    $specialities = trim($_POST['specialities'] ?? 'Vedic Astrology');
    $languages = trim($_POST['languages'] ?? 'Tamil, English');
    $experience = (int)($_POST['experience'] ?? 10);
    $audioRate = (float)($_POST['audio_rate'] ?? 20);
    $videoRate = (float)($_POST['video_rate'] ?? 30);
    $chatRate = (float)($_POST['chat_rate'] ?? 10);
    $isVideoEnabled = isset($_POST['is_video_enabled']) ? 1 : 0;
    $avatar = trim($_POST['avatar'] ?? 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=300&q=80');

    if (!empty($name) && !empty($phone)) {
        $chk = $db->prepare("SELECT id FROM astrologers WHERE phone = ?");
        $chk->execute([$phone]);
        if ($chk->fetch()) {
            $toastMessage = "❌ இந்த மொபைல் எண் ({$phone}) ஏற்கனவே ஒரு ஜோதிடரால் பயன்படுத்தப்படுகிறது!";
            $toastType = 'error';
        } else {
            $pwd = password_hash($password ?: 'subam123', PASSWORD_BCRYPT);
            $ins = $db->prepare("INSERT INTO astrologers 
                (name, phone, email, password_hash, avatar, languages, specialities, experience_years, audio_rate_min, video_rate_min, chat_rate_min, is_video_enabled, call_status, rating, total_reviews)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'available', 5.00, 1)");
            $ins->execute([$name, $phone, $email, $pwd, $avatar, $languages, $specialities, $experience, $audioRate, $videoRate, $chatRate, $isVideoEnabled]);
            $toastMessage = "✅ புதிய ஜோதிடர் '{$name}' வெற்றிகரமாக சேர்க்கப்பட்டார்! (வீடியோ அழைப்பு: " . ($isVideoEnabled ? 'இயக்கப்பட்டது' : 'முடக்கப்பட்டது') . ")";
        }
    } else {
        $toastMessage = "❌ ஜோதிடர் பெயர் மற்றும் மொபைல் எண் அவசியமானது!";
        $toastType = 'error';
    }
}

// 3B. Action: Edit Astrologer Profile (Super Admin Edit Suite)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_astrologer'])) {
    $id = (int)($_POST['astro_id'] ?? 0);
    $name = trim($_POST['name'] ?? '');
    $phone = preg_replace('/[^0-9]/', '', trim($_POST['phone'] ?? ''));
    if (strlen($phone) > 10 && str_starts_with($phone, '91')) $phone = substr($phone, 2);
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $specialities = trim($_POST['specialities'] ?? 'Vedic Astrology');
    $languages = trim($_POST['languages'] ?? 'Tamil, English');
    $experience = max(1, (int)($_POST['experience'] ?? 10));
    $audioRate = max(5.0, (float)($_POST['audio_rate'] ?? 20));
    $videoRate = max(10.0, (float)($_POST['video_rate'] ?? 30));
    $chatRate = max(5.0, (float)($_POST['chat_rate'] ?? 10));
    $isVideoEnabled = isset($_POST['is_video_enabled']) ? 1 : 0;
    $callStatus = in_array($_POST['call_status'] ?? '', ['available', 'busy', 'offline'], true) ? $_POST['call_status'] : 'available';
    $rating = max(1.0, min(5.0, (float)($_POST['rating'] ?? 5.0)));
    $avatar = trim($_POST['avatar'] ?? 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=300&q=80');

    if ($id > 0 && !empty($name) && !empty($phone)) {
        // Check phone uniqueness excluding self
        $chk = $db->prepare("SELECT id FROM astrologers WHERE phone = ? AND id != ?");
        $chk->execute([$phone, $id]);
        if ($chk->fetch()) {
            $toastMessage = "❌ இந்த மொபைல் எண் ({$phone}) வேறு ஒரு ஜோதிடரால் பயன்படுத்தப்படுகிறது!";
            $toastType = 'error';
        } else {
            if (!empty($password)) {
                $pwdHash = password_hash($password, PASSWORD_BCRYPT);
                $upd = $db->prepare("UPDATE astrologers SET 
                    name = ?, phone = ?, email = ?, password_hash = ?, avatar = ?, languages = ?, 
                    specialities = ?, experience_years = ?, audio_rate_min = ?, video_rate_min = ?, 
                    chat_rate_min = ?, is_video_enabled = ?, call_status = ?, rating = ? 
                    WHERE id = ?");
                $upd->execute([$name, $phone, $email, $pwdHash, $avatar, $languages, $specialities, $experience, $audioRate, $videoRate, $chatRate, $isVideoEnabled, $callStatus, $rating, $id]);
            } else {
                $upd = $db->prepare("UPDATE astrologers SET 
                    name = ?, phone = ?, email = ?, avatar = ?, languages = ?, 
                    specialities = ?, experience_years = ?, audio_rate_min = ?, video_rate_min = ?, 
                    chat_rate_min = ?, is_video_enabled = ?, call_status = ?, rating = ? 
                    WHERE id = ?");
                $upd->execute([$name, $phone, $email, $avatar, $languages, $specialities, $experience, $audioRate, $videoRate, $chatRate, $isVideoEnabled, $callStatus, $rating, $id]);
            }
            $toastMessage = "✅ ஜோதிடர் '{$name}' (ID: #{$id}) சுயவிவரம் வெற்றிகரமாக மாற்றப்பட்டது!";
        }
    } else {
        $toastMessage = "❌ சரியான ஜோதிடர் ID, பெயர் மற்றும் மொபைல் எண் அவசியமானது!";
        $toastType = 'error';
    }
}

// 4. Action: Manual Wallet Recharge for Client
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['recharge_user_wallet'])) {
    $userId = (int)$_POST['user_id'];
    $amt = (float)$_POST['amount'];
    if ($userId > 0 && $amt > 0) {
        $db->beginTransaction();
        $st = $db->prepare("SELECT wallet_balance FROM users WHERE id = ? FOR UPDATE");
        $st->execute([$userId]);
        $curr = (float)$st->fetchColumn();
        $newBal = $curr + $amt;
        $db->prepare("UPDATE users SET wallet_balance = ? WHERE id = ?")->execute([$newBal, $userId]);
        $db->prepare("INSERT INTO wallet_transactions (user_id, type, amount, balance_after, description, reference_id) VALUES (?, 'credit', ?, ?, 'Admin Manual Recharge', ?)")
           ->execute([$userId, $amt, $newBal, 'ADM_' . time()]);
        $db->commit();
        $toastMessage = "✅ பயனர் ID #{$userId}-க்கு ₹{$amt} வரவு வைக்கப்பட்டது! புதிய இருப்பு: ₹{$newBal}";
    }
}

// 5. Action: Customer Support Ticket Reply & Status Update (SageTalkz Workflow 8)
require_once __DIR__ . '/../helpers/SupportHelper.php';
try {
    SupportHelper::ensureTables($db);
} catch (\Throwable $e) {}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_ticket_reply'])) {
    $ticketId = (int)($_POST['ticket_id'] ?? 0);
    $replyText = trim($_POST['reply_message'] ?? '');
    $newStatus = trim($_POST['ticket_status'] ?? '');

    if ($ticketId > 0) {
        if (!empty($replyText)) {
            $msgStmt = $db->prepare("INSERT INTO support_ticket_messages (ticket_id, sender_type, sender_name, message) VALUES (?, 'admin', 'Super Admin Desk', ?)");
            $msgStmt->execute([$ticketId, $replyText]);
        }
        if (!empty($newStatus) && in_array($newStatus, ['WAITING', 'OPEN', 'CLOSED'], true)) {
            $upd = $db->prepare("UPDATE support_tickets SET status = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
            $upd->execute([$newStatus, $ticketId]);
        }
        $toastMessage = "✅ டிக்கெட் #{$ticketId} பதில் மற்றும் நிலை வெற்றிகரமாக புதுப்பிக்கப்பட்டது!";
    }
}

$envFilePath = dirname(__DIR__) . '/.env';
$envBakPath = dirname(__DIR__) . '/.env.bak';

// 5. Action: Save .env Visual Form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_env_visual'])) {
    $dbHost = trim($_POST['DB_HOST'] ?? '127.0.0.1');
    $dbPort = trim($_POST['DB_PORT'] ?? '3306');
    $dbName = trim($_POST['DB_NAME'] ?? '');
    $dbUser = trim($_POST['DB_USER'] ?? '');
    $dbPass = trim($_POST['DB_PASS'] ?? '');

    $agoraAppId = trim($_POST['AGORA_APP_ID'] ?? '');
    $agoraAppCert = trim($_POST['AGORA_APP_CERTIFICATE'] ?? '');
    $agoraExpire = trim($_POST['AGORA_TOKEN_EXPIRE_SECONDS'] ?? '3600');
    $agoraPrefix = trim($_POST['AGORA_CHANNEL_PREFIX'] ?? 'astrosubam_');

    $smsApiKey = trim($_POST['PING4SMS_API_KEY'] ?? '');
    $smsSender = trim($_POST['PING4SMS_SENDER_ID'] ?? 'ASTELV');
    $smsRoute = trim($_POST['PING4SMS_ROUTE'] ?? '4');
    $smsTemplate = trim($_POST['PING4SMS_TEMPLATE_ID'] ?? '');

    $jwtSecret = trim($_POST['JWT_SECRET'] ?? 'astrosubam_super_secure_divine_secret_key_2026');
    $rzpKeyEnv = trim($_POST['RAZORPAY_KEY_ID'] ?? Settings::get('razorpay_key_id', ''));
    $rzpSecEnv = trim($_POST['RAZORPAY_KEY_SECRET'] ?? Settings::get('razorpay_key_secret', ''));
    $rzpModeEnv = trim($_POST['RAZORPAY_MODE'] ?? Settings::get('razorpay_mode', 'test'));
    $fcmKeyEnv = trim($_POST['FIREBASE_SERVER_KEY'] ?? Settings::get('firebase_server_key', ''));
    $astroUidEnv = trim($_POST['ASTROLOGYAPI_USER_ID'] ?? Settings::get('astrologyapi_user_id', ''));
    $astroKeyEnv = trim($_POST['ASTROLOGYAPI_KEY'] ?? Settings::get('astrologyapi_key', ''));

    $newEnvContent = "# ==============================================\n" .
        "# ASTROSUBAM ENVIRONMENT CONFIGURATION\n" .
        "# Updated via Super Admin Dashboard: " . date('Y-m-d H:i:s') . "\n" .
        "# ==============================================\n\n" .
        "# Database Settings\n" .
        "DB_HOST={$dbHost}\n" .
        "DB_PORT={$dbPort}\n" .
        "DB_NAME={$dbName}\n" .
        "DB_USER={$dbUser}\n" .
        "DB_PASS={$dbPass}\n\n" .
        "# Agora RTC & Voice/Video Call Settings\n" .
        "AGORA_APP_ID={$agoraAppId}\n" .
        "AGORA_APP_CERTIFICATE={$agoraAppCert}\n" .
        "AGORA_TOKEN_EXPIRE_SECONDS={$agoraExpire}\n" .
        "AGORA_CHANNEL_PREFIX={$agoraPrefix}\n\n" .
        "# SMS Gateway Settings (Ping4SMS)\n" .
        "PING4SMS_API_KEY={$smsApiKey}\n" .
        "PING4SMS_SENDER_ID={$smsSender}\n" .
        "PING4SMS_ROUTE={$smsRoute}\n" .
        "PING4SMS_TEMPLATE_ID={$smsTemplate}\n\n" .
        "# Payment, Push Notifications & AstrologyAPI\n" .
        "RAZORPAY_KEY_ID={$rzpKeyEnv}\n" .
        "RAZORPAY_KEY_SECRET={$rzpSecEnv}\n" .
        "RAZORPAY_MODE={$rzpModeEnv}\n" .
        "FIREBASE_SERVER_KEY={$fcmKeyEnv}\n" .
        "ASTROLOGYAPI_USER_ID={$astroUidEnv}\n" .
        "ASTROLOGYAPI_KEY={$astroKeyEnv}\n\n" .
        "# Security & Tokens\n" .
        "JWT_SECRET={$jwtSecret}\n";

    if (file_exists($envFilePath)) {
        @copy($envFilePath, $envBakPath);
    }

    if (@file_put_contents($envFilePath, $newEnvContent) !== false) {
        if (!empty($agoraAppId)) Settings::set('agora_app_id', $agoraAppId, 'Agora RTC App ID');
        if (!empty($agoraAppCert)) Settings::set('agora_app_certificate', $agoraAppCert, 'Agora Certificate');
        Settings::set('agora_token_expire_seconds', $agoraExpire, 'Token Expiry');
        Settings::set('agora_channel_prefix', $agoraPrefix, 'Channel Prefix');
        if (!empty($smsApiKey)) Settings::set('ping4sms_api_key', $smsApiKey, 'Ping4SMS API Key');
        if (!empty($smsSender)) Settings::set('ping4sms_sender_id', $smsSender, 'Ping4SMS Sender ID');
        if (!empty($smsTemplate)) Settings::set('ping4sms_template_id', $smsTemplate, 'Ping4SMS Template ID');

        $toastMessage = '✅ .env கோப்பு மற்றும் சிஸ்டம் அமைப்புகள் வெற்றிகரமாக சேமிக்கப்பட்டன! (.env.bak காப்புப் பிரதி எடுக்கப்பட்டது)';
    } else {
        $toastMessage = '❌ .env கோப்பை எழுத அனுமதி இல்லை (Permission Denied). சர்வர் அனுமதியை சரிபார்க்கவும்.';
        $toastType = 'error';
    }
}

// 6. Action: Save .env Raw Textarea
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_env_raw'])) {
    $rawEnv = $_POST['raw_env_content'] ?? '';

    if (file_exists($envFilePath)) {
        @copy($envFilePath, $envBakPath);
    }

    if (@file_put_contents($envFilePath, $rawEnv) !== false) {
        $toastMessage = '✅ .env மூலக் கோப்பு (Raw file) வெற்றிகரமாக சேமிக்கப்பட்டது! (.env.bak காப்புப் பிரதி எடுக்கப்பட்டது)';
    } else {
        $toastMessage = '❌ .env கோப்பை எழுத முடியவில்லை.';
        $toastType = 'error';
    }
}

// 7. Action: Restore .env from Backup
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['restore_env_bak'])) {
    if (file_exists($envBakPath)) {
        if (@copy($envBakPath, $envFilePath)) {
            $toastMessage = '✅ .env.bak காப்புப் பிரதியிலிருந்து முந்தைய அமைப்புகள் மீட்டெடுக்கப்பட்டன!';
        } else {
            $toastMessage = '❌ காப்புப் பிரதியை மீட்டெடுக்க முடியவில்லை.';
            $toastType = 'error';
        }
    } else {
        $toastMessage = '❌ .env.bak காப்புப் பிரதி கோப்பு எதுவும் காணப்படவில்லை.';
        $toastType = 'error';
    }
}

// 8. Action: Create New Super Admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_super_admin'])) {
    ensureAdminsTable($db);
    $name = trim($_POST['admin_name'] ?? '');
    $username = strtolower(trim($_POST['admin_username'] ?? ''));
    $email = trim($_POST['admin_email'] ?? '');
    $phone = preg_replace('/[^0-9]/', '', trim($_POST['admin_phone'] ?? ''));
    if (strlen($phone) > 10 && str_starts_with($phone, '91')) {
        $phone = substr($phone, 2);
    }
    $password = trim($_POST['admin_password'] ?? '');
    $role = trim($_POST['admin_role'] ?? 'super_admin');
    $status = trim($_POST['admin_status'] ?? 'active');

    if (empty($name) || empty($username) || empty($password)) {
        $toastMessage = '❌ பெயர், பயனர் பெயர் மற்றும் கடவுச்சொல் அவசியமானது!';
        $toastType = 'error';
    } elseif (!preg_match('/^[a-zA-Z0-9_.-]{3,30}$/', $username)) {
        $toastMessage = '❌ பயனர் பெயர் 3-30 எழுத்துக்கள் கொண்டிருக்க வேண்டும் (ஆங்கில எழுத்துக்கள், எண்கள், _ . - மட்டும்)!';
        $toastType = 'error';
    } elseif (strlen($password) < 6) {
        $toastMessage = '❌ கடவுச்சொல் குறைந்தபட்சம் 6 எழுத்துக்கள் கொண்டிருக்க வேண்டும்!';
        $toastType = 'error';
    } else {
        $chk = $db->prepare("SELECT COUNT(*) FROM admins WHERE LOWER(username) = LOWER(?) OR (email != '' AND LOWER(email) = LOWER(?)) OR (phone != '' AND phone = ?)");
        $chk->execute([$username, $email, $phone]);
        if ((int)$chk->fetchColumn() > 0) {
            $toastMessage = "❌ '{$username}' பயனர் பெயர், மின்னஞ்சல் அல்லது மொபைல் எண் ஏற்கனவே பயன்பாட்டில் உள்ளது!";
            $toastType = 'error';
        } else {
            $hashedPass = password_hash($password, PASSWORD_BCRYPT);
            $ins = $db->prepare("INSERT INTO admins (username, email, phone, password, name, role, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $ins->execute([$username, $email, $phone, $hashedPass, $name, $role, $status]);

            // Also ensure in users table if phone given
            if (!empty($phone)) {
                $uCheck = $db->prepare("SELECT id FROM users WHERE phone = ?");
                $uCheck->execute([$phone]);
                $uRow = $uCheck->fetch();
                if ($uRow) {
                    $db->prepare("UPDATE users SET role = 'admin', name = ? WHERE id = ?")->execute([$name, $uRow['id']]);
                } else {
                    $db->prepare("INSERT INTO users (name, phone, password_hash, wallet_balance, role) VALUES (?, ?, ?, 10000.00, 'admin')")
                       ->execute([$name, $phone, $hashedPass]);
                }
            }

            $toastMessage = "✅ புதிய Super Admin '{$name}' (@{$username}) வெற்றிகரமாக உருவாக்கப்பட்டது!";
            $toastType = 'success';
        }
    }
}

// 9. Action: Toggle Admin Status
if (isset($_GET['toggle_admin_id'])) {
    ensureAdminsTable($db);
    $targetId = (int)$_GET['toggle_admin_id'];
    $currentStatus = $_GET['status'] ?? 'active';
    $currentLoggedId = (int)($_SESSION['astro_admin_id'] ?? 0);
    $currentLoggedUser = $_SESSION['astro_admin_user'] ?? '';

    $st = $db->prepare("SELECT username FROM admins WHERE id = ?");
    $st->execute([$targetId]);
    $tUser = $st->fetchColumn();

    if ($targetId === $currentLoggedId || $tUser === $currentLoggedUser) {
        $toastMessage = '⚠️ நீங்கள் தற்போது லாகின் செய்துள்ள சொந்த கணக்கின் நிலையை மாற்ற முடியாது!';
        $toastType = 'error';
    } else {
        $newStatus = ($currentStatus === 'active') ? 'inactive' : 'active';
        $db->prepare("UPDATE admins SET status = ? WHERE id = ?")->execute([$newStatus, $targetId]);
        header('Location: index.php?tab=admins');
        exit;
    }
}

// 10. Action: Delete Super Admin
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_admin_id'])) {
    ensureAdminsTable($db);
    $targetId = (int)$_POST['delete_admin_id'];
    $currentLoggedId = (int)($_SESSION['astro_admin_id'] ?? 0);
    $currentLoggedUser = $_SESSION['astro_admin_user'] ?? '';

    $st = $db->prepare("SELECT username, role FROM admins WHERE id = ?");
    $st->execute([$targetId]);
    $targetAdmin = $st->fetch(PDO::FETCH_ASSOC);

    if (!$targetAdmin) {
        $toastMessage = '❌ நிர்வாகி கணக்கு கிடைக்கவில்லை!';
        $toastType = 'error';
    } elseif ($targetId === $currentLoggedId || $targetAdmin['username'] === $currentLoggedUser) {
        $toastMessage = '⚠️ நீங்கள் தற்போது லாகின் செய்துள்ள சொந்த கணக்கை நீக்க முடியாது!';
        $toastType = 'error';
    } else {
        $superCount = (int)$db->query("SELECT COUNT(*) FROM admins WHERE role = 'super_admin'")->fetchColumn();
        if ($targetAdmin['role'] === 'super_admin' && $superCount <= 1) {
            $toastMessage = '⚠️ அமைப்பில் உள்ள ஒரே ஒரு Super Admin கணக்கை நீக்க முடியாது!';
            $toastType = 'error';
        } else {
            $db->prepare("DELETE FROM admins WHERE id = ?")->execute([$targetId]);
            $toastMessage = "✅ நிர்வாகி கணக்கு (@{$targetAdmin['username']}) வெற்றிகரமாக நீக்கப்பட்டது!";
            $toastType = 'success';
        }
    }
}

// 11. Action: Reset Admin Password
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_admin_password'])) {
    ensureAdminsTable($db);
    $targetId = (int)($_POST['target_admin_id'] ?? 0);
    $newPass = trim($_POST['new_password'] ?? '');

    if (empty($newPass) || strlen($newPass) < 6) {
        $toastMessage = '❌ புதிய கடவுச்சொல் குறைந்தபட்சம் 6 எழுத்துக்கள் கொண்டிருக்க வேண்டும்!';
        $toastType = 'error';
    } else {
        $hashed = password_hash($newPass, PASSWORD_BCRYPT);
        $db->prepare("UPDATE admins SET password = ? WHERE id = ?")->execute([$hashed, $targetId]);
        $toastMessage = '✅ நிர்வாகியின் கடவுச்சொல் வெற்றிகரமாக புதுப்பிக்கப்பட்டது!';
        $toastType = 'success';
    }
}

// Data Queries for Dashboard
$totalUsers = (int)$db->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalAstrologers = (int)$db->query("SELECT COUNT(*) FROM astrologers")->fetchColumn();
$onlineAstrologers = (int)$db->query("SELECT COUNT(*) FROM astrologers WHERE call_status = 'available'")->fetchColumn();
$totalConsultations = (int)$db->query("SELECT COUNT(*) FROM consultation_sessions")->fetchColumn();
$totalRechargeAmt = (float)$db->query("SELECT COALESCE(SUM(amount), 0) FROM wallet_transactions WHERE type = 'credit'")->fetchColumn();

// Admins List Query
ensureAdminsTable($db);
$adminsList = $db->query("SELECT * FROM admins ORDER BY id DESC")->fetchAll();
$totalAdmins = count($adminsList);
$activeAdmins = count(array_filter($adminsList, fn($a) => ($a['status'] ?? 'active') === 'active'));

// List Queries
$astrologersList = $db->query("SELECT * FROM astrologers ORDER BY id DESC")->fetchAll();
$usersList = $db->query("SELECT id, name, phone, email, wallet_balance, created_at FROM users ORDER BY id DESC LIMIT 20")->fetchAll();
$sessionsList = $db->query("SELECT s.*, u.name as user_name, a.name as astro_name FROM consultation_sessions s 
    LEFT JOIN users u ON s.user_id = u.id 
    LEFT JOIN astrologers a ON s.astrologer_id = a.id 
    ORDER BY s.id DESC LIMIT 15")->fetchAll();
$transactionsList = $db->query("SELECT t.*, u.name as user_name, u.phone FROM wallet_transactions t 
    LEFT JOIN users u ON t.user_id = u.id 
    ORDER BY t.id DESC LIMIT 20")->fetchAll();

// Current Settings
$agoraAppId = Settings::get('agora_app_id', '');
$agoraAppCert = Settings::get('agora_app_certificate', '');
$agoraExpire = Settings::get('agora_token_expire_seconds', '3600');
$agoraPrefix = Settings::get('agora_channel_prefix', 'astrosubam_');
$razorpayKeyId = Settings::get('razorpay_key_id', '');
$razorpayKeySecret = Settings::get('razorpay_key_secret', '');
$razorpayMode = Settings::get('razorpay_mode', 'test');
$firebaseServerKey = Settings::get('firebase_server_key', '');
$astroApiUserId = Settings::get('astrologyapi_user_id', '');
$astroApiKey = Settings::get('astrologyapi_key', '');

// .env File Parser for Visual Editor
$envRaw = file_exists($envFilePath) ? (string)file_get_contents($envFilePath) : '';
$envWritable = is_writable(file_exists($envFilePath) ? $envFilePath : dirname($envFilePath));
$envLastModified = file_exists($envFilePath) ? date('d M Y, h:i A', (int)filemtime($envFilePath)) : 'Not Found';
$hasBackup = file_exists($envBakPath);
$bakLastModified = $hasBackup ? date('d M Y, h:i A', (int)filemtime($envBakPath)) : 'None';

$envVars = [];
if (!empty($envRaw)) {
    $lines = explode("\n", $envRaw);
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) continue;
        $parts = explode('=', $line, 2);
        if (count($parts) === 2) {
            $envVars[trim($parts[0])] = trim($parts[1]);
        }
    }
}

$activeTab = $_GET['tab'] ?? 'overview';
?>
<!DOCTYPE html>
<html lang="ta-IN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AstroSubam | Super Admin Dashboard</title>
    <link rel="icon" href="../assets/logo.jpg">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Mukta+Malar:wght@400;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        astro: {
                            base: '#041611',
                            surface: '#08231B',
                            card: '#0C2D23',
                            border: 'rgba(16, 185, 129, 0.22)',
                            emerald: '#10B981',
                            emeraldLight: '#34D399',
                            gold: '#FACC15',
                            goldAmber: '#F59E0B',
                            goldLight: '#FEF08A',
                            textMint: '#A7F3D0',
                        }
                    },
                    fontFamily: {
                        cinzel: ['Cinzel', 'serif'],
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        tamil: ['"Mukta Malar"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            background-color: #041611;
            color: #ffffff;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-image: radial-gradient(circle at 10% 10%, rgba(16, 185, 129, 0.08) 0%, transparent 40%),
                              radial-gradient(circle at 90% 10%, rgba(250, 204, 21, 0.08) 0%, transparent 40%);
            background-attachment: fixed;
        }
        .glass-card {
            background: rgba(8, 35, 27, 0.75);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(16, 185, 129, 0.22);
        }
        .btn-gold {
            background: linear-gradient(135deg, #FACC15 0%, #F59E0B 100%);
            color: #041611;
            font-weight: 700;
            transition: all 0.2s ease;
        }
        .btn-gold:hover {
            box-shadow: 0 4px 20px rgba(250, 204, 21, 0.4);
            transform: translateY(-1px);
        }
    </style>
</head>
<body class="min-h-screen flex antialiased">

    <!-- DESKTOP SIDEBAR -->
    <aside class="w-64 bg-astro-surface border-r border-astro-border flex flex-col flex-shrink-0 hidden md:flex">
        <!-- Brand Header -->
        <div class="h-20 px-6 flex items-center gap-3 border-b border-astro-border">
            <img src="../assets/logo.jpg" alt="Logo" class="w-10 h-10 rounded-xl border border-astro-gold">
            <div>
                <span class="font-cinzel text-lg font-bold text-astro-gold block leading-none">ASTROSUBAM</span>
                <span class="text-[10px] text-astro-emeraldLight font-semibold tracking-wider">SUPER ADMIN</span>
            </div>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 px-4 py-6 space-y-1.5 text-xs font-semibold">
            <a href="?tab=overview" class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition <?= $activeTab === 'overview' ? 'bg-astro-gold text-astro-base shadow-md' : 'text-white/70 hover:bg-astro-card hover:text-white' ?>">
                <i data-lucide="layout-dashboard" class="w-4 h-4"></i> பொது பார்வை (Overview)
            </a>
            <a href="?tab=admins" class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition <?= $activeTab === 'admins' ? 'bg-astro-gold text-astro-base shadow-md' : 'text-white/70 hover:bg-astro-card hover:text-white' ?>">
                <i data-lucide="shield-check" class="w-4 h-4"></i> நிர்வாகிகள் (Super Admins)
            </a>
            <a href="?tab=astrologers" class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition <?= $activeTab === 'astrologers' ? 'bg-astro-gold text-astro-base shadow-md' : 'text-white/70 hover:bg-astro-card hover:text-white' ?>">
                <i data-lucide="users" class="w-4 h-4"></i> ஜோதிடர்கள் (Astrologers)
            </a>
            <a href="?tab=consultations" class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition <?= $activeTab === 'consultations' ? 'bg-astro-gold text-astro-base shadow-md' : 'text-white/70 hover:bg-astro-card hover:text-white' ?>">
                <i data-lucide="phone-call" class="w-4 h-4"></i> ஆலோசனைகள் (Sessions)
            </a>
            <a href="?tab=wallet" class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition <?= $activeTab === 'wallet' ? 'bg-astro-gold text-astro-base shadow-md' : 'text-white/70 hover:bg-astro-card hover:text-white' ?>">
                <i data-lucide="wallet" class="w-4 h-4"></i> வாலட் & வரவு (Ledger)
            </a>
            <a href="?tab=agora" class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition <?= $activeTab === 'agora' ? 'bg-astro-gold text-astro-base shadow-md' : 'text-white/70 hover:bg-astro-card hover:text-white' ?>">
                <i data-lucide="settings" class="w-4 h-4"></i> Agora & System Config
            </a>
            <a href="?tab=env" class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition <?= $activeTab === 'env' ? 'bg-astro-gold text-astro-base shadow-md' : 'text-white/70 hover:bg-astro-card hover:text-white' ?>">
                <i data-lucide="file-code" class="w-4 h-4"></i> .env File Editor
            </a>
            <a href="?tab=support" class="flex items-center gap-3 px-3.5 py-3 rounded-xl transition <?= $activeTab === 'support' ? 'bg-astro-gold text-astro-base shadow-md' : 'text-white/70 hover:bg-astro-card hover:text-white' ?>">
                <i data-lucide="life-buoy" class="w-4 h-4"></i> ஆதரவு டிக்கெட்டுகள் (Support)
            </a>
        </nav>

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-astro-border space-y-2">
            <a href="../index.php" target="_blank" class="flex items-center justify-center gap-2 py-2.5 rounded-xl bg-astro-card border border-astro-emerald/30 text-xs text-astro-textMint hover:bg-astro-surface transition">
                <i data-lucide="external-link" class="w-3.5 h-3.5"></i> நேரலை இணையதளம்
            </a>
            <a href="?action=logout" class="flex items-center justify-center gap-2 py-2 rounded-xl text-xs text-red-400 hover:bg-red-500/10 transition">
                <i data-lucide="log-out" class="w-3.5 h-3.5"></i> வெளியேறுக (Logout)
            </a>
        </div>
    </aside>

    <!-- MAIN CONTENT AREA -->
    <div class="flex-1 flex flex-col min-w-0">
        
        <!-- Top Navigation Bar -->
        <header class="h-20 bg-astro-surface/90 border-b border-astro-border px-6 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <h2 class="font-cinzel text-xl font-bold text-white capitalize">
                    <?php 
                    if ($activeTab === 'overview') echo '📊 நிர்வாகப் பொதுப் பார்வை (Admin Overview)';
                    elseif ($activeTab === 'admins') echo '🛡️ சூப்பர் அட்மின்கள் மேலாண்மை (Super Admins Management)';
                    elseif ($activeTab === 'astrologers') echo '🧘‍♂️ ஜோதிடர்கள் மேலாண்மை (Astrologers Directory)';
                    elseif ($activeTab === 'consultations') echo '📞 நேரலை ஆலோசனைகள் வரலாறு (Consultation Log)';
                    elseif ($activeTab === 'wallet') echo '💰 வாலட் பரிவர்த்தனைகள் (Wallet & Ledger)';
                    elseif ($activeTab === 'agora') echo '⚙️ Agora RTC & சிஸ்டம் அமைப்புகள்';
                    elseif ($activeTab === 'env') echo '📝 .env கோப்பு கட்டமைப்பு & திருத்தி (.env Editor)';
                    elseif ($activeTab === 'support') echo '🎫 வாடிக்கையாளர் ஆதரவு டிக்கெட்டுகள் (Customer Support Tickets)';
                    ?>
                </h2>
            </div>

            <div class="flex items-center gap-4">
                <span class="px-3 py-1 rounded-full bg-astro-emerald/20 text-astro-emerald text-xs font-bold border border-astro-emerald/40 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-astro-emerald animate-pulse"></span> Super Admin Online
                </span>
                <span class="text-xs text-white/60 hidden sm:inline">Logged as: <b class="text-astro-gold"><?= htmlspecialchars($_SESSION['astro_admin_user'] ?? 'admin') ?></b></span>
                <a href="?action=logout" class="md:hidden p-2 text-red-400">
                    <i data-lucide="log-out" class="w-5 h-5"></i>
                </a>
            </div>
        </header>

        <!-- Mobile Responsive Tab Navigation -->
        <div class="md:hidden bg-astro-surface border-b border-astro-border px-4 py-2.5 overflow-x-auto flex items-center gap-2 text-xs font-semibold whitespace-nowrap">
            <a href="?tab=overview" class="px-3 py-1.5 rounded-lg <?= $activeTab === 'overview' ? 'bg-astro-gold text-astro-base font-bold' : 'text-white/70 bg-astro-card' ?>">Overview</a>
            <a href="?tab=admins" class="px-3 py-1.5 rounded-lg flex items-center gap-1.5 <?= $activeTab === 'admins' ? 'bg-astro-gold text-astro-base font-bold' : 'text-white/70 bg-astro-card' ?>"><i data-lucide="shield-check" class="w-3.5 h-3.5"></i> Super Admins</a>
            <a href="?tab=astrologers" class="px-3 py-1.5 rounded-lg <?= $activeTab === 'astrologers' ? 'bg-astro-gold text-astro-base font-bold' : 'text-white/70 bg-astro-card' ?>">Astrologers</a>
            <a href="?tab=consultations" class="px-3 py-1.5 rounded-lg <?= $activeTab === 'consultations' ? 'bg-astro-gold text-astro-base font-bold' : 'text-white/70 bg-astro-card' ?>">Sessions</a>
            <a href="?tab=wallet" class="px-3 py-1.5 rounded-lg <?= $activeTab === 'wallet' ? 'bg-astro-gold text-astro-base font-bold' : 'text-white/70 bg-astro-card' ?>">Wallet</a>
            <a href="?tab=agora" class="px-3 py-1.5 rounded-lg <?= $activeTab === 'agora' ? 'bg-astro-gold text-astro-base font-bold' : 'text-white/70 bg-astro-card' ?>">Agora Config</a>
            <a href="?tab=env" class="px-3 py-1.5 rounded-lg <?= $activeTab === 'env' ? 'bg-astro-gold text-astro-base font-bold' : 'text-white/70 bg-astro-card' ?>">.env Editor</a>
            <a href="?tab=support" class="px-3 py-1.5 rounded-lg <?= $activeTab === 'support' ? 'bg-astro-gold text-astro-base font-bold' : 'text-white/70 bg-astro-card' ?>">Support</a>
        </div>

        <!-- Main Body Content -->
        <main class="flex-1 p-6 overflow-y-auto space-y-6">

            <!-- Toast Flash Notification -->
            <?php if (!empty($toastMessage)): ?>
            <div class="p-4 rounded-2xl <?= $toastType === 'success' ? 'bg-astro-emerald/20 border-astro-emerald/40 text-astro-textMint' : 'bg-red-500/20 border-red-500/40 text-red-300' ?> border text-xs font-semibold flex items-center gap-2">
                <i data-lucide="<?= $toastType === 'success' ? 'check-circle' : 'alert-circle' ?>" class="w-4 h-4 flex-shrink-0"></i>
                <span><?= htmlspecialchars($toastMessage) ?></span>
            </div>
            <?php endif; ?>

            <!-- ============================================== -->
            <!-- TAB 1: OVERVIEW METRICS DASHBOARD -->
            <!-- ============================================== -->
            <?php if ($activeTab === 'overview'): ?>
            <!-- 4 Metric Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="glass-card p-5 rounded-2xl border-l-4 border-l-astro-gold">
                    <div class="flex items-center justify-between text-white/60 text-xs mb-2">
                        <span>மொத்த வருவாய் (Recharge Volume)</span>
                        <i data-lucide="dollar-sign" class="w-4 h-4 text-astro-gold"></i>
                    </div>
                    <span class="font-cinzel text-2xl font-bold text-astro-gold">₹<?= number_format($totalRechargeAmt, 2) ?></span>
                    <p class="text-[11px] text-astro-textMint mt-1">+100% பாதுகாப்பான நிதிப் பதிவேடு</p>
                </div>

                <div class="glass-card p-5 rounded-2xl border-l-4 border-l-astro-emerald">
                    <div class="flex items-center justify-between text-white/60 text-xs mb-2">
                        <span>மொத்த ஆலோசனைகள் (Calls/Chats)</span>
                        <i data-lucide="phone-call" class="w-4 h-4 text-astro-emerald"></i>
                    </div>
                    <span class="font-cinzel text-2xl font-bold text-white"><?= $totalConsultations ?></span>
                    <p class="text-[11px] text-white/50 mt-1">Agora RTC Real-time பில்லிங்</p>
                </div>

                <div class="glass-card p-5 rounded-2xl border-l-4 border-l-astro-goldAmber">
                    <div class="flex items-center justify-between text-white/60 text-xs mb-2">
                        <span>ஜோதிடர்கள் (Astrologers)</span>
                        <i data-lucide="user-check" class="w-4 h-4 text-astro-goldAmber"></i>
                    </div>
                    <span class="font-cinzel text-2xl font-bold text-astro-goldAmber"><?= $totalAstrologers ?></span>
                    <p class="text-[11px] text-astro-emeraldLight mt-1"><?= $onlineAstrologers ?> பேர் தற்போது Online</p>
                </div>

                <div class="glass-card p-5 rounded-2xl border-l-4 border-l-cyan-500">
                    <div class="flex items-center justify-between text-white/60 text-xs mb-2">
                        <span>பதிவு செய்த பக்தர்கள் (Users)</span>
                        <i data-lucide="users" class="w-4 h-4 text-cyan-400"></i>
                    </div>
                    <span class="font-cinzel text-2xl font-bold text-white"><?= $totalUsers ?></span>
                    <p class="text-[11px] text-white/50 mt-1">₹100 போனஸ் வரவு இணைக்கப்பட்டது</p>
                </div>
            </div>

            <!-- Recent Consultation Sessions Table -->
            <div class="glass-card rounded-2xl p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-cinzel text-base font-bold text-white flex items-center gap-2">
                        <i data-lucide="clock" class="w-4 h-4 text-astro-gold"></i> அண்மைய ஆலோசனைகள் (Recent Sessions)
                    </h3>
                    <a href="?tab=consultations" class="text-xs text-astro-gold hover:underline">அனைத்தையும் பார்க்க &rarr;</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-astro-surface text-astro-gold uppercase text-[10px] tracking-wider border-b border-astro-border">
                            <tr>
                                <th class="p-3">Session ID</th>
                                <th class="p-3">பக்தர் (Client)</th>
                                <th class="p-3">ஜோதிடர் (Astrologer)</th>
                                <th class="p-3">வகை (Type)</th>
                                <th class="p-3">நேரம் (Sec)</th>
                                <th class="p-3">கட்டணம் (Total)</th>
                                <th class="p-3">நிலை (Status)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-astro-border/50">
                            <?php if (empty($sessionsList)): ?>
                            <tr>
                                <td colspan="7" class="p-4 text-center text-white/40">இன்னும் ஆலோசனைகள் தொடங்கப்படவில்லை.</td>
                            </tr>
                            <?php else: foreach ($sessionsList as $sess): ?>
                            <tr class="hover:bg-astro-card/50 transition">
                                <td class="p-3 font-mono text-[11px] text-astro-textMint"><?= htmlspecialchars($sess['session_id']) ?></td>
                                <td class="p-3 font-semibold text-white"><?= htmlspecialchars($sess['user_name'] ?? 'Devotee') ?></td>
                                <td class="p-3 text-astro-gold"><?= htmlspecialchars($sess['astro_name'] ?? 'Guruji') ?></td>
                                <td class="p-3 capitalize font-bold"><?= htmlspecialchars($sess['call_type']) ?></td>
                                <td class="p-3"><?= (int)$sess['duration_seconds'] ?>s</td>
                                <td class="p-3 font-bold text-astro-gold">₹<?= number_format((float)$sess['total_amount'], 2) ?></td>
                                <td class="p-3">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold <?= $sess['status'] === 'completed' ? 'bg-astro-emerald/20 text-astro-emerald' : 'bg-amber-500/20 text-amber-300' ?>">
                                        <?= strtoupper($sess['status']) ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>

            <!-- ============================================== -->
            <!-- TAB: SUPER ADMINS MANAGEMENT -->
            <!-- ============================================== -->
            <?php if ($activeTab === 'admins'): ?>
            <div class="space-y-6">

                <!-- 3 Overview Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                    <div class="glass-card p-5 rounded-2xl border-l-4 border-l-astro-gold">
                        <div class="flex items-center justify-between text-white/60 text-xs mb-2">
                            <span>மொத்த நிர்வாகிகள் (Total Admins)</span>
                            <i data-lucide="shield-check" class="w-4 h-4 text-astro-gold"></i>
                        </div>
                        <span class="font-cinzel text-2xl font-bold text-astro-gold"><?= $totalAdmins ?></span>
                        <p class="text-[11px] text-astro-textMint mt-1">கணினி நிர்வாகப் பயனர் கணக்குகள்</p>
                    </div>

                    <div class="glass-card p-5 rounded-2xl border-l-4 border-l-astro-emerald">
                        <div class="flex items-center justify-between text-white/60 text-xs mb-2">
                            <span>செயலில் உள்ளவர்கள் (Active Admins)</span>
                            <i data-lucide="user-check" class="w-4 h-4 text-astro-emerald"></i>
                        </div>
                        <span class="font-cinzel text-2xl font-bold text-astro-emerald"><?= $activeAdmins ?></span>
                        <p class="text-[11px] text-white/50 mt-1">அணுகல் அனுமதிக்கப்பட்ட கணக்குகள்</p>
                    </div>

                    <div class="glass-card p-5 rounded-2xl border-l-4 border-l-amber-500">
                        <div class="flex items-center justify-between text-white/60 text-xs mb-2">
                            <span>தற்போதைய அமர்வு (Active Session)</span>
                            <i data-lucide="shield-alert" class="w-4 h-4 text-amber-400"></i>
                        </div>
                        <span class="text-sm font-bold text-white"><?= htmlspecialchars($_SESSION['astro_admin_name'] ?? 'Master Admin') ?></span>
                        <p class="text-[11px] text-astro-gold mt-1">@<?= htmlspecialchars($_SESSION['astro_admin_user'] ?? 'admin') ?> • <span class="uppercase"><?= htmlspecialchars($_SESSION['astro_admin_role'] ?? 'super_admin') ?></span></p>
                    </div>
                </div>

                <!-- Main Grid: Form + List -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

                    <!-- Left: Create New Super Admin Form (5 cols) -->
                    <div class="lg:col-span-5 glass-card p-6 rounded-2xl border border-astro-gold/30 h-fit">
                        <div class="flex items-center gap-2 mb-4 pb-3 border-b border-astro-border">
                            <i data-lucide="user-plus" class="w-5 h-5 text-astro-gold"></i>
                            <div>
                                <h3 class="font-cinzel text-base font-bold text-white">புதிய Super Admin சேர்க்க</h3>
                                <p class="text-[11px] text-white/60">Create New Administrator Account</p>
                            </div>
                        </div>

                        <form method="POST" action="index.php?tab=admins" class="space-y-4 text-xs">
                            <div>
                                <label class="block text-white/80 font-semibold mb-1">நிர்வாகி முழு பெயர் (Full Name) *</label>
                                <input type="text" name="admin_name" required placeholder="எ.கா. கார்த்திக் சுப்ரமணியன்" class="w-full bg-astro-card border border-astro-border rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus:border-astro-gold transition">
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-white/80 font-semibold mb-1">பயனர் பெயர் (Username) *</label>
                                    <input type="text" name="admin_username" required placeholder="எ.கா. karthik_admin" pattern="[a-zA-Z0-9_.-]{3,30}" class="w-full bg-astro-card border border-astro-border rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus:border-astro-gold transition">
                                    <p class="text-[10px] text-white/40 mt-1">3-30 எழுத்துக்கள் (a-z, 0-9, _ -)</p>
                                </div>
                                <div>
                                    <label class="block text-white/80 font-semibold mb-1">மின்னஞ்சல் (Email)</label>
                                    <input type="email" name="admin_email" placeholder="admin@astrosubam.com" class="w-full bg-astro-card border border-astro-border rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus:border-astro-gold transition">
                                </div>
                            </div>

                            <div>
                                <label class="block text-white/80 font-semibold mb-1">மொபைல் எண் (Mobile / OTP Login)</label>
                                <div class="relative">
                                    <input type="tel" name="admin_phone" placeholder="எ.கா. 9944700648" class="w-full bg-astro-card border border-astro-border rounded-xl px-3.5 py-2.5 pl-9 text-white focus:outline-none focus:border-astro-gold transition">
                                    <i data-lucide="phone" class="w-4 h-4 text-white/40 absolute left-3 top-3"></i>
                                </div>
                                <p class="text-[10px] text-white/40 mt-1">இந்த மொபைல் எண்ணை உள்ளிட்டு OTP மூலம் Super Admin உள்நுழையலாம்</p>
                            </div>

                            <div>
                                <label class="block text-white/80 font-semibold mb-1">கடவுச்சொல் (Password) *</label>
                                <div class="relative">
                                    <input type="password" id="newAdminPassword" name="admin_password" required minlength="6" placeholder="குறைந்தபட்சம் 6 எழுத்துக்கள்" class="w-full bg-astro-card border border-astro-border rounded-xl px-3.5 py-2.5 pr-10 text-white focus:outline-none focus:border-astro-gold transition">
                                    <button type="button" onclick="togglePassVisibility('newAdminPassword', this)" class="absolute right-3 top-2.5 text-white/40 hover:text-white">
                                        <i data-lucide="eye" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-white/80 font-semibold mb-1">நிர்வாகி பங்கு (Role)</label>
                                    <select name="admin_role" class="w-full bg-astro-card border border-astro-border rounded-xl px-3 py-2.5 text-white focus:outline-none focus:border-astro-gold">
                                        <option value="super_admin">🛡️ Super Admin (Full Control)</option>
                                        <option value="finance_admin">💰 Finance Admin (Wallet & Billing)</option>
                                        <option value="support_admin">🎫 Support Admin (Tickets & Clients)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-white/80 font-semibold mb-1">நிலை (Status)</label>
                                    <select name="admin_status" class="w-full bg-astro-card border border-astro-border rounded-xl px-3 py-2.5 text-white focus:outline-none focus:border-astro-gold">
                                        <option value="active">🟢 Active (செயலில்)</option>
                                        <option value="inactive">⚪ Inactive (முடக்கம்)</option>
                                    </select>
                                </div>
                            </div>

                            <button type="submit" name="create_super_admin" class="btn-gold w-full py-3 rounded-xl text-xs font-bold flex items-center justify-center gap-2 shadow-lg mt-2">
                                <i data-lucide="plus-circle" class="w-4 h-4"></i> புதிய Super Admin உருவாக்கு (Create Admin)
                            </button>
                        </form>
                    </div>

                    <!-- Right: Existing Super Admins Table (7 cols) -->
                    <div class="lg:col-span-7 glass-card p-6 rounded-2xl">
                        <div class="flex items-center justify-between mb-4 pb-3 border-b border-astro-border">
                            <div>
                                <h3 class="font-cinzel text-base font-bold text-white flex items-center gap-2">
                                    <i data-lucide="shield" class="w-5 h-5 text-astro-gold"></i>
                                    நிர்வாகிகள் பட்டியல் (Administrators Directory)
                                </h3>
                                <p class="text-[11px] text-white/60 mt-0.5">கணினி மேலாண்மை அனுமதி பெற்ற அனைத்து நிர்வாகிகள்</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg bg-astro-card border border-astro-border text-[11px] text-astro-gold font-bold">
                                <?= count($adminsList) ?> நிர்வாகிகள்
                            </span>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead>
                                    <tr class="border-b border-astro-border text-white/60">
                                        <th class="pb-3 font-semibold">நிர்வாகி (Admin)</th>
                                        <th class="pb-3 font-semibold">பங்கு (Role)</th>
                                        <th class="pb-3 font-semibold">நிலை (Status)</th>
                                        <th class="pb-3 font-semibold text-right">செயல்கள் (Actions)</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-astro-border/50">
                                    <?php foreach ($adminsList as $adm): 
                                        $isSelf = ((int)($_SESSION['astro_admin_id'] ?? 0) === (int)$adm['id']) || ($_SESSION['astro_admin_user'] === $adm['username']);
                                        $isActive = ($adm['status'] ?? 'active') === 'active';
                                        $roleLabel = match($adm['role']) {
                                            'finance_admin' => 'Finance Admin',
                                            'support_admin' => 'Support Admin',
                                            default => 'Super Admin'
                                        };
                                        $roleColor = match($adm['role']) {
                                            'finance_admin' => 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30',
                                            'support_admin' => 'bg-cyan-500/20 text-cyan-300 border-cyan-500/30',
                                            default => 'bg-astro-gold/20 text-astro-gold border-astro-gold/30'
                                        };
                                    ?>
                                    <tr class="hover:bg-white/[0.02] transition">
                                        <td class="py-3.5 pr-2">
                                            <div class="flex items-center gap-2.5">
                                                <div class="w-8 h-8 rounded-lg bg-gradient-to-tr from-astro-gold to-astro-goldAmber text-astro-base font-bold flex items-center justify-center flex-shrink-0 text-xs shadow-sm">
                                                    <?= strtoupper(substr($adm['name'], 0, 1)) ?>
                                                </div>
                                                <div class="min-w-0">
                                                    <div class="flex items-center gap-1.5">
                                                        <span class="font-bold text-white truncate"><?= htmlspecialchars($adm['name']) ?></span>
                                                        <?php if ($isSelf): ?>
                                                            <span class="px-1.5 py-0.5 rounded text-[9px] bg-astro-emerald/20 text-astro-emerald font-bold border border-astro-emerald/30">YOU</span>
                                                        <?php endif; ?>
                                                    </div>
                                                    <span class="text-[11px] text-astro-textMint">@<?= htmlspecialchars($adm['username']) ?></span>
                                                    <?php if (!empty($adm['phone'])): ?>
                                                        <span class="text-[10px] text-astro-gold block truncate font-mono"><i data-lucide="phone" class="w-2.5 h-2.5 inline mr-0.5"></i>+91 <?= htmlspecialchars($adm['phone']) ?></span>
                                                    <?php endif; ?>
                                                    <?php if (!empty($adm['email'])): ?>
                                                        <span class="text-[10px] text-white/40 block truncate"><?= htmlspecialchars($adm['email']) ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-2">
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold border <?= $roleColor ?>">
                                                <?= $roleLabel ?>
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-2">
                                            <?php if ($isSelf): ?>
                                                <span class="px-2 py-1 rounded-full text-[10px] font-bold bg-astro-emerald/20 text-astro-emerald border border-astro-emerald/30 flex items-center gap-1 w-max">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-astro-emerald animate-pulse"></span> Active (You)
                                                </span>
                                            <?php else: ?>
                                                <a href="?tab=admins&toggle_admin_id=<?= (int)$adm['id'] ?>&status=<?= htmlspecialchars($adm['status']) ?>" class="px-2 py-1 rounded-full text-[10px] font-bold border transition flex items-center gap-1 w-max <?= $isActive ? 'bg-astro-emerald/20 text-astro-emerald border-astro-emerald/30 hover:bg-amber-500/20 hover:text-amber-300' : 'bg-red-500/20 text-red-300 border-red-500/30 hover:bg-astro-emerald/20 hover:text-astro-emerald' ?>" title="Click to toggle status">
                                                    <span class="w-1.5 h-1.5 rounded-full <?= $isActive ? 'bg-astro-emerald' : 'bg-red-400' ?>"></span>
                                                    <?= $isActive ? 'Active' : 'Inactive' ?>
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                        <td class="py-3.5 pl-2 text-right">
                                            <div class="flex items-center justify-end gap-1.5">
                                                <!-- Reset Password Trigger -->
                                                <button type="button" onclick="openResetPasswordModal(<?= (int)$adm['id'] ?>, '<?= htmlspecialchars(addslashes($adm['name'])) ?>', '<?= htmlspecialchars(addslashes($adm['username'])) ?>')" class="p-1.5 rounded-lg bg-astro-card border border-astro-border text-white/70 hover:text-astro-gold hover:border-astro-gold transition" title="கடவுச்சொல்லை மாற்று (Reset Password)">
                                                    <i data-lucide="key" class="w-3.5 h-3.5"></i>
                                                </button>

                                                <!-- Delete Button (Only for others) -->
                                                <?php if (!$isSelf): ?>
                                                <form method="POST" action="index.php?tab=admins" onsubmit="return confirm('நிச்சயமாக இந்த Super Admin கணக்கை நீக்க விரும்புகிறீர்களா? (@<?= htmlspecialchars(addslashes($adm['username'])) ?>)');" class="inline">
                                                    <input type="hidden" name="delete_admin_id" value="<?= (int)$adm['id'] ?>">
                                                    <button type="submit" class="p-1.5 rounded-lg bg-red-500/10 border border-red-500/30 text-red-400 hover:bg-red-500/20 transition" title="நீக்குக (Delete Admin)">
                                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                                    </button>
                                                </form>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

            </div>

            <!-- Reset Password Modal -->
            <div id="resetPasswordModal" class="fixed inset-0 bg-black/70 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
                <div class="w-full max-w-sm glass-card p-6 rounded-2xl border border-astro-gold/40 shadow-2xl relative">
                    <div class="flex items-center justify-between pb-3 mb-4 border-b border-astro-border">
                        <div class="flex items-center gap-2">
                            <i data-lucide="key" class="w-4 h-4 text-astro-gold"></i>
                            <h4 class="font-cinzel text-sm font-bold text-white">கடவுச்சொல் மாற்று</h4>
                        </div>
                        <button type="button" onclick="closeResetPasswordModal()" class="text-white/50 hover:text-white">
                            <i data-lucide="x" class="w-4 h-4"></i>
                        </button>
                    </div>

                    <form method="POST" action="index.php?tab=admins" class="space-y-4 text-xs">
                        <input type="hidden" id="resetTargetAdminId" name="target_admin_id" value="">
                        <p class="text-white/70">
                            நிர்வாகி: <b id="resetTargetAdminName" class="text-astro-gold"></b> (<span id="resetTargetAdminUser" class="text-astro-textMint"></span>)
                        </p>
                        <div>
                            <label class="block text-white/80 font-semibold mb-1">புதிய கடவுச்சொல் (New Password)</label>
                            <input type="password" name="new_password" required minlength="6" placeholder="குறைந்தபட்சம் 6 எழுத்துக்கள்" class="w-full bg-astro-card border border-astro-border rounded-xl px-3.5 py-2.5 text-white focus:outline-none focus:border-astro-gold transition">
                        </div>
                        <div class="flex items-center justify-end gap-2 pt-2">
                            <button type="button" onclick="closeResetPasswordModal()" class="px-4 py-2 rounded-xl bg-astro-card border border-astro-border text-white/70 hover:bg-astro-surface">ரத்து</button>
                            <button type="submit" name="reset_admin_password" class="btn-gold px-4 py-2 rounded-xl font-bold flex items-center gap-1.5">
                                <i data-lucide="check" class="w-3.5 h-3.5"></i> கடவுச்சொல்லை மாற்று
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <script>
                function togglePassVisibility(id, btn) {
                    const input = document.getElementById(id);
                    if (input.type === 'password') {
                        input.type = 'text';
                        btn.innerHTML = '<i data-lucide="eye-off" class="w-4 h-4"></i>';
                    } else {
                        input.type = 'password';
                        btn.innerHTML = '<i data-lucide="eye" class="w-4 h-4"></i>';
                    }
                    if (window.lucide) lucide.createIcons();
                }

                function openResetPasswordModal(id, name, username) {
                    document.getElementById('resetTargetAdminId').value = id;
                    document.getElementById('resetTargetAdminName').textContent = name;
                    document.getElementById('resetTargetAdminUser').textContent = '@' + username;
                    document.getElementById('resetPasswordModal').classList.remove('hidden');
                }

                function closeResetPasswordModal() {
                    document.getElementById('resetPasswordModal').classList.add('hidden');
                }
            </script>
            <?php endif; ?>

            <!-- ============================================== -->
            <!-- TAB 2: ASTROLOGERS MANAGEMENT -->
            <!-- ============================================== -->
            <?php if ($activeTab === 'astrologers'): ?>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Add Astrologer Form (Left Column) -->
                <div class="lg:col-span-5 glass-card p-6 rounded-2xl h-fit">
                    <h3 class="font-cinzel text-base font-bold text-astro-gold mb-4 flex items-center gap-2">
                        <i data-lucide="user-plus" class="w-4 h-4"></i> புதிய ஜோதிடரை இணைக்க (Add Astrologer)
                    </h3>
                    <form method="POST" action="index.php?tab=astrologers" class="space-y-3 text-xs">
                        <div>
                            <label class="block text-white/70 mb-1">ஜோதிடர் பெயர் (Astrologer Name) *</label>
                            <input type="text" name="name" placeholder="எ.கா: Acharya Ramanan Sarma" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white focus:outline-none focus:border-astro-gold">
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-white/70 mb-1">மொபைல் எண் *</label>
                                <input type="tel" name="phone" placeholder="9876543210" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white focus:outline-none focus:border-astro-gold">
                            </div>
                            <div>
                                <label class="block text-white/70 mb-1">மின்னஞ்சல் (Email)</label>
                                <input type="email" name="email" placeholder="astro@astrosubam.com" class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white focus:outline-none focus:border-astro-gold">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2">
                            <div>
                                <label class="block text-white/70 mb-1">கடவுச்சொல் (Password)</label>
                                <input type="text" name="password" value="subam123" placeholder="subam123" class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white focus:outline-none focus:border-astro-gold">
                            </div>
                            <div>
                                <label class="block text-white/70 mb-1">அனுபவம் (ஆண்டுகள்)</label>
                                <input type="number" name="experience" value="10" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white focus:outline-none focus:border-astro-gold">
                            </div>
                        </div>
                        <div>
                            <label class="block text-white/70 mb-1">சிறப்பு நிபுணத்துவம் (Specialities)</label>
                            <input type="text" name="specialities" value="Vedic Astrology, KP System, Marriage Compatibility" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white focus:outline-none focus:border-astro-gold">
                        </div>
                        <div>
                            <label class="block text-white/70 mb-1">மொழிகள் (Languages)</label>
                            <input type="text" name="languages" value="Tamil, English, Hindi" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white focus:outline-none focus:border-astro-gold">
                        </div>
                        <!-- Rate Cards -->
                        <div class="grid grid-cols-3 gap-2 pt-1">
                            <div>
                                <label class="block text-[11px] text-astro-gold mb-1">Call Rate (₹/m)</label>
                                <input type="number" name="audio_rate" value="20" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2 text-white font-bold">
                            </div>
                            <div>
                                <label class="block text-[11px] text-astro-emerald mb-1">Video (₹/m)</label>
                                <input type="number" name="video_rate" value="30" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2 text-white font-bold">
                            </div>
                            <div>
                                <label class="block text-[11px] text-cyan-400 mb-1">Chat (₹/m)</label>
                                <input type="number" name="chat_rate" value="10" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2 text-white font-bold">
                            </div>
                        </div>

                        <!-- Video Call Permission Toggle (Super Admin Choice) -->
                        <div class="p-3 rounded-xl bg-astro-base border border-astro-border flex items-center justify-between">
                            <div>
                                <span class="font-bold text-white block text-xs flex items-center gap-1.5"><i data-lucide="video" class="w-3.5 h-3.5 text-astro-gold"></i> வீடியோ அழைப்பு அனுமதி (Video Call Permission)</span>
                                <span class="text-[10px] text-white/50">இந்த ஜோதிடருக்கு வீடியோ அழைப்பை இயக்கவும்</span>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="is_video_enabled" value="1" checked class="sr-only peer">
                                <div class="w-9 h-5 bg-astro-surface peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-astro-emerald"></div>
                            </label>
                        </div>

                        <div>
                            <label class="block text-white/70 mb-1">புகைப்பட URL (Avatar URL)</label>
                            <input type="url" name="avatar" value="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=300&q=80" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white focus:outline-none focus:border-astro-gold">
                        </div>

                        <button type="submit" name="add_astrologer" class="btn-gold w-full py-3 rounded-xl font-bold text-xs flex items-center justify-center gap-1.5 mt-2 shadow-lg">
                            <i data-lucide="plus-circle" class="w-4 h-4"></i> ஜோதிடரை இணைக்க (Add Astrologer)
                        </button>
                    </form>
                </div>

                <!-- Astrologers Directory List (Right Column) -->
                <div class="lg:col-span-7 glass-card p-6 rounded-2xl">
                    <h3 class="font-cinzel text-base font-bold text-white mb-4 flex items-center justify-between">
                        <span class="flex items-center gap-2"><i data-lucide="users" class="w-4 h-4 text-astro-gold"></i> பதிவுபெற்ற ஜோதிடர்கள் பட்டியல்</span>
                        <span class="text-xs text-astro-gold px-2.5 py-1 rounded-lg bg-astro-base border border-astro-border font-mono"><?= count($astrologersList) ?> ஜோதிடர்கள்</span>
                    </h3>
                    <div class="space-y-3">
                        <?php foreach ($astrologersList as $astro): 
                            $videoOn = (int)($astro['is_video_enabled'] ?? 1) === 1;
                        ?>
                        <div class="p-4 rounded-xl bg-astro-base/70 border border-astro-border flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:border-astro-gold/40 transition">
                            <div class="flex items-center gap-3">
                                <img src="<?= htmlspecialchars($astro['avatar']) ?>" alt="Avatar" class="w-12 h-12 rounded-xl object-cover border border-astro-gold">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <h4 class="font-bold text-sm text-white font-cinzel"><?= htmlspecialchars($astro['name']) ?></h4>
                                        <span class="text-[10px] text-white/50 font-mono">#<?= (int)$astro['id'] ?></span>
                                    </div>
                                    <p class="text-[11px] text-astro-gold"><?= htmlspecialchars($astro['specialities']) ?></p>
                                    <p class="text-[10px] text-white/50"><?= (int)$astro['experience_years'] ?> yrs exp • Call: ₹<?= (int)$astro['audio_rate_min'] ?>/m | Video: <?= $videoOn ? '₹'.(int)$astro['video_rate_min'].'/m' : '<span class="text-red-400 font-bold">🚫 Disabled</span>' ?> | Chat: ₹<?= (int)$astro['chat_rate_min'] ?>/m</p>
                                    <p class="text-[10px] text-astro-textMint">📱 <?= htmlspecialchars($astro['phone']) ?> • 🌐 <?= htmlspecialchars($astro['languages']) ?></p>
                                </div>
                            </div>

                            <div class="flex flex-wrap sm:flex-col items-end gap-1.5">
                                <!-- Online / Busy Status Toggle -->
                                <a href="?tab=astrologers&toggle_astro_id=<?= (int)$astro['id'] ?>&status=<?= htmlspecialchars($astro['call_status']) ?>" class="px-2.5 py-1 rounded-lg text-xs font-bold transition flex items-center gap-1.5 <?= $astro['call_status'] === 'available' ? 'bg-astro-emerald/20 text-astro-emerald border border-astro-emerald/40 hover:bg-red-500/20 hover:text-red-300' : 'bg-amber-500/20 text-amber-300 border border-amber-500/40 hover:bg-astro-emerald/20 hover:text-astro-emerald' ?>">
                                    <span class="w-2 h-2 rounded-full <?= $astro['call_status'] === 'available' ? 'bg-astro-emerald' : 'bg-amber-400' ?>"></span>
                                    <?= $astro['call_status'] === 'available' ? 'Available' : 'Busy' ?>
                                </a>

                                <!-- Super Admin Video Call Permission Toggle -->
                                <a href="?tab=astrologers&toggle_video_id=<?= (int)$astro['id'] ?>&video_status=<?= $videoOn ? 1 : 0 ?>" class="px-2.5 py-1 rounded-lg text-xs font-bold transition flex items-center gap-1.5 border <?= $videoOn ? 'bg-emerald-500/20 text-emerald-300 border-emerald-500/40 hover:bg-red-500/20 hover:text-red-300' : 'bg-red-500/20 text-red-300 border border-red-500/40 hover:bg-emerald-500/20 hover:text-emerald-300' ?>" title="வீடியோ அழைப்பை மாற்றுக (Toggle Video Call)">
                                    <i data-lucide="<?= $videoOn ? 'video' : 'video-off' ?>" class="w-3.5 h-3.5"></i>
                                    <?= $videoOn ? '📹 Video ON' : '🚫 Video OFF' ?>
                                </a>

                                <!-- Super Admin Edit Profile Button -->
                                <button type="button" onclick="openEditAstroModal(<?= htmlspecialchars(json_encode($astro), ENT_QUOTES, 'UTF-8') ?>)" class="px-2.5 py-1 rounded-lg text-xs font-bold transition flex items-center gap-1.5 bg-astro-gold/20 text-astro-gold border border-astro-gold/40 hover:bg-astro-gold hover:text-astro-base shadow-sm" title="சுயவிவரம் திருத்து (Edit Profile)">
                                    <i data-lucide="edit-3" class="w-3.5 h-3.5"></i> ✏️ திருத்து (Edit)
                                </button>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- EDIT ASTROLOGER MODAL (SUPER ADMIN EDIT SUITE) -->
            <div id="editAstroModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80 backdrop-blur-md overflow-y-auto">
                <div class="glass-card max-w-2xl w-full p-6 sm:p-8 rounded-3xl border border-astro-gold/40 shadow-2xl relative my-8">
                    <!-- Close Button -->
                    <button type="button" onclick="closeEditAstroModal()" class="absolute top-5 right-5 w-8 h-8 rounded-full bg-astro-base/80 border border-astro-border text-white/70 hover:text-white hover:bg-astro-surface flex items-center justify-center transition">
                        ✕
                    </button>

                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-astro-border">
                        <div class="w-12 h-12 rounded-2xl bg-astro-gold/20 border border-astro-gold flex items-center justify-center text-astro-gold">
                            <i data-lucide="user-cog" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <h3 class="font-cinzel text-lg sm:text-xl font-bold text-white">ஜோதிடர் சுயவிவரம் திருத்துதல்</h3>
                            <p class="text-xs text-astro-gold" id="editModalSubTitle">Super Admin Astrologer Profile Editor</p>
                        </div>
                    </div>

                    <form method="POST" action="index.php?tab=astrologers" class="space-y-4 text-xs">
                        <input type="hidden" name="edit_astrologer" value="1">
                        <input type="hidden" name="astro_id" id="edit_astro_id" value="">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-white/70 font-semibold mb-1">ஜோதிடர் பெயர் (Full Name) *</label>
                                <input type="text" name="name" id="edit_name" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white font-bold focus:outline-none focus:border-astro-gold">
                            </div>
                            <div>
                                <label class="block text-white/70 font-semibold mb-1">மொபைல் எண் (Mobile Phone) *</label>
                                <input type="text" name="phone" id="edit_phone" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white font-mono focus:outline-none focus:border-astro-gold">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-white/70 font-semibold mb-1">மின்னஞ்சல் (Email Address)</label>
                                <input type="email" name="email" id="edit_email" class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white focus:outline-none focus:border-astro-gold">
                            </div>
                            <div>
                                <label class="block text-white/70 font-semibold mb-1">புதிய கடவுச்சொல் (New Password)</label>
                                <input type="text" name="password" id="edit_password" placeholder="மாற்ற வேண்டாம் எனில் காலியாக விடவும்" class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white placeholder-white/30 focus:outline-none focus:border-astro-gold">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-white/70 font-semibold mb-1">அனுபவம் (Years Exp)</label>
                                <input type="number" name="experience" id="edit_experience" min="1" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white focus:outline-none focus:border-astro-gold">
                            </div>
                            <div>
                                <label class="block text-white/70 font-semibold mb-1">மதிப்பீடு (Rating 1.0 - 5.0)</label>
                                <input type="number" step="0.01" min="1" max="5" name="rating" id="edit_rating" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white font-bold text-astro-gold focus:outline-none focus:border-astro-gold">
                            </div>
                            <div>
                                <label class="block text-white/70 font-semibold mb-1">நிலை (Call Status)</label>
                                <select name="call_status" id="edit_call_status" class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white focus:outline-none focus:border-astro-gold">
                                    <option value="available">● Available (நேரலை)</option>
                                    <option value="busy">● Busy (ஆலோசனையில்)</option>
                                    <option value="offline">● Offline (ஆஃப்லைன்)</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-white/70 font-semibold mb-1">சிறப்பு நிபுணத்துவம் (Specialities) *</label>
                            <input type="text" name="specialities" id="edit_specialities" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white focus:outline-none focus:border-astro-gold">
                        </div>

                        <div>
                            <label class="block text-white/70 font-semibold mb-1">தெரிந்த மொழிகள் (Languages) *</label>
                            <input type="text" name="languages" id="edit_languages" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white focus:outline-none focus:border-astro-gold">
                        </div>

                        <!-- Rate Cards (₹/min) -->
                        <div class="grid grid-cols-3 gap-3 pt-1">
                            <div>
                                <label class="block text-[11px] font-bold text-astro-gold mb-1">Call Rate (₹/m)</label>
                                <input type="number" step="1" name="audio_rate" id="edit_audio_rate" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white font-bold text-center">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-astro-emerald mb-1">Video Rate (₹/m)</label>
                                <input type="number" step="1" name="video_rate" id="edit_video_rate" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white font-bold text-center">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-cyan-400 mb-1">Chat Rate (₹/m)</label>
                                <input type="number" step="1" name="chat_rate" id="edit_chat_rate" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white font-bold text-center">
                            </div>
                        </div>

                        <!-- Video Call Permission Toggle (Super Admin Discretion) -->
                        <div class="p-3.5 rounded-2xl bg-astro-base border border-astro-border flex items-center justify-between">
                            <div>
                                <span class="font-bold text-white block text-xs flex items-center gap-1.5"><i data-lucide="video" class="w-4 h-4 text-astro-gold"></i> வீடியோ அழைப்பு அனுமதி (Video Consultation Permission)</span>
                                <span class="text-[10px] text-white/50">இந்த ஜோதிடருக்கு பக்தர்கள் வீடியோ அழைப்பு செய்ய அனுமதிக்கவும்</span>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="is_video_enabled" id="edit_is_video_enabled" value="1" class="sr-only peer">
                                <div class="w-11 h-6 bg-astro-surface peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-astro-emerald"></div>
                            </label>
                        </div>

                        <div>
                            <label class="block text-white/70 font-semibold mb-1">புகைப்பட URL (Avatar Image URL)</label>
                            <input type="url" name="avatar" id="edit_avatar" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white focus:outline-none focus:border-astro-gold">
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-3 border-t border-astro-border">
                            <button type="button" onclick="closeEditAstroModal()" class="px-5 py-2.5 rounded-xl border border-astro-border text-white/70 hover:text-white font-bold transition">
                                ரத்து செய் (Cancel)
                            </button>
                            <button type="submit" class="btn-gold px-6 py-2.5 rounded-xl font-bold flex items-center gap-2 shadow-lg">
                                <i data-lucide="check" class="w-4 h-4"></i> மாற்றங்களை சேமி (Save Changes)
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <?php endif; ?>

            <!-- ============================================== -->
            <!-- TAB 3: SESSIONS & CONSULTATIONS -->
            <!-- ============================================== -->
            <?php if ($activeTab === 'consultations'): ?>
            <div class="glass-card rounded-2xl p-6">
                <h3 class="font-cinzel text-base font-bold text-white mb-4 flex items-center gap-2">
                    <i data-lucide="phone-outgoing" class="w-4 h-4 text-astro-gold"></i> அனைத்து ஆலோசனை அமர்வுகள்
                </h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-astro-surface text-astro-gold uppercase text-[10px] border-b border-astro-border">
                            <tr>
                                <th class="p-3">Session ID</th>
                                <th class="p-3">பக்தர் (Client)</th>
                                <th class="p-3">ஜோதிடர்</th>
                                <th class="p-3">அழைப்பு வகை</th>
                                <th class="p-3">நேரம்</th>
                                <th class="p-3">மொத்த கட்டணம்</th>
                                <th class="p-3">ஜோதிடர் பங்கு (80%)</th>
                                <th class="p-3">நிர்வாக பங்கு (20%)</th>
                                <th class="p-3">முடிந்த நேரம்</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-astro-border/50">
                            <?php if (empty($sessionsList)): ?>
                            <tr><td colspan="9" class="p-4 text-center text-white/40">தரவுகள் ஏதுமில்லை.</td></tr>
                            <?php else: foreach ($sessionsList as $sess): ?>
                            <tr class="hover:bg-astro-card/50 transition">
                                <td class="p-3 font-mono text-[11px] text-astro-textMint"><?= htmlspecialchars($sess['session_id']) ?></td>
                                <td class="p-3 font-semibold text-white"><?= htmlspecialchars($sess['user_name'] ?? 'Devotee') ?></td>
                                <td class="p-3 text-astro-gold"><?= htmlspecialchars($sess['astro_name'] ?? 'Guruji') ?></td>
                                <td class="p-3 capitalize font-bold"><?= htmlspecialchars($sess['call_type']) ?></td>
                                <td class="p-3"><?= (int)$sess['duration_seconds'] ?>s</td>
                                <td class="p-3 font-bold text-white">₹<?= number_format((float)$sess['total_amount'], 2) ?></td>
                                <td class="p-3 text-astro-emerald">₹<?= number_format((float)$sess['astrologer_share'], 2) ?></td>
                                <td class="p-3 text-astro-gold">₹<?= number_format((float)$sess['platform_share'], 2) ?></td>
                                <td class="p-3 text-white/50 text-[11px]"><?= htmlspecialchars($sess['ended_at'] ?? $sess['created_at']) ?></td>
                            </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>

            <!-- ============================================== -->
            <!-- TAB 4: WALLET & USERS MANAGEMENT -->
            <!-- ============================================== -->
            <?php if ($activeTab === 'wallet'): ?>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Manual Credit Form -->
                <div class="lg:col-span-4 glass-card p-6 rounded-2xl h-fit">
                    <h3 class="font-cinzel text-base font-bold text-astro-gold mb-4 flex items-center gap-2">
                        <i data-lucide="plus-circle" class="w-4 h-4"></i> பக்தருக்கு வாலட் ரீசார்ஜ் செய்க
                    </h3>
                    <form method="POST" action="index.php?tab=wallet" class="space-y-4 text-xs">
                        <div>
                            <label class="block text-white/70 mb-1">பயனரைத் தேர்ந்தெடுக்கவும்</label>
                            <select name="user_id" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white focus:outline-none focus:border-astro-gold">
                                <?php foreach ($usersList as $u): ?>
                                <option value="<?= (int)$u['id'] ?>">ID #<?= (int)$u['id'] ?> - <?= htmlspecialchars($u['name']) ?> (₹<?= number_format((float)$u['wallet_balance'], 2) ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-white/70 mb-1">தொகை (₹ Amount)</label>
                            <input type="number" name="amount" value="500" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white font-bold text-sm">
                        </div>
                        <button type="submit" name="recharge_user_wallet" class="btn-gold w-full py-3 rounded-xl font-bold text-xs flex items-center justify-center gap-1.5">
                            <i data-lucide="zap" class="w-4 h-4"></i> உடனடி ரீசார்ஜ் வரவு வைக்க
                        </button>
                    </form>
                </div>

                <!-- Ledger History -->
                <div class="lg:col-span-8 glass-card p-6 rounded-2xl">
                    <h3 class="font-cinzel text-base font-bold text-white mb-4 flex items-center gap-2">
                        <i data-lucide="receipt" class="w-4 h-4 text-astro-gold"></i> நிதிப் பதிவேடு (Wallet Ledger Transactions)
                    </h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-astro-surface text-astro-gold uppercase text-[10px] border-b border-astro-border">
                                <tr>
                                    <th class="p-3">Ref ID</th>
                                    <th class="p-3">பயனர்</th>
                                    <th class="p-3">வகை</th>
                                    <th class="p-3">தொகை</th>
                                    <th class="p-3">மீதமுள்ள இருப்பு</th>
                                    <th class="p-3">விவரம்</th>
                                    <th class="p-3">தேதி</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-astro-border/50">
                                <?php foreach ($transactionsList as $tx): ?>
                                <tr class="hover:bg-astro-card/50 transition">
                                    <td class="p-3 font-mono text-[10px] text-white/50"><?= htmlspecialchars($tx['reference_id'] ?? 'REF') ?></td>
                                    <td class="p-3 font-semibold text-white"><?= htmlspecialchars($tx['user_name'] ?? 'User') ?></td>
                                    <td class="p-3 font-bold <?= $tx['type'] === 'credit' ? 'text-astro-emerald' : 'text-red-400' ?>"><?= strtoupper($tx['type']) ?></td>
                                    <td class="p-3 font-bold text-white">₹<?= number_format((float)$tx['amount'], 2) ?></td>
                                    <td class="p-3 text-astro-gold font-bold">₹<?= number_format((float)$tx['balance_after'], 2) ?></td>
                                    <td class="p-3 text-[11px] text-white/70"><?= htmlspecialchars($tx['description']) ?></td>
                                    <td class="p-3 text-[10px] text-white/50"><?= htmlspecialchars($tx['created_at']) ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <!-- ============================================== -->
            <!-- TAB 5: AGORA RTC & SYSTEM SETTINGS -->
            <!-- ============================================== -->
            <?php if ($activeTab === 'agora'): ?>
            <div class="max-w-2xl mx-auto glass-card p-6 sm:p-8 rounded-3xl border border-astro-gold/30">
                <div class="flex items-center gap-3 mb-6 pb-4 border-b border-astro-border">
                    <div class="w-12 h-12 rounded-2xl bg-astro-gold/20 flex items-center justify-center text-astro-gold border border-astro-gold/40">
                        <i data-lucide="video" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h3 class="font-cinzel text-lg font-bold text-white">Agora RTC Engine Configuration</h3>
                        <p class="text-xs text-white/60">நேரலை ஆடியோ மற்றும் வீடியோ அழைப்புகளுக்கான முக்கிய நற்சான்றிதழ்கள்</p>
                    </div>
                </div>

                <form method="POST" action="index.php?tab=agora" class="space-y-4 text-xs">
                    <div>
                        <label class="block font-semibold text-white/80 mb-1">Agora App ID (32-character Hex Key)</label>
                        <input type="text" name="agora_app_id" value="<?= htmlspecialchars($agoraAppId) ?>" placeholder="e.g. 4d8b9a7c6e5f1a2b3c4d5e6f7a8b9c0d" required class="w-full bg-astro-base border border-astro-border rounded-xl p-3 text-white font-mono focus:outline-none focus:border-astro-gold">
                    </div>

                    <div>
                        <label class="block font-semibold text-white/80 mb-1">Agora App Certificate (Token Signature Key)</label>
                        <input type="password" name="agora_app_certificate" value="<?= htmlspecialchars($agoraAppCert) ?>" placeholder="••••••••••••••••••••••••••••••••" class="w-full bg-astro-base border border-astro-border rounded-xl p-3 text-white font-mono focus:outline-none focus:border-astro-gold">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold text-white/80 mb-1">டோக்கன் செல்லுபடியாகும் நேரம் (வினாடிகள்)</label>
                            <input type="number" name="agora_token_expire_seconds" value="<?= htmlspecialchars($agoraExpire) ?>" required class="w-full bg-astro-base border border-astro-border rounded-xl p-3 text-white focus:outline-none focus:border-astro-gold">
                        </div>
                        <div>
                            <label class="block font-semibold text-white/80 mb-1">சேனல் முன்னொட்டு (Channel Prefix)</label>
                            <input type="text" name="agora_channel_prefix" value="<?= htmlspecialchars($agoraPrefix) ?>" required class="w-full bg-astro-base border border-astro-border rounded-xl p-3 text-white focus:outline-none focus:border-astro-gold">
                        </div>
                    </div>

                    <hr class="border-astro-border my-2">
                    <h4 class="font-cinzel text-sm font-bold text-astro-gold flex items-center gap-2 pt-1">
                        <i data-lucide="credit-card" class="w-4 h-4"></i> Razorpay Payment Gateway (Wallet Top-up)
                    </h4>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="sm:col-span-2">
                            <label class="block font-semibold text-white/80 mb-1">Razorpay Key ID (rzp_test_... / rzp_live_...)</label>
                            <input type="text" name="razorpay_key_id" value="<?= htmlspecialchars($razorpayKeyId) ?>" placeholder="rzp_live_xxxxxxxxxxxxxx" class="w-full bg-astro-base border border-astro-border rounded-xl p-3 text-white font-mono focus:outline-none focus:border-astro-gold">
                        </div>
                        <div>
                            <label class="block font-semibold text-white/80 mb-1">Gateway Mode</label>
                            <select name="razorpay_mode" class="w-full bg-astro-base border border-astro-border rounded-xl p-3 text-white focus:outline-none focus:border-astro-gold">
                                <option value="test" <?= $razorpayMode === 'test' ? 'selected' : '' ?>>Test / Sandbox</option>
                                <option value="live" <?= $razorpayMode === 'live' ? 'selected' : '' ?>>Live Production</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label class="block font-semibold text-white/80 mb-1">Razorpay Key Secret</label>
                        <input type="password" name="razorpay_key_secret" value="<?= htmlspecialchars($razorpayKeySecret) ?>" placeholder="••••••••••••••••••••••••" class="w-full bg-astro-base border border-astro-border rounded-xl p-3 text-white font-mono focus:outline-none focus:border-astro-gold">
                    </div>

                    <hr class="border-astro-border my-2">
                    <h4 class="font-cinzel text-sm font-bold text-astro-emerald flex items-center gap-2 pt-1">
                        <i data-lucide="bell-ring" class="w-4 h-4"></i> Firebase FCM & AstrologyAPI PDF (Optional)
                    </h4>
                    <div>
                        <label class="block font-semibold text-white/80 mb-1">Firebase FCM Service Account JSON (HTTP v1 Push — astroluna-76da1)</label>
                        <?php $hasSaFile = file_exists(dirname(__DIR__) . '/config/firebase-service-account.json'); ?>
                        <textarea name="firebase_service_account_json" rows="3" placeholder='<?= $hasSaFile ? "✅ Service Account JSON Configured! (மாற்ற வேண்டுமானால் புதிய JSON-ஐ ஒட்டவும்)" : "{ \"type\": \"service_account\", \"project_id\": \"astroluna-76da1\", ... }" ?>' class="w-full bg-astro-base border border-astro-border rounded-xl p-3 text-white font-mono text-[11px] focus:outline-none focus:border-astro-gold"></textarea>
                    </div>
                    <div>
                        <label class="block font-semibold text-white/80 mb-1">Firebase FCM Legacy Server Key (Optional Fallback)</label>
                        <input type="password" name="firebase_server_key" value="<?= htmlspecialchars($firebaseServerKey) ?>" placeholder="AAAA..." class="w-full bg-astro-base border border-astro-border rounded-xl p-3 text-white font-mono focus:outline-none focus:border-astro-gold">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold text-white/80 mb-1">AstrologyAPI User ID</label>
                            <input type="text" name="astrologyapi_user_id" value="<?= htmlspecialchars($astroApiUserId) ?>" placeholder="Optional PDF API User ID" class="w-full bg-astro-base border border-astro-border rounded-xl p-3 text-white font-mono focus:outline-none focus:border-astro-gold">
                        </div>
                        <div>
                            <label class="block font-semibold text-white/80 mb-1">AstrologyAPI Key</label>
                            <input type="password" name="astrologyapi_key" value="<?= htmlspecialchars($astroApiKey) ?>" placeholder="Optional PDF API Key" class="w-full bg-astro-base border border-astro-border rounded-xl p-3 text-white font-mono focus:outline-none focus:border-astro-gold">
                        </div>
                    </div>

                    <div class="p-3 rounded-xl bg-astro-base border border-astro-border text-[11px] text-white/60">
                        💡 <b>Dual Sync Guard:</b> இந்த மதிப்புகளை சேமித்தால் MySQL <code>system_settings</code> அட்டவணை மற்றும் <code>.env</code> கோப்பு இரண்டிலும் ஒரே நேரத்தில் Zero-latency உடன் அப்டேட் செய்யப்படும்.
                    </div>

                    <button type="submit" name="update_agora" class="btn-gold w-full py-3.5 rounded-xl font-bold text-xs flex items-center justify-center gap-2">
                        <i data-lucide="save" class="w-4 h-4"></i> அமைப்புகளை சேமிக்க (Save Settings)
                    </button>
                </form>
            </div>
            <?php endif; ?>

            <!-- ============================================== -->
            <!-- TAB 6: .ENV FILE VISUAL & RAW EDITOR -->
            <!-- ============================================== -->
            <?php if ($activeTab === 'env'): ?>
            <div class="max-w-4xl mx-auto space-y-6">

                <!-- File Status Bar -->
                <div class="glass-card p-5 rounded-3xl border border-astro-gold/30 flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-2xl bg-astro-gold/20 flex items-center justify-center text-astro-gold border border-astro-gold/40 flex-shrink-0">
                            <i data-lucide="file-code" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <h3 class="font-cinzel text-base font-bold text-white flex items-center gap-2">
                                .env Configuration File
                                <?php if ($envWritable): ?>
                                <span class="bg-astro-emerald/20 text-astro-emerald text-[10px] font-bold px-2 py-0.5 rounded-full border border-astro-emerald/40 flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-astro-emerald"></span> Writable
                                </span>
                                <?php else: ?>
                                <span class="bg-red-500/20 text-red-400 text-[10px] font-bold px-2 py-0.5 rounded-full border border-red-500/40">
                                    Read Only
                                </span>
                                <?php endif; ?>
                            </h3>
                            <p class="text-xs text-white/50 font-mono mt-0.5"><?= htmlspecialchars($envFilePath) ?></p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 text-[11px] text-white/70">
                        <span class="px-2.5 py-1 rounded-xl bg-astro-surface border border-astro-border">
                            கடைசியாக திருத்தப்பட்டது: <b class="text-astro-gold"><?= $envLastModified ?></b>
                        </span>
                        <?php if ($hasBackup): ?>
                        <span class="px-2.5 py-1 rounded-xl bg-astro-surface border border-astro-emerald/40 text-astro-textMint">
                            🛡️ Backup Active: <?= $bakLastModified ?>
                        </span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Mode Switcher Tabs -->
                <div class="flex items-center gap-2 border-b border-astro-border pb-2">
                    <button id="btn-env-mode-visual" onclick="switchEnvMode('visual')" class="px-4 py-2 rounded-xl text-xs font-bold transition bg-astro-gold text-astro-base flex items-center gap-2 shadow-sm">
                        <i data-lucide="sliders" class="w-3.5 h-3.5"></i> படிவ முறை (Smart Visual Form)
                    </button>
                    <button id="btn-env-mode-raw" onclick="switchEnvMode('raw')" class="px-4 py-2 rounded-xl text-xs font-bold transition text-white/70 hover:bg-astro-surface hover:text-white flex items-center gap-2">
                        <i data-lucide="code" class="w-3.5 h-3.5"></i> மூலக் குறியீடு (Raw Editor)
                    </button>
                </div>

                <!-- MODE A: SMART VISUAL FORM -->
                <div id="env-mode-visual" class="space-y-6">
                    <form method="POST" action="index.php?tab=env" class="space-y-6">

                        <!-- 1. Database Settings Card -->
                        <div class="glass-card p-6 rounded-3xl border border-astro-border space-y-4">
                            <div class="flex items-center gap-2 text-astro-gold border-b border-astro-border pb-3">
                                <i data-lucide="database" class="w-5 h-5"></i>
                                <h4 class="font-cinzel font-bold text-sm text-white">1. MySQL தரவுத்தள அமைப்புகள் (Database Config)</h4>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-3 text-xs">
                                <div>
                                    <label class="block text-white/70 mb-1">DB_HOST</label>
                                    <input type="text" name="DB_HOST" value="<?= htmlspecialchars($envVars['DB_HOST'] ?? '127.0.0.1') ?>" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white font-mono focus:border-astro-gold focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-white/70 mb-1">DB_PORT</label>
                                    <input type="text" name="DB_PORT" value="<?= htmlspecialchars($envVars['DB_PORT'] ?? '3306') ?>" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white font-mono focus:border-astro-gold focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-white/70 mb-1">DB_NAME</label>
                                    <input type="text" name="DB_NAME" value="<?= htmlspecialchars($envVars['DB_NAME'] ?? 'u170490412_subamadmin') ?>" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white font-mono focus:border-astro-gold focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-white/70 mb-1">DB_USER</label>
                                    <input type="text" name="DB_USER" value="<?= htmlspecialchars($envVars['DB_USER'] ?? 'u170490412_subamastro') ?>" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white font-mono focus:border-astro-gold focus:outline-none">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-white/70 mb-1">DB_PASS</label>
                                    <div class="relative">
                                        <input type="password" id="input_db_pass" name="DB_PASS" value="<?= htmlspecialchars($envVars['DB_PASS'] ?? 'aGreen@2026a') ?>" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 pr-10 text-white font-mono focus:border-astro-gold focus:outline-none">
                                        <button type="button" onclick="togglePass('input_db_pass')" class="absolute right-3 top-2.5 text-white/40 hover:text-white">
                                            <i data-lucide="eye" class="w-4 h-4"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 2. Agora RTC Engine Card -->
                        <div class="glass-card p-6 rounded-3xl border border-astro-border space-y-4">
                            <div class="flex items-center gap-2 text-astro-gold border-b border-astro-border pb-3">
                                <i data-lucide="video" class="w-5 h-5"></i>
                                <h4 class="font-cinzel font-bold text-sm text-white">2. Agora RTC அழைப்பு அமைப்புகள் (Call, Video & Chat Engine)</h4>
                            </div>
                            <div class="space-y-3 text-xs">
                                <div>
                                    <label class="block text-white/70 mb-1">AGORA_APP_ID (32-character Hexadecimal ID)</label>
                                    <input type="text" name="AGORA_APP_ID" value="<?= htmlspecialchars($envVars['AGORA_APP_ID'] ?? 'f5df168c9c7849ef892cd39843d1ba42') ?>" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white font-mono focus:border-astro-gold focus:outline-none">
                                </div>
                                <div>
                                    <label class="block text-white/70 mb-1">AGORA_APP_CERTIFICATE (Primary Certificate for RTC Tokens)</label>
                                    <div class="relative">
                                        <input type="password" id="input_agora_cert" name="AGORA_APP_CERTIFICATE" value="<?= htmlspecialchars($envVars['AGORA_APP_CERTIFICATE'] ?? 'e9c2271eafed47d686d609f90feaaf8b') ?>" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 pr-10 text-white font-mono focus:border-astro-gold focus:outline-none">
                                        <button type="button" onclick="togglePass('input_agora_cert')" class="absolute right-3 top-2.5 text-white/40 hover:text-white">
                                            <i data-lucide="eye" class="w-4 h-4"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-white/70 mb-1">AGORA_TOKEN_EXPIRE_SECONDS</label>
                                        <input type="number" name="AGORA_TOKEN_EXPIRE_SECONDS" value="<?= htmlspecialchars($envVars['AGORA_TOKEN_EXPIRE_SECONDS'] ?? '3600') ?>" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white focus:border-astro-gold focus:outline-none">
                                    </div>
                                    <div>
                                        <label class="block text-white/70 mb-1">AGORA_CHANNEL_PREFIX</label>
                                        <input type="text" name="AGORA_CHANNEL_PREFIX" value="<?= htmlspecialchars($envVars['AGORA_CHANNEL_PREFIX'] ?? 'astrosubam_') ?>" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white focus:border-astro-gold focus:outline-none">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 3. SMS Gateway (Ping4SMS) Card -->
                        <div class="glass-card p-6 rounded-3xl border border-astro-border space-y-4">
                            <div class="flex items-center gap-2 text-astro-gold border-b border-astro-border pb-3">
                                <i data-lucide="message-square" class="w-5 h-5"></i>
                                <h4 class="font-cinzel font-bold text-sm text-white">3. SMS Gateway அமைப்புகள் (Ping4SMS DLT OTP)</h4>
                            </div>
                            <div class="space-y-3 text-xs">
                                <div>
                                    <label class="block text-white/70 mb-1">PING4SMS_API_KEY</label>
                                    <input type="text" name="PING4SMS_API_KEY" value="<?= htmlspecialchars($envVars['PING4SMS_API_KEY'] ?? 'e1fc54301c0da93b95d3502a3151f420') ?>" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white font-mono focus:border-astro-gold focus:outline-none">
                                </div>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                    <div>
                                        <label class="block text-white/70 mb-1">PING4SMS_SENDER_ID</label>
                                        <input type="text" name="PING4SMS_SENDER_ID" value="<?= htmlspecialchars($envVars['PING4SMS_SENDER_ID'] ?? 'ASTELV') ?>" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white font-mono focus:border-astro-gold focus:outline-none">
                                    </div>
                                    <div>
                                        <label class="block text-white/70 mb-1">PING4SMS_ROUTE</label>
                                        <input type="text" name="PING4SMS_ROUTE" value="<?= htmlspecialchars($envVars['PING4SMS_ROUTE'] ?? '4') ?>" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white font-mono focus:border-astro-gold focus:outline-none">
                                    </div>
                                    <div>
                                        <label class="block text-white/70 mb-1">PING4SMS_TEMPLATE_ID</label>
                                        <input type="text" name="PING4SMS_TEMPLATE_ID" value="<?= htmlspecialchars($envVars['PING4SMS_TEMPLATE_ID'] ?? '1677100000000387344') ?>" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white font-mono focus:border-astro-gold focus:outline-none">
                                    </div>
                                </div>
                                <div class="p-3 rounded-xl bg-astro-surface border border-astro-emerald/30 text-[11px] text-astro-textMint">
                                    📱 <b>DLT Bypass Guard:</b> சோதனை கணக்குகளுக்கான மொபைல் எண்கள் (<code>8000000001</code>, <code>9000000001</code>, <code>8000000000</code>, <code>9000000000</code>) நிலையான OTP <code>0101</code> மூலம் உடனடியாக உள்நுழைய தானியங்கியாக அனுமதிக்கப்பட்டுள்ளன.
                                </div>
                            </div>
                        </div>

                        <!-- 4. Security & JWT Card -->
                        <div class="glass-card p-6 rounded-3xl border border-astro-border space-y-4">
                            <div class="flex items-center gap-2 text-astro-gold border-b border-astro-border pb-3">
                                <i data-lucide="shield-check" class="w-5 h-5"></i>
                                <h4 class="font-cinzel font-bold text-sm text-white">4. பாதுகாப்பு & JWT இரகசிய சாவி (Security & Secret Key)</h4>
                            </div>
                            <div class="text-xs">
                                <label class="block text-white/70 mb-1">JWT_SECRET (Used to sign authentication tokens)</label>
                                <input type="text" name="JWT_SECRET" value="<?= htmlspecialchars($envVars['JWT_SECRET'] ?? 'astrosubam_super_secure_divine_secret_key_2026') ?>" required class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-white font-mono focus:border-astro-gold focus:outline-none">
                            </div>
                        </div>

                        <button type="submit" name="save_env_visual" class="btn-gold w-full py-4 rounded-2xl font-bold text-sm flex items-center justify-center gap-2 shadow-lg shadow-astro-gold/20">
                            <i data-lucide="save" class="w-5 h-5"></i> படிவ மாறிகளை .env கோப்பில் சேமிக்க (Save All to .env)
                        </button>
                    </form>
                </div>

                <!-- MODE B: RAW CODE EDITOR -->
                <div id="env-mode-raw" class="hidden space-y-4">
                    <form method="POST" action="index.php?tab=env" class="space-y-4">
                        <div class="glass-card p-4 rounded-3xl border border-astro-border">
                            <div class="flex items-center justify-between text-xs text-white/60 mb-2 px-1">
                                <span>.env Direct Text Stream (UTF-8)</span>
                                <span>தானியங்கி .env.bak காப்புப் பிரதி செயல்படுத்தப்படும்</span>
                            </div>
                            <textarea name="raw_env_content" rows="18" class="w-full bg-astro-base border border-astro-border rounded-2xl p-4 text-xs text-white font-mono leading-relaxed focus:border-astro-gold focus:outline-none selection:bg-astro-gold selection:text-astro-base" spellcheck="false"><?= htmlspecialchars($envRaw) ?></textarea>
                        </div>

                        <button type="submit" name="save_env_raw" class="btn-gold w-full py-4 rounded-2xl font-bold text-sm flex items-center justify-center gap-2 shadow-lg shadow-astro-gold/20">
                            <i data-lucide="file-check" class="w-5 h-5"></i> மூல .env கோப்பை நேரடியாகச் சேமிக்க (Save Raw .env File)
                        </button>
                    </form>
                </div>

                <!-- Backup & Rollback Card -->
                <?php if ($hasBackup): ?>
                <div class="p-5 rounded-3xl bg-astro-surface border border-astro-emerald/30 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <i data-lucide="rotate-ccw" class="w-6 h-6 text-astro-gold flex-shrink-0"></i>
                        <div>
                            <h5 class="text-xs font-bold text-white">காப்புப் பிரதியை மீட்டெடுக்கவும் (.env.bak Rollback)</h5>
                            <p class="text-[11px] text-white/50">முந்தைய வேலை செய்யும் நிலைக்கு .env கோப்பை மீட்டமைக்கலாம் (காப்பு தேதி: <?= $bakLastModified ?>)</p>
                        </div>
                    </div>
                    <form method="POST" action="index.php?tab=env" onsubmit="return confirm('நிச்சயமாக முந்தைய .env.bak காப்புப் பிரதியை மீட்டெடுக்க விரும்புகிறீர்களா?');">
                        <button type="submit" name="restore_env_bak" class="px-4 py-2 rounded-xl bg-astro-card border border-astro-emerald/40 text-astro-textMint hover:bg-astro-surface text-xs font-bold transition flex items-center gap-1.5">
                            <i data-lucide="undo-2" class="w-3.5 h-3.5"></i> Restore Backup
                        </button>
                    </form>
                </div>
                <?php endif; ?>

            </div>

            <script>
                function switchEnvMode(mode) {
                    const visualDiv = document.getElementById('env-mode-visual');
                    const rawDiv = document.getElementById('env-mode-raw');
                    const btnVisual = document.getElementById('btn-env-mode-visual');
                    const btnRaw = document.getElementById('btn-env-mode-raw');

                    if (mode === 'visual') {
                        visualDiv.classList.remove('hidden');
                        rawDiv.classList.add('hidden');
                        btnVisual.classList.add('bg-astro-gold', 'text-astro-base');
                        btnVisual.classList.remove('text-white/70');
                        btnRaw.classList.remove('bg-astro-gold', 'text-astro-base');
                        btnRaw.classList.add('text-white/70');
                    } else {
                        visualDiv.classList.add('hidden');
                        rawDiv.classList.remove('hidden');
                        btnRaw.classList.add('bg-astro-gold', 'text-astro-base');
                        btnRaw.classList.remove('text-white/70');
                        btnVisual.classList.remove('bg-astro-gold', 'text-astro-base');
                        btnVisual.classList.add('text-white/70');
                    }
                }

                function togglePass(id) {
                    const elem = document.getElementById(id);
                    if (elem) {
                        elem.type = elem.type === 'password' ? 'text' : 'password';
                    }
                }
            </script>
            <?php endif; ?>

            <!-- ============================================== -->
            <!-- TAB 7: CUSTOMER SUPPORT TICKETS (SAGETALKZ WORKFLOW 8) -->
            <!-- ============================================== -->
            <?php if ($activeTab === 'support'): 
                $tickets = $db->query("SELECT t.*, 
                    (SELECT COUNT(*) FROM support_ticket_messages WHERE ticket_id = t.id) as msg_count 
                    FROM support_tickets t ORDER BY t.id DESC")->fetchAll();
                
                $totalTickets = count($tickets);
                $waitingCount = count(array_filter($tickets, fn($t) => ($t['status'] ?? '') === 'WAITING'));
                $openCount = count(array_filter($tickets, fn($t) => ($t['status'] ?? '') === 'OPEN'));
                $closedCount = count(array_filter($tickets, fn($t) => ($t['status'] ?? '') === 'CLOSED'));
            ?>
            <div class="space-y-6">
                <!-- Support Metrics Bar -->
                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div class="glass-card p-5 rounded-2xl border border-astro-border">
                        <span class="text-white/60 text-xs font-semibold">மொத்த டிக்கெட்டுகள் (Total)</span>
                        <div class="text-2xl font-bold font-cinzel text-white mt-1"><?= $totalTickets ?></div>
                    </div>
                    <div class="glass-card p-5 rounded-2xl border border-blue-500/40 bg-blue-500/10">
                        <span class="text-blue-300 text-xs font-semibold">காத்திருப்பில் (WAITING)</span>
                        <div class="text-2xl font-bold font-cinzel text-blue-400 mt-1"><?= $waitingCount ?></div>
                    </div>
                    <div class="glass-card p-5 rounded-2xl border border-emerald-500/40 bg-emerald-500/10">
                        <span class="text-emerald-300 text-xs font-semibold">செயலில் / தீர்வு (OPEN)</span>
                        <div class="text-2xl font-bold font-cinzel text-emerald-400 mt-1"><?= $openCount ?></div>
                    </div>
                    <div class="glass-card p-5 rounded-2xl border border-red-500/40 bg-red-500/10">
                        <span class="text-red-300 text-xs font-semibold">முடிக்கப்பட்டது (CLOSED)</span>
                        <div class="text-2xl font-bold font-cinzel text-red-400 mt-1"><?= $closedCount ?></div>
                    </div>
                </div>

                <!-- Tickets List -->
                <div class="space-y-4">
                    <?php if (empty($tickets)): ?>
                        <div class="glass-card p-12 text-center text-white/50 rounded-2xl">
                            <i data-lucide="inbox" class="w-12 h-12 mx-auto mb-3 opacity-40"></i>
                            தற்போது எந்த ஆதரவு டிக்கெட்டுகளும் இல்லை (No support tickets found).
                        </div>
                    <?php else: ?>
                        <?php foreach ($tickets as $t): 
                            $tId = (int)$t['id'];
                            $status = $t['status'] ?? 'WAITING';
                            $statusBadgeClass = ($status === 'OPEN') ? 'bg-emerald-500/20 text-emerald-400 border-emerald-500/40' :
                                               (($status === 'WAITING') ? 'bg-blue-500/20 text-blue-400 border-blue-500/40' :
                                                'bg-red-500/20 text-red-400 border-red-500/40');
                            
                            $tMsgs = $db->prepare("SELECT * FROM support_ticket_messages WHERE ticket_id = ? ORDER BY id ASC");
                            $tMsgs->execute([$tId]);
                            $allMsgs = $tMsgs->fetchAll();
                        ?>
                        <div class="glass-card p-6 rounded-2xl border border-astro-border space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-astro-border pb-3">
                                <div class="flex items-center gap-3">
                                    <span class="px-2.5 py-1 rounded-lg bg-astro-card border border-astro-gold/40 text-astro-gold font-mono text-xs font-bold">
                                        <?= htmlspecialchars($t['ticket_number'] ?? '#TKT') ?>
                                    </span>
                                    <span class="text-sm font-bold text-white"><?= htmlspecialchars($t['subject'] ?? '') ?></span>
                                    <span class="text-xs text-astro-textMint">(<?= htmlspecialchars($t['category'] ?? '') ?>)</span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="px-3 py-1 rounded-full text-xs font-bold border <?= $statusBadgeClass ?>">
                                        <?= htmlspecialchars($status) ?>
                                    </span>
                                    <span class="text-xs text-white/50"><?= htmlspecialchars($t['created_at'] ?? '') ?></span>
                                </div>
                            </div>

                            <p class="text-xs text-white/80 leading-relaxed bg-astro-surface p-3.5 rounded-xl border border-astro-border">
                                💬 <b>பயனர் கோரிக்கை:</b> <?= nl2br(htmlspecialchars($t['description'] ?? '')) ?>
                                <br><span class="text-white/40 text-[11px] mt-1 inline-block">மொபைல்: +91 <?= htmlspecialchars($t['user_phone'] ?? '') ?></span>
                            </p>

                            <!-- Conversation Messages -->
                            <?php if (!empty($allMsgs)): ?>
                            <div class="space-y-2 max-h-48 overflow-y-auto p-2 bg-astro-base/50 rounded-xl border border-astro-border/50 text-xs">
                                <?php foreach ($allMsgs as $m): 
                                    $isUser = ($m['sender_type'] ?? '') === 'user';
                                ?>
                                <div class="p-2.5 rounded-lg <?= $isUser ? 'bg-astro-surface ml-4 border-l-2 border-astro-gold' : 'bg-astro-card mr-4 border-l-2 border-emerald-400' ?>">
                                    <div class="flex items-center justify-between text-[11px] font-bold text-astro-gold mb-1">
                                        <span><?= htmlspecialchars($m['sender_name'] ?? 'Desk') ?> (<?= htmlspecialchars($m['sender_type'] ?? '') ?>)</span>
                                        <span class="text-white/40 font-normal"><?= htmlspecialchars($m['created_at'] ?? '') ?></span>
                                    </div>
                                    <p class="text-white/90 text-[12px]"><?= nl2br(htmlspecialchars($m['message'] ?? '')) ?></p>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>

                            <!-- Admin Reply & Status Update Form -->
                            <form method="POST" action="index.php?tab=support" class="flex flex-wrap items-center gap-3 pt-2">
                                <input type="hidden" name="ticket_id" value="<?= $tId ?>">
                                <div class="flex-1 min-w-[240px]">
                                    <input type="text" name="reply_message" placeholder="பயனருக்கு பதில் செய்தி அனுப்பவும் (Reply to user)..." class="w-full bg-astro-base border border-astro-border rounded-xl p-2.5 text-xs text-white focus:border-astro-gold focus:outline-none">
                                </div>
                                <select name="ticket_status" class="bg-astro-base border border-astro-border rounded-xl p-2.5 text-xs text-white focus:border-astro-gold focus:outline-none">
                                    <option value="WAITING" <?= $status === 'WAITING' ? 'selected' : '' ?>>🔵 WAITING</option>
                                    <option value="OPEN" <?= $status === 'OPEN' ? 'selected' : '' ?>>🟢 OPEN</option>
                                    <option value="CLOSED" <?= $status === 'CLOSED' ? 'selected' : '' ?>>🔴 CLOSED</option>
                                </select>
                                <button type="submit" name="admin_ticket_reply" class="btn-gold px-4 py-2.5 rounded-xl text-xs font-bold flex items-center gap-1.5 shadow-md">
                                    <i data-lucide="send" class="w-3.5 h-3.5"></i> பதில் & புதுப்பி (Send & Update)
                                </button>
                            </form>
                        </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>

        </main>
    </div>

    <script>
        lucide.createIcons();

        function openEditAstroModal(astro) {
            if (!astro) return;
            document.getElementById('edit_astro_id').value = astro.id || '';
            document.getElementById('edit_name').value = astro.name || '';
            document.getElementById('edit_phone').value = astro.phone || '';
            document.getElementById('edit_email').value = astro.email || '';
            document.getElementById('edit_password').value = '';
            document.getElementById('edit_experience').value = astro.experience_years || 10;
            document.getElementById('edit_rating').value = astro.rating || 5.0;
            document.getElementById('edit_call_status').value = astro.call_status || 'available';
            document.getElementById('edit_specialities').value = astro.specialities || '';
            document.getElementById('edit_languages').value = astro.languages || '';
            document.getElementById('edit_audio_rate').value = astro.audio_rate_min || 20;
            document.getElementById('edit_video_rate').value = astro.video_rate_min || 30;
            document.getElementById('edit_chat_rate').value = astro.chat_rate_min || 10;
            document.getElementById('edit_avatar').value = astro.avatar || '';
            
            const isVid = astro.is_video_enabled == 1 || astro.is_video_enabled === true || astro.is_video_enabled === '1';
            document.getElementById('edit_is_video_enabled').checked = isVid;

            document.getElementById('editModalSubTitle').textContent = `Editing: ${astro.name} (ID: #${astro.id})`;
            document.getElementById('editAstroModal').classList.remove('hidden');
            if (window.lucide) lucide.createIcons();
        }

        function closeEditAstroModal() {
            document.getElementById('editAstroModal').classList.add('hidden');
        }
    </script>
</body>
</html>

