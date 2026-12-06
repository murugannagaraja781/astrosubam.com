<?php
// components/south_indian_kundli.php - Reusable South Indian 4x4 Rasi & Navamsa Kattam Renderer (HTML/CSS/SVG)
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
    background: #06261F;
    border: 1px solid #0E4035;
    border-radius: 16px;
    padding: 14px;
    color: #F8FAFC;
    box-shadow: 0 10px 28px rgba(0, 0, 0, 0.35);
}
.si-kattam-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    grid-template-rows: repeat(4, minmax(78px, 1fr));
    border: 2px solid #FACC15;
    background: #031713;
    border-radius: 8px;
    overflow: hidden;
}
.si-cell {
    position: relative;
    border: 1px solid rgba(250, 204, 21, 0.45);
    padding: 5px 6px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    min-height: 78px;
    background: #041E17;
}
.si-cell.si-lagna {
    background: rgba(250, 204, 21, 0.12);
    box-shadow: inset 0 0 0 1.5px #FACC15;
}
.si-sign-hdr {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 10px;
    color: #A7F3D0;
    font-weight: 600;
    letter-spacing: 0.2px;
}
.si-lagna-diag {
    position: absolute;
    top: 0;
    left: 0;
    width: 24px;
    height: 24px;
    pointer-events: none;
}
.si-planets-list {
    display: flex;
    flex-wrap: wrap;
    gap: 3px 5px;
    margin-top: 4px;
}
.si-planet-chip {
    font-size: 11px;
    font-weight: 700;
    color: #FACC15;
    background: rgba(16, 185, 129, 0.16);
    border: 1px solid rgba(52, 211, 153, 0.35);
    padding: 1px 5px;
    border-radius: 5px;
    line-height: 1.3;
}
.si-planet-chip.is-asc {
    color: #031713;
    background: #FACC15;
    border-color: #FEF08A;
}
.si-planet-chip.is-retro {
    color: #FDA4AF;
    border-color: rgba(251, 113, 133, 0.55);
    background: rgba(225, 29, 72, 0.16);
}
.si-center-box {
    grid-column: 2 / span 2;
    grid-row: 2 / span 2;
    border: 1px solid rgba(250, 204, 21, 0.45);
    background: radial-gradient(circle at center, #08362A 0%, #031713 100%);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 12px;
}
.si-center-title {
    font-size: 16px;
    font-weight: 800;
    color: #FACC15;
    margin-bottom: 4px;
}
.si-center-sub {
    font-size: 11px;
    color: #A7F3D0;
    line-height: 1.45;
}
</style>
HTML;
    }

    function renderSouthIndianKattamBox(array $planets, string $titleTa, string $titleEn, string $subtitle, string $lang = 'ta'): string {
        $signsTa = ['மேஷம்', 'ரிஷபம்', 'மிதுனம்', 'கடகம்', 'சிம்மம்', 'கன்னி', 'துலாம்', 'விருச்சிகம்', 'தனுசு', 'மகரம்', 'கும்பம்', 'மீனம்'];
        $signsEn = ['Aries', 'Taurus', 'Gemini', 'Cancer', 'Leo', 'Virgo', 'Libra', 'Scorpio', 'Sagittarius', 'Capricorn', 'Aquarius', 'Pisces'];

        $planetLabelsTa = [
            'Ascendant' => 'லக்', 'Sun' => 'சூரி', 'Moon' => 'சந்', 'Mars' => 'செவ்', 'Mercury' => 'புத',
            'Jupiter' => 'குரு', 'Venus' => 'சுக்', 'Saturn' => 'சனி', 'Rahu' => 'ராகு', 'Ketu' => 'கேது',
        ];
        $planetLabelsEn = [
            'Ascendant' => 'Asc', 'Sun' => 'Sun', 'Moon' => 'Moon', 'Mars' => 'Mars', 'Mercury' => 'Mer',
            'Jupiter' => 'Jup', 'Venus' => 'Ven', 'Saturn' => 'Sat', 'Rahu' => 'Rahu', 'Ketu' => 'Ketu',
        ];

        $boxes = array_fill(0, 12, []);
        $lagnaSignIndex = -1;
        foreach ($planets as $p) {
            $sIdx = (int)($p['signIndex'] ?? 0);
            $name = (string)($p['name'] ?? '');
            $isRetro = !empty($p['isRetrograde']);
            if ($name === 'Ascendant') {
                $lagnaSignIndex = $sIdx;
            }
            $short = ($lang === 'ta')
                ? ($planetLabelsTa[$name] ?? $name)
                : ($planetLabelsEn[$name] ?? $name);
            if ($isRetro && $name !== 'Rahu' && $name !== 'Ketu' && $name !== 'Ascendant') {
                $short .= ($lang === 'ta') ? ' (வ)' : ' (R)';
            }
            $boxes[$sIdx][] = [
                'label'   => $short,
                'isAsc'   => ($name === 'Ascendant'),
                'isRetro' => $isRetro,
            ];
        }

        // Clockwise South Indian 4x4 layout:
        // Row 1: [11, 0, 1, 2]
        // Row 2: [10, CENTER, 3]
        // Row 3: [9,  CENTER, 4]
        // Row 4: [8, 7, 6, 5]
        $gridCells = [
            ['pos' => '1 / 1', 'sign' => 11], ['pos' => '1 / 2', 'sign' => 0],  ['pos' => '1 / 3', 'sign' => 1], ['pos' => '1 / 4', 'sign' => 2],
            ['pos' => '2 / 1', 'sign' => 10],                                                                      ['pos' => '2 / 4', 'sign' => 3],
            ['pos' => '3 / 1', 'sign' => 9],                                                                       ['pos' => '3 / 4', 'sign' => 4],
            ['pos' => '4 / 1', 'sign' => 8],  ['pos' => '4 / 2', 'sign' => 7],  ['pos' => '4 / 3', 'sign' => 6], ['pos' => '4 / 4', 'sign' => 5],
        ];

        $html = '<div class="si-kattam-card"><div class="si-kattam-grid">';
        foreach ($gridCells as $cell) {
            $s = $cell['sign'];
            $isLagna = ($s === $lagnaSignIndex);
            $signLabel = ($lang === 'ta') ? $signsTa[$s] : $signsEn[$s];
            $cls = 'si-cell' . ($isLagna ? ' si-lagna' : '');
            $html .= '<div class="' . $cls . '" style="grid-area:' . $cell['pos'] . ';">';
            if ($isLagna) {
                $html .= '<svg class="si-lagna-diag" viewBox="0 0 24 24"><line x1="0" y1="24" x2="24" y2="0" stroke="#FACC15" stroke-width="1.6"/></svg>';
            }
            $html .= '<div class="si-sign-hdr"><span>' . htmlspecialchars($signLabel, ENT_QUOTES, 'UTF-8') . '</span></div>';
            $html .= '<div class="si-planets-list">';
            foreach ($boxes[$s] as $item) {
                $pCls = 'si-planet-chip' . ($item['isAsc'] ? ' is-asc' : ($item['isRetro'] ? ' is-retro' : ''));
                $html .= '<span class="' . $pCls . '">' . htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') . '</span>';
            }
            $html .= '</div></div>';
        }

        $html .= '<div class="si-center-box">';
        $html .= '<div class="si-center-title">' . htmlspecialchars($titleTa . ' / ' . $titleEn, ENT_QUOTES, 'UTF-8') . '</div>';
        $html .= '<div class="si-center-sub">' . htmlspecialchars($subtitle, ENT_QUOTES, 'UTF-8') . '</div>';
        $html .= '</div></div></div>';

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
        $rasiHtml = renderSouthIndianKattamBox($chartData['planets'] ?? [], 'ராசி கட்டம்', 'Rasi', $subtitle, $lang);
        $navHtml = renderSouthIndianKattamBox($chartData['navamsa']['planets'] ?? [], 'நவாம்சம்', 'Navamsa (D9)', $subtitle, $lang);

        return renderSouthIndianKundliStyles() . '<div class="si-kundli-wrap">' . $rasiHtml . $navHtml . '</div>';
    }
}
