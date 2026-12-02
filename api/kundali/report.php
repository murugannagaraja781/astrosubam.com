<?php
// api/kundali/report.php - Printable / PDF-Ready Vedic Kundali Birth Chart Report
declare(strict_types=1);

require_once __DIR__ . '/../../helpers/KundaliEngine.php';

$k = KundaliEngine::calculate($_GET);
$p = $k['profile'];
$s = $k['summary'];
$d = $k['dosha'];
$boxes = $k['rasi_boxes'];

$rasiNames = ['Mesham', 'Rishabam', 'Mithunam', 'Kadagam', 'Simmam', 'Kanni', 'Thulam', 'Vrischikam', 'Dhanusu', 'Makaram', 'Kumbam', 'Meenam'];
if ($p['lang'] === 'ta') {
    $rasiNames = ['மேஷம்', 'ரிஷபம்', 'மிதுனம்', 'கடகம்', 'சிம்மம்', 'கன்னி', 'துலாம்', 'விருச்சிகம்', 'தனுசு', 'மகரம்', 'கும்பம்', 'மீனம்'];
} elseif ($p['lang'] === 'hi') {
    $rasiNames = ['मेष', 'वृषभ', 'मिथुन', 'कर्क', 'सिंह', 'कन्या', 'तुला', 'वृश्चिक', 'धनु', 'मकर', 'कुंभ', 'मीन'];
}
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars($p['lang']) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AstroSubam Kundali - <?= htmlspecialchars($p['name']) ?></title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #031713; color: #f8fafc; margin: 0; padding: 20px; }
        .sheet { max-width: 820px; margin: 0 auto; background: #06261f; border: 2px solid #facc15; border-radius: 16px; padding: 24px; }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #0e4035; padding-bottom: 14px; margin-bottom: 18px; }
        .brand { color: #facc15; font-size: 22px; font-weight: 800; letter-spacing: 1px; }
        .print-btn { background: #facc15; color: #031713; border: none; padding: 10px 18px; border-radius: 10px; font-weight: bold; cursor: pointer; }
        .meta-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(170px, 1fr)); gap: 10px; margin-bottom: 18px; }
        .meta-box { background: #041e17; border: 1px solid #0e4035; padding: 10px 12px; border-radius: 10px; font-size: 12px; }
        .meta-box b { color: #facc15; display: block; font-size: 11px; margin-bottom: 3px; }
        .south-chart { display: grid; grid-template-columns: repeat(4, 1fr); gap: 4px; max-width: 440px; margin: 16px auto; background: #0e4035; padding: 4px; border-radius: 10px; }
        .cell { background: #041e17; min-height: 78px; padding: 6px; font-size: 11px; display: flex; flex-direction: column; justify-content: space-between; }
        .cell.center { grid-column: 2 / span 2; grid-row: 2 / span 2; display: flex; align-items: center; justify-content: center; text-align: center; background: #06261f; color: #facc15; font-weight: bold; }
        .cell .rasi-tag { color: #6ee7b7; font-size: 9px; }
        .cell .planets { color: #facc15; font-weight: bold; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 14px; font-size: 12px; }
        th, td { padding: 8px 10px; border-bottom: 1px solid #0e4035; text-align: left; }
        th { color: #facc15; background: #041e17; }
        .badge { display: inline-block; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: bold; }
        .badge-ok { background: rgba(16,185,129,0.2); color: #34d399; border: 1px solid #10b981; }
        .badge-warn { background: rgba(245,158,11,0.2); color: #fbbf24; border: 1px solid #f59e0b; }
        @media print {
            body { background: #fff; color: #111; padding: 0; }
            .sheet { background: #fff; color: #111; border: 1px solid #333; }
            .meta-box, .cell, th { background: #f9fafb; color: #111; border-color: #d1d5db; }
            .brand, .meta-box b, .cell .planets, th { color: #92400e; }
            .cell.center { background: #fefce8; color: #92400e; }
            .cell .rasi-tag { color: #065f46; }
            .print-btn { display: none; }
        }
    </style>
</head>
<body>
    <div class="sheet">
        <div class="header">
            <div>
                <div class="brand">ASTROSUBAM — VEDIC KUNDALI REPORT</div>
                <div style="font-size:12px; color:#a7f3d0;">Lahiri Ayanamsa (<?= $s['ayanamsa'] ?>°) • https://astrosubam.com</div>
            </div>
            <button class="print-btn" onclick="window.print()">🖨️ Print / Save PDF</button>
        </div>

        <div class="meta-grid">
            <div class="meta-box"><b>Name & Gender</b><?= htmlspecialchars($p['name']) ?> (<?= htmlspecialchars($p['gender']) ?>)</div>
            <div class="meta-box"><b>Birth Date & Time</b><?= htmlspecialchars($p['dob']) ?> • <?= htmlspecialchars($p['tob']) ?></div>
            <div class="meta-box"><b>Birth Place</b><?= htmlspecialchars($p['place']) ?></div>
            <div class="meta-box"><b>Lagna / Rasi / Nakshatra</b><?= htmlspecialchars($s['lagna']) ?> / <?= htmlspecialchars($s['rasi']) ?> / <?= htmlspecialchars($s['nakshatra']) ?> (P<?= $s['pada'] ?>)</div>
        </div>

        <h3 style="color:#facc15; margin-bottom:6px; text-align:center;">ராசி கட்டம் (South Indian Rasi Chart)</h3>
        <div class="south-chart">
            <?php
            // South Indian fixed layout positions: row 1 (11,0,1,2), row 2 (10, center, 3), row 3 (9, center, 4), row 4 (8,7,6,5)
            $cells = [11, 0, 1, 2, 10, 'CENTER', 3, 9, 4, 8, 7, 6, 5];
            foreach ($cells as $c):
                if ($c === 'CENTER'): ?>
                    <div class="cell center">
                        <div>
                            ராசி / RASI<br>
                            <span style="font-size:11px; color:#a7f3d0;"><?= htmlspecialchars($s['rasi']) ?></span><br>
                            <span style="font-size:10px; color:#fff;">Lagna: <?= htmlspecialchars($s['lagna']) ?></span>
                        </div>
                    </div>
                <?php else:
                    $pList = !empty($boxes[$c]) ? implode(' ', $boxes[$c]) : '—';
                ?>
                    <div class="cell">
                        <span class="rasi-tag"><?= htmlspecialchars($rasiNames[$c]) ?></span>
                        <span class="planets"><?= htmlspecialchars($pList) ?></span>
                    </div>
                <?php endif;
            endforeach; ?>
        </div>

        <div style="display:flex; gap:10px; flex-wrap:wrap; margin:14px 0;">
            <span class="badge <?= $d['manglik'] ? 'badge-warn' : 'badge-ok' ?>">🔥 <?= htmlspecialchars($d['manglik_text']) ?></span>
            <span class="badge <?= $d['sadesati_active'] ? 'badge-warn' : 'badge-ok' ?>">🪐 <?= htmlspecialchars($d['sadesati_text']) ?></span>
            <span class="badge badge-ok">⏳ Current Dasha: <?= htmlspecialchars($s['current_dasha']) ?></span>
        </div>

        <h3 style="color:#facc15; margin-top:16px;">நவக்கிரக நிலைகள் (Planetary Positions)</h3>
        <table>
            <thead>
                <tr><th>Planet</th><th>Rasi (Sign)</th><th>Degree</th><th>House</th><th>Nakshatra</th></tr>
            </thead>
            <tbody>
                <?php foreach ($k['planets'] as $pl): ?>
                <tr>
                    <td><b><?= htmlspecialchars($pl['name']) ?></b> (<?= htmlspecialchars($pl['short']) ?>)</td>
                    <td><?= htmlspecialchars($pl['rasi']) ?></td>
                    <td><?= $pl['degree'] ?>°</td>
                    <td>House <?= $pl['house'] ?></td>
                    <td><?= htmlspecialchars($pl['nakshatra']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
