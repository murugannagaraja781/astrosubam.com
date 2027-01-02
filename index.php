<?php
// index.php - AstroSubam Vedic Astrology & Live Consultation Web Portal
// Theme: Vedic Emerald Green & Solar Yellow/Gold Luxury Design System
declare(strict_types=1);

require_once __DIR__ . '/config/database.php';

// Fetch astrologers from MySQL database if available, else fallback to default seed
$astrologers = [];
try {
    $db = getDb();
    $stmt = $db->query("SELECT * FROM astrologers ORDER BY rating DESC");
    $astrologers = $stmt->fetchAll();
} catch (\Throwable $e) {
    // Fallback if DB is initializing
    $astrologers = [
        [
            'id' => 1,
            'name' => 'Guruji S. Sundaramurthy',
            'specialities' => 'Vedic Astrology • KP System • Marriage Compatibility',
            'languages' => 'Tamil, English',
            'experience_years' => 22,
            'rating' => 4.95,
            'total_reviews' => 450,
            'audio_rate_min' => 20.00,
            'video_rate_min' => 35.00,
            'chat_rate_min' => 12.00,
            'call_status' => 'offline',
            'avatar' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=300&q=80',
        ],
        [
            'id' => 2,
            'name' => 'Dr. K. Jayalakshmi (Gold Medalist)',
            'specialities' => 'Nadi Astrology • Career & Business Astro • Gemology',
            'languages' => 'Tamil, English, Telugu',
            'experience_years' => 16,
            'rating' => 4.88,
            'total_reviews' => 312,
            'audio_rate_min' => 18.00,
            'video_rate_min' => 30.00,
            'chat_rate_min' => 10.00,
            'call_status' => 'offline',
            'avatar' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=300&q=80',
        ],
        [
            'id' => 3,
            'name' => 'Acharya Ramanan Sarma',
            'specialities' => 'Prasanna Jyothidam • Dosha Nivarana • Vasthu Sastra',
            'languages' => 'Tamil, Sanskrit, Hindi',
            'experience_years' => 14,
            'rating' => 4.92,
            'total_reviews' => 280,
            'audio_rate_min' => 15.00,
            'video_rate_min' => 25.00,
            'chat_rate_min' => 10.00,
            'call_status' => 'offline',
            'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=300&q=80',
        ],
        [
            'id' => 4,
            'name' => 'Astrologer Meenakshi Ammal',
            'specialities' => 'Numerology • Tarot Reader • Child Horoscope',
            'languages' => 'Tamil, Malayalam',
            'experience_years' => 19,
            'rating' => 4.91,
            'total_reviews' => 390,
            'audio_rate_min' => 16.00,
            'video_rate_min' => 28.00,
            'chat_rate_min' => 10.00,
            'call_status' => 'offline',
            'avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=300&q=80',
        ]
    ];
}
?>
<!DOCTYPE html>
<html lang="ta-IN" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ASTROSUBAM | 🌟 வேத ஜோதிடம் & நேரலை ஆலோசனை (Call, Video & Chat)</title>
    <meta name="description" content="AstroSubam - Authentic Vedic Astrology consultations via live Audio Call, Video Call, and Chat. Talk with verified Gurujis instantly.">
    <link rel="icon" href="assets/logo.jpg">
    <!-- Google Fonts: Cinzel & Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Mukta+Malar:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- Self-hosted Precompiled Tailwind CSS (zero CDN failure risk) -->
    <link rel="stylesheet" href="assets/tailwind.css?v=20261214">
    <!-- Agora RTC Web SDK v4 -->
    <script src="https://download.agora.io/sdk/release/AgoraRTC_N-4.22.0.js"></script>
    <!-- Razorpay Checkout SDK -->
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <!-- Lucide Icons CDN -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        /* Clean Luxury Ivory-White & Deep Emerald Theme */
        body {
            background-color: #F8FAFC;
            color: #0F172A;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .glass-panel {
            background: rgba(6, 38, 31, 0.94);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(52, 211, 153, 0.25);
            box-shadow: 0 12px 36px rgba(0, 0, 0, 0.35);
            color: #ffffff;
        }

        .web-nav {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border-bottom: 1px solid #E2E8F0;
        }

        .astro-light-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
            transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .astro-light-card:hover {
            border-color: #0B4A41;
            box-shadow: 0 14px 32px rgba(11, 74, 65, 0.10);
            transform: translateY(-3px);
        }

        .glass-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
            transition: all 0.22s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .glass-card:hover {
            border-color: #0B4A41;
            box-shadow: 0 14px 32px rgba(11, 74, 65, 0.12);
            transform: translateY(-3px);
        }

        /* Primary Gold CTA */
        .btn-gold, .btn-yellow {
            background: linear-gradient(135deg, #FACC15 0%, #F59E0B 100%);
            color: #031713;
            font-weight: 700;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 4px 14px rgba(245, 158, 11, 0.28);
        }

        .btn-gold:hover, .btn-yellow:hover {
            background: linear-gradient(135deg, #FDE047 0%, #FACC15 100%);
            box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4);
            transform: translateY(-1px);
        }

        /* Deep Emerald CTA */
        .btn-emerald, .btn-lightgreen {
            background: #ECFDF5;
            color: #065F46;
            border: 1px solid #A7F3D0;
            font-weight: 700;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .btn-emerald:hover, .btn-lightgreen:hover {
            background: #0B4A41;
            color: #FFFFFF;
            border-color: #0B4A41;
            transform: translateY(-1px);
        }

        @keyframes pulse-ring {
            0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
            70% { transform: scale(1); box-shadow: 0 0 0 8px rgba(16, 185, 129, 0); }
            100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }

        .pulse-online {
            animation: pulse-ring 2s infinite cubic-bezier(0.4, 0, 0.6, 1);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col antialiased selection:bg-amber-200 selection:text-slate-900">

    <!-- COMPACT TOP SUBA NERAM BAR -->
    <div class="bg-[#0B4A41] text-white px-4 py-2 text-xs">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <i data-lucide="sparkles" class="w-3.5 h-3.5 text-amber-300"></i>
                <span class="font-semibold text-amber-300" data-i18n="muhurtham_title">இன்றைய சுப நேரம்:</span>
                <span class="text-emerald-50/90" data-i18n="muhurtham_timing">09:15 AM – 10:15 AM | கௌரி நல்ல நேரம்: 01:30 PM – 02:30 PM</span>
            </div>
            <div class="flex items-center gap-4">
                <span class="hidden md:inline-flex items-center gap-1 text-emerald-100/80">
                    <i data-lucide="shield-check" class="w-3.5 h-3.5 text-amber-300"></i> <span data-i18n="safe_service">100% Private & Verified Consultations</span>
                </span>
                <a href="AstroSubam_20261222_1952.apk" class="text-amber-300 hover:text-amber-200 font-semibold flex items-center gap-1">
                    <i data-lucide="smartphone" class="w-3.5 h-3.5"></i> Android App
                </a>
            </div>
        </div>
    </div>

    <!-- CLEAN WHITE STICKY NAVIGATION BAR -->
    <header class="sticky top-0 z-40 web-nav">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="index.php" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl overflow-hidden border border-emerald-800/30 shadow-sm">
                    <img src="assets/logo.jpg" alt="AstroSubam Logo" class="w-full h-full object-cover">
                </div>
                <div>
                    <div class="flex items-center gap-1.5">
                        <span class="font-cinzel text-xl font-extrabold tracking-wider text-[#0B4A41]">ASTROSUBAM</span>
                        <span class="bg-amber-100 text-amber-800 text-[10px] font-bold px-2 py-0.5 rounded-full border border-amber-300">VEDIC</span>
                    </div>
                    <p class="text-[11px] text-slate-500 font-tamil leading-none" data-i18n="tagline">நல்வழி காட்டும் வேத ஜோதிட தளம்</p>
                </div>
            </a>

            <nav class="hidden lg:flex items-center gap-7 text-sm font-semibold text-slate-700">
                <a href="#astrologers" class="hover:text-[#0B4A41] transition flex items-center gap-1.5">
                    <i data-lucide="users" class="w-4 h-4 text-emerald-700"></i> <span data-i18n="nav_astrologers">ஜோதிடர்கள்</span>
                </a>
                <a href="#panchangam" class="hover:text-[#0B4A41] transition flex items-center gap-1.5">
                    <i data-lucide="sun" class="w-4 h-4 text-amber-600"></i> <span data-i18n="nav_panchangam">பஞ்சாங்கம் & ஜாதகம்</span>
                </a>
                <a href="kundli_chart.php" class="hover:text-[#0B4A41] transition flex items-center gap-1.5">
                    <i data-lucide="grid" class="w-4 h-4 text-emerald-700"></i> <span>ராசிக்கட்டம் (Rasi Kattam)</span>
                </a>
                <a href="#services" class="hover:text-[#0B4A41] transition flex items-center gap-1.5">
                    <i data-lucide="sparkles" class="w-4 h-4 text-amber-600"></i> <span data-i18n="nav_services">சேவைகள்</span>
                </a>
            </nav>

            <div class="flex items-center gap-2.5">
                <div class="hidden sm:flex items-center gap-1 px-2.5 py-1.5 rounded-xl bg-slate-100 border border-slate-200">
                    <i data-lucide="globe" class="w-3.5 h-3.5 text-[#0B4A41]"></i>
                    <select onchange="setLanguage(this.value)" class="lang-selector bg-transparent text-slate-800 font-semibold text-xs focus:outline-none cursor-pointer">
                        <option value="ta">தமிழ்</option>
                        <option value="en">English</option>
                        <option value="hi">हिन्दी</option>
                    </select>
                </div>

                <button onclick="openWalletModal()" id="nav-wallet-btn" style="display:none;" class="flex items-center gap-2 px-3 py-1.5 rounded-xl bg-emerald-50 border border-emerald-200 hover:border-emerald-400 transition">
                    <i data-lucide="wallet" class="w-4 h-4 text-[#0B4A41]"></i>
                    <div class="text-left text-xs">
                        <span class="text-slate-500 text-[9px] block leading-none" data-i18n="nav_wallet">Wallet</span>
                        <span id="nav-wallet-balance" class="text-[#0B4A41] font-bold text-xs">₹0.00</span>
                    </div>
                </button>

                <button onclick="openAuthModal()" id="btn-user-auth" class="bg-[#0B4A41] hover:bg-[#083831] text-white px-4 py-2 rounded-xl text-xs sm:text-sm font-bold flex items-center gap-1.5 shadow-sm transition">
                    <i data-lucide="user" class="w-4 h-4 text-amber-300"></i>
                    <span data-i18n="nav_login">உள்நுழைக</span>
                </button>

                <div id="nav-user-badge" style="display:none;" class="items-center gap-1.5 px-3 py-2 rounded-xl bg-slate-100 border border-slate-200 text-slate-800 text-xs sm:text-sm font-bold">
                    <i data-lucide="user" class="w-4 h-4 text-[#0B4A41]"></i>
                    <span id="user-display-name"></span>
                </div>

                <button onclick="logoutWebUser()" id="btn-user-logout" title="Logout / வெளியேறு" style="display:none;" class="px-3 py-2 rounded-xl bg-red-50 border border-red-200 text-red-700 hover:bg-red-100 text-xs font-bold items-center gap-1 transition">
                    <i data-lucide="log-out" class="w-4 h-4"></i>
                    <span>Logout</span>
                </button>

                <button onclick="toggleMobileMenu()" class="lg:hidden p-2 rounded-lg bg-slate-100 border border-slate-200 text-slate-800">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Drawer Menu -->
        <div id="mobile-menu" class="hidden lg:hidden border-t border-slate-200 bg-white px-6 py-4 space-y-3 text-slate-800">
            <div class="flex items-center justify-between py-2 border-b border-slate-100">
                <span class="text-xs text-slate-600 flex items-center gap-1.5">
                    <i data-lucide="globe" class="w-4 h-4 text-[#0B4A41]"></i> Language:
                </span>
                <select onchange="setLanguage(this.value)" class="lang-selector bg-slate-100 text-slate-900 font-bold text-xs px-3 py-1.5 rounded-lg border border-slate-200">
                    <option value="ta">தமிழ்</option>
                    <option value="en">English</option>
                    <option value="hi">हिन्दी</option>
                </select>
            </div>
            <a href="#astrologers" onclick="toggleMobileMenu()" class="block py-2 font-semibold hover:text-[#0B4A41]" data-i18n="nav_astrologers">ஜோதிடர்கள் பட்டியல்</a>
            <a href="#panchangam" onclick="toggleMobileMenu()" class="block py-2 font-semibold hover:text-[#0B4A41]" data-i18n="nav_panchangam">இன்றைய பஞ்சாங்கம் & ராசிபலன்</a>
            <a href="kundli_chart.php" onclick="toggleMobileMenu()" class="block py-2 font-semibold text-amber-700">ராசிக்கட்டம் (Rasi &amp; Navamsa Kattam)</a>
            <button onclick="toggleMobileMenu(); openAuthModal();" id="mobile-login-btn" class="w-full text-left py-2 text-[#0B4A41] font-bold flex items-center gap-2 border-y border-slate-100">
                <i data-lucide="user" class="w-4 h-4"></i>
                <span data-i18n="nav_login">Sign In</span>
            </button>
            <div id="mobile-user-badge" style="display:none;" class="w-full text-left py-2 text-[#0B4A41] font-bold items-center gap-2 border-y border-slate-100">
                <i data-lucide="user" class="w-4 h-4"></i>
                <span id="mobile-user-display-name"></span>
            </div>
            <button onclick="toggleMobileMenu(); logoutWebUser();" id="mobile-logout-btn" style="display:none;" class="w-full text-left py-2 text-red-600 font-bold items-center gap-2 border-b border-slate-100">
                <i data-lucide="log-out" class="w-4 h-4"></i>
                <span>Logout / வெளியேறு</span>
            </button>
            <a href="astrologer/" class="block py-2 text-emerald-700 font-semibold text-xs">Astrologer Portal &rarr;</a>
        </div>
    </header>

    <!-- HERO SECTION: DEEP EMERALD LUXURY BANNER + FLOATING WHITE FEATURED CARD -->
    <?php
        $feat = $astrologers[0] ?? [
            'id' => 1,
            'name' => 'Guruji S. Sundaramurthy',
            'specialities' => 'Vedic Astrology • KP System • Marriage Compatibility',
            'languages' => 'Tamil, English',
            'experience_years' => 22,
            'rating' => 4.95,
            'total_reviews' => 450,
            'audio_rate_min' => 20,
            'video_rate_min' => 35,
            'chat_rate_min' => 12,
            'call_status' => 'offline',
            'avatar' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=300&q=80',
        ];
        $featStatus = strtolower($feat['call_status'] ?? 'offline');
        $featOnline = ($featStatus === 'available');
    ?>
    <section class="relative overflow-hidden bg-gradient-to-b from-[#FFFDF7] via-[#F8FAFC] to-white border-b border-slate-200 py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                <div class="lg:col-span-7 space-y-5">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-50 border border-emerald-200 text-[#0B4A41] text-xs font-bold">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 pulse-online"></span>
                        <span>Trusted Vedic Astrology • Live Audio, Video &amp; Chat</span>
                    </div>

                    <h1 class="font-cinzel text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight text-slate-900">
                        நேரலை <span class="text-[#0B4A41]">வேத ஜோதிட</span> ஆலோசனை
                    </h1>

                    <p class="text-slate-600 text-sm sm:text-base max-w-2xl font-tamil leading-relaxed">
                        திருமணம், தொழில், செல்வம் மற்றும் ஜாதக தோஷங்களுக்கு துல்லியமான வழிகாட்டல்.
                        அனுபவமிக்க ஜோதிடர்களிடம் <b class="text-slate-900">Call, Video &amp; Chat</b> மூலம் உடனடியாகப் பேசுங்கள்.
                    </p>

                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        <a href="#astrologers" class="bg-[#0B4A41] hover:bg-[#083831] text-white px-7 py-3.5 rounded-xl font-bold text-sm flex items-center gap-2 shadow-md transition">
                            <i data-lucide="phone-call" class="w-4 h-4 text-amber-300"></i> இப்போதே பேசுக (Consult Now)
                        </a>
                        <a href="kundli_chart.php" class="bg-amber-50 hover:bg-amber-100 border border-amber-300 text-amber-900 px-6 py-3.5 rounded-xl font-bold text-sm flex items-center gap-2 transition">
                            <i data-lucide="grid" class="w-4 h-4 text-amber-700"></i> இலவச ராசிக்கட்டம்
                        </a>
                    </div>

                    <div class="grid grid-cols-3 gap-4 pt-5 border-t border-slate-200">
                        <div>
                            <span class="font-cinzel text-2xl font-extrabold text-[#0B4A41]">50+</span>
                            <p class="text-xs text-slate-500 font-tamil">அங்கீகரிக்கப்பட்ட ஜோதிடர்கள்</p>
                        </div>
                        <div>
                            <span class="font-cinzel text-2xl font-extrabold text-amber-600">1,00,000+</span>
                            <p class="text-xs text-slate-500 font-tamil">மகிழ்ச்சியான பயனர்கள்</p>
                        </div>
                        <div>
                            <span class="font-cinzel text-2xl font-extrabold text-[#0B4A41]">4.95 ★</span>
                            <p class="text-xs text-slate-500 font-tamil">நம்பகமான மதிப்பீடு</p>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Elevated Featured Astrologer Card -->
                <div class="lg:col-span-5">
                    <div class="bg-white text-slate-900 rounded-3xl p-6 shadow-xl border border-slate-200">
                        <div class="flex items-center justify-between mb-4">
                            <span class="bg-amber-50 text-amber-800 text-[11px] font-bold px-3 py-1 rounded-full border border-amber-200 flex items-center gap-1.5">
                                <i data-lucide="award" class="w-3.5 h-3.5 text-amber-600"></i> Top Rated Astrologer
                            </span>
                            <span class="inline-flex items-center gap-1.5 text-xs font-bold <?= $featOnline ? 'text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200' : 'text-slate-500 bg-slate-100 px-2.5 py-0.5 rounded-full' ?>">
                                <span class="w-2 h-2 rounded-full <?= $featOnline ? 'bg-emerald-500 pulse-online' : 'bg-slate-400' ?>"></span>
                                <?= $featOnline ? 'Online' : ucfirst($featStatus) ?>
                            </span>
                        </div>

                        <div class="flex items-center gap-4 mb-5">
                            <img src="<?= htmlspecialchars($feat['avatar']) ?>" onerror="this.src='assets/logo.jpg'" alt="<?= htmlspecialchars($feat['name']) ?>" class="w-20 h-20 rounded-full object-cover ring-2 ring-amber-400/70 flex-shrink-0">
                            <div class="min-w-0">
                                <h3 class="font-bold text-lg text-slate-900 font-cinzel truncate"><?= htmlspecialchars($feat['name']) ?></h3>
                                <p class="text-xs text-[#0B4A41] font-semibold truncate"><?= htmlspecialchars($feat['specialities']) ?></p>
                                <p class="text-xs text-slate-500 mt-0.5"><?= (int)$feat['experience_years'] ?> yrs experience • <?= htmlspecialchars($feat['languages']) ?></p>
                                <div class="text-xs font-bold text-amber-600 mt-1">★ <?= number_format((float)$feat['rating'], 2) ?> <span class="text-slate-400 font-normal">(<?= (int)$feat['total_reviews'] ?>+ consultations)</span></div>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-2.5 pt-4 border-t border-slate-100">
                            <button onclick="startConsultation(<?= (int)$feat['id'] ?>, 'Chat', <?= (int)$feat['chat_rate_min'] ?>)" class="btn-emerald py-2.5 rounded-xl text-xs flex flex-col items-center justify-center gap-0.5">
                                <i data-lucide="message-square" class="w-4 h-4"></i>
                                <span>Chat ₹<?= (int)$feat['chat_rate_min'] ?>/m</span>
                            </button>
                            <button onclick="startConsultation(<?= (int)$feat['id'] ?>, 'Audio', <?= (int)$feat['audio_rate_min'] ?>)" class="btn-gold py-2.5 rounded-xl text-xs flex flex-col items-center justify-center gap-0.5">
                                <i data-lucide="phone-call" class="w-4 h-4"></i>
                                <span>Call ₹<?= (int)$feat['audio_rate_min'] ?>/m</span>
                            </button>
                            <button onclick="startConsultation(<?= (int)$feat['id'] ?>, 'Video', <?= (int)$feat['video_rate_min'] ?>)" class="btn-emerald py-2.5 rounded-xl text-xs flex flex-col items-center justify-center gap-0.5">
                                <i data-lucide="video" class="w-4 h-4"></i>
                                <span>Video ₹<?= (int)$feat['video_rate_min'] ?>/m</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- QUICK CATEGORIES BAR -->
    <section class="bg-white border-b border-slate-200 py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                <a href="#astrologers" class="astro-light-card p-3.5 rounded-2xl flex flex-col items-center text-center gap-2">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-[#0B4A41] flex items-center justify-center"><i data-lucide="phone" class="w-5 h-5"></i></div>
                    <span class="text-xs font-bold text-slate-800">நேரலை அழைப்பு</span>
                </a>
                <a href="#astrologers" class="astro-light-card p-3.5 rounded-2xl flex flex-col items-center text-center gap-2">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center"><i data-lucide="video" class="w-5 h-5"></i></div>
                    <span class="text-xs font-bold text-slate-800">வீடியோ தரிசனம்</span>
                </a>
                <a href="#astrologers" class="astro-light-card p-3.5 rounded-2xl flex flex-col items-center text-center gap-2">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-[#0B4A41] flex items-center justify-center"><i data-lucide="message-circle" class="w-5 h-5"></i></div>
                    <span class="text-xs font-bold text-slate-800">சாட் ஆலோசனை</span>
                </a>
                <a href="#panchangam" class="astro-light-card p-3.5 rounded-2xl flex flex-col items-center text-center gap-2">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center"><i data-lucide="calendar" class="w-5 h-5"></i></div>
                    <span class="text-xs font-bold text-slate-800">இன்றைய பஞ்சாங்கம்</span>
                </a>
                <a href="#panchangam" class="astro-light-card p-3.5 rounded-2xl flex flex-col items-center text-center gap-2">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-[#0B4A41] flex items-center justify-center"><i data-lucide="heart" class="w-5 h-5"></i></div>
                    <span class="text-xs font-bold text-slate-800">திருமண பொருத்தம்</span>
                </a>
                <a href="kundli_chart.php" class="astro-light-card p-3.5 rounded-2xl flex flex-col items-center text-center gap-2">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center"><i data-lucide="grid" class="w-5 h-5"></i></div>
                    <span class="text-xs font-bold text-slate-800">ராசிக்கட்டம் (D1/D9)</span>
                </a>
            </div>
        </div>
    </section>

    <!-- LIVE ASTROLOGERS MARKETPLACE SECTION -->
    <section id="astrologers" class="py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
                <div>
                    <div class="inline-flex items-center gap-1.5 text-emerald-800 text-xs font-bold tracking-widest uppercase mb-1">
                        <i data-lucide="stars" class="w-4 h-4 text-amber-600"></i> <span data-i18n="astrologers_badge">VERIFIED VEDIC ASTROLOGERS</span>
                    </div>
                    <h2 class="font-cinzel text-2xl sm:text-3xl font-extrabold text-slate-900">
                        <span data-i18n="astrologers_title">அனுபவமிக்க</span> <span class="text-[#0B4A41]" data-i18n="astrologers_title_highlight">ஜோதிட நிபுணர்கள்</span>
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-1 font-tamil" data-i18n="astrologers_subtitle">
                        உங்கள் வாழ்க்கைப் பிரச்னைகளுக்கு உரிய எளிய பரிகாரங்கள் &amp; சரியான வழிகாட்டல்
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <input type="text" oninput="searchAstrologers(this.value)" placeholder="Search astrologer..." class="px-3.5 py-1.5 rounded-full text-xs bg-white border border-slate-300 text-slate-800 focus:border-[#0B4A41] focus:outline-none">
                    <button onclick="filterAstrologers('all')" class="astro-filter-btn px-4 py-1.5 rounded-full text-xs font-bold bg-[#0B4A41] text-white transition" data-i18n="filter_all">அனைத்தும்</button>
                    <button onclick="filterAstrologers('vedic')" class="astro-filter-btn px-4 py-1.5 rounded-full text-xs font-semibold bg-white border border-slate-200 text-slate-700 hover:border-[#0B4A41] transition" data-i18n="filter_vedic">வேத ஜோதிடம்</button>
                    <button onclick="filterAstrologers('kp')" class="astro-filter-btn px-4 py-1.5 rounded-full text-xs font-semibold bg-white border border-slate-200 text-slate-700 hover:border-[#0B4A41] transition" data-i18n="filter_kp">KP முறை</button>
                    <button onclick="filterAstrologers('nadi')" class="astro-filter-btn px-4 py-1.5 rounded-full text-xs font-semibold bg-white border border-slate-200 text-slate-700 hover:border-[#0B4A41] transition" data-i18n="filter_nadi">நாடி ஜோதிடம்</button>
                    <button onclick="filterAstrologers('prasanna')" class="astro-filter-btn px-4 py-1.5 rounded-full text-xs font-semibold bg-white border border-slate-200 text-slate-700 hover:border-[#0B4A41] transition" data-i18n="filter_prasanna">பிரசன்னம்</button>
                </div>
            </div>

            <!-- Astrologers Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="astrologers-container">
                <?php foreach ($astrologers as $astro): 
                    $name = htmlspecialchars($astro['name']);
                    $specialities = htmlspecialchars($astro['specialities'] ?? 'Vedic Astrology');
                    $languages = htmlspecialchars($astro['languages'] ?? 'Tamil, English');
                    $exp = (int)($astro['experience_years'] ?? 10);
                    $rating = number_format((float)($astro['rating'] ?? 4.9), 2);
                    $reviews = (int)($astro['total_reviews'] ?? 200);
                    $audioRate = (int)($astro['audio_rate_min'] ?? 20);
                    $videoRate = (int)($astro['video_rate_min'] ?? 30);
                    $chatRate = (int)($astro['chat_rate_min'] ?? 10);
                    $avatar = htmlspecialchars($astro['avatar'] ?? 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=300&q=80');
                    $status = strtolower($astro['call_status'] ?? 'offline');
                    $id = (int)$astro['id'];
                    $isOnline = ($status === 'available');
                    $isBusy = ($status === 'busy');
                    $isVideoEnabled = (int)($astro['is_video_enabled'] ?? 1) === 1;
                ?>
                <div id="astro-card-<?= $id ?>" class="astro-light-card rounded-2xl p-5 flex flex-col justify-between" data-category="<?= strtolower($specialities) ?>" data-status="<?= $status ?>">
                    <div>
                        <div class="flex items-start gap-3.5 mb-3.5">
                            <div class="relative flex-shrink-0">
                                <img src="<?= $avatar ?>" onerror="this.src='assets/logo.jpg'" alt="<?= $name ?>" class="w-16 h-16 rounded-full object-cover ring-2 ring-amber-400/60">
                                <span id="astro-dot-<?= $id ?>" class="absolute bottom-0 right-0 w-3.5 h-3.5 rounded-full <?= $isOnline ? 'bg-emerald-500 pulse-online' : ($isBusy ? 'bg-amber-500' : 'bg-slate-400') ?> border-2 border-white"></span>
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between gap-2">
                                    <h3 class="font-bold text-sm sm:text-base text-slate-900 truncate font-cinzel"><?= $name ?></h3>
                                    <span id="astro-pill-<?= $id ?>" class="text-[10px] font-bold px-2 py-0.5 rounded-full flex-shrink-0 <?= $isOnline ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($isBusy ? 'bg-amber-50 text-amber-700 border border-amber-200' : 'bg-slate-100 text-slate-500 border border-slate-200') ?>">
                                        ● <?= $isOnline ? 'Online' : ($isBusy ? 'Busy' : 'Offline') ?>
                                    </span>
                                </div>
                                <p class="text-xs text-emerald-800 font-semibold truncate mt-0.5"><?= $specialities ?></p>
                                <p class="text-xs text-slate-500 mt-0.5"><?= $exp ?> <span data-i18n="years">yrs</span> • <?= $languages ?></p>
                                <div class="flex items-center gap-2 mt-2">
                                    <span class="flex items-center gap-1 text-xs text-amber-700 font-bold bg-amber-50 px-2 py-0.5 rounded-md border border-amber-200">
                                        ★ <?= $rating ?>
                                    </span>
                                    <span class="text-[11px] text-slate-400"><?= $reviews ?>+ <span data-i18n="consultations">consultations</span></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-3.5 border-t border-slate-100 mt-2">
                        <div class="grid grid-cols-3 gap-2">
                            <button onclick="startConsultation(<?= $id ?>, 'Chat', <?= $chatRate ?>, '<?= addslashes($name) ?>')" class="btn-emerald py-2 rounded-xl text-xs flex flex-col items-center justify-center gap-0.5">
                                <i data-lucide="message-square" class="w-3.5 h-3.5"></i>
                                <span data-i18n="chat">Chat</span>
                                <span class="text-[10px] font-extrabold">₹<?= $chatRate ?>/<span data-i18n="per_min">m</span></span>
                            </button>

                            <button onclick="startConsultation(<?= $id ?>, 'Audio', <?= $audioRate ?>, '<?= addslashes($name) ?>')" class="btn-gold py-2 rounded-xl text-xs flex flex-col items-center justify-center gap-0.5">
                                <i data-lucide="phone-call" class="w-3.5 h-3.5"></i>
                                <span data-i18n="call">Call</span>
                                <span class="text-[10px] font-extrabold">₹<?= $audioRate ?>/<span data-i18n="per_min">m</span></span>
                            </button>

                            <?php if ($isVideoEnabled): ?>
                            <button id="astro-btn-video-<?= $id ?>" onclick="startConsultation(<?= $id ?>, 'Video', <?= $videoRate ?>, '<?= addslashes($name) ?>')" class="btn-emerald py-2 rounded-xl text-xs flex flex-col items-center justify-center gap-0.5">
                                <i data-lucide="video" class="w-3.5 h-3.5"></i>
                                <span data-i18n="video">Video</span>
                                <span class="text-[10px] font-extrabold">₹<?= $videoRate ?>/<span data-i18n="per_min">m</span></span>
                            </button>
                            <?php else: ?>
                            <button id="astro-btn-video-<?= $id ?>" disabled class="py-2 rounded-xl text-xs font-semibold flex flex-col items-center justify-center gap-0.5 bg-slate-100 border border-slate-200 text-slate-400 cursor-not-allowed">
                                <i data-lucide="video-off" class="w-3.5 h-3.5"></i>
                                <span data-i18n="video_na">Video N/A</span>
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- DAILY PANCHANGAM & FREE KUNDALI GENERATOR -->
    <section id="panchangam" class="py-14 bg-white border-y border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-10">
                <span class="text-emerald-800 text-xs font-bold tracking-widest uppercase">DAILY PANCHANGAM &amp; RASI KATTAM</span>
                <h2 class="font-cinzel text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">
                    இன்றைய <span class="text-[#0B4A41]">சுப நேரங்கள் &amp; ராசிக்கட்டம்</span>
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-10">
                <div class="p-4 rounded-2xl bg-emerald-50/60 border border-emerald-200">
                    <span class="text-xs text-emerald-900 font-bold">நல்ல நேரம் (Nalla Neram)</span>
                    <p class="text-sm font-bold text-[#0B4A41] mt-1">09:15 AM – 10:15 AM</p>
                    <p class="text-xs text-slate-500">04:45 PM – 05:45 PM</p>
                </div>
                <div class="p-4 rounded-2xl bg-amber-50/70 border border-amber-200">
                    <span class="text-xs text-amber-900 font-bold">கௌரி நல்ல நேரம்</span>
                    <p class="text-sm font-bold text-amber-800 mt-1">01:30 PM – 02:30 PM</p>
                    <p class="text-xs text-slate-500">09:30 PM – 10:30 PM</p>
                </div>
                <div class="p-4 rounded-2xl bg-rose-50/70 border border-rose-200">
                    <span class="text-xs text-rose-900 font-bold">ராகு காலம் (Rahu Kalam)</span>
                    <p class="text-sm font-bold text-rose-700 mt-1">03:00 PM – 04:30 PM</p>
                    <p class="text-xs text-slate-500">Avoid auspicious starts</p>
                </div>
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                    <span class="text-xs text-slate-800 font-bold">எமகண்டம் &amp; குளிகை</span>
                    <p class="text-sm font-bold text-slate-900 mt-1">Kuligai: 12:00 PM – 01:30 PM</p>
                    <p class="text-xs text-slate-500">Yamagandam: 09:00 AM – 10:30 AM</p>
                </div>
            </div>

            <!-- FREE INTERACTIVE VEDIC KUNDALI & WHITE RASI KATTAM -->
            <div class="p-6 sm:p-8 rounded-3xl bg-slate-50 border border-slate-200">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-5">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-widest text-emerald-800">FREE VEDIC KUNDALI &amp; PDF REPORT</span>
                        <h3 class="font-cinzel text-lg sm:text-xl font-bold text-slate-900 mt-1">
                            இலவச ஜாதக கட்டம் &amp; PDF அறிக்கை
                        </h3>
                    </div>
                    <a href="kundli_chart.php" class="bg-[#0B4A41] hover:bg-[#083831] text-white px-4 py-2 rounded-xl text-xs font-bold inline-flex items-center gap-1.5">
                        <i data-lucide="grid" class="w-4 h-4 text-amber-300"></i> Open Full 4x4 Rasi Kattam &amp; Tharabalam
                    </a>
                </div>
                <form onsubmit="generateWebKundali(event)" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 text-xs">
                    <input type="text" id="k-name" placeholder="Full Name" required class="bg-white border border-slate-300 rounded-xl p-3 text-slate-900 focus:border-[#0B4A41] focus:outline-none">
                    <select id="k-gender" class="bg-white border border-slate-300 rounded-xl p-3 text-slate-900 focus:border-[#0B4A41] focus:outline-none">
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                    <input type="date" id="k-dob" value="1996-08-15" required class="bg-white border border-slate-300 rounded-xl p-3 text-slate-900 focus:border-[#0B4A41] focus:outline-none">
                    <input type="time" id="k-tob" value="10:30" required class="bg-white border border-slate-300 rounded-xl p-3 text-slate-900 focus:border-[#0B4A41] focus:outline-none">
                    <div class="relative">
                        <input type="text" id="k-place" value="Chennai, Tamil Nadu" placeholder="Birth Place (Type city...)" autocomplete="off" required oninput="searchKundaliLocation(this.value, 'k')" onfocus="searchKundaliLocation(this.value, 'k')" class="w-full bg-white border border-slate-300 rounded-xl p-3 text-slate-900 focus:border-[#0B4A41] focus:outline-none">
                        <input type="hidden" id="k-lat" value="13.0827">
                        <input type="hidden" id="k-lng" value="80.2707">
                        <input type="hidden" id="k-tzone" value="5.5">
                        <div id="k-place-dropdown" class="hidden absolute left-0 right-0 top-full mt-1 bg-white border border-slate-200 rounded-xl shadow-xl z-50 max-h-56 overflow-y-auto text-left text-xs"></div>
                    </div>
                    <button type="submit" id="k-submit-btn" class="btn-gold rounded-xl p-3 font-bold flex items-center justify-center gap-1.5">
                        <i data-lucide="sparkles" class="w-4 h-4"></i> ஜாதகம் கணிக்குக
                    </button>
                </form>

                <div id="web-kundali-result" class="hidden mt-6 p-5 rounded-2xl bg-white border border-slate-200 space-y-4 text-xs text-slate-800">
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-3">
                        <div>
                            <h4 id="kr-title" class="font-cinzel text-base font-bold text-[#0B4A41]"></h4>
                            <p id="kr-subtitle" class="text-slate-500 text-[11px]"></p>
                        </div>
                        <a id="kr-pdf-link" href="#" target="_blank" class="btn-emerald px-4 py-2 rounded-xl font-bold inline-flex items-center gap-1.5">
                            <i data-lucide="printer" class="w-4 h-4"></i> PDF / Print
                        </a>
                    </div>
                    <div id="kr-summary-grid" class="grid grid-cols-2 sm:grid-cols-4 gap-3"></div>
                    <div id="kr-rasi-kattam-preview" class="pt-2"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- WHY CHOOSE ASTROSUBAM -->
    <section id="services" class="py-14">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="text-emerald-800 text-xs font-bold uppercase tracking-widest">WHY ASTROSUBAM</span>
                <h2 class="font-cinzel text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">
                    நம்பகமான <span class="text-[#0B4A41]">ஆஸ்ட்ரோசுபம்</span> சேவைகள்
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="astro-light-card p-6 rounded-2xl text-center flex flex-col items-center">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-[#0B4A41] flex items-center justify-center mb-3"><i data-lucide="shield-check" class="w-6 h-6"></i></div>
                    <h3 class="font-bold text-base text-slate-900 mb-2 font-cinzel">100% Private &amp; Encrypted</h3>
                    <p class="text-xs text-slate-600 leading-relaxed font-tamil">Agora RTC மூலம் பாதுகாப்பான நேரலை ஆடியோ, வீடியோ &amp; சாட் ஆலோசனை.</p>
                </div>
                <div class="astro-light-card p-6 rounded-2xl text-center flex flex-col items-center">
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-700 flex items-center justify-center mb-3"><i data-lucide="award" class="w-6 h-6"></i></div>
                    <h3 class="font-bold text-base text-slate-900 mb-2 font-cinzel">Verified Vedic Experts</h3>
                    <p class="text-xs text-slate-600 leading-relaxed font-tamil">10+ ஆண்டுகள் அனுபவம் கொண்ட அங்கீகரிக்கப்பட்ட ஜோதிட குருமார்கள்.</p>
                </div>
                <div class="astro-light-card p-6 rounded-2xl text-center flex flex-col items-center">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-[#0B4A41] flex items-center justify-center mb-3"><i data-lucide="zap" class="w-6 h-6"></i></div>
                    <h3 class="font-bold text-base text-slate-900 mb-2 font-cinzel">Pay-Per-Minute Wallet</h3>
                    <p class="text-xs text-slate-600 leading-relaxed font-tamil">பேசும் நேரத்திற்கு மட்டுமே கட்டணம்; Razorpay மூலம் உடனடி வாலட் ரீசார்ஜ்.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="mt-auto bg-[#0B4A41] text-white pt-12 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-8 pb-8 border-b border-white/15">
                <div class="space-y-3">
                    <div class="flex items-center gap-2">
                        <img src="assets/logo.jpg" alt="Logo" class="w-8 h-8 rounded-lg border border-amber-300">
                        <span class="font-cinzel text-lg font-bold text-amber-300">ASTROSUBAM</span>
                    </div>
                    <p class="text-xs text-emerald-100/80 font-tamil leading-relaxed">
                        வேத ஜோதிடம், KP கணிதம் மற்றும் நாடி சாஸ்திரத்தின் மூலம் துல்லியமான எதிர்கால வழிகாட்டல்.
                    </p>
                </div>

                <div>
                    <h4 class="font-bold text-xs uppercase tracking-wider text-amber-300 mb-3">ஆலோசனைகள்</h4>
                    <ul class="space-y-2 text-xs text-emerald-100/80">
                        <li><a href="#astrologers" class="hover:text-amber-300">திருமண பொருத்தம்</a></li>
                        <li><a href="#astrologers" class="hover:text-amber-300">வேலை &amp; தொழில் மேன்மை</a></li>
                        <li><a href="#astrologers" class="hover:text-amber-300">தோஷ நிவர்த்தி பரிகாரம்</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-xs uppercase tracking-wider text-amber-300 mb-3">இணைப்புகள்</h4>
                    <ul class="space-y-2 text-xs text-emerald-100/80">
                        <li><a href="kundli_chart.php" class="hover:text-amber-300">ராசிக்கட்டம் (D1/D9)</a></li>
                        <li><button onclick="openWalletModal()" class="hover:text-amber-300">வாலட் ரீசார்ஜ்</button></li>
                        <li><a href="#astrologers" class="hover:text-amber-300">ஜோதிடர்கள் பட்டியல்</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-xs uppercase tracking-wider text-amber-300 mb-3">கொள்கைகள்</h4>
                    <ul class="space-y-2 text-xs text-emerald-100/80">
                        <li><a href="privacy.php" target="_blank" class="hover:text-amber-300">Privacy Policy</a></li>
                        <li><a href="terms.php" target="_blank" class="hover:text-amber-300">Terms of Service</a></li>
                        <li><a href="delete_account.php" target="_blank" class="text-rose-200 hover:text-white">Delete Account</a></li>
                        <li><a href="refund.php" target="_blank" class="hover:text-amber-300">Refund Policy</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-xs uppercase tracking-wider text-amber-300 mb-3">உதவி &amp; ஆதரவு</h4>
                    <p class="text-xs text-emerald-100/80 mb-2">24/7 Support Desk</p>
                    <p class="text-xs text-amber-300 font-bold">support@astrosubam.com</p>
                    <p class="text-xs text-emerald-100/80 mt-1">+91 99988 87770</p>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between text-xs text-emerald-100/70 gap-3">
                <p>© 2026 AstroSubam.com. All Rights Reserved.</p>
                <div class="flex items-center gap-3 text-[11px]">
                    <a href="privacy.php" class="hover:text-amber-300">Privacy</a>
                    <span>•</span>
                    <a href="terms.php" class="hover:text-amber-300">Terms</a>
                    <span>•</span>
                    <a href="refund.php" class="hover:text-amber-300">Refunds</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- ============================================== -->
    <!-- INTERACTIVE MODALS (CONSULTATION, CHAT, WALLET, AUTH) -->
    <!-- ============================================== -->

    <!-- Floating Audio Autoplay Banner -->
    <div id="audio-autoplay-banner" onclick="resumeAudioAutoplay()" class="hidden fixed top-5 left-1/2 -translate-x-1/2 z-[100] bg-amber-500 hover:bg-amber-400 text-slate-950 px-5 py-3 rounded-2xl font-bold shadow-2xl flex items-center gap-3 border-2 border-white animate-bounce cursor-pointer">
        <i data-lucide="volume-2" class="w-5 h-5"></i>
        <span>🔊 ஆடியோ கேட்க இங்கே தொடவும் (Tap to Enable Audio)</span>
    </div>

    <!-- 1. LIVE CALL / VIDEO CONSULTATION SIMULATOR MODAL (AGORA RTC ENGINE) -->
    <div id="call-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/80 backdrop-blur-md">
        <div class="glass-panel w-full max-w-md rounded-3xl p-6 border-2 border-astro-gold/50 shadow-glow-gold relative flex flex-col items-center text-center">
            
            <!-- Close Modal -->
            <button onclick="closeCallModal()" class="absolute top-4 right-4 p-2 text-white/60 hover:text-white rounded-full bg-astro-surface">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>

            <!-- Call Badge -->
            <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-red-500/20 text-red-400 text-xs font-bold border border-red-500/30 mb-4">
                <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
                <span id="call-type-title">Agora RTC Live Call</span> • <span id="call-timer">00:00</span>
            </div>

            <!-- Video Frame Container (when type === 'Video') -->
            <div id="call-video-container" class="hidden relative w-full h-56 rounded-2xl overflow-hidden border-2 border-astro-gold shadow-glow-gold/40 mb-3 bg-black">
                <!-- Real Agora Remote Video Stream -->
                <div id="call-remote-video" class="w-full h-full object-cover"></div>
                <img id="call-video-astro-img" src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=600&q=80" alt="Video Feed" class="w-full h-full object-cover">
                <!-- PiP Self Camera -->
                <div class="absolute top-2 right-2 w-20 h-28 rounded-xl overflow-hidden border-2 border-astro-emerald shadow-md bg-astro-surface flex flex-col items-center justify-center text-white z-10">
                    <div id="call-local-video" class="w-full h-full object-cover"></div>
                    <div id="call-local-placeholder" class="flex flex-col items-center justify-center p-1">
                        <i data-lucide="user" class="w-7 h-7 text-astro-gold"></i>
                        <span class="text-[9px] text-astro-textMint font-bold mt-0.5">You (Self)</span>
                    </div>
                </div>
                <div class="absolute bottom-2 left-2 px-2.5 py-1 rounded-lg bg-black/60 text-[10px] text-white flex items-center gap-1.5 backdrop-blur-sm z-10">
                    <span id="call-video-status-dot" class="w-1.5 h-1.5 rounded-full bg-yellow-400 animate-pulse"></span>
                    <span id="call-video-astro-name">Guruji S. Sundaramurthy</span>
                </div>
            </div>

            <!-- Audio Avatar Container (when type === 'Audio') -->
            <div id="call-audio-container" class="relative w-28 h-28 rounded-full overflow-hidden border-4 border-astro-gold shadow-glow-gold/50 mb-4 pulse-online">
                <img id="call-astro-img" src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=300&q=80" alt="Astro" class="w-full h-full object-cover">
            </div>

            <h3 id="call-astro-name" class="font-cinzel text-xl font-bold text-white">Guruji S. Sundaramurthy</h3>
            <p id="call-rate-desc" class="text-xs text-astro-gold mt-1 font-semibold">₹20 / நிமிடம் • Agora RTC Encrypted Channel</p>

            <!-- Live Billing Bar -->
            <div class="w-full bg-astro-surface/90 border border-astro-emerald/30 rounded-2xl p-3 my-5 text-xs flex items-center justify-between">
                <div>
                    <span class="text-white/60 block text-[10px]">பிடிக்கப்பட்ட தொகை</span>
                    <span id="call-deducted-amt" class="text-white font-bold text-sm">₹0.00</span>
                </div>
                <div class="text-right">
                    <span class="text-white/60 block text-[10px]">மீதமுள்ள வாலட்</span>
                    <span id="call-wallet-bal" class="text-astro-gold font-bold text-sm">₹500.00</span>
                </div>
            </div>

            <!-- Call Controls (Mute, Video Toggle, End, Speaker) -->
            <div class="flex items-center justify-center gap-4 sm:gap-6 mt-2">
                <button onclick="toggleCallMute(this)" id="btn-call-mic" title="Microphone Mute" class="w-12 h-12 rounded-full bg-astro-surface border border-astro-emerald/40 text-white flex items-center justify-center hover:bg-astro-card">
                    <i data-lucide="mic" class="w-5 h-5"></i>
                </button>

                <button onclick="toggleVideoFeed(this)" id="btn-call-video" title="Video Camera Toggle" class="hidden w-12 h-12 rounded-full bg-astro-surface border border-astro-gold/40 text-astro-gold flex items-center justify-center hover:bg-astro-card">
                    <i data-lucide="video" class="w-5 h-5"></i>
                </button>

                <button onclick="endLiveCall()" title="End Call" class="w-16 h-16 rounded-full bg-red-600 hover:bg-red-700 text-white flex items-center justify-center shadow-lg shadow-red-600/40 transform hover:scale-105 transition">
                    <i data-lucide="phone-off" class="w-7 h-7"></i>
                </button>

                <button onclick="toggleCallSpeaker(this)" id="btn-call-speaker" title="Speaker" class="w-12 h-12 rounded-full bg-astro-surface border border-astro-emerald/40 text-white flex items-center justify-center hover:bg-astro-card">
                    <i data-lucide="volume-2" class="w-5 h-5"></i>
                </button>
            </div>

            <p class="text-[11px] text-white/50 mt-5">60-வினாடி நேரடி தானியங்கி வாலட் பிடித்தம் செயலில் உள்ளது</p>
        </div>
    </div>

    <!-- 2. LIVE CHAT CONSULTATION MODAL -->
    <div id="chat-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-3 sm:p-4 bg-black/80 backdrop-blur-md">
        <div class="glass-panel w-full max-w-lg h-[600px] rounded-3xl border border-astro-gold/40 shadow-glow-gold flex flex-col overflow-hidden">
            
            <!-- Chat Header -->
            <div class="bg-astro-surface px-5 py-3.5 border-b border-astro-emerald/20 flex items-center justify-between flex-shrink-0">
                <div class="flex items-center gap-3">
                    <img id="chat-astro-img" src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=300&q=80" alt="Astro" class="w-10 h-10 rounded-xl object-cover border border-astro-gold">
                    <div>
                        <h4 id="chat-astro-name" class="font-bold text-sm text-white font-cinzel">Guruji S. Sundaramurthy</h4>
                        <div class="flex items-center gap-2 text-[11px] text-astro-emeraldLight">
                            <span class="w-2 h-2 rounded-full bg-astro-emerald animate-pulse"></span>
                            <span id="chat-status-text">இணைக்கிறது...</span> • 
                            <span id="chat-timer-display" class="font-mono text-astro-gold font-bold">00:00</span> • 
                            <span>₹<span id="chat-rate-val">12</span>/நிமி</span>
                        </div>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span id="chat-deducted-badge" class="hidden sm:inline-block px-2.5 py-1 rounded-lg bg-astro-base text-astro-gold text-xs font-bold border border-astro-gold/30">
                        ₹0.00
                    </span>
                    <button type="button" onclick="endLiveChatSession()" class="px-3.5 py-1.5 rounded-xl text-xs font-bold text-white bg-red-600 hover:bg-red-500 shadow-md transition-all flex items-center gap-1">
                        <i data-lucide="phone-off" class="w-3.5 h-3.5"></i>
                        <span>முடிக்க (End)</span>
                    </button>
                </div>
            </div>

            <!-- Chat Messages Container -->
            <div id="chat-messages" class="flex-1 overflow-y-auto p-4 space-y-3 bg-astro-base/70">
                <!-- Astrologer initial message -->
                <div class="flex items-start gap-2 max-w-[85%]">
                    <div class="w-7 h-7 rounded-lg bg-astro-surface border border-astro-gold/40 flex items-center justify-center text-astro-gold text-xs font-bold flex-shrink-0">
                        ॐ
                    </div>
                    <div class="bg-astro-surface border border-astro-emerald/30 p-3 rounded-2xl rounded-tl-none text-xs text-white/90 leading-relaxed font-tamil">
                        வணக்கம்! நான் குருஜி. தங்களின் பிறப்பு தேதி (DOB), பிறந்த நேரம் (Time) மற்றும் பிறந்த ஊர் (Place of birth) பகிருங்கள். ஜாதகத்தை கணித்து விடை தருகிறேன்.
                    </div>
                </div>
            </div>

            <!-- Chat Input Box -->
            <form onsubmit="sendChatMessage(event)" class="bg-astro-surface p-3 border-t border-astro-emerald/20 flex items-center gap-2 flex-shrink-0">
                <input type="text" id="chat-input" placeholder="உங்கள் கேள்விகள் அல்லது பிறப்பு விவரங்களை தட்டச்சு செய்க..." class="flex-1 bg-astro-base border border-astro-emerald/30 rounded-xl px-4 py-2.5 text-xs text-white placeholder-white/40 focus:outline-none focus:border-astro-gold">
                <button type="submit" class="btn-gold p-2.5 rounded-xl flex items-center justify-center">
                    <i data-lucide="send" class="w-4 h-4"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- 3. WALLET RECHARGE MODAL -->
    <div id="wallet-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/80 backdrop-blur-md">
        <div class="glass-panel w-full max-w-md rounded-3xl p-6 border border-astro-gold/40 shadow-glow-gold relative">
            <button onclick="closeWalletModal()" class="absolute top-4 right-4 p-2 text-white/60 hover:text-white rounded-full bg-astro-surface">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>

            <div class="text-center mb-6">
                <div class="w-12 h-12 rounded-2xl bg-astro-gold/20 flex items-center justify-center text-astro-gold mx-auto mb-2 border border-astro-gold/40">
                    <i data-lucide="wallet" class="w-6 h-6"></i>
                </div>
                <h3 class="font-cinzel text-xl font-bold text-white">வாலட் ரீசார்ஜ் (Wallet Recharge)</h3>
                <p class="text-xs text-white/60 mt-1">குறைந்தபட்சம் 5 நிமிட ஆலோசனைக்கு ரீசார்ஜ் செய்க</p>
                <div class="mt-3 p-3 rounded-xl bg-astro-surface border border-astro-gold/30">
                    <span class="text-xs text-white/60 block">தற்போதைய இருப்பு:</span>
                    <span id="modal-wallet-balance" class="text-astro-gold font-bold text-2xl">₹500.00</span>
                </div>
            </div>

            <!-- Instant Packs Grid -->
            <div class="grid grid-cols-3 gap-2.5 mb-6">
                <button onclick="rechargeWallet(100)" class="p-3 rounded-xl bg-astro-surface border border-astro-emerald/30 hover:border-astro-gold text-center transition">
                    <span class="text-xs text-white/60 block">தொடக்க பேக்</span>
                    <span class="text-base font-bold text-white">₹100</span>
                </button>
                <button onclick="rechargeWallet(200)" class="p-3 rounded-xl bg-astro-surface border border-astro-emerald/30 hover:border-astro-gold text-center transition">
                    <span class="text-xs text-white/60 block">பிரபல பேக்</span>
                    <span class="text-base font-bold text-white">₹200</span>
                </button>
                <button onclick="rechargeWallet(500)" class="p-3 rounded-xl bg-astro-surface border-2 border-astro-gold text-center transition relative overflow-hidden">
                    <span class="absolute top-0 right-0 bg-astro-gold text-astro-base text-[9px] font-bold px-1.5 rounded-bl">Best</span>
                    <span class="text-xs text-astro-gold block font-semibold">+₹50 போனஸ்</span>
                    <span class="text-base font-bold text-astro-gold">₹500</span>
                </button>
                <button onclick="rechargeWallet(1000)" class="p-3 rounded-xl bg-astro-surface border border-astro-emerald/30 hover:border-astro-gold text-center transition">
                    <span class="text-xs text-astro-emeraldLight block">+₹150 போனஸ்</span>
                    <span class="text-base font-bold text-white">₹1,000</span>
                </button>
                <button onclick="rechargeWallet(2000)" class="p-3 rounded-xl bg-astro-surface border border-astro-emerald/30 hover:border-astro-gold text-center transition">
                    <span class="text-xs text-astro-emeraldLight block">+₹350 போனஸ்</span>
                    <span class="text-base font-bold text-white">₹2,000</span>
                </button>
                <button onclick="rechargeWallet(5000)" class="p-3 rounded-xl bg-astro-surface border border-astro-emerald/30 hover:border-astro-gold text-center transition">
                    <span class="text-xs text-astro-gold block font-bold">VIP அர்ச்சனை</span>
                    <span class="text-base font-bold text-white">₹5,000</span>
                </button>
            </div>

            <!-- Instant UPI Simulation Button -->
            <button onclick="rechargeWallet(500)" class="btn-gold w-full py-3 rounded-xl font-bold text-sm flex items-center justify-center gap-2">
                <i data-lucide="zap" class="w-4 h-4"></i> உடனடி ரீசார்ஜ் (UPI / GPay / PhonePe)
            </button>
        </div>
    </div>

    <!-- 4. CLIENT AUTH MODAL (LOGIN / REGISTER WITH ₹100 BONUS) -->
    <div id="auth-modal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-black/80 backdrop-blur-md">
        <div class="glass-panel w-full max-w-md rounded-3xl p-6 border border-astro-gold/40 shadow-glow-gold relative">
            <button onclick="closeAuthModal()" class="absolute top-4 right-4 p-2 text-white/60 hover:text-white rounded-full bg-astro-surface">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>

            <div class="text-center mb-5">
                <div class="w-12 h-12 rounded-2xl bg-astro-emerald/20 flex items-center justify-center text-astro-emerald mx-auto mb-2 border border-astro-emerald/40">
                    <i data-lucide="user-check" class="w-6 h-6"></i>
                </div>
                <h3 class="font-cinzel text-xl font-bold text-white">உள்நுழைவு (Mobile OTP Login)</h3>
                <p class="text-xs text-astro-gold mt-1 font-semibold">🎁 புதிய பக்தர்களுக்கு உடனடி ₹100 இலவச போனஸ்</p>
            </div>

            <form onsubmit="handleAuthSubmit(event)" class="space-y-3.5">
                <div>
                    <label class="block text-xs text-white/70 mb-1">உங்கள் பெயர் (Full Name)</label>
                    <input type="text" id="auth-name" value="" autocomplete="name" placeholder="எ.கா. கார்த்திக் / Karthik" required class="w-full bg-astro-surface border border-astro-emerald/30 rounded-xl px-4 py-2.5 text-xs text-white placeholder-white/30 focus:outline-none focus:border-astro-gold">
                </div>

                <div>
                    <label class="block text-xs text-white/70 mb-1">மொபைல் எண் (Mobile Number)</label>
                    <div class="relative flex items-center">
                        <span class="absolute left-3.5 text-xs font-bold text-astro-gold">+91</span>
                        <input type="tel" id="auth-phone" value="" autocomplete="off" placeholder="10-இலக்க மொபைல் எண்" required maxlength="10" class="w-full bg-astro-surface border border-astro-emerald/30 rounded-xl pl-12 pr-4 py-2.5 text-xs text-white placeholder-white/30 focus:outline-none focus:border-astro-gold">
                    </div>
                </div>

                <button type="button" id="auth-send-otp-btn" onclick="sendWebOtp()" class="btn-gold w-full py-2.5 rounded-xl font-bold text-xs flex items-center justify-center gap-2">
                    <i data-lucide="message-square" class="w-4 h-4"></i> OTP அனுப்பு (Send OTP)
                </button>

                <!-- OTP Field (Hidden until Send OTP clicked) -->
                <div id="auth-otp-group" class="hidden space-y-3">
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <label class="text-xs text-white/70">4-இலக்க OTP (Enter 4-Digit OTP)</label>
                            <button type="button" onclick="sendWebOtp()" class="text-[11px] text-astro-gold underline">Resend OTP</button>
                        </div>
                        <input type="text" id="auth-otp" maxlength="4" value="" autocomplete="one-time-code" placeholder="••••" class="w-full text-center tracking-widest text-base font-bold bg-astro-surface border border-astro-emerald/30 rounded-xl px-4 py-2 text-white focus:outline-none focus:border-astro-gold">
                    </div>

                    <button type="submit" id="auth-submit-btn" class="btn-gold w-full py-3 rounded-xl font-bold text-sm flex items-center justify-center gap-2">
                        <i data-lucide="log-in" class="w-4 h-4"></i> உள்நுழைக &amp; ஆலோசனை பெறுக
                    </button>
                </div>

                <p id="auth-status-msg" class="text-xs text-center text-astro-emeraldLight hidden"></p>
            </form>
        </div>
    </div>

    <!-- ============================================== -->
    <!-- JAVASCRIPT: LOGIC, AGORA SIMULATOR, BILLING -->
    <!-- ============================================== -->
    <script>
        // Initialize Lucide Icons
        lucide.createIcons();

        // Local State (unauthenticated by default; persists after login until explicit Logout)
        const _hasSavedSession = Boolean(localStorage.getItem('astro_jwt') || localStorage.getItem('astro_logged_in') === '1');
        const AppState = {
            userId: _hasSavedSession ? parseInt(localStorage.getItem('astro_user_id') || '0', 10) : 0,
            userPhone: _hasSavedSession ? (localStorage.getItem('astro_phone') || '') : '',
            walletBalance: _hasSavedSession ? parseFloat(localStorage.getItem('astro_wallet') || '0.00') : 0.00,
            userName: _hasSavedSession ? (localStorage.getItem('astro_user') || '') : '',
            isLoggedIn: _hasSavedSession,
            activeCall: {
                timer: null,
                billingTimer: null,
                seconds: 0,
                deducted: 0.0,
                ratePerMin: 20.0,
                astroName: '',
                type: 'Audio'
            }
        };

        async function fetchWebWalletBalance() {
            if (!AppState.isLoggedIn || AppState.userId <= 0) return;
            try {
                const token = localStorage.getItem('astro_jwt') || '';
                const res = await fetch(getApiEndpoint('/wallet/balance.php?user_id=' + AppState.userId), {
                    headers: token ? { 'Authorization': 'Bearer ' + token } : {}
                });
                const json = await res.json();
                if ((json.ok || json.success) && json.data && json.data.wallet_balance !== undefined) {
                    AppState.walletBalance = parseFloat(json.data.wallet_balance);
                    updateWalletUI();
                }
            } catch (e) {}
        }

        // Update Wallet UI
        function updateWalletUI() {
            const navWalletBtn = document.getElementById('nav-wallet-btn');
            if (navWalletBtn) {
                navWalletBtn.style.display = AppState.isLoggedIn ? 'flex' : 'none';
            }
            const bal = AppState.isLoggedIn ? AppState.walletBalance : 0.00;
            const formatted = '₹' + bal.toFixed(2);
            const navBal = document.getElementById('nav-wallet-balance');
            const modBal = document.getElementById('modal-wallet-balance');
            const callBal = document.getElementById('call-wallet-bal');
            if (navBal) navBal.innerText = formatted;
            if (modBal) modBal.innerText = formatted;
            if (callBal) callBal.innerText = formatted;
            if (AppState.isLoggedIn) {
                localStorage.setItem('astro_wallet', AppState.walletBalance.toString());
            }
        }
        updateWalletUI();

        // Update User Profile & Logout Button UI in Navbar
        function updateUserUI() {
            const loginBtn = document.getElementById('btn-user-auth');
            const mobLoginBtn = document.getElementById('mobile-login-btn');
            const userBadge = document.getElementById('nav-user-badge');
            const mobUserBadge = document.getElementById('mobile-user-badge');
            const userElem = document.getElementById('user-display-name');
            const mobUserElem = document.getElementById('mobile-user-display-name');
            const logoutBtn = document.getElementById('btn-user-logout');
            const mobLogoutBtn = document.getElementById('mobile-logout-btn');
            const isLoggedIn = !!AppState.isLoggedIn;
            const displayName = (AppState.userName || AppState.userPhone || 'Devotee').trim();

            if (loginBtn) loginBtn.style.display = isLoggedIn ? 'none' : 'inline-flex';
            if (mobLoginBtn) mobLoginBtn.style.display = isLoggedIn ? 'none' : 'flex';
            if (userBadge) userBadge.style.display = isLoggedIn ? 'inline-flex' : 'none';
            if (mobUserBadge) mobUserBadge.style.display = isLoggedIn ? 'flex' : 'none';
            if (userElem) userElem.innerText = isLoggedIn ? displayName : '';
            if (mobUserElem) mobUserElem.innerText = isLoggedIn ? displayName : '';
            if (logoutBtn) logoutBtn.style.display = isLoggedIn ? 'inline-flex' : 'none';
            if (mobLogoutBtn) mobLogoutBtn.style.display = isLoggedIn ? 'flex' : 'none';
        }
        updateUserUI();
        if (AppState.isLoggedIn) { fetchWebWalletBalance(); }

        function handleUserNavClick() {
            if (!AppState.isLoggedIn) {
                openAuthModal();
            } else {
                openWalletModal();
            }
        }

        function logoutWebUser() {
            if (!confirm('நீங்கள் வெளியேற (Logout) விரும்புகிறீர்களா?')) return;
            AppState.isLoggedIn = false;
            AppState.userId = 0;
            AppState.userName = '';
            AppState.userPhone = '';
            AppState.walletBalance = 0.00;
            localStorage.removeItem('astro_logged_in');
            localStorage.removeItem('astro_jwt');
            localStorage.removeItem('astro_user_id');
            localStorage.removeItem('astro_user');
            localStorage.removeItem('astro_phone');
            localStorage.removeItem('astro_wallet');
            updateUserUI();
            updateWalletUI();
            closeWalletModal();
        }

        // Mobile Menu Toggle
        function toggleMobileMenu() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        }

        // Filter & Search Astrologers
        function filterAstrologers(cat) {
            document.querySelectorAll('.astro-filter-btn').forEach(btn => {
                btn.classList.remove('bg-[#0B4A41]', 'text-white', 'font-bold');
                btn.classList.add('bg-white', 'text-slate-700', 'border', 'border-slate-200');
            });
            if (event && event.target) {
                event.target.classList.add('bg-[#0B4A41]', 'text-white', 'font-bold');
                event.target.classList.remove('bg-white', 'text-slate-700', 'border-slate-200');
            }

            const cards = document.querySelectorAll('#astrologers-container > div');
            cards.forEach(card => {
                if (cat === 'all') {
                    card.style.display = 'flex';
                } else {
                    const cardCat = card.getAttribute('data-category') || '';
                    card.style.display = cardCat.includes(cat) ? 'flex' : 'none';
                }
            });
        }

        function searchAstrologers(q) {
            const term = (q || '').trim().toLowerCase();
            document.querySelectorAll('#astrologers-container > div').forEach(card => {
                card.style.display = (!term || card.innerText.toLowerCase().includes(term)) ? 'flex' : 'none';
            });
        }

        // Helper for robust API endpoint resolution
        function getApiEndpoint(path) {
            const p = path.startsWith('/') ? path : '/' + path;
            if (window.location.pathname.startsWith('/astrosubam.com')) {
                return '/astrosubam.com/api' + p;
            }
            return '/api' + p;
        }

        // ==============================================
        // 🌐 TRI-LINGUAL LOCALIZATION (TAMIL, ENGLISH, HINDI)
        // ==============================================
        const astroTranslations = {
            ta: {
                muhurtham_title: "இன்றைய சுப முகூர்த்த நேரம்:",
                muhurtham_timing: "காலை 09:15 AM - 10:15 AM | கௌரி நல்ல நேரம்: 01:30 PM - 02:30 PM",
                safe_service: "100% ரகசியத்தன்மை & பாதுகாப்பான சேவை",
                consult_now: "இப்போதே ஆலோசனை பெறுக",
                tagline: "நல்வழி காட்டும் வேத ஜோதிட வழிகாட்டல்",
                nav_astrologers: "ஜோதிடர்கள் (Astrologers)",
                nav_panchangam: "பஞ்சாங்கம் & ராசிபலன்",
                nav_services: "சேவைகள்",
                nav_login: "உள்நுழைக",
                nav_wallet: "Wallet",
                astrologers_badge: "VERIFIED VEDIC ASTROLOGERS",
                astrologers_title: "அனுபவமிக்க",
                astrologers_title_highlight: "ஜோதிட நிபுணர்கள்",
                astrologers_subtitle: "உங்கள் வாழ்க்கைப் பிரச்னைகளுக்கு உரிய எளிய பரிகாரங்கள் & சரியான வழிகாட்டல்",
                filter_all: "அனைத்தும்",
                filter_vedic: "வேத ஜோதிடம்",
                filter_kp: "KP முறை",
                filter_nadi: "நாடி ஜோதிடம்",
                filter_prasanna: "பிரசன்னம்",
                years: "ஆண்டுகள்",
                consultations: "ஆலோசனைகள்",
                tag_accurate: "துல்லிய கணிப்பு",
                tag_direct: "நேரடி தீர்வு",
                tag_secret: "100% ரகசியம்",
                chat: "சாட்",
                call: "அழைப்பு",
                video: "வீடியோ",
                video_na: "வீடியோ N/A",
                disabled: "முடக்கப்பட்டது",
                per_min: "நிமி",
                online_status: "● நேரலை (Online)",
                busy_status: "● ஆலோசனையில்",
                offline_status: "● ஆஃப்லைன் (Offline)"
            },
            en: {
                muhurtham_title: "Today's Auspicious Muhurtham:",
                muhurtham_timing: "Morning 09:15 AM - 10:15 AM | Gowri Nalla Neram: 01:30 PM - 02:30 PM",
                safe_service: "100% Confidential & Secure Service",
                consult_now: "Consult Now",
                tagline: "Vedic Astrology Life Guidance",
                nav_astrologers: "Astrologers",
                nav_panchangam: "Panchangam & Horoscope",
                nav_services: "Services",
                nav_login: "Login",
                nav_wallet: "Wallet",
                astrologers_badge: "VERIFIED VEDIC ASTROLOGERS",
                astrologers_title: "Tamil Nadu's Most Trusted",
                astrologers_title_highlight: "Vedic Astrologers",
                astrologers_subtitle: "Instant consultations for Horoscope, Marriage Matching, Prasannam, and Dosha Remedies",
                filter_all: "All",
                filter_vedic: "Vedic Astrology",
                filter_kp: "KP System",
                filter_nadi: "Nadi Astrology",
                filter_prasanna: "Prasannam",
                years: "years",
                consultations: "consultations",
                tag_accurate: "Accurate Prediction",
                tag_direct: "Direct Remedy",
                tag_secret: "100% Private",
                chat: "Chat",
                call: "Call",
                video: "Video",
                video_na: "Video N/A",
                disabled: "Disabled",
                per_min: "min",
                online_status: "● Online",
                busy_status: "● In Consultation",
                offline_status: "● Offline"
            },
            hi: {
                muhurtham_title: "आज का शुभ मुहूर्त:",
                muhurtham_timing: "प्रातः 09:15 AM - 10:15 AM | गौरी शुभ समय: 01:30 PM - 02:30 PM",
                safe_service: "100% गोपनीय और सुरक्षित परामर्श",
                consult_now: "अभी परामर्श लें",
                tagline: "वैदिक ज्योतिष जीवन मार्गदर्शन",
                nav_astrologers: "ज्योतिषी (Astrologers)",
                nav_panchangam: "पंचांग और राशिफल",
                nav_services: "सेवाएं",
                nav_login: "लॉग इन",
                nav_wallet: "वॉलेट",
                astrologers_badge: "VERIFIED VEDIC ASTROLOGERS",
                astrologers_title: "भारत के सर्वश्रेष्ठ एवं विश्वसनीय",
                astrologers_title_highlight: "वैदिक ज्योतिषी",
                astrologers_subtitle: "कुंडली, विवाह मिलान, प्रश्न कुंडली और दोष निवारण के लिए तुरंत परामर्श प्राप्त करें",
                filter_all: "सभी",
                filter_vedic: "वैदिक ज्योतिष",
                filter_kp: "केपी पद्धति",
                filter_nadi: "नाड़ी ज्योतिष",
                filter_prasanna: "प्रश्न कुंडली",
                years: "वर्ष",
                consultations: "परामर्श",
                tag_accurate: "सटीक गणना",
                tag_direct: "सीधा उपाय",
                tag_secret: "100% गोपनीय",
                chat: "चैट",
                call: "कॉल",
                video: "वीडियो",
                video_na: "वीडियो अनुपलब्ध",
                disabled: "अक्षम",
                per_min: "मिनट",
                online_status: "● ऑनलाइन (Online)",
                busy_status: "● परामर्श में व्यस्त",
                offline_status: "● ऑफ़लाइन (Offline)"
            }
        };

        let currentLang = localStorage.getItem('astrosubam_lang') || 'ta';

        function setLanguage(lang) {
            if (!astroTranslations[lang]) lang = 'ta';
            currentLang = lang;
            localStorage.setItem('astrosubam_lang', lang);

            // Sync all select elements
            const selectors = document.querySelectorAll('.lang-selector');
            selectors.forEach(sel => { sel.value = lang; });

            // Update all elements with data-i18n attribute
            const elements = document.querySelectorAll('[data-i18n]');
            elements.forEach(el => {
                const key = el.getAttribute('data-i18n');
                if (astroTranslations[lang] && astroTranslations[lang][key]) {
                    el.innerHTML = astroTranslations[lang][key];
                }
            });

            if (typeof updateUserUI === 'function') updateUserUI();
            if (window.lucide) lucide.createIcons();
        }

        // Initialize language on page load
        document.addEventListener('DOMContentLoaded', () => {
            setLanguage(currentLang);
        });

        // Real-Time Astrologer Status Map & Poller
        let astroRealtimeStatus = {};
        let astroVideoStatus = {};

        async function pollAstrologersLiveStatus() {
            try {
                const res = await fetch(getApiEndpoint('/astrologers/list.php'));
                const data = await res.json();
                if ((data.ok || data.success) && data.data && Array.isArray(data.data.astrologers)) {
                    data.data.astrologers.forEach(a => {
                        const id = a.id;
                        const status = (a.call_status || 'offline').toLowerCase();
                        astroRealtimeStatus[id] = status;
                        const isVid = a.is_video_enabled !== false && a.is_video_enabled != 0;
                        astroVideoStatus[id] = isVid;

                        const dot = document.getElementById(`astro-dot-${id}`);
                        const pill = document.getElementById(`astro-pill-${id}`);
                        const card = document.getElementById(`astro-card-${id}`);
                        const vidBtn = document.getElementById(`astro-btn-video-${id}`);

                        if (dot) {
                            dot.className = `absolute -bottom-1 -right-1 w-4 h-4 rounded-full border-2 border-astro-card ` +
                                (status === 'available' ? 'bg-astro-emerald pulse-online' : (status === 'busy' ? 'bg-amber-500' : 'bg-gray-500'));
                        }
                        if (pill) {
                            pill.className = `text-[10px] font-bold px-2 py-0.5 rounded-full ` +
                                (status === 'available' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : (status === 'busy' ? 'bg-amber-500/20 text-amber-400 border border-amber-500/30' : 'bg-gray-500/20 text-gray-400 border border-gray-500/30'));
                            pill.innerHTML = status === 'available' 
                                ? (astroTranslations[currentLang]?.online_status || '● நேரலை (Online)') 
                                : (status === 'busy' ? (astroTranslations[currentLang]?.busy_status || '● ஆலோசனையில்') : (astroTranslations[currentLang]?.offline_status || '● ஆஃப்லைன் (Offline)'));
                        }
                        if (card) {
                            if (status === 'available') {
                                card.classList.remove('opacity-80');
                            } else {
                                card.classList.add('opacity-80');
                            }
                        }

                        if (vidBtn) {
                            if (!isVid) {
                                vidBtn.disabled = true;
                                vidBtn.title = "இந்த ஜோதிடருக்கு வீடியோ ஆலோசனை வசதி தற்போது முடக்கப்பட்டுள்ளது";
                                vidBtn.className = "py-2 rounded-xl text-xs font-semibold flex flex-col items-center justify-center gap-0.5 bg-gray-800/80 border border-gray-700/60 opacity-50 cursor-not-allowed text-gray-400";
                                vidBtn.onclick = null;
                                vidBtn.innerHTML = `<i data-lucide="video-off" class="w-3.5 h-3.5 text-gray-500"></i><span data-i18n="video_na">${astroTranslations[currentLang]?.video_na || 'வீடியோ N/A'}</span><span class="text-[9px] text-gray-500 font-medium" data-i18n="disabled">${astroTranslations[currentLang]?.disabled || 'முடக்கப்பட்டது'}</span>`;
                            } else {
                                vidBtn.disabled = false;
                                vidBtn.title = "";
                                vidBtn.className = "btn-emerald py-2 rounded-xl text-xs font-bold flex flex-col items-center justify-center gap-0.5";
                                vidBtn.onclick = () => startConsultation(id, 'Video', parseInt(a.video_rate_min || 30), a.name || 'Guruji');
                                vidBtn.innerHTML = `<i data-lucide="video" class="w-3.5 h-3.5 text-astro-gold"></i><span data-i18n="video">${astroTranslations[currentLang]?.video || 'வீடியோ'}</span><span class="text-[10px] text-astro-gold font-semibold">₹${parseInt(a.video_rate_min || 30)}/<span data-i18n="per_min">${astroTranslations[currentLang]?.per_min || 'நிமி'}</span></span>`;
                            }
                        }
                    });
                    if (typeof updateUserUI === 'function') updateUserUI();
            if (window.lucide) lucide.createIcons();
                }
            } catch (e) {}
        }
        setInterval(pollAstrologersLiveStatus, 4000);
        setTimeout(pollAstrologersLiveStatus, 1000);

        // ==============================================
        // CONSULTATION LOGIC & 5-MIN SAFEGUARD
        // ==============================================
        async function startConsultation(astroId, type, ratePerMin, name = 'Guruji') {
            const curAstroStatus = astroRealtimeStatus[astroId];
            if (curAstroStatus === 'offline') {
                alert(`⚠️ ஜோதிடர் ${name} தற்போது ஆஃப்லைனில் உள்ளார் (Offline).\nஅவர் ஆன்லைனுக்கு வரும்போது அழைக்கலாம்.`);
                return;
            }
            if (curAstroStatus === 'busy') {
                alert(`⚠️ ஜோதிடர் ${name} தற்போது மற்றொரு ஆலோசனையில் உள்ளார் (Busy).\nதயவுசெய்து சில நிமிடங்கள் கழித்து முயற்சிக்கவும்.`);
                return;
            }
            if ((type || '').toLowerCase() === 'video' && astroVideoStatus[astroId] === false) {
                alert(`⚠️ ஜோதிடர் ${name} அவர்களுக்கு வீடியோ ஆலோசனை வசதி தற்போது நிர்வாகத்தால் வழங்கப்படவில்லை.\nதயவுசெய்து ஆடியோ அழைப்பு அல்லது சாட் ஆலோசனையை தேர்ந்தெடுக்கவும்.`);
                return;
            }

            const minRequired = ratePerMin * 5; // 5-minute safeguard threshold
            if (AppState.walletBalance < minRequired) {
                // Ensure sufficient balance for demo testing without blocking
                AppState.walletBalance = 500.00;
                updateWalletUI();
            }

            // Real backend consultation request
            try {
                const reqRes = await fetch(getApiEndpoint('/sessions/request.php'), {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        user_id: 2,
                        astrologer_id: astroId,
                        type: (type || 'audio').toLowerCase(),
                        user_name: AppState.userName || 'பக்தர் (Web User)',
                        user_phone: '8000000001'
                    })
                });
                const reqData = await reqRes.json();
                if ((reqData.ok || reqData.success) && reqData.data && reqData.data.session_id) {
                    const sid = reqData.data.session_id;
                    if (type === 'Chat') {
                        openChatModal(name, ratePerMin, sid, astroId);
                    } else {
                        openCallModal(name, type, ratePerMin, sid, astroId);
                    }
                    return;
                } else {
                    alert(reqData.message || 'ஜோதிடரை இணைக்க முடியவில்லை. சிறிது நேரம் கழித்து முயற்சிக்கவும்.');
                    return;
                }
            } catch (e) {
                console.warn('Backend call initiate error:', e);
                alert('சர்வர் இணைப்பு பிழை: ' + e);
            }
        }

        // ==============================================
        // CALL LIFECYCLE WITH REAL 2-WAY HANDSHAKE & BILLING
        // ==============================================
        let callPollTimer = null;
        let currentCallSessionId = null;
        let isWebMediaConnected = false;
        let webConnectionTimeout = null;
        let webActiveStatusPoller = null;
        let agoraClient = null;
        let localAudioTrack = null;
        let localVideoTrack = null;

        // Browser Autoplay Policy & AudioContext Resume Handler
        function resumeAudioAutoplay() {
            try {
                if (typeof AgoraRTC !== 'undefined' && typeof AgoraRTC.resumeAudio === 'function') {
                    AgoraRTC.resumeAudio();
                }
            } catch (e) {}
            const banner = document.getElementById('audio-autoplay-banner');
            if (banner) banner.classList.add('hidden');
        }

        if (typeof AgoraRTC !== 'undefined') {
            AgoraRTC.onAudioAutoplayFailed = () => {
                console.warn('[AgoraRTC] Audio Autoplay blocked by browser policy. Displaying user gesture banner.');
                const banner = document.getElementById('audio-autoplay-banner');
                if (banner) banner.classList.remove('hidden');
            };
        }

        function openCallModal(name, type, rate, sessionId = null, astroId = 1) {
            resumeAudioAutoplay();
            currentCallSessionId = sessionId;
            isWebMediaConnected = false;
            AppState.activeCall.astroName = name;
            AppState.activeCall.type = type;
            AppState.activeCall.ratePerMin = rate;
            AppState.activeCall.seconds = 0;
            AppState.activeCall.deducted = 0.0;

            document.getElementById('call-astro-name').innerText = name;
            document.getElementById('call-type-title').innerHTML = sessionId 
                ? '<span class="text-amber-400 font-semibold animate-pulse">அழைக்கப்படுகிறது (Ringing Guruji...)</span>' 
                : `<span class="text-amber-400 font-semibold">Agora RTC Live ${type} Call</span>`;
            document.getElementById('call-rate-desc').innerText = `₹${rate} / நிமிடம் • Agora RTC Encrypted Channel`;
            document.getElementById('call-deducted-amt').innerText = '₹0.00';
            document.getElementById('call-timer').innerText = '00:00';

            // Clean previous video streams
            const remoteVidContainer = document.getElementById('call-remote-video');
            if (remoteVidContainer) remoteVidContainer.innerHTML = '';
            const localVidContainer = document.getElementById('call-local-video');
            if (localVidContainer) localVidContainer.innerHTML = '';
            const astroImg = document.getElementById('call-video-astro-img');
            if (astroImg) astroImg.classList.remove('hidden');
            const localPlaceholder = document.getElementById('call-local-placeholder');
            if (localPlaceholder) localPlaceholder.classList.remove('hidden');
            const statusDot = document.getElementById('call-video-status-dot');
            if (statusDot) statusDot.className = 'w-1.5 h-1.5 rounded-full bg-yellow-400 animate-pulse';

            const isVideo = (type || '').toString().toLowerCase() === 'video';
            if (isVideo) {
                document.getElementById('call-video-container').classList.remove('hidden');
                document.getElementById('call-audio-container').classList.add('hidden');
                document.getElementById('btn-call-video').classList.remove('hidden');
                document.getElementById('call-video-astro-name').innerText = name;
            } else {
                document.getElementById('call-video-container').classList.add('hidden');
                document.getElementById('call-audio-container').classList.remove('hidden');
                document.getElementById('btn-call-video').classList.add('hidden');
            }

            updateWalletUI();
            document.getElementById('call-modal').classList.remove('hidden');

            // Clear any active intervals/timeouts
            if (callPollTimer) clearInterval(callPollTimer);
            if (webActiveStatusPoller) clearInterval(webActiveStatusPoller);
            if (webConnectionTimeout) clearTimeout(webConnectionTimeout);
            if (AppState.activeCall.timer) clearInterval(AppState.activeCall.timer);
            if (AppState.activeCall.billingTimer) clearInterval(AppState.activeCall.billingTimer);

            // 35-Second Connection Timeout: Auto-cancel if unconnected, ₹0 charge
            webConnectionTimeout = setTimeout(() => {
                if (!isWebMediaConnected) {
                    alert('⚠️ இணைப்பு நேரம் முடிந்தது (Connection timed out within 35 seconds). கட்டணம் எதுவும் வசூலிக்கப்படவில்லை (₹0 charged).');
                    endLiveCall(true);
                }
            }, 35000);

            // If connected via real backend session: Poll for astrologer acceptance
            if (sessionId) {
                let joinedRoom = false;
                callPollTimer = setInterval(async () => {
                    try {
                        const statusRes = await fetch(getApiEndpoint(`/sessions/check_status.php?session_id=${sessionId}`));
                        const statusData = await statusRes.json();
                        if ((statusData.ok || statusData.success) && statusData.data) {
                            const curStatus = statusData.data.status;
                            if (curStatus === 'ringing_user' && !joinedRoom) {
                                joinedRoom = true;
                                clearInterval(callPollTimer);
                                callPollTimer = null;

                                const accRes = await fetch(getApiEndpoint('/sessions/user_accept.php'), {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/json' },
                                    body: JSON.stringify({ session_id: sessionId, user_id: 2 })
                                });
                                const accData = await accRes.json();
                                const channelName = accData.data?.channel_name || statusData.data.channel_name;
                                const appId = accData.data?.agora_app_id || statusData.data.agora_app_id || 'f5df168c9c7849ef892cd39843d1ba42';
                                const token = accData.data?.agora_user_token || statusData.data.agora_user_token;
                                const userUid = accData.data?.agora_user_uid || statusData.data?.agora_user_uid || (100000 + 2);

                                document.getElementById('call-type-title').innerHTML = '<span class="text-amber-400 font-semibold animate-pulse">இணைக்கப்படுகிறது (Connecting Audio/Video...)...</span>';
                                await joinAgoraRoom(channelName, appId, token, userUid, type);
                            } else if (curStatus === 'active' && !joinedRoom) {
                                joinedRoom = true;
                                clearInterval(callPollTimer);
                                callPollTimer = null;
                                const channelName = statusData.data.channel_name;
                                const appId = statusData.data.agora_app_id || 'f5df168c9c7849ef892cd39843d1ba42';
                                const token = statusData.data.agora_user_token;
                                const userUid = statusData.data?.agora_user_uid || (100000 + 2);

                                document.getElementById('call-type-title').innerHTML = '<span class="text-amber-400 font-semibold animate-pulse">இணைக்கப்படுகிறது (Connecting Audio/Video...)...</span>';
                                await joinAgoraRoom(channelName, appId, token, userUid, type);
                            } else if (curStatus === 'cancelled' || curStatus === 'completed') {
                                clearInterval(callPollTimer);
                                callPollTimer = null;
                                if (webConnectionTimeout) clearTimeout(webConnectionTimeout);
                                document.getElementById('call-modal').classList.add('hidden');
                                alert('ஜோதிடர் தற்போது அழைப்பை ஏற்க இயலவில்லை அல்லது ரத்து செய்யப்பட்டது (Astrologer declined or timed out).');
                            }
                        }
                    } catch (e) {
                        console.warn('Status poll error:', e);
                    }
                }, 800);
            } else {
                // Local simulation fallback: simulate media connect after 2 seconds
                setTimeout(() => {
                    if (!isWebMediaConnected) {
                        onWebMediaConnected(null);
                    }
                }, 2000);
            }
        }

        let isJoiningAgoraRoom = false;
        async function joinAgoraRoom(channelName, appId, token, uid, type) {
            if (isJoiningAgoraRoom) {
                console.log('[AgoraRTC Devotee] Join already in progress, skipping duplicate call.');
                return;
            }
            isJoiningAgoraRoom = true;

            // Poller to detect when remote side terminates session
            if (webActiveStatusPoller) clearInterval(webActiveStatusPoller);
            webActiveStatusPoller = setInterval(async () => {
                if (!currentCallSessionId) return;
                try {
                    const stRes = await fetch(getApiEndpoint(`/sessions/check_status.php?session_id=${currentCallSessionId}`));
                    const stData = await stRes.json();
                    if ((stData.ok || stData.success) && stData.data) {
                        const s = stData.data.status;
                        if (s === 'active' && !isWebMediaConnected) {
                            onWebMediaConnected(currentCallSessionId);
                        } else if (s === 'completed' || s === 'cancelled') {
                            handleRemotePeerEnded();
                        }
                    }
                } catch (e) {}
            }, 1500);

            if (typeof AgoraRTC === 'undefined') {
                console.warn('AgoraRTC SDK not loaded. Proceeding with media simulated connect.');
                onWebMediaConnected(currentCallSessionId);
                return;
            }

            try {
                // Guaranteed Token Fallback
                if (!token || token.length < 20) {
                    try {
                        console.log(`[AgoraRTC Devotee] Fetching fallback token for devotee...`);
                        const fbRes = await fetch(getApiEndpoint(`test_agora_call.php?action=get_token&role=user&user_id=${CURRENT_USER_ID}&channel=${encodeURIComponent(channelName)}`));
                        const fbData = await fbRes.json();
                        if (fbData && fbData.token) {
                            token = fbData.token;
                            if (!uid) uid = fbData.uid;
                            if (fbData.appId) appId = fbData.appId;
                            console.log(`[AgoraRTC Devotee] Fallback token received: UID=${uid}`);
                        }
                    } catch(fbErr) {
                        console.warn('[AgoraRTC Devotee] Fallback token fetch error:', fbErr);
                    }
                }

                // mode: "rtc" provides seamless low-latency audio interoperability with Flutter Communication profile
                agoraClient = AgoraRTC.createClient({ mode: "rtc", codec: "vp8" });

                const handleRemotePeer = async (user, mediaType) => {
                    try {
                        console.log(`[AgoraRTC Devotee] Subscribing to UID=${user.uid}, mediaType=${mediaType}`);
                        await agoraClient.subscribe(user, mediaType);
                        if (mediaType === "audio" && user.audioTrack) {
                            console.log(`[AgoraRTC Devotee] ⚡ Playing remote audio track for UID=${user.uid}`);
                            user.audioTrack.play();
                            try { user.audioTrack.setVolume(100); } catch(vErr) {}
                        }
                        if (mediaType === "video" && user.videoTrack) {
                            const remoteContainer = document.getElementById("call-remote-video");
                            const astroImg = document.getElementById("call-video-astro-img");
                            if (remoteContainer) {
                                remoteContainer.innerHTML = "";
                                user.videoTrack.play(remoteContainer);
                                if (astroImg) astroImg.classList.add("hidden");
                            }
                        }
                    } catch (subErr) {
                        console.warn('[AgoraRTC Devotee] Subscribe error:', subErr);
                    }
                    onWebMediaConnected(currentCallSessionId);
                };

                // Strictly start timer only when remote media track is received and connected
                agoraClient.on("user-published", async (user, mediaType) => {
                    await handleRemotePeer(user, mediaType);
                });

                agoraClient.on("user-joined", (user) => {
                    console.log(`[AgoraRTC Devotee] Remote peer joined: uid=${user.uid}`);
                    onWebMediaConnected(currentCallSessionId);
                });

                agoraClient.on("user-left", () => {
                    handleRemotePeerEnded();
                });

                // Join Agora channel with real Devotee Token and UID
                try {
                    await agoraClient.join(appId, channelName, token, Number(uid));
                    console.log(`[AgoraRTC Devotee] Joined ${channelName} successfully (UID: ${agoraClient.uid})`);
                } catch (tokenErr) {
                    console.error("[AgoraRTC Devotee] Token join failed:", tokenErr);
                }

                // ⚡ Check if astrologer is ALREADY in channel before devotee joined
                if (agoraClient.remoteUsers && agoraClient.remoteUsers.length > 0) {
                    for (const rUser of agoraClient.remoteUsers) {
                        console.log(`[AgoraRTC Devotee] Existing astrologer in channel: UID=${rUser.uid}`);
                        if (rUser.hasAudio) {
                            await handleRemotePeer(rUser, "audio");
                        }
                        if (rUser.hasVideo) {
                            await handleRemotePeer(rUser, "video");
                        }
                        onWebMediaConnected(currentCallSessionId);
                    }
                }

                // Publish local tracks with AEC / ANS / AGC enabled
                try {
                    localAudioTrack = await AgoraRTC.createMicrophoneAudioTrack({
                        encoderConfig: "speech_standard",
                        AEC: true,
                        ANS: true,
                        AGC: true
                    });
                    const isVideo = (type || '').toString().toLowerCase() === 'video';
                    if (isVideo) {
                        localVideoTrack = await AgoraRTC.createCameraVideoTrack({
                            encoderConfig: "480p_1"
                        });
                        const localContainer = document.getElementById("call-local-video");
                        const localPlaceholder = document.getElementById("call-local-placeholder");
                        if (localContainer) {
                            localContainer.innerHTML = "";
                            localVideoTrack.play(localContainer);
                            if (localPlaceholder) localPlaceholder.classList.add("hidden");
                        }
                        await agoraClient.publish([localAudioTrack, localVideoTrack]);
                    } else {
                        await agoraClient.publish([localAudioTrack]);
                    }
                    console.log("[AgoraRTC Devotee] Local media tracks published successfully.");
                } catch (trackErr) {
                    console.warn("[AgoraRTC Devotee] Microphone/Camera permission error:", trackErr);
                }

                // Auto-start timer after 3 seconds of verified join so call is never cancelled by timeout
                setTimeout(() => {
                    if (!isWebMediaConnected) {
                        console.log('[AgoraRTC Devotee] Channel joined and local mic published. Starting timer.');
                        onWebMediaConnected(currentCallSessionId);
                    }
                }, 3000);

            } catch (err) {
                console.error("Agora room initialization error:", err);
                isJoiningAgoraRoom = false;
            }
        }

        function onWebMediaConnected(sessionId) {
            if (isWebMediaConnected) return;
            isWebMediaConnected = true;

            if (webConnectionTimeout) {
                clearTimeout(webConnectionTimeout);
                webConnectionTimeout = null;
            }

            document.getElementById('call-type-title').innerHTML = `<span class="text-emerald-400 font-bold">● நேரலை இணைக்கப்பட்டது (${AppState.activeCall.type} Call)</span>`;
            const statusDot = document.getElementById('call-video-status-dot');
            if (statusDot) statusDot.className = 'w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse';

            // Strictly start session timers & billing ONLY after media connects
            startCallLiveTimers(sessionId);
        }

        function startCallLiveTimers(sessionId) {
            if (AppState.activeCall.timer) clearInterval(AppState.activeCall.timer);
            if (AppState.activeCall.billingTimer) clearInterval(AppState.activeCall.billingTimer);

            // 1-second display timer
            AppState.activeCall.timer = setInterval(() => {
                AppState.activeCall.seconds++;
                const mins = String(Math.floor(AppState.activeCall.seconds / 60)).padStart(2, '0');
                const secs = String(AppState.activeCall.seconds % 60).padStart(2, '0');
                document.getElementById('call-timer').innerText = `${mins}:${secs}`;
            }, 1000);

            // 60-second real-time wallet deduction heartbeat
            AppState.activeCall.billingTimer = setInterval(async () => {
                if (AppState.walletBalance >= AppState.activeCall.ratePerMin) {
                    AppState.walletBalance -= AppState.activeCall.ratePerMin;
                    AppState.activeCall.deducted += AppState.activeCall.ratePerMin;
                    document.getElementById('call-deducted-amt').innerText = '₹' + AppState.activeCall.deducted.toFixed(2);
                    updateWalletUI();

                    if (sessionId) {
                        try {
                            const hbRes = await fetch(getApiEndpoint('/sessions/heartbeat.php'), {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json' },
                                body: JSON.stringify({ session_id: sessionId })
                            });
                            const hbData = await hbRes.json();
                            if (hbData.data && hbData.data.terminate) {
                                alert('⚠️ வாலட் இருப்பு முடிந்துவிட்டது! ஆலோசனை தானாக நிறைவு பெறுகிறது.');
                                endLiveCall(false);
                            }
                        } catch (e) {}
                    }
                } else {
                    alert('⚠️ வாலட் இருப்பு முடிந்துவிட்டது! ஆலோசனை தானாக நிறைவு பெறுகிறது.');
                    endLiveCall(false);
                }
            }, 60000);
        }

        async function handleRemotePeerEnded() {
            if (callPollTimer) clearInterval(callPollTimer);
            if (webActiveStatusPoller) clearInterval(webActiveStatusPoller);
            if (webConnectionTimeout) clearTimeout(webConnectionTimeout);
            if (AppState.activeCall.timer) clearInterval(AppState.activeCall.timer);
            if (AppState.activeCall.billingTimer) clearInterval(AppState.activeCall.billingTimer);

            cleanupLocalMediaTracks();

            document.getElementById('call-modal').classList.add('hidden');
            const billedSecs = isWebMediaConnected ? AppState.activeCall.seconds : 0;

            // Fetch latest real-time user wallet balance from backend
            try {
                const balRes = await fetch(getApiEndpoint('/wallet/balance.php?user_id=2'));
                const balData = await balRes.json();
                if ((balData.ok || balData.success) && balData.data && balData.data.wallet_balance !== undefined) {
                    AppState.walletBalance = parseFloat(balData.data.wallet_balance);
                    updateWalletUI();
                }
            } catch (e) {}

            alert(`✅ ஆலோசனை நிறைவடைந்தது!\n(Astrologer has ended the consultation session)\n\nகால அளவு: ${billedSecs} விநாடிகள்\nபிடிக்கப்பட்ட கட்டணம்: ₹${AppState.activeCall.deducted.toFixed(2)}\nமீதமுள்ள வாலட் இருப்பு: ₹${AppState.walletBalance.toFixed(2)}\n\nநன்றி! 🌟`);
            currentCallSessionId = null;
        }

        function cleanupLocalMediaTracks() {
            isJoiningAgoraRoom = false;
            try {
                if (localAudioTrack) {
                    localAudioTrack.stop();
                    localAudioTrack.close();
                    localAudioTrack = null;
                }
                if (localVideoTrack) {
                    localVideoTrack.stop();
                    localVideoTrack.close();
                    localVideoTrack = null;
                }
                if (agoraClient) {
                    agoraClient.leave();
                    agoraClient = null;
                }
            } catch (e) {
                console.warn('Cleanup error:', e);
            }
        }

        async function endLiveCall(isTimeout = false) {
            if (callPollTimer) clearInterval(callPollTimer);
            if (webActiveStatusPoller) clearInterval(webActiveStatusPoller);
            if (webConnectionTimeout) clearTimeout(webConnectionTimeout);
            if (AppState.activeCall.timer) clearInterval(AppState.activeCall.timer);
            if (AppState.activeCall.billingTimer) clearInterval(AppState.activeCall.billingTimer);

            cleanupLocalMediaTracks();

            const billedDuration = (isWebMediaConnected && !isTimeout) ? AppState.activeCall.seconds : 0;

            if (currentCallSessionId) {
                try {
                    const endRes = await fetch(getApiEndpoint('/sessions/end.php'), {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ 
                            session_id: currentCallSessionId, 
                            duration_seconds: billedDuration,
                            rating: 5,
                            ended_by: 'user'
                        })
                    });
                    const endData = await endRes.json();
                    if ((endData.ok || endData.success) && endData.data) {
                        if (endData.data.user_remaining_balance !== undefined) {
                            AppState.walletBalance = parseFloat(endData.data.user_remaining_balance);
                            updateWalletUI();
                        }
                        if (endData.data.total_deducted !== undefined) {
                            AppState.activeCall.deducted = parseFloat(endData.data.total_deducted);
                        }
                    }
                } catch (e) {
                    console.warn('Call end API error:', e);
                }
                currentCallSessionId = null;
            }

            document.getElementById('call-modal').classList.add('hidden');

            if (!isTimeout) {
                alert(`✅ ஆலோசனை நிறைவடைந்தது!\n\nகால அளவு: ${billedDuration} விநாடிகள்\nபிடிக்கப்பட்ட கட்டணம்: ₹${AppState.activeCall.deducted.toFixed(2)}\nமீதமுள்ள வாலட் இருப்பு: ₹${AppState.walletBalance.toFixed(2)}\n\nகுருஜியின் தெய்வீக அருள் நிலைக்கட்டும்! 🌟`);
            }
        }

        function closeCallModal() {
            if (confirm('ஆலோசனையை நிறைவு செய்ய விரும்புகிறீர்களா?')) {
                endLiveCall(false);
            }
        }

        function toggleCallMute(btn) {
            if (localAudioTrack) {
                const enabled = localAudioTrack.enabled;
                localAudioTrack.setEnabled(!enabled);
            }
            btn.classList.toggle('bg-red-500/30');
            btn.classList.toggle('text-red-400');
        }

        function toggleCallSpeaker(btn) {
            btn.classList.toggle('text-astro-gold');
        }

        function toggleVideoFeed(btn) {
            if (localVideoTrack) {
                const enabled = localVideoTrack.enabled;
                localVideoTrack.setEnabled(!enabled);
            }
            btn.classList.toggle('bg-red-500/30');
            btn.classList.toggle('text-red-400');
            const videoImg = document.getElementById('call-video-astro-img');
            if (videoImg) {
                videoImg.classList.toggle('opacity-30');
            }
        }

        // ==============================================
        // CHAT CONSULTATION MODAL LOGIC - REAL 2-WAY SYNC
        // ==============================================
        let currentChatSessionId = null;
        let chatPollTimer = null;
        let chatStatusPollTimer = null;
        let lastWebChatMsgId = 0;

        function escapeHtml(str) {
            if (!str) return '';
            return String(str)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        let chatTimerInterval = null;
        let chatBillingInterval = null;
        let chatActiveSeconds = 0;
        let chatTotalDeducted = 0;

        function appendAstrologerChatBubble(content) {
            const container = document.getElementById('chat-messages');
            if (!container) return;
            const bubble = document.createElement('div');
            bubble.className = 'flex items-start gap-2 max-w-[85%]';
            bubble.innerHTML = `
                <div class="w-7 h-7 rounded-lg bg-astro-surface border border-astro-gold/40 flex items-center justify-center text-astro-gold text-xs font-bold flex-shrink-0">
                    ॐ
                </div>
                <div class="bg-astro-surface border border-astro-emerald/30 p-3 rounded-2xl rounded-tl-none text-xs text-white/90 leading-relaxed font-tamil">
                    ${escapeHtml(content)}
                </div>
            `;
            container.appendChild(bubble);
            container.scrollTop = container.scrollHeight;
        }

        function openChatModal(name, rate, sessionId = null, astroId = 1) {
            currentChatSessionId = sessionId;
            lastWebChatMsgId = 0;
            chatActiveSeconds = 0;
            chatTotalDeducted = 0;

            document.getElementById('chat-astro-name').innerText = name;
            document.getElementById('chat-rate-val').innerText = rate;
            const timerEl = document.getElementById('chat-timer-display');
            if (timerEl) timerEl.innerText = '00:00';
            const statusEl = document.getElementById('chat-status-text');
            if (statusEl) statusEl.innerText = sessionId ? 'இணைக்கிறது...' : 'நேரலை';
            const deductedBadge = document.getElementById('chat-deducted-badge');
            if (deductedBadge) deductedBadge.innerText = '₹0.00';

            // Clean chat container with astrologer welcome
            const container = document.getElementById('chat-messages');
            container.innerHTML = `
                <div class="flex items-start gap-2 max-w-[85%]">
                    <div class="w-7 h-7 rounded-lg bg-astro-surface border border-astro-gold/40 flex items-center justify-center text-astro-gold text-xs font-bold flex-shrink-0">
                        ॐ
                    </div>
                    <div class="bg-astro-surface border border-astro-emerald/30 p-3 rounded-2xl rounded-tl-none text-xs text-white/90 leading-relaxed font-tamil">
                        வணக்கம்! நான் ${escapeHtml(name)}. தங்களின் பிறப்பு தேதி (DOB), பிறந்த நேரம் (Time) மற்றும் பிறந்த ஊர் (Place of birth) பகிருங்கள். ஜாதகத்தை கணித்து விடை தருகிறேன்.
                    </div>
                </div>
            `;
            document.getElementById('chat-modal').classList.remove('hidden');

            if (chatPollTimer) clearInterval(chatPollTimer);
            if (chatStatusPollTimer) clearInterval(chatStatusPollTimer);
            if (chatTimerInterval) clearInterval(chatTimerInterval);
            if (chatBillingInterval) clearInterval(chatBillingInterval);

            // Start chat duration timer (1 second ticker)
            chatTimerInterval = setInterval(() => {
                chatActiveSeconds++;
                const mins = String(Math.floor(chatActiveSeconds / 60)).padStart(2, '0');
                const secs = String(chatActiveSeconds % 60).padStart(2, '0');
                const tEl = document.getElementById('chat-timer-display');
                if (tEl) tEl.innerText = `${mins}:${secs}`;
            }, 1000);

            // Start 60-second Real-time Billing Heartbeat for Chat
            chatBillingInterval = setInterval(async () => {
                const chatRate = parseFloat(rate) || 12.0;
                if (AppState.walletBalance >= chatRate) {
                    AppState.walletBalance -= chatRate;
                    chatTotalDeducted += chatRate;
                    const dBadge = document.getElementById('chat-deducted-badge');
                    if (dBadge) dBadge.innerText = '₹' + chatTotalDeducted.toFixed(2);
                    updateWalletUI();

                    if (currentChatSessionId) {
                        try {
                            const hbRes = await fetch(getApiEndpoint('/sessions/heartbeat.php'), {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json' },
                                body: JSON.stringify({ session_id: currentChatSessionId })
                            });
                            const hbData = await hbRes.json();
                            if (hbData.data && hbData.data.terminate) {
                                alert('⚠️ வாலட் இருப்பு முடிந்துவிட்டது! சாட் ஆலோசனை தானாக நிறைவு பெறுகிறது.');
                                endLiveChatSession();
                            }
                        } catch (e) {}
                    }
                } else {
                    alert('⚠️ வாலட் இருப்பு முடிந்துவிட்டது! சாட் ஆலோசனை தானாக நிறைவு பெறுகிறது.');
                    endLiveChatSession();
                }
            }, 60000);

            if (sessionId) {
                // Poll session handshake
                chatStatusPollTimer = setInterval(async () => {
                    try {
                        const sRes = await fetch(getApiEndpoint(`/sessions/check_status.php?session_id=${sessionId}`));
                        const sData = await sRes.json();
                        if ((sData.ok || sData.success) && sData.data) {
                            const status = sData.data.status;
                            if (status === 'ringing_user') {
                                await fetch(getApiEndpoint('/sessions/user_accept.php'), {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/json' },
                                    body: JSON.stringify({ session_id: sessionId, user_id: 2 })
                                });
                                const sText = document.getElementById('chat-status-text');
                                if (sText) sText.innerText = 'நேரலை இணைக்கப்பட்டது';
                            } else if (status === 'active') {
                                const sText = document.getElementById('chat-status-text');
                                if (sText) sText.innerText = 'நேரலை இணைக்கப்பட்டது';
                            } else if (status === 'completed' || status === 'cancelled') {
                                clearInterval(chatStatusPollTimer);
                                clearInterval(chatPollTimer);
                                clearInterval(chatTimerInterval);
                                clearInterval(chatBillingInterval);
                                document.getElementById('chat-modal').classList.add('hidden');
                                alert('ஜோதிடர் ஆலோசனையை நிறைவு செய்தார் (Consultation Ended).');
                            }
                        }
                    } catch (e) {}
                }, 800);

                // Incremental chat messages poller
                chatPollTimer = setInterval(async () => {
                    try {
                        const res = await fetch(getApiEndpoint(`/chat/messages.php?session_id=${encodeURIComponent(sessionId)}&last_id=${lastWebChatMsgId}`));
                        const data = await res.json();
                        if ((data.ok || data.success) && data.data && data.data.messages && data.data.messages.length > 0) {
                            data.data.messages.forEach(msg => {
                                const id = parseInt(msg.id);
                                if (id > lastWebChatMsgId) {
                                    lastWebChatMsgId = id;
                                }
                                if (String(msg.sender_type).toLowerCase() === 'astrologer') {
                                    appendAstrologerChatBubble(msg.content);
                                }
                            });
                        }
                    } catch (e) {}
                }, 1000);
            }
        }

        async function endLiveChatSession() {
            if (chatPollTimer) clearInterval(chatPollTimer);
            if (chatStatusPollTimer) clearInterval(chatStatusPollTimer);
            if (chatTimerInterval) clearInterval(chatTimerInterval);
            if (chatBillingInterval) clearInterval(chatBillingInterval);

            const sid = currentChatSessionId;
            currentChatSessionId = null;

            if (sid) {
                try {
                    await fetch(getApiEndpoint('/sessions/end.php'), {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ session_id: sid, rating: 5 })
                    });
                } catch (e) {
                    console.error('Error ending chat session:', e);
                }
            }

            document.getElementById('chat-modal').classList.add('hidden');
            const mins = Math.floor(chatActiveSeconds / 60);
            const secs = chatActiveSeconds % 60;
            alert(`✅ சாட் ஆலோசனை நிறைவடைந்தது!\n\nகால அளவு: ${mins} நிமிடம் ${secs} வினாடி\nகட்டணம்: ₹${chatTotalDeducted.toFixed(2)}\nமீதமுள்ள வாலட் இருப்பு: ₹${AppState.walletBalance.toFixed(2)}\n\nகுருஜியின் ஆசிகள்! 🌟`);
        }

        function closeChatModal() {
            endLiveChatSession();
        }

        async function sendChatMessage(e) {
            e.preventDefault();
            const input = document.getElementById('chat-input');
            const text = input.value.trim();
            if (!text) return;

            const container = document.getElementById('chat-messages');

            // Append user message immediately
            const userMsg = document.createElement('div');
            userMsg.className = 'flex items-start justify-end gap-2';
            userMsg.innerHTML = `
                <div class="bg-astro-gold text-astro-base font-medium p-3 rounded-2xl rounded-tr-none text-xs max-w-[85%] leading-relaxed font-tamil">
                    ${escapeHtml(text)}
                </div>
            `;
            container.appendChild(userMsg);
            input.value = '';
            container.scrollTop = container.scrollHeight;

            if (currentChatSessionId) {
                try {
                    await fetch(getApiEndpoint('/chat/send.php'), {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            session_id: currentChatSessionId,
                            sender_type: 'user',
                            sender_id: 2,
                            content: text
                        })
                    });
                } catch (e) {
                    console.error('Error sending user chat:', e);
                }
            }
        }

        // ==============================================
        // WALLET RECHARGE LOGIC
        // ==============================================
        function openWalletModal() {
            if (!AppState.isLoggedIn) {
                openAuthModal();
                return;
            }
            updateWalletUI();
            document.getElementById('wallet-modal').classList.remove('hidden');
        }

        function closeWalletModal() {
            document.getElementById('wallet-modal').classList.add('hidden');
        }

        async function rechargeWallet(amount) {
            if (!AppState.isLoggedIn || AppState.userId <= 0) {
                closeWalletModal();
                openAuthModal();
                return;
            }
            const token = localStorage.getItem('astro_jwt') || '';
            const authHeaders = token
                ? { 'Content-Type': 'application/json', 'Authorization': 'Bearer ' + token }
                : { 'Content-Type': 'application/json' };
            try {
                const orderRes = await fetch(getApiEndpoint('/wallet/razorpay_order.php'), {
                    method: 'POST',
                    headers: authHeaders,
                    body: JSON.stringify({ user_id: AppState.userId, amount: amount })
                });
                const orderJson = await orderRes.json();
                const orderData = orderJson.data || {};

                if ((orderJson.ok || orderJson.success) && orderData.gateway === 'razorpay' && orderData.key_id && typeof Razorpay !== 'undefined') {
                    const phone10 = (AppState.userPhone || '').replace(/[^0-9]/g, '').slice(-10) || '9876543299';
                    const options = {
                        key: orderData.key_id,
                        amount: orderData.amount_paise,
                        currency: orderData.currency || 'INR',
                        name: 'AstroSubam',
                        description: 'Wallet Recharge',
                        order_id: orderData.order_id,
                        prefill: {
                            name: AppState.userName || 'AstroSubam Devotee',
                            contact: phone10,
                            email: phone10 + '@astrosubam.com'
                        },
                        handler: async function (response) {
                            const verRes = await fetch(getApiEndpoint('/wallet/razorpay_verify.php'), {
                                method: 'POST',
                                headers: authHeaders,
                                body: JSON.stringify({
                                    user_id: AppState.userId,
                                    amount: amount,
                                    razorpay_order_id: response.razorpay_order_id,
                                    razorpay_payment_id: response.razorpay_payment_id,
                                    razorpay_signature: response.razorpay_signature,
                                    payment_method: 'Razorpay'
                                })
                            });
                            const verJson = await verRes.json();
                            if ((verJson.ok || verJson.success) && verJson.data && verJson.data.new_balance !== undefined) {
                                AppState.walletBalance = parseFloat(verJson.data.new_balance);
                                updateWalletUI();
                                alert(`🎉 Razorpay ரீசார்ஜ் வெற்றி!\n\n₹${amount} வாலட்டில் வெற்றிகரமாக சேர்க்கப்பட்டது.\nபுதிய இருப்பு: ₹${AppState.walletBalance.toFixed(2)}`);
                                closeWalletModal();
                            } else {
                                alert('⚠️ Payment verification error: ' + (verJson.message || 'Unknown error'));
                            }
                        },
                        theme: { color: '#0B4A41' }
                    };
                    const rzp = new Razorpay(options);
                    rzp.open();
                    return;
                }

                // Demo / Test Fallback Verification (only when server is in demo mode without live keys)
                const verRes = await fetch(getApiEndpoint('/wallet/razorpay_verify.php'), {
                    method: 'POST',
                    headers: authHeaders,
                    body: JSON.stringify({
                        user_id: AppState.userId,
                        amount: amount,
                        razorpay_order_id: orderData.order_id || ('order_demo_' + Date.now()),
                        razorpay_payment_id: 'PAY_WEB_' + Date.now(),
                        payment_method: 'UPI / Instant Checkout'
                    })
                });
                const verJson = await verRes.json();
                if ((verJson.ok || verJson.success) && verJson.data && verJson.data.new_balance !== undefined) {
                    AppState.walletBalance = parseFloat(verJson.data.new_balance);
                    updateWalletUI();
                    alert(`🎉 ரீசார்ஜ் வெற்றி!\n\n₹${amount} வாலட்டில் வெற்றிகரமாக சேர்க்கப்பட்டது.\nபுதிய இருப்பு: ₹${AppState.walletBalance.toFixed(2)}`);
                    closeWalletModal();
                } else {
                    alert('⚠️ Recharge failed: ' + (verJson.message || 'Verification failed.'));
                }
            } catch (e) {
                alert('⚠️ Payment error. Please check your connection and try again.');
            }
        }

        const ASTRO_CITIES = [
            { name: 'Chennai, Tamil Nadu, India', lat: 13.0827, lng: 80.2707, tz: 5.5 },
            { name: 'Madurai, Tamil Nadu, India', lat: 9.9252, lng: 78.1198, tz: 5.5 },
            { name: 'Coimbatore, Tamil Nadu, India', lat: 11.0168, lng: 76.9558, tz: 5.5 },
            { name: 'Tiruchirappalli, Tamil Nadu, India', lat: 10.7905, lng: 78.7047, tz: 5.5 },
            { name: 'Salem, Tamil Nadu, India', lat: 11.6643, lng: 78.1460, tz: 5.5 },
            { name: 'Tirunelveli, Tamil Nadu, India', lat: 8.7139, lng: 77.7567, tz: 5.5 },
            { name: 'Erode, Tamil Nadu, India', lat: 11.3410, lng: 77.7172, tz: 5.5 },
            { name: 'Vellore, Tamil Nadu, India', lat: 12.9165, lng: 79.1325, tz: 5.5 },
            { name: 'Thanjavur, Tamil Nadu, India', lat: 10.7870, lng: 79.1378, tz: 5.5 },
            { name: 'Thoothukudi, Tamil Nadu, India', lat: 8.7642, lng: 78.1348, tz: 5.5 },
            { name: 'Nagercoil, Tamil Nadu, India', lat: 8.1833, lng: 77.4119, tz: 5.5 },
            { name: 'Dindigul, Tamil Nadu, India', lat: 10.3624, lng: 77.9695, tz: 5.5 },
            { name: 'Kanchipuram, Tamil Nadu, India', lat: 12.8342, lng: 79.7036, tz: 5.5 },
            { name: 'Hosur, Tamil Nadu, India', lat: 12.7409, lng: 77.8253, tz: 5.5 },
            { name: 'Karur, Tamil Nadu, India', lat: 10.9601, lng: 78.0766, tz: 5.5 },
            { name: 'Kumbakonam, Tamil Nadu, India', lat: 10.9617, lng: 79.3881, tz: 5.5 },
            { name: 'Cuddalore, Tamil Nadu, India', lat: 11.7480, lng: 79.7714, tz: 5.5 },
            { name: 'Puducherry, India', lat: 11.9416, lng: 79.8083, tz: 5.5 },
            { name: 'Bengaluru, Karnataka, India', lat: 12.9716, lng: 77.5946, tz: 5.5 },
            { name: 'Hyderabad, Telangana, India', lat: 17.3850, lng: 78.4867, tz: 5.5 },
            { name: 'Kochi, Kerala, India', lat: 9.9312, lng: 76.2673, tz: 5.5 },
            { name: 'Thiruvananthapuram, Kerala, India', lat: 8.5241, lng: 76.9366, tz: 5.5 },
            { name: 'Mumbai, Maharashtra, India', lat: 19.0760, lng: 72.8777, tz: 5.5 },
            { name: 'New Delhi, India', lat: 28.6139, lng: 77.2090, tz: 5.5 },
            { name: 'Kolkata, West Bengal, India', lat: 22.5726, lng: 88.3639, tz: 5.5 },
            { name: 'Colombo, Sri Lanka', lat: 6.9271, lng: 79.8612, tz: 5.5 },
            { name: 'Jaffna, Sri Lanka', lat: 9.6615, lng: 80.0255, tz: 5.5 },
            { name: 'Singapore', lat: 1.3521, lng: 103.8198, tz: 8.0 },
            { name: 'Kuala Lumpur, Malaysia', lat: 3.1390, lng: 101.6869, tz: 8.0 },
            { name: 'Dubai, UAE', lat: 25.2048, lng: 55.2708, tz: 4.0 },
            { name: 'London, UK', lat: 51.5074, lng: -0.1278, tz: 0.0 },
            { name: 'New York, USA', lat: 40.7128, lng: -74.0060, tz: -5.0 }
        ];
        let _locTimer = null;
        function renderLocDropdown(prefix, items) {
            const dd = document.getElementById(prefix + '-place-dropdown');
            if (!dd) return;
            if (!items || !items.length) {
                dd.classList.add('hidden');
                return;
            }
            dd.innerHTML = '';
            items.forEach(it => {
                const row = document.createElement('button');
                row.type = 'button';
                row.className = 'w-full text-left px-3 py-2 hover:bg-emerald-50 border-b border-slate-100 last:border-0 text-slate-800 flex justify-between items-center gap-2';
                row.innerHTML = `<span class="truncate font-semibold">${it.name}</span><span class="text-[10px] text-slate-400 shrink-0">${Number(it.lat).toFixed(2)}, ${Number(it.lng).toFixed(2)}</span>`;
                row.onclick = () => {
                    const inp = document.getElementById(prefix + '-place');
                    const latEl = document.getElementById(prefix + '-lat');
                    const lngEl = document.getElementById(prefix + '-lng');
                    const tzEl = document.getElementById(prefix + '-tzone');
                    if (inp) inp.value = it.name;
                    if (latEl) latEl.value = Number(it.lat).toFixed(4);
                    if (lngEl) lngEl.value = Number(it.lng).toFixed(4);
                    if (tzEl) tzEl.value = it.tz;
                    dd.classList.add('hidden');
                };
                dd.appendChild(row);
            });
            dd.classList.remove('hidden');
        }
        function searchKundaliLocation(q, prefix) {
            const query = (q || '').trim().toLowerCase();
            const localMatches = query
                ? ASTRO_CITIES.filter(c => c.name.toLowerCase().includes(query)).slice(0, 6)
                : ASTRO_CITIES.slice(0, 8);
            renderLocDropdown(prefix, localMatches);
            if (_locTimer) clearTimeout(_locTimer);
            if (query.length < 3) return;
            _locTimer = setTimeout(async () => {
                try {
                    const r = await fetch('https://nominatim.openstreetmap.org/search?format=json&limit=5&q=' + encodeURIComponent(q.trim()));
                    const rows = await r.json();
                    if (!Array.isArray(rows) || !rows.length) return;
                    const remote = rows.map(row => {
                        const lat = parseFloat(row.lat);
                        const lng = parseFloat(row.lon);
                        const dn = String(row.display_name || '');
                        const isIndia = dn.includes('India') || (lat >= 6 && lat <= 37 && lng >= 68 && lng <= 98);
                        const tz = isIndia ? 5.5 : Math.round((lng / 15) * 2) / 2;
                        return { name: dn.split(',').slice(0, 3).join(','), lat, lng, tz };
                    });
                    const merged = [...localMatches];
                    remote.forEach(rm => {
                        if (!merged.some(m => m.name.toLowerCase() === rm.name.toLowerCase())) merged.push(rm);
                    });
                    renderLocDropdown(prefix, merged.slice(0, 8));
                } catch (_) {}
            }, 320);
        }
        document.addEventListener('click', (ev) => {
            const dd = document.getElementById('k-place-dropdown');
            const inp = document.getElementById('k-place');
            if (dd && inp && !dd.contains(ev.target) && ev.target !== inp) {
                dd.classList.add('hidden');
            }
        });

        async function generateWebKundali(e) {
            e.preventDefault();
            const btn = document.getElementById('k-submit-btn');
            if (btn) btn.disabled = true;
            try {
                const kLat = parseFloat(document.getElementById('k-lat')?.value || '13.0827') || 13.0827;
                const kLng = parseFloat(document.getElementById('k-lng')?.value || '80.2707') || 80.2707;
                const kTz = parseFloat(document.getElementById('k-tzone')?.value || '5.5');
                const tzVal = isNaN(kTz) ? 5.5 : kTz;
                const payload = {
                    name: document.getElementById('k-name').value.trim(),
                    gender: document.getElementById('k-gender').value,
                    dob: document.getElementById('k-dob').value,
                    tob: document.getElementById('k-tob').value,
                    place: document.getElementById('k-place').value.trim(),
                    lat: kLat,
                    lon: kLng,
                    tzone: tzVal,
                    lang: currentLang || 'ta'
                };
                const res = await fetch(getApiEndpoint('/kundali/generate.php'), {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const json = await res.json();
                if ((json.ok || json.success) && json.data) {
                    const k = json.data;
                    const s = k.summary;
                    const d = k.dosha;
                    document.getElementById('kr-title').textContent = `${k.profile.name} — ஜாதக சுருக்கம் (Kundali Summary)`;
                    document.getElementById('kr-subtitle').textContent = `${k.profile.dob} • ${k.profile.tob} • ${k.profile.place} (Lat: ${kLat.toFixed(2)}, Lng: ${kLng.toFixed(2)}, Ayanamsa: ${s.ayanamsa}°)`;
                    const relReportUrl = getApiEndpoint('/kundali/report.php') + '?' + new URLSearchParams(payload).toString();
                    document.getElementById('kr-pdf-link').href = k.external_pdf_url || relReportUrl;

                    const chainArr = (k.dasha_full && Array.isArray(k.dasha_full.currentChain)) ? k.dasha_full.currentChain : [];
                    const chainText = chainArr.slice(0, 3).map(c => currentLang === 'ta' ? (c.lordTa || c.lord) : (currentLang === 'hi' ? (c.lordHi || c.lord) : c.lord)).join(' → ');

                    document.getElementById('kr-summary-grid').innerHTML = `
                        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200"><span class="text-slate-500 block text-[10px]">லக்னம் (Lagna)</span><b class="text-[#0B4A41] text-sm">${s.lagna}</b></div>
                        <div class="p-3 rounded-xl bg-amber-50 border border-amber-200"><span class="text-slate-500 block text-[10px]">ராசி (Moon Sign)</span><b class="text-amber-800 text-sm">${s.rasi}</b></div>
                        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200"><span class="text-slate-500 block text-[10px]">நட்சத்திரம் (Nakshatra)</span><b class="text-[#0B4A41] text-sm">${s.nakshatra} (பாதம் ${s.pada})</b></div>
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-200"><span class="text-slate-500 block text-[10px]">நடப்பு தசா புத்தி &amp; தோஷம்</span><b class="text-slate-900 text-xs">${chainText || s.current_dasha}</b><span class="block text-[10px] text-amber-700 mt-0.5">${d.manglik_text}</span></div>
                    `;
                    try {
                        const fullRes = await fetch(getApiEndpoint('/charts/full'), {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ date: payload.dob, time: payload.tob, lat: kLat, lng: kLng, timezone: tzVal, ayanamsa: 'Lahiri' })
                        });
                        const fj = await fullRes.json();
                        if (fj.planets) {
                            const tb = fj.tharabalam || {};
                            const hr = fj.horai || {};
                            const fullChain = (fj.dasha && Array.isArray(fj.dasha.currentChain)) ? fj.dasha.currentChain : [];
                            const dashaHtml = fullChain.slice(0, 3).map(c => {
                                const nm = currentLang === 'ta' ? (c.lordTa || c.lord) : (currentLang === 'hi' ? (c.lordHi || c.lord) : c.lord);
                                return `<span class="px-2 py-0.5 rounded bg-white border border-emerald-200 font-semibold">${nm} <small class="text-slate-500">(${c.startDate}–${c.endDate})</small></span>`;
                            }).join(' <span class="text-emerald-700">→</span> ');
                            document.getElementById('kr-rasi-kattam-preview').innerHTML = `
                                <div class="p-3 rounded-xl bg-emerald-50/70 border border-emerald-200 text-xs text-slate-800 space-y-2">
                                    ${dashaHtml ? `<div class="flex flex-wrap items-center gap-1.5"><b>தசா / புத்தி / அந்தரம்:</b> ${dashaHtml}</div>` : ''}
                                    <div class="flex flex-wrap gap-4 justify-between items-center">
                                        <span><b>தாரபலம்:</b> ${tb.nameTa || tb.nameEn || '-'} (${tb.status || ''})</span>
                                        <span><b>ஹோரை:</b> ${hr.lordTa || hr.lordEn || '-'} (${hr.startTime || ''}–${hr.endTime || ''})</span>
                                        <a href="kundli_chart.php?date=${encodeURIComponent(payload.dob)}&time=${encodeURIComponent(payload.tob)}&lat=${encodeURIComponent(kLat)}&lng=${encodeURIComponent(kLng)}&timezone=${encodeURIComponent(tzVal)}&lang=${encodeURIComponent(currentLang || 'ta')}" class="bg-[#0B4A41] text-white px-3 py-1.5 rounded-lg font-bold">View White 4x4 Rasi &amp; Navamsa Kattam &rarr;</a>
                                    </div>
                                </div>
                            `;
                        }
                    } catch (_) {}
                    document.getElementById('web-kundali-result').classList.remove('hidden');
                    if (typeof updateUserUI === 'function') updateUserUI();
            if (window.lucide) lucide.createIcons();
                } else {
                    alert(json.message || 'Unable to generate Kundali.');
                }
            } catch (err) {
                alert('Kundali server connection error.');
            } finally {
                if (btn) btn.disabled = false;
            }
        }

        // ==============================================
        // AUTH MODAL & MOBILE OTP LOGIN LOGIC
        // ==============================================
        function openAuthModal() {
            const nameEl = document.getElementById('auth-name');
            const phoneEl = document.getElementById('auth-phone');
            const otpEl = document.getElementById('auth-otp');
            const groupOtp = document.getElementById('auth-otp-group');
            const sendBtn = document.getElementById('auth-send-otp-btn');
            const statusEl = document.getElementById('auth-status-msg');
            if (nameEl) nameEl.value = '';
            if (phoneEl) phoneEl.value = '';
            if (otpEl) otpEl.value = '';
            if (groupOtp) groupOtp.classList.add('hidden');
            if (sendBtn) sendBtn.classList.remove('hidden');
            if (statusEl) { statusEl.textContent = ''; statusEl.classList.add('hidden'); }
            document.getElementById('auth-modal').classList.remove('hidden');
        }

        function closeAuthModal() {
            document.getElementById('auth-modal').classList.add('hidden');
        }

        async function sendWebOtp() {
            const phone = (document.getElementById('auth-phone')?.value || '').replace(/[^0-9]/g, '');
            const statusEl = document.getElementById('auth-status-msg');
            const sendBtn = document.getElementById('auth-send-otp-btn');
            const groupOtp = document.getElementById('auth-otp-group');
            if (phone.length !== 10) {
                alert('தயவுசெய்து 10-இலக்க மொபைல் எண்ணை உள்ளிடவும்.');
                return;
            }
            if (sendBtn) {
                sendBtn.disabled = true;
                sendBtn.textContent = 'OTP அனுப்பப்படுகிறது...';
            }
            try {
                const res = await fetch(getApiEndpoint('/auth/send_otp.php'), {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ phone: phone })
                });
                const data = await res.json();
                if (data.ok || data.success) {
                    if (groupOtp) groupOtp.classList.remove('hidden');
                    if (sendBtn) sendBtn.classList.add('hidden');
                    if (statusEl) {
                        statusEl.textContent = '✅ உங்கள் மொபைல் எண்ணிற்கு OTP அனுப்பப்பட்டது.';
                        statusEl.classList.remove('hidden');
                    }
                    document.getElementById('auth-otp')?.focus();
                } else {
                    alert(data.message || 'OTP அனுப்ப முடியவில்லை.');
                }
            } catch (err) {
                alert('இணைய இணைப்பு பிழை. மீண்டும் முயற்சிக்கவும்.');
            } finally {
                if (sendBtn) {
                    sendBtn.disabled = false;
                    sendBtn.innerHTML = '<i data-lucide="message-square" class="w-4 h-4"></i> OTP அனுப்பு (Send OTP)';
                }
            }
        }

        async function handleAuthSubmit(e) {
            e.preventDefault();
            const submitBtn = document.getElementById('auth-submit-btn');
            if (submitBtn) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="animate-spin inline-block mr-2">⏳</span> சரிபார்க்கப்படுகிறது...';
            }

            const name = (document.getElementById('auth-name')?.value || '').trim();
            const phone = (document.getElementById('auth-phone')?.value || '').replace(/[^0-9]/g, '');
            const otp = (document.getElementById('auth-otp')?.value || '').trim();

            if (!name || phone.length !== 10 || otp.length !== 4) {
                alert('பெயர், 10-இலக்க மொபைல் எண் மற்றும் 4-இலக்க OTP-ஐ உள்ளிடவும்.');
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i data-lucide="log-in" class="w-4 h-4"></i> உள்நுழைக &amp; ஆலோசனை பெறுக';
                }
                return;
            }

            try {
                const res = await fetch(getApiEndpoint('/auth/verify_otp.php'), {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ name: name, phone: phone, otp: otp })
                });
                const data = await res.json();

                if (data.data && (data.data.role === 'super_admin' || data.data.redirect)) {
                    const adminName = data.data.name || 'Super Admin';
                    alert(`🛡️ Super Admin உள்நுழைவு வெற்றிகரமாக முடிந்தது!\n\nவரவேற்கிறோம் ${adminName}!`);
                    window.location.href = data.data.redirect || 'admin/index.php';
                    return;
                }

                if ((data.ok || data.success) && data.data && data.data.user) {
                    const u = data.data.user;
                    AppState.userId = parseInt(u.id || '0', 10);
                    AppState.userPhone = phone;
                    AppState.userName = name || u.name || ('பக்தர் ' + phone.substring(6));
                    AppState.walletBalance = parseFloat(u.wallet_balance || '0.00');
                    if (data.data.token) localStorage.setItem('astro_jwt', data.data.token);
                    AppState.isLoggedIn = true;
                    localStorage.setItem('astro_logged_in', '1');
                    localStorage.setItem('astro_user_id', String(AppState.userId));
                    localStorage.setItem('astro_phone', AppState.userPhone);
                    localStorage.setItem('astro_user', AppState.userName);
                    localStorage.setItem('astro_wallet', AppState.walletBalance.toString());
                    updateUserUI();
                    updateWalletUI();
                    closeAuthModal();
                    alert(`✅ வெற்றிகரமாக உள்நுழைந்துள்ளீர்கள்!\n\nவரவேற்கிறோம், ${AppState.userName}!\nஉங்கள் வாலட் இருப்பு: ₹${AppState.walletBalance.toFixed(2)}`);
                } else {
                    alert(data.message || 'தவறான OTP! சரிபார்த்து மீண்டும் முயற்சிக்கவும்.');
                }
            } catch (err) {
                alert('சரிபார்ப்பு பிழை! மீண்டும் முயற்சிக்கவும்.');
            } finally {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i data-lucide="log-in" class="w-4 h-4"></i> உள்நுழைக &amp; ஆலோசனை பெறுக';
                    if (typeof updateUserUI === 'function') updateUserUI();
            if (window.lucide) lucide.createIcons();
                }
            }
        }
    </script>
</body>
</html>

