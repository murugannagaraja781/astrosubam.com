<?php
// kundli_chart.php - Interactive South Indian Style Rasi & Navamsa Kundli Viewer
declare(strict_types=1);

require_once __DIR__ . '/helpers/KundaliEngine.php';
require_once __DIR__ . '/components/south_indian_kundli.php';

$date = $_GET['date'] ?? '1996-08-15';
$time = $_GET['time'] ?? '10:30';
$lat  = (float)($_GET['lat'] ?? 13.0827);
$lng  = (float)($_GET['lng'] ?? 80.2707);
$tz   = (float)($_GET['timezone'] ?? 5.5);
$ayan = $_GET['ayanamsa'] ?? 'Lahiri';
$lang = ($_GET['lang'] ?? 'ta') === 'en' ? 'en' : 'ta';

$chart = KundaliEngine::calculateFullChart([
    'date'     => $date,
    'time'     => $time,
    'lat'      => $lat,
    'lng'      => $lng,
    'timezone' => $tz,
    'ayanamsa' => $ayan,
]);
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>AstroSubam • South Indian Rasi & Navamsa Kattam</title>
  <style>
    body { margin: 0; padding: 20px; background: #031713; color: #F8FAFC; font-family: 'Segoe UI', Roboto, sans-serif; }
    .container { max-width: 1080px; margin: 0 auto; }
    .header { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 18px; }
    .header h1 { margin: 0; font-size: 20px; color: #FACC15; }
    .form-bar { display: flex; flex-wrap: wrap; gap: 10px; background: #06261F; border: 1px solid #0E4035; padding: 12px; border-radius: 12px; margin-bottom: 18px; }
    .form-bar input, .form-bar select { background: #031713; color: #fff; border: 1px solid #0E4035; border-radius: 8px; padding: 7px 10px; font-size: 13px; }
    .form-bar button { background: #FACC15; color: #031713; border: none; border-radius: 8px; padding: 8px 16px; font-weight: 700; cursor: pointer; }
    .meta-strip { display: flex; flex-wrap: wrap; gap: 12px; margin: 16px 0; font-size: 13px; color: #A7F3D0; }
    .meta-pill { background: #06261F; border: 1px solid #0E4035; padding: 8px 12px; border-radius: 10px; }
    table { width: 100%; border-collapse: collapse; margin-top: 14px; background: #06261F; border-radius: 12px; overflow: hidden; font-size: 13px; }
    th, td { padding: 9px 10px; border-bottom: 1px solid #0E4035; text-align: left; }
    th { background: #041E17; color: #FACC15; }
  </style>
</head>
<body>
<div class="container">
  <div class="header">
    <h1>ஜாதகக் கட்டம் • South Indian Rasi &amp; Navamsa (D9)</h1>
    <div style="font-size:12px;color:#34D399;">API: <code>POST /api/charts/full</code></div>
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
    <select name="lang">
      <option value="ta" <?= $lang === 'ta' ? 'selected' : '' ?>>தமிழ் (Tamil)</option>
      <option value="en" <?= $lang === 'en' ? 'selected' : '' ?>>English</option>
    </select>
    <button type="submit">Generate Kattam</button>
  </form>

  <?= renderSouthIndianKundli($chart, $lang) ?>

  <div class="meta-strip">
    <div class="meta-pill"><strong>Tithi:</strong> <?= htmlspecialchars($chart['panchanga']['tithi']) ?></div>
    <div class="meta-pill"><strong>Nakshatra:</strong> <?= htmlspecialchars($chart['panchanga']['nakshatra'] . ' (P' . $chart['panchanga']['nakshatraPada'] . ')') ?></div>
    <div class="meta-pill"><strong>Yoga:</strong> <?= htmlspecialchars($chart['panchanga']['yoga']) ?></div>
    <div class="meta-pill"><strong>Karana:</strong> <?= htmlspecialchars($chart['panchanga']['karana']) ?></div>
    <div class="meta-pill"><strong>தாரபலம் (Tharabalam):</strong> <?= htmlspecialchars(($lang === 'ta' ? $chart['tharabalam']['nameTa'] : $chart['tharabalam']['nameEn']) . ' (' . $chart['tharabalam']['status'] . ')') ?></div>
    <div class="meta-pill"><strong>ஹோரை (Horai):</strong> <?= htmlspecialchars(($lang === 'ta' ? $chart['horai']['lordTa'] : $chart['horai']['lordEn']) . ' ' . $chart['horai']['startTime'] . '–' . $chart['horai']['endTime']) ?></div>
    <div class="meta-pill"><strong>Current Dasha:</strong> <?= htmlspecialchars($chart['dasha']['currentMahadasha']) ?></div>
  </div>

  <table>
    <thead>
      <tr>
        <th>Planet</th><th>Degree</th><th>Sign</th><th>House</th><th>Nakshatra (Pada)</th><th>Star / Sub Lord</th><th>Status</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($chart['planets'] as $p): ?>
      <tr>
        <td><strong><?= htmlspecialchars($p['name']) ?></strong></td>
        <td><?= htmlspecialchars($p['degreeFormatted']) ?></td>
        <td><?= htmlspecialchars($lang === 'ta' ? $p['signNameTa'] : $p['signName']) ?></td>
        <td><?= (int)$p['house'] ?></td>
        <td><?= htmlspecialchars(($lang === 'ta' ? $p['nakshatraTa'] : $p['nakshatra']) . ' (' . $p['nakshatraPada'] . ')') ?></td>
        <td><?= htmlspecialchars($p['starLord'] . ' / ' . $p['subLord']) ?></td>
        <td><?= $p['isRetrograde'] ? ($lang === 'ta' ? 'வக்ரம் (வ)' : 'Retro (R)') : ($p['isCombust'] ? 'Combust' : 'Direct') ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
</body>
</html>
