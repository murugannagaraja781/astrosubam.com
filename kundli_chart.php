<?php
// kundli_chart.php - Interactive South Indian Rasi & Navamsa Kattam + Tharabalam, Horai, Panchangam & Kilamai
declare(strict_types=1);

require_once __DIR__ . '/helpers/KundaliEngine.php';
require_once __DIR__ . '/components/south_indian_kundli.php';

$date = $_GET['date'] ?? '1996-08-15';
$time = $_GET['time'] ?? '10:30';
$lat  = (float)($_GET['lat'] ?? 13.0827);
$lng  = (float)($_GET['lng'] ?? 80.2707);
$tz   = (float)($_GET['timezone'] ?? 5.5);
$ayan = $_GET['ayanamsa'] ?? 'Lahiri';
$rawLang = strtolower(trim((string)($_GET['lang'] ?? 'ta')));
$lang = in_array($rawLang, ['ta', 'en', 'hi'], true) ? $rawLang : 'ta';

$chart = KundaliEngine::calculateFullChart([
    'date'     => $date,
    'time'     => $time,
    'lat'      => $lat,
    'lng'      => $lng,
    'timezone' => $tz,
    'ayanamsa' => $ayan,
]);

$i18n = [
    'ta' => [
        'title'           => 'ஜாதகக் கட்டம் • ராசி, நவாம்சம், தாரபலம் & ஹோரை',
        'subtitle'        => 'வேத ஜோதிட கணிப்பு • தென்னிந்திய கட்டம்',
        'calcBtn'         => 'கணிக்கவும்',
        'tab_rasi'        => 'ராசிக்கட்டம் & நவாம்சம்',
        'tab_thara_horai' => 'தாரபலம் & ஹோரை',
        'tab_panchanga'   => 'பஞ்சாங்கம் & கிழமை',
        'tab_planets'     => 'கிரக நிலை & தசா',
        'kilamai'         => 'கிழமை (வாரம்)',
        'dayLord'         => 'நாள் அதிபதி',
        'tithi'           => 'திதி',
        'nakshatra'       => 'நட்சத்திரம் (பாதம்)',
        'yoga'            => 'யோகம்',
        'karana'          => 'கரணம்',
        'dasha'           => 'நடப்பு மகாதசை',
        'balance'         => 'ஜனன தசா இருப்பு',
        'years'           => 'ஆண்டுகள்',
        'tharaTitle'      => 'இன்றைய தாரபலம் (Tharabalam)',
        'birthNak'        => 'ஜென்ம நட்சத்திரம்',
        'todayNak'        => 'இன்றைய நட்சத்திரம்',
        'taraName'        => 'தாரை',
        'horaiTitle'      => 'இன்றைய ஹோரை நேரம் (Horai)',
        'currentHorai'    => 'தற்போதைய ஹோரை',
        'nextHorai'       => 'அடுத்த ஹோரை',
        'upcomingHorai'   => 'அடுத்த 8 மணி நேர ஹோரை அட்டவணை',
        'goodFor'         => 'உகந்த காரியங்கள்',
        'planet'          => 'கிரகம்',
        'degree'          => 'பாகை',
        'sign'            => 'ராசி',
        'house'           => 'பாவம்',
        'starSub'         => 'நட்சத்திர / உப அதிபதி',
        'status'          => 'நிலை',
        'retro'           => 'வக்ரம் (வ)',
        'combust'         => 'அஸ்தமனம்',
        'exalted'         => 'உச்சம்',
        'debilitated'     => 'நீசம்',
        'direct'          => 'நேர்',
        'dashaTimeline'   => 'விம்ஷோத்தரி மகாதசை அட்டவணை',
        'period'          => 'காலம்',
        'backHome'        => '← முகப்பு',
    ],
    'en' => [
        'title'           => 'Kundli Chart • Rasi, Navamsa, Tharabalam & Horai',
        'subtitle'        => 'Vedic Sidereal Calculation • South Indian Chart',
        'calcBtn'         => 'Calculate',
        'tab_rasi'        => 'Rasi & Navamsa (D9)',
        'tab_thara_horai' => 'Tharabalam & Horai',
        'tab_panchanga'   => 'Panchangam & Weekday',
        'tab_planets'     => 'Planets & Dasha',
        'kilamai'         => 'Weekday (Kilamai)',
        'dayLord'         => 'Day Lord',
        'tithi'           => 'Tithi',
        'nakshatra'       => 'Nakshatra (Pada)',
        'yoga'            => 'Yoga',
        'karana'          => 'Karana',
        'dasha'           => 'Current Mahadasha',
        'balance'         => 'Birth Dasha Balance',
        'years'           => 'Years',
        'tharaTitle'      => "Today's Tharabalam",
        'birthNak'        => 'Birth Nakshatra',
        'todayNak'        => "Today's Transit Nakshatra",
        'taraName'        => 'Tara',
        'horaiTitle'      => "Today's Planetary Horai",
        'currentHorai'    => 'Current Horai',
        'nextHorai'       => 'Next Horai',
        'upcomingHorai'   => 'Upcoming 8-Hour Horai Schedule',
        'goodFor'         => 'Favorable For',
        'planet'          => 'Planet',
        'degree'          => 'Degree',
        'sign'            => 'Sign (Rasi)',
        'house'           => 'House',
        'starSub'         => 'Star / Sub Lord',
        'status'          => 'Status',
        'retro'           => 'Retrograde (R)',
        'combust'         => 'Combust',
        'exalted'         => 'Exalted',
        'debilitated'     => 'Debilitated',
        'direct'          => 'Direct',
        'dashaTimeline'   => 'Vimshottari Mahadasha Timeline',
        'period'          => 'Period',
        'backHome'        => '← Home',
    ],
    'hi' => [
        'title'           => 'कुंडली चक्र • राशि, नवांश, ताराबल एवं होरा',
        'subtitle'        => 'वैदिक ज्योतिष गणना • दक्षिण भारतीय चक्र',
        'calcBtn'         => 'गणना करें',
        'tab_rasi'        => 'राशि एवं नवांश (D9)',
        'tab_thara_horai' => 'ताराबल एवं होरा',
        'tab_panchanga'   => 'पंचांग एवं वार',
        'tab_planets'     => 'ग्रह स्थिति एवं दशा',
        'kilamai'         => 'वार (दिन)',
        'dayLord'         => 'वार स्वामी',
        'tithi'           => 'तिथि',
        'nakshatra'       => 'नक्षत्र (पद)',
        'yoga'            => 'योग',
        'karana'          => 'करण',
        'dasha'           => 'वर्तमान महादशा',
        'balance'         => 'जन्म दशा शेष',
        'years'           => 'वर्ष',
        'tharaTitle'      => 'आज का ताराबल (Tharabalam)',
        'birthNak'        => 'जन्म नक्षत्र',
        'todayNak'        => 'आज का नक्षत्र',
        'taraName'        => 'तारा',
        'horaiTitle'      => 'आज की होरा (Horai)',
        'currentHorai'    => 'वर्तमान होरा',
        'nextHorai'       => 'अगली होरा',
        'upcomingHorai'   => 'आगामी 8 घंटे की होरा सारणी',
        'goodFor'         => 'उपयुक्त कार्य',
        'planet'          => 'ग्रह',
        'degree'          => 'अंश',
        'sign'            => 'राशि',
        'house'           => 'भाव',
        'starSub'         => 'नक्षत्र / उप स्वामी',
        'status'          => 'स्थिति',
        'retro'           => 'वक्री (R)',
        'combust'         => 'अस्त',
        'exalted'         => 'उच्च',
        'debilitated'     => 'नीच',
        'direct'          => 'मार्गी',
        'dashaTimeline'   => 'विंशोत्तरी महादशा सारणी',
        'period'          => 'अवधि',
        'backHome'        => '← मुख्य पृष्ठ',
    ],
];
$t = $i18n[$lang];
$sfx = $lang === 'ta' ? 'Ta' : ($lang === 'hi' ? 'Hi' : '');

$panch = $chart['panchanga'];
$thara = $chart['tharabalam'];
$horai = $chart['horai'];
$dasha = $chart['dasha'];

$pick = static function (array $arr, string $base, string $sfx, string $fallback = ''): string {
    if ($sfx !== '' && isset($arr[$base . $sfx]) && $arr[$base . $sfx] !== '') {
        return (string)$arr[$base . $sfx];
    }
    return (string)($arr[$base] ?? $fallback);
};
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($lang) ?>">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>AstroSubam • <?= htmlspecialchars($t['title']) ?></title>
  <style>
    * { box-sizing: border-box; }
    body { margin: 0; padding: 18px; background: #F8FAFC; color: #0F172A; font-family: 'Segoe UI', Roboto, system-ui, sans-serif; }
    .container { max-width: 1120px; margin: 0 auto; }
    .topbar { background: #0B4A41; color: #FFFFFF; padding: 16px 20px; border-radius: 16px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 16px; box-shadow: 0 8px 24px rgba(11, 74, 65, 0.16); }
    .topbar h1 { margin: 0; font-size: 19px; color: #FACC15; }
    .topbar .sub { font-size: 12px; color: #A7F3D0; margin-top: 2px; }
    .back-link { color: #FFFFFF; text-decoration: none; background: rgba(255,255,255,0.14); padding: 7px 12px; border-radius: 8px; font-size: 12px; font-weight: 700; }
    .form-bar { display: flex; flex-wrap: wrap; gap: 10px; background: #FFFFFF; border: 1px solid #E2E8F0; padding: 12px; border-radius: 14px; margin-bottom: 16px; box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04); }
    .form-bar input, .form-bar select { background: #F8FAFC; color: #0F172A; border: 1px solid #CBD5E1; border-radius: 8px; padding: 8px 10px; font-size: 13px; }
    .form-bar button { background: linear-gradient(135deg, #FACC15, #F59E0B); color: #031713; border: none; border-radius: 8px; padding: 9px 18px; font-weight: 800; cursor: pointer; font-size: 13px; }

    /* Tabs directly above Rasi Kattam */
    .tabs-bar { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; background: #FFFFFF; padding: 8px; border-radius: 14px; border: 1px solid #E2E8F0; }
    .tab-btn { border: 1px solid transparent; background: #F1F5F9; color: #334155; padding: 10px 16px; border-radius: 10px; font-size: 13px; font-weight: 700; cursor: pointer; transition: all 0.18s ease; }
    .tab-btn:hover { background: #E2E8F0; }
    .tab-btn.active { background: #0B4A41; color: #FFFFFF; border-color: #0B4A41; box-shadow: 0 4px 12px rgba(11, 74, 65, 0.2); }
    .tab-pane { display: none; }
    .tab-pane.active { display: block; }

    .grid-2 { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 16px; }
    .panel { background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 14px; padding: 16px; box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05); }
    .panel h2 { margin: 0 0 12px; font-size: 16px; color: #0B4A41; display: flex; align-items: center; justify-content: space-between; gap: 8px; }
    .badge-ok { background: #DCFCE7; color: #166534; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; }
    .badge-bad { background: #FEE2E2; color: #991B1B; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; }
    .badge-warn { background: #FEF3C7; color: #92400E; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; }

    .kv-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 10px; }
    .kv-card { background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 11px 13px; }
    .kv-label { font-size: 11px; color: #64748B; font-weight: 700; text-transform: uppercase; letter-spacing: 0.03em; }
    .kv-val { font-size: 15px; font-weight: 800; color: #0F172A; margin-top: 3px; }

    .horai-list { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 10px; margin-top: 12px; }
    .horai-slot { border: 1px solid #E2E8F0; border-radius: 10px; padding: 10px 12px; background: #FFFDF7; }
    .horai-slot.now { border-color: #F59E0B; background: #FEFCE8; }

    table { width: 100%; border-collapse: collapse; background: #FFFFFF; border-radius: 12px; overflow: hidden; font-size: 13px; border: 1px solid #E2E8F0; }
    th, td { padding: 10px 12px; border-bottom: 1px solid #E2E8F0; text-align: left; }
    th { background: #0B4A41; color: #FACC15; font-weight: 700; }
    tr:hover td { background: #F8FAFC; }

    .dasha-layout { display: grid; grid-template-columns: 1fr 290px; gap: 16px; align-items: start; }
    .dasha-tables-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
    .dasha-box { background: #FFFFFF; border: 1px solid #CBD5E1; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
    .dasha-box-hdr { background: #5C1A0B; color: #FFFFFF; font-size: 13px; font-weight: 800; text-align: center; padding: 8px 10px; }
    .dasha-tbl { width: 100%; border-collapse: collapse; font-size: 12px; border: none; border-radius: 0; }
    .dasha-tbl th { background: #F8FAFC; color: #334155; font-size: 11px; padding: 7px 9px; border-bottom: 1px solid #E2E8F0; }
    .dasha-tbl td { padding: 7px 9px; border-bottom: 1px solid #F1F5F9; cursor: pointer; font-weight: 600; color: #0F172A; }
    .dasha-tbl tr.is-selected td { background: #FEF3C7; color: #9A3412; font-weight: 800; }
    .dasha-tbl tr.is-now td:first-child { border-left: 3px solid #0B4A41; }
    .dasha-current-card { background: #FFFFFF; border: 1px solid #E2E8F0; border-radius: 12px; padding: 18px 16px; text-align: center; box-shadow: 0 4px 16px rgba(15,23,42,0.06); position: sticky; top: 16px; }
    .dasha-current-card h3 { margin: 0 0 14px; color: #5C1A0B; font-size: 17px; font-weight: 800; border-bottom: 1px solid #F1F5F9; padding-bottom: 10px; }
    .dasha-cur-line { font-size: 14px; font-weight: 800; color: #1E3A8A; margin: 7px 0; }
    .dasha-cur-age { margin-top: 14px; padding-top: 12px; border-top: 1px solid #F1F5F9; font-size: 13px; font-weight: 800; color: #B45309; }
    .dasha-cur-span { margin-top: 6px; font-size: 12px; font-weight: 700; color: #0284C7; }
    @media (max-width: 960px) {
      .dasha-layout { grid-template-columns: 1fr; }
      .dasha-current-card { position: static; }
    }
    @media (max-width: 640px) {
      .dasha-tables-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
<div class="container">
  <div class="topbar">
    <div>
      <h1><?= htmlspecialchars($t['title']) ?></h1>
      <div class="sub"><?= htmlspecialchars($t['subtitle']) ?> • <?= htmlspecialchars($chart['meta']['date']) ?> <?= htmlspecialchars($chart['meta']['time']) ?></div>
    </div>
    <a class="back-link" href="index.php"><?= htmlspecialchars($t['backHome']) ?></a>
  </div>

  <form class="form-bar" method="get">
    <input type="date" name="date" value="<?= htmlspecialchars($chart['meta']['date']) ?>" />
    <input type="time" name="time" value="<?= htmlspecialchars($chart['meta']['time']) ?>" />
    <div style="position:relative;display:inline-block;">
      <input type="text" id="kc-place" name="place" value="<?= htmlspecialchars((string)($_GET['place'] ?? 'Chennai, Tamil Nadu')) ?>" placeholder="City / Place..." autocomplete="off" oninput="searchKcLoc(this.value)" onfocus="searchKcLoc(this.value)" style="width:170px;" />
      <div id="kc-place-dd" style="display:none;position:absolute;left:0;top:100%;margin-top:4px;width:260px;background:#fff;border:1px solid #cbd5e1;border-radius:10px;box-shadow:0 10px 25px rgba(0,0,0,0.14);z-index:99;max-height:220px;overflow-y:auto;"></div>
    </div>
    <input type="number" step="0.0001" id="kc-lat" name="lat" value="<?= $lat ?>" style="width:88px" placeholder="Lat" />
    <input type="number" step="0.0001" id="kc-lng" name="lng" value="<?= $lng ?>" style="width:88px" placeholder="Lng" />
    <input type="hidden" id="kc-tz" name="timezone" value="<?= $tz ?>" />
    <select name="ayanamsa">
      <option value="Lahiri" <?= $ayan === 'Lahiri' ? 'selected' : '' ?>>Lahiri</option>
      <option value="KP" <?= $ayan === 'KP' ? 'selected' : '' ?>>KP</option>
    </select>
    <select name="lang" onchange="this.form.submit()">
      <option value="ta" <?= $lang === 'ta' ? 'selected' : '' ?>>தமிழ் (Tamil)</option>
      <option value="en" <?= $lang === 'en' ? 'selected' : '' ?>>English</option>
      <option value="hi" <?= $lang === 'hi' ? 'selected' : '' ?>>हिन्दी (Hindi)</option>
    </select>
    <button type="submit"><?= htmlspecialchars($t['calcBtn']) ?></button>
  </form>

  <!-- TABS NEXT TO RASI KATTAM -->
  <div class="tabs-bar" role="tablist">
    <button type="button" class="tab-btn active" onclick="openKundliTab('tab-rasi', this)">🟧 <?= htmlspecialchars($t['tab_rasi']) ?></button>
    <button type="button" class="tab-btn" onclick="openKundliTab('tab-thara-horai', this)">🌟 <?= htmlspecialchars($t['tab_thara_horai']) ?></button>
    <button type="button" class="tab-btn" onclick="openKundliTab('tab-panchanga', this)">📅 <?= htmlspecialchars($t['tab_panchanga']) ?></button>
    <button type="button" class="tab-btn" onclick="openKundliTab('tab-planets', this)">🪐 <?= htmlspecialchars($t['tab_planets']) ?></button>
  </div>

  <!-- TAB 1: Rasi & Navamsa Kattam -->
  <div id="tab-rasi" class="tab-pane active">
    <?= renderSouthIndianKundli($chart, $lang) ?>
  </div>

  <!-- TAB 2: Tharabalam & Horai (தாரபலம் & ஹோரை) -->
  <div id="tab-thara-horai" class="tab-pane">
    <div class="grid-2">
      <div class="panel">
        <h2>
          <span>🌟 <?= htmlspecialchars($t['tharaTitle']) ?></span>
          <span class="<?= !empty($thara['isFavorable']) ? 'badge-ok' : 'badge-bad' ?>">
            <?= htmlspecialchars($lang === 'ta' ? ($thara['statusTa'] ?? $thara['status']) : ($lang === 'hi' ? ($thara['statusHi'] ?? $thara['status']) : $thara['status'])) ?>
          </span>
        </h2>
        <div class="kv-grid">
          <div class="kv-card">
            <div class="kv-label"><?= htmlspecialchars($t['birthNak']) ?></div>
            <div class="kv-val"><?= htmlspecialchars($pick($thara, 'birthNakshatra', $sfx)) ?></div>
          </div>
          <div class="kv-card">
            <div class="kv-label"><?= htmlspecialchars($t['todayNak']) ?></div>
            <div class="kv-val"><?= htmlspecialchars($pick($thara, 'todayNakshatra', $sfx)) ?></div>
          </div>
          <div class="kv-card">
            <div class="kv-label"><?= htmlspecialchars($t['taraName']) ?> (#<?= (int)$thara['taraNumber'] ?>)</div>
            <div class="kv-val"><?= htmlspecialchars($lang === 'ta' ? $thara['nameTa'] : ($lang === 'hi' ? $thara['nameHi'] : $thara['nameEn'])) ?></div>
          </div>
        </div>
        <p style="margin:12px 0 0;font-size:13px;color:#334155;background:#F8FAFC;padding:10px 12px;border-radius:10px;border:1px solid #E2E8F0;">
          <?= htmlspecialchars($lang === 'ta' ? ($thara['meaningTa'] ?? '') : ($lang === 'hi' ? ($thara['meaningHi'] ?? '') : ($thara['meaningEn'] ?? ''))) ?>
        </p>
      </div>

      <div class="panel">
        <h2>
          <span>⏳ <?= htmlspecialchars($t['horaiTitle']) ?></span>
          <span class="<?= ($horai['nature'] ?? '') === 'Good' ? 'badge-ok' : (($horai['nature'] ?? '') === 'Caution' ? 'badge-bad' : 'badge-warn') ?>">
            <?= htmlspecialchars($lang === 'ta' ? ($horai['natureTa'] ?? $horai['nature']) : ($lang === 'hi' ? ($horai['natureHi'] ?? $horai['nature']) : $horai['nature'])) ?>
          </span>
        </h2>
        <div class="kv-grid">
          <div class="kv-card">
            <div class="kv-label"><?= htmlspecialchars($t['currentHorai']) ?> (<?= htmlspecialchars($horai['startTime'] . '–' . $horai['endTime']) ?>)</div>
            <div class="kv-val"><?= htmlspecialchars($lang === 'ta' ? $horai['lordTa'] : ($lang === 'hi' ? $horai['lordHi'] : $horai['lordEn'])) ?></div>
          </div>
          <div class="kv-card">
            <div class="kv-label"><?= htmlspecialchars($t['nextHorai']) ?></div>
            <div class="kv-val"><?= htmlspecialchars($lang === 'ta' ? $horai['nextLordTa'] : ($lang === 'hi' ? ($horai['nextLordHi'] ?? $horai['nextLord']) : ($horai['nextLordEn'] ?? $horai['nextLord']))) ?></div>
          </div>
          <div class="kv-card">
            <div class="kv-label"><?= htmlspecialchars($t['kilamai']) ?></div>
            <div class="kv-val"><?= htmlspecialchars($lang === 'ta' ? ($horai['todayWeekdayTa'] ?? '') : ($lang === 'hi' ? ($horai['todayWeekdayHi'] ?? '') : ($horai['todayWeekday'] ?? ''))) ?></div>
          </div>
        </div>
        <p style="margin:12px 0 0;font-size:13px;color:#334155;background:#FFFDF7;padding:10px 12px;border-radius:10px;border:1px solid #FDE68A;">
          <strong><?= htmlspecialchars($t['goodFor']) ?>:</strong>
          <?= htmlspecialchars($lang === 'ta' ? ($horai['goodTa'] ?? '') : ($lang === 'hi' ? ($horai['goodHi'] ?? '') : ($horai['goodEn'] ?? ''))) ?>
        </p>
      </div>
    </div>

    <div class="panel" style="margin-top:16px;">
      <h2><span>🕒 <?= htmlspecialchars($t['upcomingHorai']) ?></span></h2>
      <div class="horai-list">
        <?php foreach (($horai['upcoming'] ?? []) as $idx => $hItem): ?>
        <div class="horai-slot <?= $idx === 0 ? 'now' : '' ?>">
          <div style="display:flex;justify-content:space-between;align-items:center;font-size:12px;color:#64748B;font-weight:700;">
            <span><?= htmlspecialchars($hItem['slot']) ?></span>
            <span><?= htmlspecialchars($lang === 'ta' ? ($hItem['natureTa'] ?? $hItem['nature']) : ($lang === 'hi' ? ($hItem['natureHi'] ?? $hItem['nature']) : $hItem['nature'])) ?></span>
          </div>
          <div style="font-size:15px;font-weight:800;color:#0B4A41;margin:4px 0;">
            <?= htmlspecialchars($lang === 'ta' ? $hItem['lordTa'] : ($lang === 'hi' ? $hItem['lordHi'] : $hItem['lordEn'])) ?>
          </div>
          <div style="font-size:11px;color:#475569;">
            <?= htmlspecialchars($lang === 'ta' ? ($hItem['goodTa'] ?? '') : ($lang === 'hi' ? ($hItem['goodHi'] ?? '') : ($hItem['goodEn'] ?? ''))) ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>

  <!-- TAB 3: Panchangam & Kilamai (பஞ்சாங்கம் & கிழமை) -->
  <div id="tab-panchanga" class="tab-pane">
    <div class="panel">
      <h2><span>📅 <?= htmlspecialchars($t['tab_panchanga']) ?></span></h2>
      <div class="kv-grid">
        <div class="kv-card">
          <div class="kv-label"><?= htmlspecialchars($t['kilamai']) ?></div>
          <div class="kv-val"><?= htmlspecialchars($pick($panch, 'weekday', $sfx)) ?></div>
        </div>
        <div class="kv-card">
          <div class="kv-label"><?= htmlspecialchars($t['dayLord']) ?></div>
          <div class="kv-val"><?= htmlspecialchars($pick($panch, 'weekdayLord', $sfx)) ?></div>
        </div>
        <div class="kv-card">
          <div class="kv-label"><?= htmlspecialchars($t['tithi']) ?></div>
          <div class="kv-val"><?= htmlspecialchars($pick($panch, 'tithi', $sfx)) ?></div>
        </div>
        <div class="kv-card">
          <div class="kv-label"><?= htmlspecialchars($t['nakshatra']) ?></div>
          <div class="kv-val"><?= htmlspecialchars($pick($panch, 'nakshatra', $sfx) . ' (' . $panch['nakshatraPada'] . ')') ?></div>
        </div>
        <div class="kv-card">
          <div class="kv-label"><?= htmlspecialchars($t['yoga']) ?></div>
          <div class="kv-val"><?= htmlspecialchars($pick($panch, 'yoga', $sfx)) ?></div>
        </div>
        <div class="kv-card">
          <div class="kv-label"><?= htmlspecialchars($t['karana']) ?></div>
          <div class="kv-val"><?= htmlspecialchars($pick($panch, 'karana', $sfx)) ?></div>
        </div>
        <div class="kv-card">
          <div class="kv-label"><?= htmlspecialchars($t['dasha']) ?></div>
          <div class="kv-val"><?= htmlspecialchars($pick($dasha, 'currentMahadasha', $sfx)) ?></div>
        </div>
        <div class="kv-card">
          <div class="kv-label"><?= htmlspecialchars($t['balance']) ?></div>
          <div class="kv-val"><?= htmlspecialchars((string)$dasha['birthBalanceYears'] . ' ' . $t['years']) ?></div>
        </div>
      </div>
    </div>
  </div>

  <!-- TAB 4: Planets & Dasha -->
  <div id="tab-planets" class="tab-pane">
    <table>
      <thead>
        <tr>
          <th><?= htmlspecialchars($t['planet']) ?></th>
          <th><?= htmlspecialchars($t['degree']) ?></th>
          <th><?= htmlspecialchars($t['sign']) ?></th>
          <th><?= htmlspecialchars($t['house']) ?></th>
          <th><?= htmlspecialchars($t['nakshatra']) ?></th>
          <th><?= htmlspecialchars($t['starSub']) ?></th>
          <th><?= htmlspecialchars($t['status']) ?></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($chart['planets'] as $p):
          $stLabel = $t['direct'];
          if (!empty($p['isRetrograde'])) $stLabel = $t['retro'];
          elseif (!empty($p['isExalted'])) $stLabel = $t['exalted'];
          elseif (!empty($p['isDebilitated'])) $stLabel = $t['debilitated'];
          elseif (!empty($p['isCombust'])) $stLabel = $t['combust'];
        ?>
        <tr>
          <td><strong><?= htmlspecialchars($pick($p, 'name', $sfx)) ?></strong></td>
          <td><?= htmlspecialchars($p['degreeFormatted']) ?></td>
          <td><?= htmlspecialchars($pick($p, 'signName', $sfx)) ?></td>
          <td><?= (int)$p['house'] ?></td>
          <td><?= htmlspecialchars($pick($p, 'nakshatra', $sfx) . ' (' . $p['nakshatraPada'] . ')') ?></td>
          <td><?= htmlspecialchars($pick($p, 'starLord', $sfx) . ' / ' . $pick($p, 'subLord', $sfx)) ?></td>
          <td><?= htmlspecialchars($stLabel) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div class="panel" style="margin-top:16px;">
      <h2><span>🪐 <?= htmlspecialchars($t['dashaTimeline']) ?> (<?= $lang === 'ta' ? 'தசைகள் • புத்திகள் • அந்தரம் • சூட்சமம்' : ($lang === 'hi' ? 'दशा • भुक्ति • अंतर • सूक्ष्म' : 'Dasha • Bhukti • Antaram • Sookshma') ?>)</span></h2>
      <div class="dasha-layout">
        <div class="dasha-tables-grid">
          <div class="dasha-box">
            <div class="dasha-box-hdr"><?= $lang === 'ta' ? 'தசைகள்' : ($lang === 'hi' ? 'दशाएं' : 'Mahadasha') ?></div>
            <table class="dasha-tbl">
              <thead><tr><th><?= $lang === 'ta' ? 'தசை' : 'Lord' ?></th><th><?= $lang === 'ta' ? 'ஆரம்பம்' : 'Start' ?></th><th><?= $lang === 'ta' ? 'முடிவு' : 'End' ?></th></tr></thead>
              <tbody id="tbl-maha"></tbody>
            </table>
          </div>
          <div class="dasha-box">
            <div class="dasha-box-hdr"><?= $lang === 'ta' ? 'புத்திகள்' : ($lang === 'hi' ? 'भुक्ति' : 'Bhukti') ?></div>
            <table class="dasha-tbl">
              <thead><tr><th><?= $lang === 'ta' ? 'புத்தி' : 'Lord' ?></th><th><?= $lang === 'ta' ? 'ஆரம்பம்' : 'Start' ?></th><th><?= $lang === 'ta' ? 'முடிவு' : 'End' ?></th></tr></thead>
              <tbody id="tbl-bhukti"></tbody>
            </table>
          </div>
          <div class="dasha-box">
            <div class="dasha-box-hdr"><?= $lang === 'ta' ? 'அந்தரம்' : ($lang === 'hi' ? 'अंतर' : 'Antaram') ?></div>
            <table class="dasha-tbl">
              <thead><tr><th><?= $lang === 'ta' ? 'அந்தரம்' : 'Lord' ?></th><th><?= $lang === 'ta' ? 'ஆரம்பம்' : 'Start' ?></th><th><?= $lang === 'ta' ? 'முடிவு' : 'End' ?></th></tr></thead>
              <tbody id="tbl-antaram"></tbody>
            </table>
          </div>
          <div class="dasha-box">
            <div class="dasha-box-hdr"><?= $lang === 'ta' ? 'சூட்சமம்' : ($lang === 'hi' ? 'सूक्ष्म' : 'Sookshma') ?></div>
            <table class="dasha-tbl">
              <thead><tr><th><?= $lang === 'ta' ? 'சூட்சமம்' : 'Lord' ?></th><th><?= $lang === 'ta' ? 'ஆரம்பம்' : 'Start' ?></th><th><?= $lang === 'ta' ? 'முடிவு' : 'End' ?></th></tr></thead>
              <tbody id="tbl-sookshma"></tbody>
            </table>
          </div>
        </div>

        <div class="dasha-current-card" id="dasha-current-box">
          <h3><?= $lang === 'ta' ? 'நடப்பு தசா புத்தி' : ($lang === 'hi' ? 'वर्तमान दशा भुक्ति' : 'Current Dasha Bhukti') ?></h3>
          <div id="dasha-current-lines"></div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
function openKundliTab(paneId, btn) {
  document.querySelectorAll('.tab-pane').forEach(function (el) { el.classList.remove('active'); });
  document.querySelectorAll('.tab-btn').forEach(function (b) { b.classList.remove('active'); });
  var target = document.getElementById(paneId);
  if (target) target.classList.add('active');
  if (btn) btn.classList.add('active');
}

(function () {
  var lang = <?= json_encode($lang) ?>;
  var dashaData = <?= json_encode($dasha, JSON_UNESCAPED_UNICODE) ?>;
  var order = ['Ketu', 'Venus', 'Sun', 'Moon', 'Mars', 'Rahu', 'Jupiter', 'Saturn', 'Mercury'];
  var yearsMap = { Ketu: 7, Venus: 20, Sun: 6, Moon: 10, Mars: 7, Rahu: 18, Jupiter: 16, Saturn: 19, Mercury: 17 };
  var labels = {
    ta: { Ketu: 'கேது', Venus: 'சுக்கிரன்', Sun: 'சூரியன்', Moon: 'சந்திரன்', Mars: 'செவ்வாய்', Rahu: 'ராகு', Jupiter: 'குரு', Saturn: 'சனி', Mercury: 'புதன்' },
    hi: { Ketu: 'केतु', Venus: 'शुक्र', Sun: 'सूर्य', Moon: 'चंद्र', Mars: 'मंगल', Rahu: 'राहु', Jupiter: 'गुरु', Saturn: 'शनि', Mercury: 'बुध' },
    en: { Ketu: 'Ketu', Venus: 'Venus', Sun: 'Sun', Moon: 'Moon', Mars: 'Mars', Rahu: 'Rahu', Jupiter: 'Jupiter', Saturn: 'Saturn', Mercury: 'Mercury' }
  };
  var birthTs = dashaData.birthTs || 0;
  var nowSec = Math.floor(Date.now() / 1000);

  function fmtDate(ts) {
    var d = new Date((ts + 19800) * 1000);
    var dd = String(d.getUTCDate()).padStart(2, '0');
    var mm = String(d.getUTCMonth() + 1).padStart(2, '0');
    var yy = d.getUTCFullYear();
    return dd + '-' + mm + '-' + yy;
  }

  function lName(lord) {
    return (labels[lang] && labels[lang][lord]) || lord;
  }

  function buildChildren(parentLord, fullStartTs, endTs) {
    var idx = order.indexOf(parentLord);
    if (idx < 0) idx = 0;
    var span = endTs - fullStartTs;
    var cursor = fullStartTs;
    var out = [];
    for (var i = 0; i < 9; i++) {
      var l = order[(idx + i) % 9];
      var subSpan = span * (yearsMap[l] / 120.0);
      var subEnd = cursor + subSpan;
      if (subEnd >= birthTs) {
        out.push({
          lord: l,
          fullStartTs: cursor,
          startTs: Math.max(cursor, birthTs),
          endTs: subEnd
        });
      }
      cursor = subEnd;
    }
    return out;
  }

  function findActiveIdx(list) {
    for (var i = 0; i < list.length; i++) {
      if (nowSec >= list[i].startTs && nowSec <= list[i].endTs) return i;
    }
    return 0;
  }

  var mahaList = (dashaData.mahadashas || []).map(function (m) {
    return { lord: m.lord, fullStartTs: m.fullStartTs, startTs: m.startTs, endTs: m.endTs };
  });
  var selM = findActiveIdx(mahaList);
  var selB = 0;
  var selA = 0;
  var selS = 0;

  function renderTable(tbodyId, list, selectedIdx, onSelect) {
    var tb = document.getElementById(tbodyId);
    if (!tb) return;
    tb.innerHTML = '';
    list.forEach(function (it, idx) {
      var tr = document.createElement('tr');
      var isNow = nowSec >= it.startTs && nowSec <= it.endTs;
      if (idx === selectedIdx) tr.classList.add('is-selected');
      if (isNow) tr.classList.add('is-now');
      tr.innerHTML = '<td>' + lName(it.lord) + '</td><td>' + fmtDate(it.startTs) + '</td><td>' + fmtDate(it.endTs) + '</td>';
      tr.onclick = function () { onSelect(idx); };
      tb.appendChild(tr);
    });
  }

  function calcAgeText() {
    if (!birthTs) return '';
    var b = new Date((birthTs + 19800) * 1000);
    var n = new Date((nowSec + 19800) * 1000);
    var yrs = n.getUTCFullYear() - b.getUTCFullYear();
    var mos = n.getUTCMonth() - b.getUTCMonth();
    var days = n.getUTCDate() - b.getUTCDate();
    if (days < 0) {
      mos -= 1;
      var prevDays = new Date(Date.UTC(n.getUTCFullYear(), n.getUTCMonth(), 0)).getUTCDate();
      days += prevDays;
    }
    if (mos < 0) {
      yrs -= 1;
      mos += 12;
    }
    if (lang === 'ta') return 'வயது : ' + yrs + ' வ, ' + mos + ' மா, ' + days + ' நா';
    if (lang === 'hi') return 'आयु : ' + yrs + ' व, ' + mos + ' मा, ' + days + ' दि';
    return 'Age : ' + yrs + ' Y, ' + mos + ' M, ' + days + ' D';
  }

  function renderAll(autoPickNow) {
    if (!mahaList.length) return;
    var bhuktiList = buildChildren(mahaList[selM].lord, mahaList[selM].fullStartTs, mahaList[selM].endTs);
    if (autoPickNow) selB = findActiveIdx(bhuktiList);
    if (selB >= bhuktiList.length) selB = 0;

    var antaramList = bhuktiList.length ? buildChildren(bhuktiList[selB].lord, bhuktiList[selB].fullStartTs, bhuktiList[selB].endTs) : [];
    if (autoPickNow) selA = findActiveIdx(antaramList);
    if (selA >= antaramList.length) selA = 0;

    var sookshmaList = antaramList.length ? buildChildren(antaramList[selA].lord, antaramList[selA].fullStartTs, antaramList[selA].endTs) : [];
    if (autoPickNow) selS = findActiveIdx(sookshmaList);
    if (selS >= sookshmaList.length) selS = 0;

    renderTable('tbl-maha', mahaList, selM, function (idx) {
      selM = idx; selB = 0; selA = 0; selS = 0; renderAll(false);
    });
    renderTable('tbl-bhukti', bhuktiList, selB, function (idx) {
      selB = idx; selA = 0; selS = 0; renderAll(false);
    });
    renderTable('tbl-antaram', antaramList, selA, function (idx) {
      selA = idx; selS = 0; renderAll(false);
    });
    renderTable('tbl-sookshma', sookshmaList, selS, function (idx) {
      selS = idx; renderAll(false);
    });

    var curEl = document.getElementById('dasha-current-lines');
    if (curEl) {
      var lbls = lang === 'ta'
        ? ['தசை', 'புத்தி', 'அந்தரம்', 'சூட்சமம்']
        : (lang === 'hi' ? ['दशा', 'भुक्ति', 'अंतर', 'सूक्ष्म'] : ['Dasha', 'Bhukti', 'Antaram', 'Sookshma']);
      var mNode = mahaList[selM];
      var bNode = bhuktiList[selB];
      var aNode = antaramList[selA];
      var sNode = sookshmaList[selS];
      curEl.innerHTML =
        '<div class="dasha-cur-line">' + lbls[0] + ': ' + (mNode ? lName(mNode.lord) : '-') + '</div>' +
        '<div class="dasha-cur-line">' + lbls[1] + ': ' + (bNode ? lName(bNode.lord) : '-') + '</div>' +
        '<div class="dasha-cur-line">' + lbls[2] + ': ' + (aNode ? lName(aNode.lord) : '-') + '</div>' +
        '<div class="dasha-cur-line">' + lbls[3] + ': ' + (sNode ? lName(sNode.lord) : '-') + '</div>' +
        '<div class="dasha-cur-age">' + calcAgeText() + '</div>' +
        (sNode ? '<div class="dasha-cur-span">' + fmtDate(sNode.startTs) + ' - ' + fmtDate(sNode.endTs) + '</div>' : '');
    }
  }

  renderAll(true);
})();

(function () {
  var cities = [
    { name: 'Chennai, Tamil Nadu', lat: 13.0827, lng: 80.2707, tz: 5.5 },
    { name: 'Madurai, Tamil Nadu', lat: 9.9252, lng: 78.1198, tz: 5.5 },
    { name: 'Coimbatore, Tamil Nadu', lat: 11.0168, lng: 76.9558, tz: 5.5 },
    { name: 'Tiruchirappalli, Tamil Nadu', lat: 10.7905, lng: 78.7047, tz: 5.5 },
    { name: 'Salem, Tamil Nadu', lat: 11.6643, lng: 78.1460, tz: 5.5 },
    { name: 'Tirunelveli, Tamil Nadu', lat: 8.7139, lng: 77.7567, tz: 5.5 },
    { name: 'Erode, Tamil Nadu', lat: 11.3410, lng: 77.7172, tz: 5.5 },
    { name: 'Vellore, Tamil Nadu', lat: 12.9165, lng: 79.1325, tz: 5.5 },
    { name: 'Thanjavur, Tamil Nadu', lat: 10.7870, lng: 79.1378, tz: 5.5 },
    { name: 'Nagercoil, Tamil Nadu', lat: 8.1833, lng: 77.4119, tz: 5.5 },
    { name: 'Puducherry, India', lat: 11.9416, lng: 79.8083, tz: 5.5 },
    { name: 'Bengaluru, Karnataka', lat: 12.9716, lng: 77.5946, tz: 5.5 },
    { name: 'Hyderabad, Telangana', lat: 17.3850, lng: 78.4867, tz: 5.5 },
    { name: 'Kochi, Kerala', lat: 9.9312, lng: 76.2673, tz: 5.5 },
    { name: 'Mumbai, Maharashtra', lat: 19.0760, lng: 72.8777, tz: 5.5 },
    { name: 'New Delhi, India', lat: 28.6139, lng: 77.2090, tz: 5.5 },
    { name: 'Singapore', lat: 1.3521, lng: 103.8198, tz: 8.0 },
    { name: 'Kuala Lumpur, Malaysia', lat: 3.1390, lng: 101.6869, tz: 8.0 },
    { name: 'Dubai, UAE', lat: 25.2048, lng: 55.2708, tz: 4.0 },
    { name: 'London, UK', lat: 51.5074, lng: -0.1278, tz: 0.0 }
  ];
  var kcTimer = null;
  function renderDd(items) {
    var dd = document.getElementById('kc-place-dd');
    if (!dd) return;
    if (!items || !items.length) { dd.style.display = 'none'; return; }
    dd.innerHTML = '';
    items.forEach(function (it) {
      var b = document.createElement('button');
      b.type = 'button';
      b.style.cssText = 'display:block;width:100%;text-align:left;padding:8px 10px;border:none;border-bottom:1px solid #f1f5f9;background:#fff;cursor:pointer;font-size:12px;color:#0f172a;font-weight:600;';
      b.textContent = it.name + ' (' + Number(it.lat).toFixed(2) + ', ' + Number(it.lng).toFixed(2) + ')';
      b.onclick = function () {
        document.getElementById('kc-place').value = it.name;
        document.getElementById('kc-lat').value = Number(it.lat).toFixed(4);
        document.getElementById('kc-lng').value = Number(it.lng).toFixed(4);
        document.getElementById('kc-tz').value = it.tz;
        dd.style.display = 'none';
      };
      dd.appendChild(b);
    });
    dd.style.display = 'block';
  }
  window.searchKcLoc = function (val) {
    var q = (val || '').trim().toLowerCase();
    var local = q ? cities.filter(function (c) { return c.name.toLowerCase().indexOf(q) !== -1; }).slice(0, 6) : cities.slice(0, 8);
    renderDd(local);
    if (kcTimer) clearTimeout(kcTimer);
    if (q.length < 3) return;
    kcTimer = setTimeout(function () {
      fetch('https://nominatim.openstreetmap.org/search?format=json&limit=5&q=' + encodeURIComponent(val.trim()))
        .then(function (r) { return r.json(); })
        .then(function (rows) {
          if (!Array.isArray(rows) || !rows.length) return;
          var merged = local.slice();
          rows.forEach(function (row) {
            var lat = parseFloat(row.lat), lng = parseFloat(row.lon);
            var dn = String(row.display_name || '');
            var isIndia = dn.indexOf('India') !== -1 || (lat >= 6 && lat <= 37 && lng >= 68 && lng <= 98);
            var tz = isIndia ? 5.5 : Math.round((lng / 15) * 2) / 2;
            var nm = dn.split(',').slice(0, 3).join(',');
            if (!merged.some(function (m) { return m.name.toLowerCase() === nm.toLowerCase(); })) {
              merged.push({ name: nm, lat: lat, lng: lng, tz: tz });
            }
          });
          renderDd(merged.slice(0, 8));
        }).catch(function () {});
    }, 320);
  };
  document.addEventListener('click', function (ev) {
    var dd = document.getElementById('kc-place-dd');
    var inp = document.getElementById('kc-place');
    if (dd && inp && !dd.contains(ev.target) && ev.target !== inp) dd.style.display = 'none';
  });
})();
</script>
</body>
</html>
