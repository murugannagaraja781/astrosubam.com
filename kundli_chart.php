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
    <input type="number" step="0.0001" name="lat" value="<?= $lat ?>" style="width:95px" placeholder="Lat" />
    <input type="number" step="0.0001" name="lng" value="<?= $lng ?>" style="width:95px" placeholder="Lng" />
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
      <h2><span>🪐 <?= htmlspecialchars($t['dashaTimeline']) ?></span></h2>
      <div class="kv-grid">
        <?php foreach (($dasha['mahadashas'] ?? []) as $d): ?>
        <div class="kv-card">
          <div class="kv-label"><?= htmlspecialchars((string)$d['startYear'] . ' – ' . (string)$d['endYear']) ?> (<?= htmlspecialchars((string)$d['years'] . ' ' . $t['years']) ?>)</div>
          <div class="kv-val"><?= htmlspecialchars($pick($d, 'lord', $sfx)) ?></div>
        </div>
        <?php endforeach; ?>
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
</script>
</body>
</html>
