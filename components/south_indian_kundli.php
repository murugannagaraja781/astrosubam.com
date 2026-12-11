<?php
// components/south_indian_kundli.php - White-Themed South Indian 4x4 Rasi & Navamsa Kattam with Degrees
declare(strict_types=1);

if (!function_exists('renderSouthIndianKundliStyles')) {
    function renderSouthIndianKundliStyles(): string {
        return <<<HTML
<style>
.si-kundli-wrap {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(310px, 1fr));
    gap: 20px;
    width: 100%;
    font-family: 'Segoe UI', Roboto, system-ui, sans-serif;
}
.si-kattam-card {
    background: #FFFFFF;
    border: 1px solid #FDE047;
    border-radius: 12px;
    padding: 12px;
    color: #111827;
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
}
.si-kattam-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    grid-template-rows: repeat(4, minmax(84px, 1fr));
    border: 2px solid #EAB308;
    background: #FFFFFF;
    border-radius: 6px;
    overflow: hidden;
}
.si-cell {
    position: relative;
    border: 1px solid #FACC15;
    padding: 5px 6px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    min-height: 84px;
    background: #FFFFFF;
}
.si-cell.si-lagna {
    background: #FEFCE8;
}
.si-sign-hdr {
    font-size: 9px;
    color: #6B7280;
    font-weight: 600;
}
.si-planets-list {
    display: flex;
    flex-wrap: wrap;
    gap: 5px 7px;
    align-items: center;
    margin-top: 2px;
}
.si-planet-item {
    font-size: 14px;
    font-weight: 700;
    line-height: 1.2;
    white-space: nowrap;
}
.si-planet-item sup {
    font-size: 9px;
    font-weight: 600;
    vertical-align: super;
    margin-left: 1px;
}
.si-center-box {
    grid-column: 2 / span 2;
    grid-row: 2 / span 2;
    border: 1px solid #FACC15;
    background: #FFFFFF;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 12px;
}
.si-center-title {
    font-size: 15px;
    font-weight: 800;
    color: #B45309;
    margin-bottom: 4px;
}
.si-center-sub {
    font-size: 11px;
    color: #4B5563;
    line-height: 1.45;
}
.si-legend-bar {
    margin-top: 8px;
    background: #FFD8BE;
    color: #1F2937;
    padding: 7px 10px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
}
</style>
HTML;
    }

    function renderSouthIndianKattamBox(array $planets, string $titleTa, string $titleEn, string $subtitle, string $lang = 'ta'): string {
        $signsTa = ['மேஷம்', 'ரிஷபம்', 'மிதுனம்', 'கடகம்', 'சிம்மம்', 'கன்னி', 'துலாம்', 'விருச்சிகம்', 'தனுசு', 'மகரம்', 'கும்பம்', 'மீனம்'];
        $signsEn = ['Aries', 'Taurus', 'Gemini', 'Cancer', 'Leo', 'Virgo', 'Libra', 'Scorpio', 'Sagittarius', 'Capricorn', 'Aquarius', 'Pisces'];
        $signsHi = ['मेष', 'वृषभ', 'मिथुन', 'कर्क', 'सिंह', 'कन्या', 'तुला', 'वृश्चिक', 'धनु', 'मकर', 'कुंभ', 'मीन'];

        $planetLabels = [
            'ta' => ['Ascendant' => 'ல', 'Sun' => 'சூ', 'Moon' => 'சந்', 'Mars' => 'செ', 'Mercury' => 'பு', 'Jupiter' => 'கு', 'Venus' => 'சு', 'Saturn' => 'சனி', 'Rahu' => 'ரா', 'Ketu' => 'கே'],
            'en' => ['Ascendant' => 'Asc', 'Sun' => 'Su', 'Moon' => 'Mo', 'Mars' => 'Ma', 'Mercury' => 'Me', 'Jupiter' => 'Ju', 'Venus' => 'Ve', 'Saturn' => 'Sa', 'Rahu' => 'Ra', 'Ketu' => 'Ke'],
            'hi' => ['Ascendant' => 'ल', 'Sun' => 'सू', 'Moon' => 'चं', 'Mars' => 'मं', 'Mercury' => 'बु', 'Jupiter' => 'गु', 'Venus' => 'शु', 'Saturn' => 'श', 'Rahu' => 'रा', 'Ketu' => 'के'],
        ];
        $planetColors = [
            'Ascendant' => '#D97706', 'Sun' => '#DC2626', 'Moon' => '#EF4444', 'Mars' => '#047857',
            'Mercury'   => '#1D4ED8', 'Jupiter' => '#7E22CE', 'Venus' => '#059669', 'Saturn' => '#9A3412',
            'Rahu'      => '#C2410C', 'Ketu' => '#B45309',
        ];

        $boxes = array_fill(0, 12, []);
        $lagnaSignIndex = -1;
        foreach ($planets as $p) {
            $sIdx = (int)($p['signIndex'] ?? 0);
            $name = (string)($p['name'] ?? '');
            if ($name === 'Ascendant') $lagnaSignIndex = $sIdx;

            $degInt = str_pad((string)(int)floor((float)($p['degreeInSign'] ?? 0)), 2, '0', STR_PAD_LEFT);
            $short = $planetLabels[$lang][$name] ?? ($planetLabels['en'][$name] ?? $name);
            $marks = '';
            if (!empty($p['isRetrograde']) && $name !== 'Ascendant' && $name !== 'Rahu' && $name !== 'Ketu') $marks .= '*';
            if (!empty($p['isExalted'])) $marks .= '↑';
            if (!empty($p['isDebilitated'])) $marks .= '↓';
            if (!empty($p['isCombust'])) $marks .= '^';

            $boxes[$sIdx][] = [
                'label' => $short,
                'deg'   => $degInt,
                'marks' => $marks,
                'color' => $planetColors[$name] ?? '#111827',
            ];
        }

        $gridCells = [
            ['pos' => '1 / 1', 'sign' => 11], ['pos' => '1 / 2', 'sign' => 0],  ['pos' => '1 / 3', 'sign' => 1], ['pos' => '1 / 4', 'sign' => 2],
            ['pos' => '2 / 1', 'sign' => 10],                                                                      ['pos' => '2 / 4', 'sign' => 3],
            ['pos' => '3 / 1', 'sign' => 9],                                                                       ['pos' => '3 / 4', 'sign' => 4],
            ['pos' => '4 / 1', 'sign' => 8],  ['pos' => '4 / 2', 'sign' => 7],  ['pos' => '4 / 3', 'sign' => 6], ['pos' => '4 / 4', 'sign' => 5],
        ];

        $signsList = $lang === 'ta' ? $signsTa : ($lang === 'hi' ? $signsHi : $signsEn);
        $html = '<div class="si-kattam-card"><div class="si-kattam-grid">';
        foreach ($gridCells as $cell) {
            $s = $cell['sign'];
            $isLagna = ($s === $lagnaSignIndex);
            $cls = 'si-cell' . ($isLagna ? ' si-lagna' : '');
            $html .= '<div class="' . $cls . '" style="grid-area:' . $cell['pos'] . ';">';
            $html .= '<div class="si-sign-hdr">' . htmlspecialchars($signsList[$s], ENT_QUOTES, 'UTF-8') . '</div>';
            $html .= '<div class="si-planets-list">';
            foreach ($boxes[$s] as $item) {
                $html .= '<span class="si-planet-item" style="color:' . $item['color'] . ';">'
                    . htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8')
                    . '<sup>' . htmlspecialchars($item['deg'] . $item['marks'], ENT_QUOTES, 'UTF-8') . '</sup>'
                    . '</span>';
            }
            $html .= '</div></div>';
        }

        $html .= '<div class="si-center-box">';
        $html .= '<div class="si-center-title">' . htmlspecialchars($lang === 'ta' ? $titleTa : $titleEn, ENT_QUOTES, 'UTF-8') . '</div>';
        $html .= '<div class="si-center-sub">' . htmlspecialchars($subtitle, ENT_QUOTES, 'UTF-8') . '</div>';
        $html .= '</div></div>';
        $legendText = ($lang === 'ta')
            ? '* வக்ரம்   ^ அஸ்தமனம்   ↑ உச்சம்   ↓ நீசம்'
            : (($lang === 'hi') ? '* वक्री   ^ अस्त   ↑ उच्च   ↓ नीच' : '* Retrograde   ^ Combust   ↑ Exalted   ↓ Debilitated');
        $html .= '<div class="si-legend-bar">' . htmlspecialchars($legendText, ENT_QUOTES, 'UTF-8') . '</div></div>';

        return $html;
    }

    function renderSouthIndianKundli(array $chartData, string $lang = 'ta'): string {
        $meta = $chartData['meta'] ?? [];
        $subtitle = sprintf(
            '%s %s • %s (%.2f°)',
            $meta['date'] ?? '',
            $meta['time'] ?? '',
            $meta['ayanamsaType'] ?? 'Lahiri',
            (float)($meta['ayanamsaDeg'] ?? 23.85)
        );
        $rasiHtml = renderSouthIndianKattamBox($chartData['planets'] ?? [], 'ராசி கட்டம்', 'Rasi Chart', $subtitle, $lang);
        $navHtml = renderSouthIndianKattamBox($chartData['navamsa']['planets'] ?? [], 'நவாம்சம்', 'Navamsa (D9)', $subtitle, $lang);

        return renderSouthIndianKundliStyles() . '<div class="si-kundli-wrap">' . $rasiHtml . $navHtml . '</div>';
    }
}
