<?php
// helpers/KundaliEngine.php - Vedic Sidereal (Lahiri) Birth Chart, Dasha, Dosha & PDF Helper
declare(strict_types=1);

require_once __DIR__ . '/Settings.php';

class KundaliEngine {
    private const RASIS = [
        ['ta' => 'à®®à¯‡à®·à®®à¯', 'en' => 'Aries', 'hi' => 'à¤®à¥‡à¤·', 'lord' => 'Mars'],
        ['ta' => 'à®°à®¿à®·à®ªà®®à¯', 'en' => 'Taurus', 'hi' => 'à¤µà¥ƒà¤·à¤­', 'lord' => 'Venus'],
        ['ta' => 'à®®à®¿à®¤à¯à®©à®®à¯', 'en' => 'Gemini', 'hi' => 'à¤®à¤¿à¤¥à¥à¤¨', 'lord' => 'Mercury'],
        ['ta' => 'à®•à®Ÿà®•à®®à¯', 'en' => 'Cancer', 'hi' => 'à¤•à¤°à¥à¤•', 'lord' => 'Moon'],
        ['ta' => 'à®šà®¿à®®à¯à®®à®®à¯', 'en' => 'Leo', 'hi' => 'à¤¸à¤¿à¤‚à¤¹', 'lord' => 'Sun'],
        ['ta' => 'à®•à®©à¯à®©à®¿', 'en' => 'Virgo', 'hi' => 'à¤•à¤¨à¥à¤¯à¤¾', 'lord' => 'Mercury'],
        ['ta' => 'à®¤à¯à®²à®¾à®®à¯', 'en' => 'Libra', 'hi' => 'à¤¤à¥à¤²à¤¾', 'lord' => 'Venus'],
        ['ta' => 'à®µà®¿à®°à¯à®šà¯à®šà®¿à®•à®®à¯', 'en' => 'Scorpio', 'hi' => 'à¤µà¥ƒà¤¶à¥à¤šà¤¿à¤•', 'lord' => 'Mars'],
        ['ta' => 'à®¤à®©à¯à®šà¯', 'en' => 'Sagittarius', 'hi' => 'à¤§à¤¨à¥', 'lord' => 'Jupiter'],
        ['ta' => 'à®®à®•à®°à®®à¯', 'en' => 'Capricorn', 'hi' => 'à¤®à¤•à¤°', 'lord' => 'Saturn'],
        ['ta' => 'à®•à¯à®®à¯à®ªà®®à¯', 'en' => 'Aquarius', 'hi' => 'à¤•à¥à¤‚à¤­', 'lord' => 'Saturn'],
        ['ta' => 'à®®à¯€à®©à®®à¯', 'en' => 'Pisces', 'hi' => 'à¤®à¥€à¤¨', 'lord' => 'Jupiter'],
    ];

    private const NAKSHATRAS = [
        ['ta' => 'à®…à®¸à¯à®µà®¿à®©à®¿', 'en' => 'Ashwini', 'hi' => 'à¤…à¤¶à¥à¤µà¤¿à¤¨à¥€', 'lord' => 'Ketu'],
        ['ta' => 'à®ªà®°à®£à®¿', 'en' => 'Bharani', 'hi' => 'à¤­à¤°à¤£à¥€', 'lord' => 'Venus'],
        ['ta' => 'à®•à®¾à®°à¯à®¤à¯à®¤à®¿à®•à¯ˆ', 'en' => 'Krittika', 'hi' => 'à¤•à¥ƒà¤¤à¥à¤¤à¤¿à¤•à¤¾', 'lord' => 'Sun'],
        ['ta' => 'à®°à¯‹à®•à®¿à®£à®¿', 'en' => 'Rohini', 'hi' => 'à¤°à¥‹à¤¹à¤¿à¤£à¥€', 'lord' => 'Moon'],
        ['ta' => 'à®®à®¿à®°à¯à®•à®šà¯€à®°à®¿à®Ÿà®®à¯', 'en' => 'Mrigashirsha', 'hi' => 'à¤®à¥ƒà¤—à¤¶à¤¿à¤°à¤¾', 'lord' => 'Mars'],
        ['ta' => 'à®¤à®¿à®°à¯à®µà®¾à®¤à®¿à®°à¯ˆ', 'en' => 'Ardra', 'hi' => 'à¤†à¤°à¥à¤¦à¥à¤°à¤¾', 'lord' => 'Rahu'],
        ['ta' => 'à®ªà¯à®©à®°à¯à®ªà¯‚à®šà®®à¯', 'en' => 'Punarvasu', 'hi' => 'à¤ªà¥à¤¨à¤°à¥à¤µà¤¸à¥', 'lord' => 'Jupiter'],
        ['ta' => 'à®ªà¯‚à®šà®®à¯', 'en' => 'Pushya', 'hi' => 'à¤ªà¥à¤·à¥à¤¯', 'lord' => 'Saturn'],
        ['ta' => 'à®†à®¯à®¿à®²à¯à®¯à®®à¯', 'en' => 'Ashlesha', 'hi' => 'à¤†à¤¶à¥à¤²à¥‡à¤·à¤¾', 'lord' => 'Mercury'],
        ['ta' => 'à®®à®•à®®à¯', 'en' => 'Magha', 'hi' => 'à¤®à¤˜à¤¾', 'lord' => 'Ketu'],
        ['ta' => 'à®ªà¯‚à®°à®®à¯', 'en' => 'Purva Phalguni', 'hi' => 'à¤ªà¥‚à¤°à¥à¤µà¤¾ à¤«à¤¾à¤²à¥à¤—à¥à¤¨à¥€', 'lord' => 'Venus'],
        ['ta' => 'à®‰à®¤à¯à®¤à®¿à®°à®®à¯', 'en' => 'Uttara Phalguni', 'hi' => 'à¤‰à¤¤à¥à¤¤à¤°à¤¾ à¤«à¤¾à¤²à¥à¤—à¥à¤¨à¥€', 'lord' => 'Sun'],
        ['ta' => 'à®¹à®¸à¯à®¤à®®à¯', 'en' => 'Hasta', 'hi' => 'à¤¹à¤¸à¥à¤¤', 'lord' => 'Moon'],
        ['ta' => 'à®šà®¿à®¤à¯à®¤à®¿à®°à¯ˆ', 'en' => 'Chitra', 'hi' => 'à¤šà¤¿à¤¤à¥à¤°à¤¾', 'lord' => 'Mars'],
        ['ta' => 'à®šà¯à®µà®¾à®¤à®¿', 'en' => 'Swati', 'hi' => 'à¤¸à¥à¤µà¤¾à¤¤à¤¿', 'lord' => 'Rahu'],
        ['ta' => 'à®µà®¿à®šà®¾à®•à®®à¯', 'en' => 'Vishakha', 'hi' => 'à¤µà¤¿à¤¶à¤¾à¤–à¤¾', 'lord' => 'Jupiter'],
        ['ta' => 'à®…à®©à¯à®·à®®à¯', 'en' => 'Anuradha', 'hi' => 'à¤…à¤¨à¥à¤°à¤¾à¤§à¤¾', 'lord' => 'Saturn'],
        ['ta' => 'à®•à¯‡à®Ÿà¯à®Ÿà¯ˆ', 'en' => 'Jyeshtha', 'hi' => 'à¤œà¥à¤¯à¥‡à¤·à¥à¤ à¤¾', 'lord' => 'Mercury'],
        ['ta' => 'à®®à¯‚à®²à®®à¯', 'en' => 'Mula', 'hi' => 'à¤®à¥‚à¤²', 'lord' => 'Ketu'],
        ['ta' => 'à®ªà¯‚à®°à®¾à®Ÿà®®à¯', 'en' => 'Purva Ashadha', 'hi' => 'à¤ªà¥‚à¤°à¥à¤µà¤¾à¤·à¤¾à¤¢à¤¼à¤¾', 'lord' => 'Venus'],
        ['ta' => 'à®‰à®¤à¯à®¤à®¿à®°à®¾à®Ÿà®®à¯', 'en' => 'Uttara Ashadha', 'hi' => 'à¤‰à¤¤à¥à¤¤à¤°à¤¾à¤·à¤¾à¤¢à¤¼à¤¾', 'lord' => 'Sun'],
        ['ta' => 'à®¤à®¿à®°à¯à®µà¯‹à®£à®®à¯', 'en' => 'Shravana', 'hi' => 'à¤¶à¥à¤°à¤µà¤£', 'lord' => 'Moon'],
        ['ta' => 'à®…à®µà®¿à®Ÿà¯à®Ÿà®®à¯', 'en' => 'Dhanishta', 'hi' => 'à¤§à¤¨à¤¿à¤·à¥à¤ à¤¾', 'lord' => 'Mars'],
        ['ta' => 'à®šà®¤à®¯à®®à¯', 'en' => 'Shatabhisha', 'hi' => 'à¤¶à¤¤à¤­à¤¿à¤·à¤¾', 'lord' => 'Rahu'],
        ['ta' => 'à®ªà¯‚à®°à®Ÿà¯à®Ÿà®¾à®¤à®¿', 'en' => 'Purva Bhadrapada', 'hi' => 'à¤ªà¥‚à¤°à¥à¤µà¤¾à¤­à¤¾à¤¦à¥à¤°à¤ªà¤¦', 'lord' => 'Jupiter'],
        ['ta' => 'à®‰à®¤à¯à®¤à®¿à®°à®Ÿà¯à®Ÿà®¾à®¤à®¿', 'en' => 'Uttara Bhadrapada', 'hi' => 'à¤‰à¤¤à¥à¤¤à¤°à¤¾à¤­à¤¾à¤¦à¥à¤°à¤ªà¤¦', 'lord' => 'Saturn'],
        ['ta' => 'à®°à¯‡à®µà®¤à®¿', 'en' => 'Revati', 'hi' => 'à¤°à¥‡à¤µà¤¤à¥€', 'lord' => 'Mercury'],
    ];

    private const DASHA_YEARS = [
        'Ketu' => 7, 'Venus' => 20, 'Sun' => 6, 'Moon' => 10, 'Mars' => 7,
        'Rahu' => 18, 'Jupiter' => 16, 'Saturn' => 19, 'Mercury' => 17,
    ];

    private const PLANET_LABELS = [
        'Lagna'   => ['ta' => 'à®²à®•à¯à®©à®®à¯', 'en' => 'Ascendant (Lagna)', 'hi' => 'à¤²à¤—à¥à¤¨', 'short' => 'Lg'],
        'Sun'     => ['ta' => 'à®šà¯‚à®°à®¿à®¯à®©à¯', 'en' => 'Sun', 'hi' => 'à¤¸à¥‚à¤°à¥à¤¯', 'short' => 'Su'],
        'Moon'    => ['ta' => 'à®šà®¨à¯à®¤à®¿à®°à®©à¯', 'en' => 'Moon', 'hi' => 'à¤šà¤‚à¤¦à¥à¤°', 'short' => 'Mo'],
        'Mars'    => ['ta' => 'à®šà¯†à®µà¯à®µà®¾à®¯à¯', 'en' => 'Mars', 'hi' => 'à¤®à¤‚à¤—à¤²', 'short' => 'Ma'],
        'Mercury' => ['ta' => 'à®ªà¯à®¤à®©à¯', 'en' => 'Mercury', 'hi' => 'à¤¬à¥à¤§', 'short' => 'Me'],
        'Jupiter' => ['ta' => 'à®•à¯à®°à¯', 'en' => 'Jupiter', 'hi' => 'à¤—à¥à¤°à¥', 'short' => 'Ju'],
        'Venus'   => ['ta' => 'à®šà¯à®•à¯à®•à®¿à®°à®©à¯', 'en' => 'Venus', 'hi' => 'à¤¶à¥à¤•à¥à¤°', 'short' => 'Ve'],
        'Saturn'  => ['ta' => 'à®šà®©à®¿', 'en' => 'Saturn', 'hi' => 'à¤¶à¤¨à¤¿', 'short' => 'Sa'],
        'Rahu'    => ['ta' => 'à®°à®¾à®•à¯', 'en' => 'Rahu', 'hi' => 'à¤°à¤¾à¤¹à¥', 'short' => 'Ra'],
        'Ketu'    => ['ta' => 'à®•à¯‡à®¤à¯', 'en' => 'Ketu', 'hi' => 'à¤•à¥‡à¤¤à¥', 'short' => 'Ke'],
    ];

    private static function normDeg(float $deg): float {
        $d = fmod($deg, 360.0);
        return $d < 0 ? $d + 360.0 : $d;
    }

    private static function toJulianDay(int $year, int $month, int $day, float $utHours): float {
        if ($month <= 2) {
            $year -= 1;
            $month += 12;
        }
        $a = intdiv($year, 100);
        $b = 2 - $a + intdiv($a, 4);
        return floor(365.25 * ($year + 4716)) + floor(30.6001 * ($month + 1)) + $day + ($utHours / 24.0) + $b - 1524.5;
    }

    public static function calculate(array $input): array {
        $name = trim((string)($input['name'] ?? 'Devotee'));
        if ($name === '') $name = 'Devotee';

        $gender = ucfirst(strtolower(trim((string)($input['gender'] ?? 'Male'))));
        $dob = trim((string)($input['dob'] ?? ($input['birthDate'] ?? '1996-08-15')));
        $tob = trim((string)($input['tob'] ?? ($input['birthTime'] ?? '10:30')));
        $place = trim((string)($input['place'] ?? ($input['birthPlace'] ?? 'Chennai, Tamil Nadu')));
        $lat = (float)($input['lat'] ?? ($input['latitude'] ?? 13.0827));
        $lon = (float)($input['lon'] ?? ($input['longitude'] ?? 80.2707));
        $tzone = (float)($input['tzone'] ?? 5.5);
        $chartStyle = strtoupper(trim((string)($input['chart_style'] ?? 'SOUTH_INDIAN')));
        $lang = strtolower(trim((string)($input['lang'] ?? ($input['language'] ?? 'ta'))));
        if (!in_array($lang, ['ta', 'en', 'hi'], true)) {
            $lang = 'ta';
        }

        // Parse date & time safely
        $tsDate = strtotime($dob) ?: strtotime('1996-08-15');
        $year = (int)date('Y', $tsDate);
        $month = (int)date('m', $tsDate);
        $day = (int)date('d', $tsDate);

        $hour = 10;
        $min = 30;
        if (preg_match('/(\d{1,2}):(\d{2})\s*(AM|PM)?/i', $tob, $m)) {
            $hour = (int)$m[1];
            $min = (int)$m[2];
            if (!empty($m[3])) {
                $mer = strtoupper($m[3]);
                if ($mer === 'PM' && $hour < 12) $hour += 12;
                if ($mer === 'AM' && $hour === 12) $hour = 0;
            }
        }

        $full = self::calculateFullChart([
            'date'     => sprintf('%04d-%02d-%02d', $year, $month, $day),
            'time'     => sprintf('%02d:%02d', $hour, $min),
            'lat'      => $lat,
            'lng'      => $lon,
            'timezone' => $tzone,
            'ayanamsa' => 'Lahiri',
        ]);

        $ayanamsa = (float)($full['ayanamsaValue'] ?? 23.85);
        $lagnaRasiIdx = 0;
        $moonRasiIdx = 0;
        $nakIdx = 0;
        $pada = 1;

        // Planetary rows and 12-house map (1-indexed Rasi boxes 0..11)
        $planets = [];
        $rasiBoxes = array_fill(0, 12, []);

        foreach ($full['planets'] as $fp) {
            $pKey = ($fp['name'] === 'Ascendant') ? 'Lagna' : $fp['name'];
            if (!isset(self::PLANET_LABELS[$pKey])) continue;
            $rasiIdx = (int)$fp['signIndex'];
            $degInRasi = (float)$fp['degreeInSign'];
            $houseNum = (int)$fp['house'];
            if ($pKey === 'Lagna') $lagnaRasiIdx = $rasiIdx;
            $pNakIdx = 0;
            foreach (self::NAKSHATRAS as $ni => $nInfo) {
                if ($nInfo['en'] === $fp['nakshatra']) {
                    $pNakIdx = $ni;
                    break;
                }
            }
            if ($pKey === 'Moon') {
                $moonRasiIdx = $rasiIdx;
                $nakIdx = $pNakIdx;
                $pada = (int)$fp['nakshatraPada'];
            }

            $meta = self::PLANET_LABELS[$pKey];
            $rasiBoxes[$rasiIdx][] = $meta['short'];

            $planets[] = [
                'key'              => $pKey,
                'name'             => $meta[$lang],
                'short'            => $meta['short'],
                'rasi_index'       => $rasiIdx,
                'rasi'             => self::RASIS[$rasiIdx][$lang],
                'rasi_en'          => self::RASIS[$rasiIdx]['en'],
                'degree'           => round($degInRasi, 2),
                'degree_formatted' => $fp['degreeFormatted'] ?? self::formatDms($degInRasi),
                'house'            => $houseNum,
                'nakshatra'        => self::NAKSHATRAS[$pNakIdx][$lang],
                'lord'             => self::RASIS[$rasiIdx]['lord'],
                'is_retrograde'    => !empty($fp['isRetrograde']),
            ];
        }

        // Vimshottari Mahadasha sequence from high-precision calculateFullChart()
        $dashaData = $full['dasha'] ?? [];
        $startLord = $dashaData['birthDashaLord'] ?? self::NAKSHATRAS[$nakIdx]['lord'];
        $balanceYears = (float)($dashaData['birthBalanceYears'] ?? 0.0);
        $currentDashaLord = $dashaData['currentMahadasha'] ?? $startLord;
        $nowTs = time();
        $dashas = [];

        foreach (($dashaData['mahadashas'] ?? []) as $md) {
            $lord = $md['lord'];
            $isCurrent = ($nowTs >= (int)$md['startTs'] && $nowTs <= (int)$md['endTs']);
            $dashas[] = [
                'lord'       => self::PLANET_LABELS[$lord][$lang] ?? $lord,
                'lord_en'    => $lord,
                'years'      => round((float)$md['years'], 2),
                'start_year' => (int)$md['startYear'],
                'end_year'   => (int)$md['endYear'],
                'start_date' => $md['startDate'] ?? '',
                'end_date'   => $md['endDate'] ?? '',
                'is_current' => $isCurrent,
            ];
        }

        // Dosha Evaluation
        $marsHouse = 1;
        $satRasiIdx = 0;
        foreach ($planets as $p) {
            if ($p['key'] === 'Mars') $marsHouse = $p['house'];
            if ($p['key'] === 'Saturn') $satRasiIdx = $p['rasi_index'];
        }
        $isManglik = in_array($marsHouse, [1, 2, 4, 7, 8, 12], true);
        $satFromMoon = (($satRasiIdx - $moonRasiIdx + 12) % 12) + 1;
        $isSadesati = in_array($satFromMoon, [12, 1, 2], true);

        // Optional AstrologyAPI Live PDF check if configured
        $externalPdfUrl = null;
        $astroApiUid = trim((string)Settings::get('astrologyapi_user_id', ''));
        $astroApiKey = trim((string)Settings::get('astrologyapi_key', ''));
        if (!empty($astroApiUid) && !empty($astroApiKey) && !empty($input['fetch_pdf']) && function_exists('curl_init')) {
            $ch = curl_init('https://pdf.astrologyapi.com/v1/basic_horoscope_pdf');
            curl_setopt($ch, CURLOPT_USERPWD, $astroApiUid . ':' . $astroApiKey);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json', 'Accept-Language: ' . $lang]);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
                'name' => $name, 'gender' => strtolower($gender),
                'day' => $day, 'month' => $month, 'year' => $year,
                'hour' => $hour, 'min' => $min, 'lat' => $lat, 'lon' => $lon,
                'tzone' => $tzone, 'place' => $place, 'chart_style' => $chartStyle,
                'language' => $lang, 'company_name' => 'AstroSubam', 'domain_url' => 'https://astrosubam.com',
            ]));
            curl_setopt($ch, CURLOPT_TIMEOUT, 12);
            $pdfRes = curl_exec($ch);
            curl_close($ch);
            $pdfJson = is_string($pdfRes) ? json_decode($pdfRes, true) : null;
            if (is_array($pdfJson) && !empty($pdfJson['pdf_url'])) {
                $externalPdfUrl = $pdfJson['pdf_url'];
            }
        }

        $queryStr = http_build_query([
            'name' => $name, 'gender' => $gender, 'dob' => date('Y-m-d', $tsDate),
            'tob' => sprintf('%02d:%02d', $hour, $min), 'place' => $place,
            'chart_style' => $chartStyle, 'lang' => $lang,
        ]);

        return [
            'profile' => [
                'name'        => $name,
                'gender'      => $gender,
                'dob'         => date('d-M-Y', $tsDate),
                'dob_iso'     => date('Y-m-d', $tsDate),
                'tob'         => sprintf('%02d:%02d', $hour, $min),
                'place'       => $place,
                'lat'         => $lat,
                'lon'         => $lon,
                'chart_style' => $chartStyle,
                'lang'        => $lang,
            ],
            'summary' => [
                'lagna'              => self::RASIS[$lagnaRasiIdx][$lang],
                'lagna_en'           => self::RASIS[$lagnaRasiIdx]['en'],
                'lagna_index'        => $lagnaRasiIdx,
                'rasi'               => self::RASIS[$moonRasiIdx][$lang],
                'rasi_en'            => self::RASIS[$moonRasiIdx]['en'],
                'rasi_index'         => $moonRasiIdx,
                'nakshatra'          => self::NAKSHATRAS[$nakIdx][$lang],
                'nakshatra_en'       => self::NAKSHATRAS[$nakIdx]['en'],
                'pada'               => $pada,
                'ayanamsa'           => round($ayanamsa, 2),
                'current_dasha'      => self::PLANET_LABELS[$currentDashaLord][$lang] ?? $currentDashaLord,
                'current_dasha_en'   => $currentDashaLord,
                'birth_dasha_balance'=> "{$startLord} ({$balanceYears} yrs)",
            ],
            'dosha' => [
                'manglik'         => $isManglik,
                'mars_house'      => $marsHouse,
                'manglik_text'    => $isManglik ? "Sevvai / Manglik Present (House {$marsHouse})" : 'No Manglik Dosha',
                'sadesati_active' => $isSadesati,
                'sadesati_text'   => $isSadesati ? 'Active Saturn Transit Phase (Ezharai Sani)' : 'No Sadesati currently',
            ],
            'planets'          => $planets,
            'rasi_boxes'       => $rasiBoxes,
            'dashas'           => $dashas,
            'dasha_full'       => $dashaData,
            'report_url'       => 'https://astrosubam.com/api/kundali/report.php?' . $queryStr,
            'external_pdf_url' => $externalPdfUrl,
        ];
    }

    private static function formatDms(float $deg): string {
        $d = (int)floor($deg);
        $remMin = ($deg - $d) * 60.0;
        $m = (int)floor($remMin);
        $s = (int)round(($remMin - $m) * 60.0);
        if ($s >= 60) { $s -= 60; $m++; }
        if ($m >= 60) { $m -= 60; $d++; }
        return sprintf('%dÂ° %02d\' %02d"', $d, $m, $s);
    }

    /**
     * Compute high-precision geocentric ecliptic tropical longitudes (Standish/Meeus elements + secular rates + Great Inequality + Nutation).
     */
    private static function computeTropicalSnapshot(float $jd, float $lat, float $lng): array {
        $d = $jd - 2451545.0;
        $t = $d / 36525.0;

        // Nutation in longitude (deltaPsi) & true obliquity of ecliptic
        $omega = deg2rad(self::normDeg(125.04452 - 1934.136261 * $t));
        $lSunMean = deg2rad(self::normDeg(280.4665 + 36000.7698 * $t));
        $lMoonMean = deg2rad(self::normDeg(218.3165 + 481267.8813 * $t));
        $deltaPsi = (-17.20 * sin($omega) - 1.32 * sin(2.0 * $lSunMean) - 0.23 * sin(2.0 * $lMoonMean) + 0.21 * sin(2.0 * $omega)) / 3600.0;
        $deltaEps = (9.20 * cos($omega) + 0.57 * cos(2.0 * $lSunMean) + 0.10 * cos(2.0 * $lMoonMean) - 0.09 * cos(2.0 * $omega)) / 3600.0;
        $epsDeg = 23.4392911 - (46.8150 * $t) / 3600.0 + $deltaEps;
        $eps = deg2rad($epsDeg);

        // Earth heliocentric ecliptic (L0, R0) with secular terms
        $gEarthDeg = self::normDeg(357.529109 + 35999.050291 * $t - 0.0001536 * $t * $t);
        $gEarth = deg2rad($gEarthDeg);
        $qEarth = self::normDeg(280.466457 + 36000.769828 * $t + 0.0003032 * $t * $t);
        $cEarth = (1.914602 - 0.004817 * $t - 0.000014 * $t * $t) * sin($gEarth)
            + (0.019993 - 0.000101 * $t) * sin(2.0 * $gEarth)
            + 0.000289 * sin(3.0 * $gEarth);
        $sunTrop = self::normDeg($qEarth + $cEarth - 0.00569 - 0.00478 * sin($omega));
        $lEarth = deg2rad(self::normDeg($sunTrop + 180.0 - $deltaPsi));
        $rEarth = 1.0001406 - 0.0167086 * cos($gEarth) - 0.0001396 * cos(2.0 * $gEarth);
        $xE = $rEarth * cos($lEarth);
        $yE = $rEarth * sin($lEarth);

        // Moon geocentric tropical (Full 59-term Meeus Ch. 47 lunar series)
        $L_prime = 218.3164477 + 481267.88123421 * $t;
        $D_m = 297.8501921 + 445267.1114034 * $t;
        $M_s = 357.5291092 + 35999.0502909 * $t;
        $M_m = 134.9633964 + 477198.8675055 * $t;
        $F_m = 93.2720950 + 483202.0175233 * $t;
        $moonTerms = [
            [6288774,0,0,1,0],[1274027,2,0,-1,0],[658314,2,0,0,0],[213618,0,0,2,0],
            [-185116,0,1,0,0],[-114332,0,0,0,2],[58793,2,0,-2,0],[57066,2,-1,-1,0],
            [53322,2,0,1,0],[45758,2,-1,0,0],[-40923,0,1,-1,0],[-34720,1,0,0,0],
            [-30383,0,1,1,0],[15327,2,0,0,-2],[-12528,0,0,1,2],[10980,0,0,1,-2],
            [10675,4,0,-1,0],[10034,0,0,3,0],[8548,4,0,-2,0],[-7888,2,1,-1,0],
            [-6766,2,1,0,0],[-5163,1,0,-1,0],[4987,1,1,0,0],[4036,2,-1,1,0],
            [3994,2,0,2,0],[3861,4,0,0,0],[3665,2,0,-3,0],[-2689,0,1,-2,0],
            [-2602,2,0,-1,2],[2390,2,-1,-2,0],[-2348,1,0,1,0],[2236,2,-2,0,0],
            [-2120,0,1,2,0],[-2069,0,2,0,0],[2048,2,-2,-1,0],[-1773,2,0,1,-2],
            [-1595,2,0,0,2],[1215,4,-1,-1,0],[-1110,0,0,2,2],[-892,3,0,-1,0],
            [-810,2,1,1,0],[759,4,-1,-2,0],[-713,0,2,-1,0],[-700,2,2,-1,0],
            [691,2,1,-2,0],[596,2,-1,0,-2],[549,4,0,1,0],[537,0,0,4,0],
            [520,4,-1,0,0],[-487,1,0,-2,0],[-399,2,1,0,-2],[-381,0,0,2,-2],
            [351,1,1,1,0],[-340,3,0,-2,0],[330,4,0,-3,0],[327,2,-1,2,0],
            [-323,0,2,1,0],[299,1,1,-1,0],[294,2,0,3,0]
        ];
        $sumMoonL = 0.0;
        foreach ($moonTerms as $mt) {
            $arg = $mt[1] * $D_m + $mt[2] * $M_s + $mt[3] * $M_m + $mt[4] * $F_m;
            $sumMoonL += $mt[0] * sin(deg2rad($arg));
        }
        $moonTrop = self::normDeg($L_prime + ($sumMoonL / 1000000.0));

        // Standish/JPL Keplerian elements with secular rates per Julian century (T) + 3D projection
        $geoLon = function (
            float $a, float $e0, float $eDot, float $i0, float $iDot,
            float $wBar0, float $wBarDot, float $n0, float $nDot,
            float $L0, float $LDot, float $extraLonDeg = 0.0
        ) use ($t, $xE, $yE, $deltaPsi): float {
            $e = $e0 + $eDot * $t;
            $i = deg2rad($i0 + $iDot * $t);
            $wBar = $wBar0 + $wBarDot * $t;
            $n = $n0 + $nDot * $t;
            $L = $L0 + $LDot * $t + $extraLonDeg;
            $w = deg2rad($wBar - $n);
            $N = deg2rad($n);
            $m = deg2rad(self::normDeg($L - $wBar));

            $E = $m + $e * sin($m) * (1.0 + $e * cos($m));
            for ($iter = 0; $iter < 4; $iter++) {
                $E = $E - ($E - $e * sin($E) - $m) / (1.0 - $e * cos($E));
            }
            $xv = $a * (cos($E) - $e);
            $yv = $a * (sqrt(1.0 - $e * $e) * sin($E));
            $v = atan2($yv, $xv);
            $r = sqrt($xv * $xv + $yv * $yv);

            $xh = $r * (cos($N) * cos($v + $w) - sin($N) * sin($v + $w) * cos($i));
            $yh = $r * (sin($N) * cos($v + $w) + cos($N) * sin($v + $w) * cos($i));

            return self::normDeg(rad2deg(atan2($yh - $yE, $xh - $xE)) + $deltaPsi);
        };

        // Jupiter & Saturn Great Inequality terms (Meeus / Schlyter)
        $mJupDeg = self::normDeg(20.0202 + 3034.9057 * $t);
        $mSatDeg = self::normDeg(317.0207 + 1222.1138 * $t);
        $mJ = deg2rad($mJupDeg);
        $mS = deg2rad($mSatDeg);
        $jupPert = -0.332 * sin(2.0 * $mJ - 5.0 * $mS - deg2rad(67.6))
            - 0.056 * sin(2.0 * $mJ - 2.0 * $mS + deg2rad(21.0))
            + 0.042 * sin(3.0 * $mJ - 5.0 * $mS + deg2rad(21.0))
            - 0.036 * sin($mJ - 2.0 * $mS)
            + 0.022 * cos($mJ - $mS);
        $satPert = +0.812 * sin(2.0 * $mJ - 5.0 * $mS - deg2rad(67.6))
            - 0.229 * cos(2.0 * $mJ - 4.0 * $mS - deg2rad(2.0))
            + 0.119 * sin($mJ - 2.0 * $mS - deg2rad(3.0))
            + 0.046 * sin(2.0 * $mJ - 6.0 * $mS - deg2rad(69.0))
            + 0.014 * sin($mJ - 3.0 * $mS + deg2rad(32.0));

        $mercuryTrop = $geoLon(0.38709927, 0.20563593, 0.00001906, 7.00497902, -0.00594749, 77.45779628, 0.16047689, 48.33076593, -0.12534081, 252.25032350, 149472.67411175);
        $venusTrop   = $geoLon(0.72333566, 0.00677672, -0.00004107, 3.39467605, -0.00078890, 131.60246718, 0.00268329, 76.67984255, -0.27769418, 181.97909950, 58517.81538729);
        $marsTrop    = $geoLon(1.52371034, 0.09339410, 0.00007882, 1.84969142, -0.00813131, -23.94362959, 0.44441088, 49.55953891, -0.29257343, -4.55343205, 19140.30268499);
        $jupTrop     = $geoLon(5.20288700, 0.04838624, -0.00013253, 1.30439695, -0.00183714, 14.72847983, 0.21252668, 100.47390909, 0.20469106, 34.39644051, 3034.74612775, $jupPert);
        $satTrop     = $geoLon(9.53667594, 0.05386179, -0.00050991, 2.48599187, 0.00193609, 92.59887831, -0.41897216, 113.66242448, -0.28867794, 49.95424423, 1222.49362201, $satPert);

        $rahuTrop = self::normDeg(125.04452 - 1934.136261 * $t + $deltaPsi);
        $ketuTrop = self::normDeg($rahuTrop + 180.0);

        // Apparent Sidereal Time (GMST uses UT JD, not TT, + equation of equinoxes)
        $dUT = $jd - 2451545.0;
        $tUT = $dUT / 36525.0;
        $gmst = self::normDeg(280.46061837 + 360.98564736629 * $dUT + 0.000387933 * $tUT * $tUT);
        $gast = $gmst + $deltaPsi * cos($eps);
        $lst = deg2rad(self::normDeg($gast + $lng));
        $phi = deg2rad($lat);
        $ascTrop = self::normDeg(rad2deg(atan2(cos($lst), -(sin($eps) * tan($phi) + cos($eps) * sin($lst)))));

        return [
            'Ascendant' => $ascTrop,
            'Sun'       => $sunTrop,
            'Moon'      => $moonTrop,
            'Mars'      => $marsTrop,
            'Mercury'   => $mercuryTrop,
            'Jupiter'   => $jupTrop,
            'Venus'     => $venusTrop,
            'Saturn'    => $satTrop,
            'Rahu'      => $rahuTrop,
            'Ketu'      => $ketuTrop,
        ];
    }

    private static function computeKpSubLord(float $sidLon): string {
        $nakSpan = 360.0 / 27.0;
        $dashaOrder = ['Ketu', 'Venus', 'Sun', 'Moon', 'Mars', 'Rahu', 'Jupiter', 'Saturn', 'Mercury'];
        $nakIdx = (int)floor($sidLon / $nakSpan) % 27;
        $starLord = self::NAKSHATRAS[$nakIdx]['lord'];
        $offsetInNak = fmod($sidLon, $nakSpan);

        $startIdx = array_search($starLord, $dashaOrder, true);
        if ($startIdx === false) $startIdx = 0;

        $acc = 0.0;
        for ($i = 0; $i < 9; $i++) {
            $subLord = $dashaOrder[($startIdx + $i) % 9];
            $span = $nakSpan * (self::DASHA_YEARS[$subLord] / 120.0);
            $acc += $span;
            if ($offsetInNak <= $acc + 1e-9) {
                return $subLord;
            }
        }
        return $starLord;
    }

    /**
     * Full South Indian Astrology Chart API payload for /api/charts/full
     */
    public static function calculateFullChart(array $input): array {
        $dateStr = trim((string)($input['date'] ?? date('Y-m-d')));
        $timeStr = trim((string)($input['time'] ?? '10:30'));
        $lat = (float)($input['lat'] ?? 13.0827);
        $lng = (float)($input['lng'] ?? ($input['lon'] ?? 80.2707));
        $tz = (float)($input['timezone'] ?? ($input['tzone'] ?? 5.5));
        $ayanamsaType = strtoupper(trim((string)($input['ayanamsa'] ?? 'LAHIRI')));
        if (!in_array($ayanamsaType, ['LAHIRI', 'KP'], true)) {
            $ayanamsaType = 'LAHIRI';
        }

        $tsDate = strtotime($dateStr . ' 00:00:00 UTC') ?: time();
        $year = (int)gmdate('Y', $tsDate);
        $month = (int)gmdate('m', $tsDate);
        $day = (int)gmdate('d', $tsDate);

        $hour = 10;
        $min = 30;
        if (preg_match('/(\d{1,2}):(\d{2})\s*(AM|PM)?/i', $timeStr, $m)) {
            $hour = max(0, min(23, (int)$m[1]));
            $min = max(0, min(59, (int)$m[2]));
            if (!empty($m[3])) {
                $mer = strtoupper($m[3]);
                if ($mer === 'PM' && $hour < 12) $hour += 12;
                if ($mer === 'AM' && $hour === 12) $hour = 0;
            }
        }

        $utHours = ($hour + $min / 60.0) - $tz;
        $jd = self::toJulianDay($year, $month, $day, $utHours);
        $t = ($jd - 2451545.0) / 36525.0;

        // Ayanamsa: Lahiri (~23Â°51'11" at J2000) vs KP (~23Â°45'11" at J2000)
        $ayanamsaDeg = ($ayanamsaType === 'KP')
            ? (23.753055 + ($t * 1.39697))
            : (23.856472222222 + (1.396041666666 * $t) + (0.000308333333 * $t * $t));

        $tropNow = self::computeTropicalSnapshot($jd, $lat, $lng);
        $tropNext = self::computeTropicalSnapshot($jd + 0.02, $lat, $lng);

        $sidNow = [];
        foreach ($tropNow as $k => $v) {
            $sidNow[$k] = self::normDeg($v - $ayanamsaDeg);
        }

        // Optional high-precision sidereal override from browser planet_calc.js (astronomy-engine)
        if (!empty($input['planets_override'])) {
            $ov = is_string($input['planets_override'])
                ? json_decode($input['planets_override'], true)
                : $input['planets_override'];
            if (is_array($ov)) {
                foreach (['Ascendant', 'Sun', 'Moon', 'Mars', 'Mercury', 'Jupiter', 'Venus', 'Saturn', 'Rahu', 'Ketu'] as $pk) {
                    if (isset($ov[$pk]) && is_numeric($ov[$pk])) {
                        $sidNow[$pk] = self::normDeg((float)$ov[$pk]);
                    }
                }
            }
        }

        $lagnaSignIdx = (int)floor($sidNow['Ascendant'] / 30.0) % 12;
        $sunLon = $sidNow['Sun'];
        $moonLon = $sidNow['Moon'];
        $nakSpan = 360.0 / 27.0;

        $combustLimits = [
            'Mars'    => 17.0,
            'Mercury' => 14.0,
            'Jupiter' => 11.0,
            'Venus'   => 10.0,
            'Saturn'  => 15.0,
        ];

        $exaltedSigns = [
            'Sun' => 0, 'Moon' => 1, 'Mars' => 9, 'Mercury' => 5,
            'Jupiter' => 3, 'Venus' => 11, 'Saturn' => 6, 'Rahu' => 1, 'Ketu' => 7,
        ];
        $debilitatedSigns = [
            'Sun' => 6, 'Moon' => 7, 'Mars' => 3, 'Mercury' => 11,
            'Jupiter' => 9, 'Venus' => 5, 'Saturn' => 0, 'Rahu' => 7, 'Ketu' => 1,
        ];

        $planets = [];
        $navamsaPlanets = [];

        foreach ($sidNow as $pName => $lon) {
            $signIdx = (int)floor($lon / 30.0) % 12;
            $degInSign = fmod($lon, 30.0);
            $house = (($signIdx - $lagnaSignIdx + 12) % 12) + 1;
            $nakIdx = (int)floor($lon / $nakSpan) % 27;
            $nakPada = (int)floor(fmod($lon, $nakSpan) / ($nakSpan / 4.0)) + 1;

            // Retrograde velocity check
            if ($pName === 'Rahu' || $pName === 'Ketu') {
                $isRetro = true;
            } elseif ($pName === 'Sun' || $pName === 'Moon' || $pName === 'Ascendant') {
                $isRetro = false;
            } else {
                $diff = $tropNext[$pName] - $tropNow[$pName];
                if ($diff > 180.0) $diff -= 360.0;
                if ($diff < -180.0) $diff += 360.0;
                $isRetro = ($diff < 0.0);
            }

            // Combustion distance from Sun
            $isCombust = false;
            if (isset($combustLimits[$pName])) {
                $sep = abs($lon - $sunLon);
                if ($sep > 180.0) $sep = 360.0 - $sep;
                $limit = $combustLimits[$pName];
                if ($isRetro && ($pName === 'Mercury' || $pName === 'Venus')) {
                    $limit -= 2.0;
                }
                $isCombust = ($sep <= $limit);
            }

            $isExalted = isset($exaltedSigns[$pName]) && $exaltedSigns[$pName] === $signIdx;
            $isDebilitated = isset($debilitatedSigns[$pName]) && $debilitatedSigns[$pName] === $signIdx;

            $pLabelKey = ($pName === 'Ascendant') ? 'Lagna' : $pName;
            $starLordName = self::NAKSHATRAS[$nakIdx]['lord'];
            $subLordName = self::computeKpSubLord($lon);

            $planets[] = [
                'name'            => $pName,
                'nameTa'          => self::PLANET_LABELS[$pLabelKey]['ta'] ?? $pName,
                'nameHi'          => self::PLANET_LABELS[$pLabelKey]['hi'] ?? $pName,
                'longitude'       => round($lon, 4),
                'degreeInSign'    => round($degInSign, 4),
                'degreeFormatted' => self::formatDms($degInSign),
                'signIndex'       => $signIdx,
                'signName'        => self::RASIS[$signIdx]['en'],
                'signNameTa'      => self::RASIS[$signIdx]['ta'],
                'signNameHi'      => self::RASIS[$signIdx]['hi'],
                'house'           => $house,
                'nakshatra'       => self::NAKSHATRAS[$nakIdx]['en'],
                'nakshatraTa'     => self::NAKSHATRAS[$nakIdx]['ta'],
                'nakshatraHi'     => self::NAKSHATRAS[$nakIdx]['hi'],
                'nakshatraPada'   => $nakPada,
                'signLord'        => self::RASIS[$signIdx]['lord'],
                'starLord'        => $starLordName,
                'starLordTa'      => self::PLANET_LABELS[$starLordName]['ta'] ?? $starLordName,
                'starLordHi'      => self::PLANET_LABELS[$starLordName]['hi'] ?? $starLordName,
                'subLord'         => $subLordName,
                'subLordTa'       => self::PLANET_LABELS[$subLordName]['ta'] ?? $subLordName,
                'subLordHi'       => self::PLANET_LABELS[$subLordName]['hi'] ?? $subLordName,
                'isRetrograde'    => $isRetro,
                'isCombust'       => $isCombust,
                'isExalted'       => $isExalted,
                'isDebilitated'   => $isDebilitated,
            ];

            // Navamsa (D9) calculation: each pada is 3Â°20' (30/9)
            $d9Pada = (int)floor($degInSign / (30.0 / 9.0));
            $d9DegInSign = fmod($degInSign * 9.0, 30.0);
            $mod4 = $signIdx % 4; // 0=Fire(Aries 0), 1=Earth(Cap 9), 2=Air(Lib 6), 3=Water(Can 3)
            $d9StartSign = ($mod4 === 0) ? 0 : (($mod4 === 1) ? 9 : (($mod4 === 2) ? 6 : 3));
            $d9SignIdx = ($d9StartSign + $d9Pada) % 12;

            $navamsaPlanets[] = [
                'name'          => $pName,
                'signIndex'     => $d9SignIdx,
                'signName'      => self::RASIS[$d9SignIdx]['en'],
                'signNameTa'    => self::RASIS[$d9SignIdx]['ta'],
                'signNameHi'    => self::RASIS[$d9SignIdx]['hi'],
                'degreeInSign'  => round($d9DegInSign, 2),
                'isRetrograde'  => $isRetro,
                'isCombust'     => $isCombust,
                'isExalted'     => isset($exaltedSigns[$pName]) && $exaltedSigns[$pName] === $d9SignIdx,
                'isDebilitated' => isset($debilitatedSigns[$pName]) && $debilitatedSigns[$pName] === $d9SignIdx,
            ];
        }

        // Panchanga + Kilamai (Weekday)
        $tithiAngle = self::normDeg($moonLon - $sunLon);
        $tithiNum = (int)floor($tithiAngle / 12.0) + 1;
        $tithiNames = [
            ['en' => 'Pratipada', 'ta' => 'à®ªà®¿à®°à®¤à®®à¯ˆ', 'hi' => 'à¤ªà¥à¤°à¤¤à¤¿à¤ªà¤¦à¤¾'],
            ['en' => 'Dwitiya', 'ta' => 'à®¤à¯à®µà®¿à®¤à®¿à®¯à¯ˆ', 'hi' => 'à¤¦à¥à¤µà¤¿à¤¤à¥€à¤¯à¤¾'],
            ['en' => 'Tritiya', 'ta' => 'à®¤à®¿à®°à¯à®¤à®¿à®¯à¯ˆ', 'hi' => 'à¤¤à¥ƒà¤¤à¥€à¤¯à¤¾'],
            ['en' => 'Chaturthi', 'ta' => 'à®šà®¤à¯à®°à¯à®¤à¯à®¤à®¿', 'hi' => 'à¤šà¤¤à¥à¤°à¥à¤¥à¥€'],
            ['en' => 'Panchami', 'ta' => 'à®ªà®žà¯à®šà®®à®¿', 'hi' => 'à¤ªà¤‚à¤šà¤®à¥€'],
            ['en' => 'Shashthi', 'ta' => 'à®šà®·à¯à®Ÿà®¿', 'hi' => 'à¤·à¤·à¥à¤ à¥€'],
            ['en' => 'Saptami', 'ta' => 'à®šà®ªà¯à®¤à®®à®¿', 'hi' => 'à¤¸à¤ªà¥à¤¤à¤®à¥€'],
            ['en' => 'Ashtami', 'ta' => 'à®…à®·à¯à®Ÿà®®à®¿', 'hi' => 'à¤…à¤·à¥à¤Ÿà¤®à¥€'],
            ['en' => 'Navami', 'ta' => 'à®¨à®µà®®à®¿', 'hi' => 'à¤¨à¤µà¤®à¥€'],
            ['en' => 'Dashami', 'ta' => 'à®¤à®šà®®à®¿', 'hi' => 'à¤¦à¤¶à¤®à¥€'],
            ['en' => 'Ekadashi', 'ta' => 'à®à®•à®¾à®¤à®šà®¿', 'hi' => 'à¤à¤•à¤¾à¤¦à¤¶à¥€'],
            ['en' => 'Dwadashi', 'ta' => 'à®¤à¯à®µà®¾à®¤à®šà®¿', 'hi' => 'à¤¦à¥à¤µà¤¾à¤¦à¤¶à¥€'],
            ['en' => 'Trayodashi', 'ta' => 'à®¤à®¿à®°à®¯à¯‹à®¤à®šà®¿', 'hi' => 'à¤¤à¥à¤°à¤¯à¥‹à¤¦à¤¶à¥€'],
            ['en' => 'Chaturdashi', 'ta' => 'à®šà®¤à¯à®°à¯à®¤à®šà®¿', 'hi' => 'à¤šà¤¤à¥à¤°à¥à¤¦à¤¶à¥€'],
            ['en' => 'Purnima / Amavasya', 'ta' => 'à®ªà¯Œà®°à¯à®£à®®à®¿ / à®…à®®à®¾à®µà®¾à®šà¯ˆ', 'hi' => 'à¤ªà¥‚à¤°à¥à¤£à¤¿à¤®à¤¾ / à¤…à¤®à¤¾à¤µà¤¸à¥à¤¯à¤¾'],
        ];
        $paksha = ($tithiNum <= 15) ? 'Shukla' : 'Krishna';
        $pakshaTa = ($tithiNum <= 15) ? 'à®šà¯à®•à¯à®² à®ªà®•à¯à®·à®®à¯' : 'à®•à®¿à®°à¯à®·à¯à®£ à®ªà®•à¯à®·à®®à¯';
        $pakshaHi = ($tithiNum <= 15) ? 'à¤¶à¥à¤•à¥à¤² à¤ªà¤•à¥à¤·' : 'à¤•à¥ƒà¤·à¥à¤£ à¤ªà¤•à¥à¤·';
        $tIdx = ($tithiNum - 1) % 15;
        if ($tithiNum === 15) {
            $tithiName = 'Shukla Purnima';
            $tithiNameTa = 'à®ªà¯Œà®°à¯à®£à®®à®¿';
            $tithiNameHi = 'à¤ªà¥‚à¤°à¥à¤£à¤¿à¤®à¤¾';
        } elseif ($tithiNum === 30) {
            $tithiName = 'Krishna Amavasya';
            $tithiNameTa = 'à®…à®®à®¾à®µà®¾à®šà¯ˆ';
            $tithiNameHi = 'à¤…à¤®à¤¾à¤µà¤¸à¥à¤¯à¤¾';
        } else {
            $tithiName = $paksha . ' ' . $tithiNames[$tIdx]['en'];
            $tithiNameTa = $pakshaTa . ' ' . $tithiNames[$tIdx]['ta'];
            $tithiNameHi = $pakshaHi . ' ' . $tithiNames[$tIdx]['hi'];
        }

        $yogaNames = [
            ['en' => 'Vishkambha', 'ta' => 'à®µà®¿à®·à¯à®•à®®à¯à®ªà®®à¯', 'hi' => 'à¤µà¤¿à¤·à¥à¤•à¤®à¥à¤­'],
            ['en' => 'Priti', 'ta' => 'à®ªà®¿à®°à¯€à®¤à®¿', 'hi' => 'à¤ªà¥à¤°à¥€à¤¤à¤¿'],
            ['en' => 'Ayushman', 'ta' => 'à®†à®¯à¯à®·à¯à®®à®¾à®©à¯', 'hi' => 'à¤†à¤¯à¥à¤·à¥à¤®à¤¾à¤¨'],
            ['en' => 'Saubhagya', 'ta' => 'à®šà¯Œà®ªà®¾à®•à¯à®•à®¿à®¯à®®à¯', 'hi' => 'à¤¸à¥Œà¤­à¤¾à¤—à¥à¤¯'],
            ['en' => 'Shobhana', 'ta' => 'à®šà¯‹à®ªà®©à®®à¯', 'hi' => 'à¤¶à¥‹à¤­à¤¨'],
            ['en' => 'Atiganda', 'ta' => 'à®…à®¤à®¿à®•à®£à¯à®Ÿà®®à¯', 'hi' => 'à¤…à¤¤à¤¿à¤—à¤£à¥à¤¡'],
            ['en' => 'Sukarma', 'ta' => 'à®šà¯à®•à®°à¯à®®à®®à¯', 'hi' => 'à¤¸à¥à¤•à¤°à¥à¤®à¤¾'],
            ['en' => 'Dhriti', 'ta' => 'à®¤à®¿à®°à¯à®¤à®¿', 'hi' => 'à¤§à¥ƒà¤¤à¤¿'],
            ['en' => 'Shoola', 'ta' => 'à®šà¯‚à®²à®®à¯', 'hi' => 'à¤¶à¥‚à¤²'],
            ['en' => 'Ganda', 'ta' => 'à®•à®£à¯à®Ÿà®®à¯', 'hi' => 'à¤—à¤£à¥à¤¡'],
            ['en' => 'Vriddhi', 'ta' => 'à®µà®¿à®°à¯à®¤à¯à®¤à®¿', 'hi' => 'à¤µà¥ƒà¤¦à¥à¤§à¤¿'],
            ['en' => 'Dhruva', 'ta' => 'à®¤à¯à®°à¯à®µà®®à¯', 'hi' => 'à¤§à¥à¤°à¥à¤µ'],
            ['en' => 'Vyaghata', 'ta' => 'à®µà®¿à®¯à®¾à®•à®¾à®¤à®®à¯', 'hi' => 'à¤µà¥à¤¯à¤¾à¤˜à¤¾à¤¤'],
            ['en' => 'Harshana', 'ta' => 'à®¹à®°à¯à®·à®£à®®à¯', 'hi' => 'à¤¹à¤°à¥à¤·à¤£'],
            ['en' => 'Vajra', 'ta' => 'à®µà®œà¯à®°à®®à¯', 'hi' => 'à¤µà¤œà¥à¤°'],
            ['en' => 'Siddhi', 'ta' => 'à®šà®¿à®¤à¯à®¤à®¿', 'hi' => 'à¤¸à¤¿à¤¦à¥à¤§à¤¿'],
            ['en' => 'Vyatipata', 'ta' => 'à®µà®¿à®¯à®¤à¯€à®ªà®¾à®¤à®®à¯', 'hi' => 'à¤µà¥à¤¯à¤¤à¥€à¤ªà¤¾à¤¤'],
            ['en' => 'Variyan', 'ta' => 'à®µà®¾à®°à®¿à®¯à®¾à®©à¯', 'hi' => 'à¤µà¤°à¥€à¤¯à¤¾à¤¨'],
            ['en' => 'Parigha', 'ta' => 'à®ªà®°à®¿à®•à®®à¯', 'hi' => 'à¤ªà¤°à¤¿à¤˜'],
            ['en' => 'Shiva', 'ta' => 'à®šà®¿à®µà®®à¯', 'hi' => 'à¤¶à¤¿à¤µ'],
            ['en' => 'Siddha', 'ta' => 'à®šà®¿à®¤à¯à®¤à®®à¯', 'hi' => 'à¤¸à¤¿à¤¦à¥à¤§'],
            ['en' => 'Sadhya', 'ta' => 'à®šà®¾à®¤à¯à®¤à®¿à®¯à®®à¯', 'hi' => 'à¤¸à¤¾à¤§à¥à¤¯'],
            ['en' => 'Shubha', 'ta' => 'à®šà¯à®ªà®®à¯', 'hi' => 'à¤¶à¥à¤­'],
            ['en' => 'Shukla', 'ta' => 'à®šà¯à®•à¯à®²à®®à¯', 'hi' => 'à¤¶à¥à¤•à¥à¤²'],
            ['en' => 'Brahma', 'ta' => 'à®ªà®¿à®°à®®à¯à®®à®®à¯', 'hi' => 'à¤¬à¥à¤°à¤¹à¥à¤®'],
            ['en' => 'Indra', 'ta' => 'à®‡à®¨à¯à®¤à®¿à®°à®®à¯', 'hi' => 'à¤‡à¤¨à¥à¤¦à¥à¤°'],
            ['en' => 'Vaidhriti', 'ta' => 'à®µà¯ˆà®¤à®¿à®°à¯à®¤à®¿', 'hi' => 'à¤µà¥ˆà¤§à¥ƒà¤¤à¤¿'],
        ];
        $yogaIdx = (int)floor(self::normDeg($sunLon + $moonLon) / $nakSpan) % 27;

        $karanaNames = [
            ['en' => 'Bava', 'ta' => 'à®ªà®µà®®à¯', 'hi' => 'à¤¬à¤µ'],
            ['en' => 'Balava', 'ta' => 'à®ªà®¾à®²à®µà®®à¯', 'hi' => 'à¤¬à¤¾à¤²à¤µ'],
            ['en' => 'Kaulava', 'ta' => 'à®•à¯Œà®²à®µà®®à¯', 'hi' => 'à¤•à¥Œà¤²à¤µ'],
            ['en' => 'Taitila', 'ta' => 'à®¤à¯ˆà®¤à¯à®²à®®à¯', 'hi' => 'à¤¤à¥ˆà¤¤à¤¿à¤²'],
            ['en' => 'Garaja', 'ta' => 'à®•à®°à®šà¯ˆ', 'hi' => 'à¤—à¤°à¤œ'],
            ['en' => 'Vanija', 'ta' => 'à®µà®£à®¿à®šà¯ˆ', 'hi' => 'à¤µà¤£à¤¿à¤œ'],
            ['en' => 'Vishti', 'ta' => 'à®ªà®¤à¯à®¤à®¿à®°à¯ˆ (à®µà®¿à®·à¯à®Ÿà®¿)', 'hi' => 'à¤µà¤¿à¤·à¥à¤Ÿà¤¿ (à¤­à¤¦à¥à¤°à¤¾)'],
            ['en' => 'Shakuni', 'ta' => 'à®šà®•à¯à®©à®¿', 'hi' => 'à¤¶à¤•à¥à¤¨à¤¿'],
            ['en' => 'Chatushpada', 'ta' => 'à®šà®¤à¯à®·à¯à®ªà®¾à®¤à®®à¯', 'hi' => 'à¤šà¤¤à¥à¤·à¥à¤ªà¤¾à¤¦'],
            ['en' => 'Naga', 'ta' => 'à®¨à®¾à®•à®µà®®à¯', 'hi' => 'à¤¨à¤¾à¤—'],
            ['en' => 'Kimstughna', 'ta' => 'à®•à®¿à®®à¯à®¸à¯à®¤à¯à®•à¯à®©à®®à¯', 'hi' => 'à¤•à¤¿à¤‚à¤¸à¥à¤¤à¥à¤˜à¥à¤¨'],
        ];
        $karanaIdx = (int)floor($tithiAngle / 6.0);
        if ($karanaIdx === 0) $kSlot = 10;
        elseif ($karanaIdx >= 57) $kSlot = min(10, 7 + ($karanaIdx - 57));
        else $kSlot = ($karanaIdx - 1) % 7;
        $karanaEntry = $karanaNames[$kSlot];

        $birthLocalTs = strtotime(sprintf('%04d-%02d-%02d %02d:%02d:00 UTC', $year, $month, $day, $hour, $min));
        $birthWeekdayIdx = (int)gmdate('w', $birthLocalTs);
        $weekdayMap = [
            0 => ['en' => 'Sunday',    'ta' => 'à®žà®¾à®¯à®¿à®±à¯',   'hi' => 'à¤°à¤µà¤¿à¤µà¤¾à¤°',    'lord' => 'Sun'],
            1 => ['en' => 'Monday',    'ta' => 'à®¤à®¿à®™à¯à®•à®³à¯',   'hi' => 'à¤¸à¥‹à¤®à¤µà¤¾à¤°',    'lord' => 'Moon'],
            2 => ['en' => 'Tuesday',   'ta' => 'à®šà¯†à®µà¯à®µà®¾à®¯à¯',  'hi' => 'à¤®à¤‚à¤—à¤²à¤µà¤¾à¤°',   'lord' => 'Mars'],
            3 => ['en' => 'Wednesday', 'ta' => 'à®ªà¯à®¤à®©à¯',     'hi' => 'à¤¬à¥à¤§à¤µà¤¾à¤°',    'lord' => 'Mercury'],
            4 => ['en' => 'Thursday',  'ta' => 'à®µà®¿à®¯à®¾à®´à®©à¯',   'hi' => 'à¤—à¥à¤°à¥à¤µà¤¾à¤°',   'lord' => 'Jupiter'],
            5 => ['en' => 'Friday',    'ta' => 'à®µà¯†à®³à¯à®³à®¿',    'hi' => 'à¤¶à¥à¤•à¥à¤°à¤µà¤¾à¤°',  'lord' => 'Venus'],
            6 => ['en' => 'Saturday',  'ta' => 'à®šà®©à®¿',       'hi' => 'à¤¶à¤¨à¤¿à¤µà¤¾à¤°',    'lord' => 'Saturn'],
        ];
        $birthWeekday = $weekdayMap[$birthWeekdayIdx] ?? $weekdayMap[0];

        $moonNakIdx = (int)floor($moonLon / $nakSpan) % 27;
        $moonOffset = fmod($moonLon, $nakSpan);
        $moonPada = (int)floor($moonOffset / ($nakSpan / 4.0)) + 1;
        $nakRemFrac = max(0.0, ($nakSpan - $moonOffset) / $nakSpan);

        // Vimshottari Dasha (365.2425 days/yr + exact timestamps + subPeriods + 5-level current chain)
        $utcTs = strtotime(sprintf('%04d-%02d-%02d %02d:%02d:00 UTC', $year, $month, $day, $hour, $min)) - (int)round($tz * 3600);
        $secPerYear = 31556952.0; // 365.2425 days (Standard Gregorian Year matching KPService)
        $dashaOrder = ['Ketu', 'Venus', 'Sun', 'Moon', 'Mars', 'Rahu', 'Jupiter', 'Saturn', 'Mercury'];
        $startLord = self::NAKSHATRAS[$moonNakIdx]['lord'];
        $startPos = array_search($startLord, $dashaOrder, true);
        if ($startPos === false) $startPos = 0;
        $balanceYears = round(self::DASHA_YEARS[$startLord] * $nakRemFrac, 2);

        $mahadashas = [];
        $cursorTs = (float)$utcTs;
        $nowUtcTs = time();
        $currentMahadasha = $startLord;
        $activeMahaItem = null;

        for ($i = 0; $i < 9; $i++) {
            $lord = $dashaOrder[($startPos + $i) % 9];
            $fullYears = (float)self::DASHA_YEARS[$lord];
            $dur = ($i === 0) ? (self::DASHA_YEARS[$startLord] * $nakRemFrac) : $fullYears;
            $sTs = $cursorTs;
            $eTs = $cursorTs + ($dur * $secPerYear);
            $fullStartTs = ($i === 0) ? ($eTs - ($fullYears * $secPerYear)) : $sTs;
            $sYr = (int)gmdate('Y', (int)round($sTs + ($tz * 3600)));
            $eYr = (int)gmdate('Y', (int)round($eTs + ($tz * 3600)));

            $item = [
                'lord'        => $lord,
                'lordTa'      => self::PLANET_LABELS[$lord]['ta'] ?? $lord,
                'lordHi'      => self::PLANET_LABELS[$lord]['hi'] ?? $lord,
                'years'       => round($dur, 2),
                'fullYears'   => $fullYears,
                'startYear'   => $sYr,
                'endYear'     => $eYr,
                'startTs'     => (int)round($sTs),
                'endTs'       => (int)round($eTs),
                'fullStartTs' => (int)round($fullStartTs),
                'startDate'   => gmdate('d-m-Y', (int)round($fullStartTs + ($tz * 3600))),
                'endDate'     => gmdate('d-m-Y', (int)round($eTs + ($tz * 3600))),
                'subPeriods'  => self::buildDashaSubPeriods($lord, $fullStartTs, $eTs, 2, $tz),
            ];
            if ($nowUtcTs >= $item['startTs'] && $nowUtcTs <= $item['endTs']) {
                $currentMahadasha = $lord;
                $activeMahaItem = $item;
            }
            $mahadashas[] = $item;
            $cursorTs = $eTs;
        }
        if ($activeMahaItem === null && !empty($mahadashas)) {
            $activeMahaItem = $mahadashas[0];
        }

        // Compute 5-level current chain: Mahadasha -> Bhukti -> Antaram -> Sookshma -> Prana
        $currentChain = [];
        if ($activeMahaItem !== null) {
            $levelKeys = ['mahadasha', 'bhukti', 'antaram', 'sookshma', 'prana'];
            $curParentLord = $activeMahaItem['lord'];
            $curFullStart = (float)$activeMahaItem['fullStartTs'];
            $curFullEnd = (float)$activeMahaItem['endTs'];
            $currentChain[] = [
                'level'     => 'mahadasha',
                'lord'      => $curParentLord,
                'lordTa'    => self::PLANET_LABELS[$curParentLord]['ta'] ?? $curParentLord,
                'lordHi'    => self::PLANET_LABELS[$curParentLord]['hi'] ?? $curParentLord,
                'startDate' => $activeMahaItem['startDate'],
                'endDate'   => $activeMahaItem['endDate'],
            ];
            for ($lvl = 1; $lvl < 5; $lvl++) {
                $pPos = array_search($curParentLord, $dashaOrder, true) ?: 0;
                $parentSpan = $curFullEnd - $curFullStart;
                $subCursor = $curFullStart;
                $chosen = null;
                for ($k = 0; $k < 9; $k++) {
                    $sLord = $dashaOrder[($pPos + $k) % 9];
                    $subSpan = $parentSpan * (self::DASHA_YEARS[$sLord] / 120.0);
                    $subEnd = $subCursor + $subSpan;
                    if ($nowUtcTs >= $subCursor && $nowUtcTs <= $subEnd) {
                        $chosen = [$sLord, $subCursor, $subEnd];
                        break;
                    }
                    $subCursor = $subEnd;
                }
                if ($chosen === null) {
                    $chosen = [$curParentLord, $curFullStart, $curFullEnd];
                }
                [$cLord, $cStart, $cEnd] = $chosen;
                $visStart = max($cStart, (float)$utcTs);
                $currentChain[] = [
                    'level'     => $levelKeys[$lvl],
                    'lord'      => $cLord,
                    'lordTa'    => self::PLANET_LABELS[$cLord]['ta'] ?? $cLord,
                    'lordHi'    => self::PLANET_LABELS[$cLord]['hi'] ?? $cLord,
                    'startDate' => gmdate('d-m-Y', (int)round($visStart + ($tz * 3600))),
                    'endDate'   => gmdate('d-m-Y', (int)round($cEnd + ($tz * 3600))),
                ];
                $curParentLord = $cLord;
                $curFullStart = $cStart;
                $curFullEnd = $cEnd;
            }
        }

        // Tharabalam (Birth Nakshatra vs Current Transit Moon Nakshatra)
        $nowY = (int)gmdate('Y', $nowUtcTs);
        $nowM = (int)gmdate('m', $nowUtcTs);
        $nowD = (int)gmdate('d', $nowUtcTs);
        $nowUtH = (int)gmdate('G', $nowUtcTs) + ((int)gmdate('i', $nowUtcTs) / 60.0);
        $nowJd = self::toJulianDay($nowY, $nowM, $nowD, $nowUtH);
        $nowTrop = self::computeTropicalSnapshot($nowJd, $lat, $lng);
        $nowMoonSid = self::normDeg($nowTrop['Moon'] - $ayanamsaDeg);
        $todayMoonNakIdx = (int)floor($nowMoonSid / $nakSpan) % 27;

        $taraDist = (($todayMoonNakIdx - $moonNakIdx + 27) % 27) + 1;
        $taraNum = (($taraDist - 1) % 9) + 1;
        $taraDefs = [
            1 => [
                'ta' => 'à®œà¯†à®©à¯à®® à®¤à®¾à®°à¯ˆ', 'en' => 'Janma Tara', 'hi' => 'à¤œà¤¨à¥à¤® à¤¤à¤¾à¤°à¤¾',
                'status' => 'Caution', 'statusTa' => 'à®Žà®šà¯à®šà®°à®¿à®•à¯à®•à¯ˆ', 'statusHi' => 'à¤¸à¤¾à¤µà¤§à¤¾à¤¨à¥€', 'ok' => true,
                'meaningTa' => 'à®®à®¤à¯à®¤à®¿à®® à®ªà®²à®©à¯ â€” à®šà¯à®ª à®•à®¾à®°à®¿à®¯à®™à¯à®•à®³à®¿à®²à¯ à®¨à®¿à®¤à®¾à®©à®®à¯ à®¤à¯‡à®µà¯ˆ.',
                'meaningEn' => 'Moderate energy â€” proceed calmly on major decisions.',
                'meaningHi' => 'à¤®à¤§à¥à¤¯à¤® à¤«à¤² â€” à¤®à¤¹à¤¤à¥à¤µà¤ªà¥‚à¤°à¥à¤£ à¤•à¤¾à¤°à¥à¤¯à¥‹à¤‚ à¤®à¥‡à¤‚ à¤§à¥ˆà¤°à¥à¤¯ à¤°à¤–à¥‡à¤‚à¥¤',
            ],
            2 => [
                'ta' => 'à®šà®®à¯à®ªà®¤à¯ à®¤à®¾à®°à¯ˆ', 'en' => 'Sampat Tara', 'hi' => 'à¤¸à¤‚à¤ªà¤¤ à¤¤à¤¾à¤°à¤¾',
                'status' => 'Good', 'statusTa' => 'à®®à®¿à®• à®¨à®²à¯à®²à®¤à¯', 'statusHi' => 'à¤…à¤¤à¤¿ à¤¶à¥à¤­', 'ok' => true,
                'meaningTa' => 'à®šà¯†à®²à¯à®µà®®à¯, à®¤à¯Šà®´à®¿à®²à¯, à®ªà®£à®µà®°à®µà¯ à®®à®±à¯à®±à¯à®®à¯ à®ªà¯à®¤à®¿à®¯ à®®à¯à®¯à®±à¯à®šà®¿à®•à®³à¯à®•à¯à®•à¯ à®šà®¿à®±à®¨à¯à®¤à®¤à¯.',
                'meaningEn' => 'Auspicious for wealth, business, and new beginnings.',
                'meaningHi' => 'à¤§à¤¨, à¤µà¥à¤¯à¤¾à¤ªà¤¾à¤° à¤”à¤° à¤¨à¤ à¤•à¤¾à¤°à¥à¤¯à¥‹à¤‚ à¤•à¥‡ à¤²à¤¿à¤ à¤…à¤¤à¥à¤¯à¤‚à¤¤ à¤¶à¥à¤­à¥¤',
            ],
            3 => [
                'ta' => 'à®µà®¿à®ªà®¤à¯ à®¤à®¾à®°à¯ˆ', 'en' => 'Vipat Tara', 'hi' => 'à¤µà¤¿à¤ªà¤¤ à¤¤à¤¾à¤°à¤¾',
                'status' => 'Avoid', 'statusTa' => 'à®¤à®µà®¿à®°à¯à®•à¯à®•à®µà¯à®®à¯', 'statusHi' => 'à¤µà¤°à¥à¤œà¥à¤¯', 'ok' => false,
                'meaningTa' => 'à®¤à®Ÿà¯ˆà®•à®³à¯ à®à®±à¯à®ªà®Ÿà®²à®¾à®®à¯ â€” à®ªà¯à®¤à®¿à®¯ à®’à®ªà¯à®ªà®¨à¯à®¤à®™à¯à®•à®³à¯, à®ªà®¯à®£à®™à¯à®•à®³à¯ˆà®¤à¯ à®¤à®µà®¿à®°à¯à®•à¯à®•à®µà¯à®®à¯.',
                'meaningEn' => 'Obstacles possible â€” avoid risky travel or major contracts.',
                'meaningHi' => 'à¤¬à¤¾à¤§à¤¾à¤“à¤‚ à¤•à¥€ à¤¸à¤‚à¤­à¤¾à¤µà¤¨à¤¾ â€” à¤¬à¤¡à¤¼à¥‡ à¤¨à¤¿à¤°à¥à¤£à¤¯ à¤”à¤° à¤¯à¤¾à¤¤à¥à¤°à¤¾ à¤Ÿà¤¾à¤²à¥‡à¤‚à¥¤',
            ],
            4 => [
                'ta' => 'à®•à¯à®·à¯‡à®® à®¤à®¾à®°à¯ˆ', 'en' => 'Kshema Tara', 'hi' => 'à¤•à¥à¤·à¥‡à¤® à¤¤à¤¾à¤°à¤¾',
                'status' => 'Good', 'statusTa' => 'à®¨à®²à¯à®²à®¤à¯', 'statusHi' => 'à¤¶à¥à¤­', 'ok' => true,
                'meaningTa' => 'à®®à®© à®…à®®à¯ˆà®¤à®¿, à®†à®°à¯‹à®•à¯à®•à®¿à®¯à®®à¯ à®®à®±à¯à®±à¯à®®à¯ à®•à¯à®Ÿà¯à®®à¯à®ª à®¨à®²à®©à¯à®•à¯à®•à¯ à®®à®¿à®•à®µà¯à®®à¯ à®¨à®²à¯à®²à®¤à¯.',
                'meaningEn' => 'Brings peace, health, stability, and family well-being.',
                'meaningHi' => 'à¤¶à¤¾à¤‚à¤¤à¤¿, à¤¸à¥à¤µà¤¾à¤¸à¥à¤¥à¥à¤¯ à¤”à¤° à¤ªà¤¾à¤°à¤¿à¤µà¤¾à¤°à¤¿à¤• à¤¸à¥à¤– à¤•à¥‡ à¤²à¤¿à¤ à¤¶à¥à¤­à¥¤',
            ],
            5 => [
                'ta' => 'à®ªà®¿à®°à®¤à¯à®¯à®•à¯ à®¤à®¾à®°à¯ˆ', 'en' => 'Pratyak Tara', 'hi' => 'à¤ªà¥à¤°à¤¤à¥à¤¯à¤• à¤¤à¤¾à¤°à¤¾',
                'status' => 'Avoid', 'statusTa' => 'à®¤à®µà®¿à®°à¯à®•à¯à®•à®µà¯à®®à¯', 'statusHi' => 'à¤µà¤°à¥à¤œà¥à¤¯', 'ok' => false,
                'meaningTa' => 'à®Žà®¤à®¿à®°à¯à®ªà¯à®ªà¯à®•à®³à¯ / à®®à®© à®‰à®³à¯ˆà®šà¯à®šà®²à¯ â€” à®µà®¿à®µà®¾à®¤à®™à¯à®•à®³à¯ à®®à®±à¯à®±à¯à®®à¯ à®ªà¯à®¤à¯ à®®à¯à®¯à®±à¯à®šà®¿à®•à®³à¯ˆà®¤à¯ à®¤à®µà®¿à®°à¯à®•à¯à®•à®µà¯à®®à¯.',
                'meaningEn' => 'Delays or friction â€” avoid arguments and major launches.',
                'meaningHi' => 'à¤…à¤µà¤°à¥‹à¤§ à¤¯à¤¾ à¤¤à¤¨à¤¾à¤µ â€” à¤µà¤¿à¤µà¤¾à¤¦ à¤”à¤° à¤¨à¤ à¤†à¤°à¤‚à¤­ à¤¸à¥‡ à¤¬à¤šà¥‡à¤‚à¥¤',
            ],
            6 => [
                'ta' => 'à®šà®¾à®¤à®• à®¤à®¾à®°à¯ˆ', 'en' => 'Sadhaka Tara', 'hi' => 'à¤¸à¤¾à¤§à¤• à¤¤à¤¾à¤°à¤¾',
                'status' => 'Good', 'statusTa' => 'à®®à®¿à®• à®¨à®²à¯à®²à®¤à¯', 'statusHi' => 'à¤…à¤¤à¤¿ à¤¶à¥à¤­', 'ok' => true,
                'meaningTa' => 'à®•à®¾à®°à®¿à®¯ à®µà¯†à®±à¯à®±à®¿, à®ªà®¿à®°à®¾à®°à¯à®¤à¯à®¤à®©à¯ˆ à®®à®±à¯à®±à¯à®®à¯ à®‡à®²à®•à¯à®•à¯à®•à®³à¯ à®¨à®¿à®±à¯ˆà®µà¯‡à®±à¯à®®à¯ à®¨à®¾à®³à¯.',
                'meaningEn' => 'High success â€” ideal for achieving goals and spiritual work.',
                'meaningHi' => 'à¤•à¤¾à¤°à¥à¤¯ à¤¸à¤¿à¤¦à¥à¤§à¤¿ à¤”à¤° à¤²à¤•à¥à¤·à¥à¤¯ à¤ªà¥à¤°à¤¾à¤ªà¥à¤¤à¤¿ à¤•à¥‡ à¤²à¤¿à¤ à¤‰à¤¤à¥à¤¤à¤®à¥¤',
            ],
            7 => [
                'ta' => 'à®µà®¤ à®¤à®¾à®°à¯ˆ', 'en' => 'Vadha Tara', 'hi' => 'à¤µà¤§ à¤¤à¤¾à¤°à¤¾',
                'status' => 'Avoid', 'statusTa' => 'à®¤à®µà®¿à®°à¯à®•à¯à®•à®µà¯à®®à¯', 'statusHi' => 'à¤µà¤°à¥à¤œà¥à¤¯', 'ok' => false,
                'meaningTa' => 'à®®à®¿à®•à®µà¯à®®à¯ à®•à®µà®©à®®à®¾à®• à®‡à®°à¯à®•à¯à®• à®µà¯‡à®£à¯à®Ÿà®¿à®¯ à®¨à®¾à®³à¯ â€” à®®à¯à®•à¯à®•à®¿à®¯ à®®à¯à®Ÿà®¿à®µà¯à®•à®³à¯ˆ à®’à®¤à¯à®¤à®¿à®µà¯ˆà®•à¯à®•à®µà¯à®®à¯.',
                'meaningEn' => 'Challenging day â€” postpone major commitments and stay cautious.',
                'meaningHi' => 'à¤¸à¤¾à¤µà¤§à¤¾à¤¨à¥€ à¤•à¤¾ à¤¦à¤¿à¤¨ â€” à¤¬à¤¡à¤¼à¥‡ à¤¨à¤¿à¤°à¥à¤£à¤¯ à¤¸à¥à¤¥à¤—à¤¿à¤¤ à¤•à¤°à¥‡à¤‚à¥¤',
            ],
            8 => [
                'ta' => 'à®®à¯ˆà®¤à¯à®° à®¤à®¾à®°à¯ˆ', 'en' => 'Maitra Tara', 'hi' => 'à¤®à¥ˆà¤¤à¥à¤° à¤¤à¤¾à¤°à¤¾',
                'status' => 'Good', 'statusTa' => 'à®¨à®²à¯à®²à®¤à¯', 'statusHi' => 'à¤¶à¥à¤­', 'ok' => true,
                'meaningTa' => 'à®¨à®Ÿà¯à®ªà¯, à®•à¯‚à®Ÿà¯à®Ÿà®£à®¿, à®¤à®¿à®°à¯à®®à®£à®ªà¯ à®ªà¯‡à®šà¯à®šà¯ à®®à®±à¯à®±à¯à®®à¯ à®šà¯à®ª à®šà®¨à¯à®¤à®¿à®ªà¯à®ªà¯à®•à®³à¯à®•à¯à®•à¯ à®šà®¿à®±à®¨à¯à®¤à®¤à¯.',
                'meaningEn' => 'Favorable for friendships, partnerships, and harmony.',
                'meaningHi' => 'à¤®à¤¿à¤¤à¥à¤°à¤¤à¤¾, à¤¸à¤¾à¤à¥‡à¤¦à¤¾à¤°à¥€ à¤”à¤° à¤¶à¥à¤­ à¤®à¥‡à¤²à¤œà¥‹à¤² à¤•à¥‡ à¤²à¤¿à¤ à¤…à¤¨à¥à¤•à¥‚à¤²à¥¤',
            ],
            9 => [
                'ta' => 'à®ªà®°à®® à®®à¯ˆà®¤à¯à®° à®¤à®¾à®°à¯ˆ', 'en' => 'Parama Maitra Tara', 'hi' => 'à¤ªà¤°à¤® à¤®à¥ˆà¤¤à¥à¤° à¤¤à¤¾à¤°à¤¾',
                'status' => 'Good', 'statusTa' => 'à®®à®¿à®• à®¨à®²à¯à®²à®¤à¯', 'statusHi' => 'à¤…à¤¤à¤¿ à¤¶à¥à¤­', 'ok' => true,
                'meaningTa' => 'à®šà®°à¯à®µ à®•à®¾à®°à®¿à®¯ à®šà®¿à®¤à¯à®¤à®¿ â€” à®ªà¯†à®°à®¿à®¯à¯‹à®°à¯à®•à®³à®¿à®©à¯ à®†à®šà®¿ à®®à®±à¯à®±à¯à®®à¯ à®µà¯†à®±à¯à®±à®¿ à®•à®¿à®Ÿà¯à®Ÿà¯à®®à¯.',
                'meaningEn' => 'Highly auspicious â€” great support, blessings, and prosperity.',
                'meaningHi' => 'à¤ªà¤°à¤® à¤¶à¥à¤­ â€” à¤¬à¤¡à¤¼à¥‹à¤‚ à¤•à¤¾ à¤†à¤¶à¥€à¤°à¥à¤µà¤¾à¤¦ à¤”à¤° à¤¸à¤«à¤²à¤¤à¤¾ à¤ªà¥à¤°à¤¾à¤ªà¥à¤¤ à¤¹à¥‹à¤¤à¥€ à¤¹à¥ˆà¥¤',
            ],
        ];
        $taraInfo = $taraDefs[$taraNum];

        // Horai (Chaldean Planetary Hour starting 06:00 AM local timezone)
        $localNowTs = $nowUtcTs + (int)round($tz * 3600);
        $localHour = (int)gmdate('G', $localNowTs);
        $weekday = (int)gmdate('w', $localNowTs); // 0=Sun..6=Sat
        $todayWeekday = $weekdayMap[$weekday] ?? $weekdayMap[0];
        $chaldean = ['Sun', 'Venus', 'Mercury', 'Moon', 'Saturn', 'Jupiter', 'Mars'];
        $dayRulerMap = [0 => 'Sun', 1 => 'Moon', 2 => 'Mars', 3 => 'Mercury', 4 => 'Jupiter', 5 => 'Venus', 6 => 'Saturn'];
        $dayRuler = $dayRulerMap[$weekday] ?? 'Sun';
        $dayStartIdx = array_search($dayRuler, $chaldean, true) ?: 0;
        $hoursSinceSunrise = ($localHour - 6 + 24) % 24;
        $horaiIdx = ($dayStartIdx + $hoursSinceSunrise) % 7;
        $nextHoraiIdx = ($horaiIdx + 1) % 7;

        $horaiMeta = [
            'Sun'     => ['ta' => 'à®šà¯‚à®°à®¿à®¯ à®¹à¯‹à®°à¯ˆ', 'en' => 'Sun Hora', 'hi' => 'à¤¸à¥‚à¤°à¥à¤¯ à¤¹à¥‹à¤°à¤¾', 'nature' => 'Neutral', 'natureTa' => 'à®®à®¤à¯à®¤à®¿à®®à®®à¯', 'natureHi' => 'à¤®à¤§à¥à¤¯à¤®', 'goodTa' => 'à®…à®°à®šà¯ à®•à®¾à®°à®¿à®¯à®®à¯, à®ªà®¤à®µà®¿, à®¨à®¿à®°à¯à®µà®¾à®•à®®à¯', 'goodEn' => 'Government work & leadership', 'goodHi' => 'à¤¸à¤°à¤•à¤¾à¤°à¥€ à¤•à¤¾à¤°à¥à¤¯ à¤”à¤° à¤¨à¥‡à¤¤à¥ƒà¤¤à¥à¤µ'],
            'Venus'   => ['ta' => 'à®šà¯à®•à¯à®•à®¿à®° à®¹à¯‹à®°à¯ˆ', 'en' => 'Venus Hora', 'hi' => 'à¤¶à¥à¤•à¥à¤° à¤¹à¥‹à¤°à¤¾', 'nature' => 'Good', 'natureTa' => 'à®¨à®²à¯à®²à®¤à¯', 'natureHi' => 'à¤¶à¥à¤­', 'goodTa' => 'à®¤à®¿à®°à¯à®®à®£à®ªà¯ à®ªà¯‡à®šà¯à®šà¯, à®†à®Ÿà¯ˆ à®†à®ªà®°à®£à®®à¯, à®•à®²à¯ˆ', 'goodEn' => 'Marriage talks, arts & luxury', 'goodHi' => 'à¤µà¤¿à¤µà¤¾à¤¹ à¤µà¤¾à¤°à¥à¤¤à¤¾, à¤•à¤²à¤¾ à¤”à¤° à¤µà¤¸à¥à¤¤à¥à¤°-à¤†à¤­à¥‚à¤·à¤£'],
            'Mercury' => ['ta' => 'à®ªà¯à®¤ à®¹à¯‹à®°à¯ˆ', 'en' => 'Mercury Hora', 'hi' => 'à¤¬à¥à¤§ à¤¹à¥‹à¤°à¤¾', 'nature' => 'Good', 'natureTa' => 'à®¨à®²à¯à®²à®¤à¯', 'natureHi' => 'à¤¶à¥à¤­', 'goodTa' => 'à®•à®²à¯à®µà®¿, à®µà®¿à®¯à®¾à®ªà®¾à®°à®®à¯, à®•à®£à®•à¯à®•à¯, à®’à®ªà¯à®ªà®¨à¯à®¤à®®à¯', 'goodEn' => 'Education, trade & contracts', 'goodHi' => 'à¤¶à¤¿à¤•à¥à¤·à¤¾, à¤µà¥à¤¯à¤¾à¤ªà¤¾à¤° à¤”à¤° à¤…à¤¨à¥à¤¬à¤‚à¤§'],
            'Moon'    => ['ta' => 'à®šà®¨à¯à®¤à®¿à®° à®¹à¯‹à®°à¯ˆ', 'en' => 'Moon Hora', 'hi' => 'à¤šà¤‚à¤¦à¥à¤° à¤¹à¥‹à¤°à¤¾', 'nature' => 'Good', 'natureTa' => 'à®¨à®²à¯à®²à®¤à¯', 'natureHi' => 'à¤¶à¥à¤­', 'goodTa' => 'à®ªà®¯à®£à®®à¯, à®‰à®£à®µà¯, à®®à®© à®…à®®à¯ˆà®¤à®¿, à®šà¯à®ªà®®à¯', 'goodEn' => 'Travel, food & emotional harmony', 'goodHi' => 'à¤¯à¤¾à¤¤à¥à¤°à¤¾, à¤­à¥‹à¤œà¤¨ à¤”à¤° à¤®à¤¾à¤¨à¤¸à¤¿à¤• à¤¶à¤¾à¤‚à¤¤à¤¿'],
            'Saturn'  => ['ta' => 'à®šà®©à®¿ à®¹à¯‹à®°à¯ˆ', 'en' => 'Saturn Hora', 'hi' => 'à¤¶à¤¨à¤¿ à¤¹à¥‹à¤°à¤¾', 'nature' => 'Caution', 'natureTa' => 'à®•à®µà®©à®®à¯', 'natureHi' => 'à¤¸à¤¾à¤µà¤§à¤¾à¤¨à¥€', 'goodTa' => 'à®‡à®°à¯à®®à¯à®ªà¯, à®¨à®¿à®²à®®à¯, à®•à®Ÿà®¿à®© à®‰à®´à¯ˆà®ªà¯à®ªà¯ (à®šà¯à®ªà®®à¯ à®¤à®µà®¿à®°à¯à®•à¯à®•)', 'goodEn' => 'Property/labor (avoid auspicious starts)', 'goodHi' => 'à¤­à¥‚à¤®à¤¿/à¤¶à¥à¤°à¤® (à¤¶à¥à¤­ à¤†à¤°à¤‚à¤­ à¤Ÿà¤¾à¤²à¥‡à¤‚)'],
            'Jupiter' => ['ta' => 'à®•à¯à®°à¯ à®¹à¯‹à®°à¯ˆ', 'en' => 'Jupiter Hora', 'hi' => 'à¤—à¥à¤°à¥ à¤¹à¥‹à¤°à¤¾', 'nature' => 'Good', 'natureTa' => 'à®®à®¿à®• à®¨à®²à¯à®²à®¤à¯', 'natureHi' => 'à¤…à¤¤à¤¿ à¤¶à¥à¤­', 'goodTa' => 'à®šà®°à¯à®µ à®šà¯à®ª à®•à®¾à®°à®¿à®¯à®®à¯, à®†à®²à®¯ à®µà®´à®¿à®ªà®¾à®Ÿà¯, à®®à¯à®¤à®²à¯€à®Ÿà¯', 'goodEn' => 'All auspicious works & investments', 'goodHi' => 'à¤¸à¤­à¥€ à¤¶à¥à¤­ à¤•à¤¾à¤°à¥à¤¯, à¤ªà¥‚à¤œà¤¾ à¤”à¤° à¤¨à¤¿à¤µà¥‡à¤¶'],
            'Mars'    => ['ta' => 'à®šà¯†à®µà¯à®µà®¾à®¯à¯ à®¹à¯‹à®°à¯ˆ', 'en' => 'Mars Hora', 'hi' => 'à¤®à¤‚à¤—à¤² à¤¹à¥‹à¤°à¤¾', 'nature' => 'Caution', 'natureTa' => 'à®•à®µà®©à®®à¯', 'natureHi' => 'à¤¸à¤¾à¤µà¤§à¤¾à¤¨à¥€', 'goodTa' => 'à®µà¯€à®°à®®à¯, à®µà®´à®•à¯à®•à¯, à®µà®¿à®³à¯ˆà®¯à®¾à®Ÿà¯à®Ÿà¯ (à®šà¯à®ªà®®à¯ à®¤à®µà®¿à®°à¯à®•à¯à®•)', 'goodEn' => 'Courage & sports (avoid marriage/peace talks)', 'goodHi' => 'à¤¸à¤¾à¤¹à¤¸ à¤•à¤¾à¤°à¥à¤¯ (à¤¶à¤¾à¤‚à¤¤à¤¿/à¤µà¤¿à¤µà¤¾à¤¹ à¤Ÿà¤¾à¤²à¥‡à¤‚)'],
        ];
        $curHoraiLord = $chaldean[$horaiIdx];
        $nxtHoraiLord = $chaldean[$nextHoraiIdx];
        $upcomingHorais = [];
        for ($h = 0; $h < 8; $h++) {
            $hStart = ($localHour + $h) % 24;
            $hEnd = ($hStart + 1) % 24;
            $hLord = $chaldean[($horaiIdx + $h) % 7];
            $upcomingHorais[] = [
                'lord'     => $hLord,
                'lordTa'   => $horaiMeta[$hLord]['ta'],
                'lordEn'   => $horaiMeta[$hLord]['en'],
                'lordHi'   => $horaiMeta[$hLord]['hi'],
                'nature'   => $horaiMeta[$hLord]['nature'],
                'natureTa' => $horaiMeta[$hLord]['natureTa'],
                'natureHi' => $horaiMeta[$hLord]['natureHi'],
                'goodTa'   => $horaiMeta[$hLord]['goodTa'],
                'goodEn'   => $horaiMeta[$hLord]['goodEn'],
                'goodHi'   => $horaiMeta[$hLord]['goodHi'],
                'slot'     => sprintf('%02d:00â€“%02d:00', $hStart, $hEnd),
            ];
        }

        return [
            'meta' => [
                'date'         => sprintf('%04d-%02d-%02d', $year, $month, $day),
                'time'         => sprintf('%02d:%02d', $hour, $min),
                'utc'          => gmdate('Y-m-d\TH:i:s\Z', $utcTs),
                'julianDay'    => round($jd, 6),
                'lat'          => $lat,
                'lng'          => $lng,
                'timezone'     => $tz,
                'ayanamsaType' => $ayanamsaType === 'KP' ? 'KP' : 'Lahiri',
                'ayanamsaDeg'  => round($ayanamsaDeg, 4),
            ],
            'planets' => $planets,
            'navamsa' => [
                'planets' => $navamsaPlanets,
            ],
            'panchanga' => [
                'weekday'       => $birthWeekday['en'],
                'weekdayTa'     => $birthWeekday['ta'],
                'weekdayHi'     => $birthWeekday['hi'],
                'weekdayLord'   => $birthWeekday['lord'],
                'weekdayLordTa' => self::PLANET_LABELS[$birthWeekday['lord']]['ta'] ?? $birthWeekday['lord'],
                'weekdayLordHi' => self::PLANET_LABELS[$birthWeekday['lord']]['hi'] ?? $birthWeekday['lord'],
                'tithi'         => $tithiName,
                'tithiTa'       => $tithiNameTa,
                'tithiHi'       => $tithiNameHi,
                'nakshatra'     => self::NAKSHATRAS[$moonNakIdx]['en'],
                'nakshatraTa'   => self::NAKSHATRAS[$moonNakIdx]['ta'],
                'nakshatraHi'   => self::NAKSHATRAS[$moonNakIdx]['hi'],
                'nakshatraPada' => $moonPada,
                'yoga'          => $yogaNames[$yogaIdx]['en'],
                'yogaTa'        => $yogaNames[$yogaIdx]['ta'],
                'yogaHi'        => $yogaNames[$yogaIdx]['hi'],
                'karana'        => $karanaEntry['en'],
                'karanaTa'      => $karanaEntry['ta'],
                'karanaHi'      => $karanaEntry['hi'],
            ],
            'tharabalam' => [
                'birthNakshatra'   => self::NAKSHATRAS[$moonNakIdx]['en'],
                'birthNakshatraTa' => self::NAKSHATRAS[$moonNakIdx]['ta'],
                'birthNakshatraHi' => self::NAKSHATRAS[$moonNakIdx]['hi'],
                'todayNakshatra'   => self::NAKSHATRAS[$todayMoonNakIdx]['en'],
                'todayNakshatraTa' => self::NAKSHATRAS[$todayMoonNakIdx]['ta'],
                'todayNakshatraHi' => self::NAKSHATRAS[$todayMoonNakIdx]['hi'],
                'taraNumber'       => $taraNum,
                'nameTa'           => $taraInfo['ta'],
                'nameEn'           => $taraInfo['en'],
                'nameHi'           => $taraInfo['hi'],
                'status'           => $taraInfo['status'],
                'statusTa'         => $taraInfo['statusTa'],
                'statusHi'         => $taraInfo['statusHi'],
                'meaningTa'        => $taraInfo['meaningTa'],
                'meaningEn'        => $taraInfo['meaningEn'],
                'meaningHi'        => $taraInfo['meaningHi'],
                'isFavorable'      => $taraInfo['ok'],
            ],
            'horai' => [
                'todayWeekday'   => $todayWeekday['en'],
                'todayWeekdayTa' => $todayWeekday['ta'],
                'todayWeekdayHi' => $todayWeekday['hi'],
                'currentLord'    => $curHoraiLord,
                'lordTa'         => $horaiMeta[$curHoraiLord]['ta'],
                'lordEn'         => $horaiMeta[$curHoraiLord]['en'],
                'lordHi'         => $horaiMeta[$curHoraiLord]['hi'],
                'nature'         => $horaiMeta[$curHoraiLord]['nature'],
                'natureTa'       => $horaiMeta[$curHoraiLord]['natureTa'],
                'natureHi'       => $horaiMeta[$curHoraiLord]['natureHi'],
                'goodTa'         => $horaiMeta[$curHoraiLord]['goodTa'],
                'goodEn'         => $horaiMeta[$curHoraiLord]['goodEn'],
                'goodHi'         => $horaiMeta[$curHoraiLord]['goodHi'],
                'startTime'      => sprintf('%02d:00', $localHour),
                'endTime'        => sprintf('%02d:00', ($localHour + 1) % 24),
                'nextLord'       => $nxtHoraiLord,
                'nextLordTa'     => $horaiMeta[$nxtHoraiLord]['ta'],
                'nextLordEn'     => $horaiMeta[$nxtHoraiLord]['en'],
                'nextLordHi'     => $horaiMeta[$nxtHoraiLord]['hi'],
                'upcoming'       => $upcomingHorais,
            ],
            'dasha' => [
                'birthTs'            => $utcTs,
                'birthDashaLord'     => $startLord,
                'currentMahadasha'   => $currentMahadasha,
                'currentMahadashaTa' => self::PLANET_LABELS[$currentMahadasha]['ta'] ?? $currentMahadasha,
                'currentMahadashaHi' => self::PLANET_LABELS[$currentMahadasha]['hi'] ?? $currentMahadasha,
                'birthBalanceYears'  => $balanceYears,
                'currentChain'       => $currentChain,
                'mahadashas'         => $mahadashas,
            ],
        ];
    }

    private static function buildDashaSubPeriods(string $parentLord, float $startTs, float $endTs, int $level, float $tz): array {
        if ($level > 4) return [];
        $dashaOrder = ['Ketu', 'Venus', 'Sun', 'Moon', 'Mars', 'Rahu', 'Jupiter', 'Saturn', 'Mercury'];
        $startIdx = array_search($parentLord, $dashaOrder, true);
        if ($startIdx === false) $startIdx = 0;

        $totalSpan = $endTs - $startTs;
        $cursor = $startTs;
        $periods = [];

        for ($i = 0; $i < 9; $i++) {
            $subLord = $dashaOrder[($startIdx + $i) % 9];
            $ratio = (float)(self::DASHA_YEARS[$subLord] ?? 7) / 120.0;
            $subEnd = ($i === 8) ? $endTs : ($cursor + ($totalSpan * $ratio));
            $periods[] = [
                'lord'       => $subLord,
                'lordTa'     => self::PLANET_LABELS[$subLord]['ta'] ?? $subLord,
                'lordHi'     => self::PLANET_LABELS[$subLord]['hi'] ?? $subLord,
                'level'      => $level,
                'startTs'    => (int)round($cursor),
                'endTs'      => (int)round($subEnd),
                'startDate'  => gmdate('d-m-Y', (int)round($cursor + ($tz * 3600))),
                'endDate'    => gmdate('d-m-Y', (int)round($subEnd + ($tz * 3600))),
                'subPeriods' => $level < 4 ? self::buildDashaSubPeriods($subLord, $cursor, $subEnd, $level + 1, $tz) : [],
            ];
            $cursor = $subEnd;
        }
        return $periods;
    }
}
