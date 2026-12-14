<?php
// helpers/KundaliEngine.php - Vedic Sidereal (Lahiri) Birth Chart, Dasha, Dosha & PDF Helper
declare(strict_types=1);

require_once __DIR__ . '/Settings.php';

class KundaliEngine {
    private const RASIS = [
        ['ta' => 'மேஷம்', 'en' => 'Aries', 'hi' => 'मेष', 'lord' => 'Mars'],
        ['ta' => 'ரிஷபம்', 'en' => 'Taurus', 'hi' => 'वृषभ', 'lord' => 'Venus'],
        ['ta' => 'மிதுனம்', 'en' => 'Gemini', 'hi' => 'मिथुन', 'lord' => 'Mercury'],
        ['ta' => 'கடகம்', 'en' => 'Cancer', 'hi' => 'कर्क', 'lord' => 'Moon'],
        ['ta' => 'சிம்மம்', 'en' => 'Leo', 'hi' => 'सिंह', 'lord' => 'Sun'],
        ['ta' => 'கன்னி', 'en' => 'Virgo', 'hi' => 'कन्या', 'lord' => 'Mercury'],
        ['ta' => 'துலாம்', 'en' => 'Libra', 'hi' => 'तुला', 'lord' => 'Venus'],
        ['ta' => 'விருச்சிகம்', 'en' => 'Scorpio', 'hi' => 'वृश्चिक', 'lord' => 'Mars'],
        ['ta' => 'தனுசு', 'en' => 'Sagittarius', 'hi' => 'धनु', 'lord' => 'Jupiter'],
        ['ta' => 'மகரம்', 'en' => 'Capricorn', 'hi' => 'मकर', 'lord' => 'Saturn'],
        ['ta' => 'கும்பம்', 'en' => 'Aquarius', 'hi' => 'कुंभ', 'lord' => 'Saturn'],
        ['ta' => 'மீனம்', 'en' => 'Pisces', 'hi' => 'मीन', 'lord' => 'Jupiter'],
    ];

    private const NAKSHATRAS = [
        ['ta' => 'அஸ்வினி', 'en' => 'Ashwini', 'hi' => 'अश्विनी', 'lord' => 'Ketu'],
        ['ta' => 'பரணி', 'en' => 'Bharani', 'hi' => 'भरणी', 'lord' => 'Venus'],
        ['ta' => 'கார்த்திகை', 'en' => 'Krittika', 'hi' => 'कृत्तिका', 'lord' => 'Sun'],
        ['ta' => 'ரோகிணி', 'en' => 'Rohini', 'hi' => 'रोहिणी', 'lord' => 'Moon'],
        ['ta' => 'மிருகசீரிடம்', 'en' => 'Mrigashirsha', 'hi' => 'मृगशिरा', 'lord' => 'Mars'],
        ['ta' => 'திருவாதிரை', 'en' => 'Ardra', 'hi' => 'आर्द्रा', 'lord' => 'Rahu'],
        ['ta' => 'புனர்பூசம்', 'en' => 'Punarvasu', 'hi' => 'पुनर्वसु', 'lord' => 'Jupiter'],
        ['ta' => 'பூசம்', 'en' => 'Pushya', 'hi' => 'पुष्य', 'lord' => 'Saturn'],
        ['ta' => 'ஆயில்யம்', 'en' => 'Ashlesha', 'hi' => 'आश्लेषा', 'lord' => 'Mercury'],
        ['ta' => 'மகம்', 'en' => 'Magha', 'hi' => 'मघा', 'lord' => 'Ketu'],
        ['ta' => 'பூரம்', 'en' => 'Purva Phalguni', 'hi' => 'पूर्वा फाल्गुनी', 'lord' => 'Venus'],
        ['ta' => 'உத்திரம்', 'en' => 'Uttara Phalguni', 'hi' => 'उत्तरा फाल्गुनी', 'lord' => 'Sun'],
        ['ta' => 'ஹஸ்தம்', 'en' => 'Hasta', 'hi' => 'हस्त', 'lord' => 'Moon'],
        ['ta' => 'சித்திரை', 'en' => 'Chitra', 'hi' => 'चित्रा', 'lord' => 'Mars'],
        ['ta' => 'சுவாதி', 'en' => 'Swati', 'hi' => 'स्वाति', 'lord' => 'Rahu'],
        ['ta' => 'விசாகம்', 'en' => 'Vishakha', 'hi' => 'विशाखा', 'lord' => 'Jupiter'],
        ['ta' => 'அனுஷம்', 'en' => 'Anuradha', 'hi' => 'अनुराधा', 'lord' => 'Saturn'],
        ['ta' => 'கேட்டை', 'en' => 'Jyeshtha', 'hi' => 'ज्येष्ठा', 'lord' => 'Mercury'],
        ['ta' => 'மூலம்', 'en' => 'Mula', 'hi' => 'मूल', 'lord' => 'Ketu'],
        ['ta' => 'பூராடம்', 'en' => 'Purva Ashadha', 'hi' => 'पूर्वाषाढ़ा', 'lord' => 'Venus'],
        ['ta' => 'உத்திராடம்', 'en' => 'Uttara Ashadha', 'hi' => 'उत्तराषाढ़ा', 'lord' => 'Sun'],
        ['ta' => 'திருவோணம்', 'en' => 'Shravana', 'hi' => 'श्रवण', 'lord' => 'Moon'],
        ['ta' => 'அவிட்டம்', 'en' => 'Dhanishta', 'hi' => 'धनिष्ठा', 'lord' => 'Mars'],
        ['ta' => 'சதயம்', 'en' => 'Shatabhisha', 'hi' => 'शतभिषा', 'lord' => 'Rahu'],
        ['ta' => 'பூரட்டாதி', 'en' => 'Purva Bhadrapada', 'hi' => 'पूर्वाभाद्रपद', 'lord' => 'Jupiter'],
        ['ta' => 'உத்திரட்டாதி', 'en' => 'Uttara Bhadrapada', 'hi' => 'उत्तराभाद्रपद', 'lord' => 'Saturn'],
        ['ta' => 'ரேவதி', 'en' => 'Revati', 'hi' => 'रेवती', 'lord' => 'Mercury'],
    ];

    private const DASHA_YEARS = [
        'Ketu' => 7, 'Venus' => 20, 'Sun' => 6, 'Moon' => 10, 'Mars' => 7,
        'Rahu' => 18, 'Jupiter' => 16, 'Saturn' => 19, 'Mercury' => 17,
    ];

    private const PLANET_LABELS = [
        'Lagna'   => ['ta' => 'லக்னம்', 'en' => 'Ascendant (Lagna)', 'hi' => 'लग्न', 'short' => 'Lg'],
        'Sun'     => ['ta' => 'சூரியன்', 'en' => 'Sun', 'hi' => 'सूर्य', 'short' => 'Su'],
        'Moon'    => ['ta' => 'சந்திரன்', 'en' => 'Moon', 'hi' => 'चंद्र', 'short' => 'Mo'],
        'Mars'    => ['ta' => 'செவ்வாய்', 'en' => 'Mars', 'hi' => 'मंगल', 'short' => 'Ma'],
        'Mercury' => ['ta' => 'புதன்', 'en' => 'Mercury', 'hi' => 'बुध', 'short' => 'Me'],
        'Jupiter' => ['ta' => 'குரு', 'en' => 'Jupiter', 'hi' => 'गुरु', 'short' => 'Ju'],
        'Venus'   => ['ta' => 'சுக்கிரன்', 'en' => 'Venus', 'hi' => 'शुक्र', 'short' => 'Ve'],
        'Saturn'  => ['ta' => 'சனி', 'en' => 'Saturn', 'hi' => 'शनि', 'short' => 'Sa'],
        'Rahu'    => ['ta' => 'ராகு', 'en' => 'Rahu', 'hi' => 'राहु', 'short' => 'Ra'],
        'Ketu'    => ['ta' => 'கேது', 'en' => 'Ketu', 'hi' => 'केतु', 'short' => 'Ke'],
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

        $localHours = $hour + ($min / 60.0);
        $utHours = $localHours - $tzone;
        $jd = self::toJulianDay($year, $month, $day, $utHours);
        $d = $jd - 2451545.0; // Days from J2000.0
        $t = $d / 36525.0;

        // Lahiri Ayanamsa (~23.85° at J2000 + ~50.29"/yr)
        $ayanamsa = 23.853 + ($t * 1.397);

        // Mean Solar Longitude (Tropical -> Sidereal)
        $gSun = deg2rad(self::normDeg(357.529 + 0.98560028 * $d));
        $qSun = self::normDeg(280.459 + 0.98564736 * $d);
        $tropSun = self::normDeg($qSun + 1.915 * sin($gSun) + 0.020 * sin(2 * $gSun));
        $sunSid = self::normDeg($tropSun - $ayanamsa);

        // Mean Lunar Longitude (with equation of center + evection)
        $lMoon = self::normDeg(218.316 + 13.176396 * $d);
        $mMoon = deg2rad(self::normDeg(134.963 + 13.064993 * $d));
        $dMoon = deg2rad(self::normDeg(297.850 + 12.190749 * $d));
        $tropMoon = self::normDeg($lMoon + 6.289 * sin($mMoon) + 1.274 * sin(2 * $dMoon - $mMoon) + 0.658 * sin(2 * $dMoon));
        $moonSid = self::normDeg($tropMoon - $ayanamsa);

        // Mean heliocentric/geocentric approximations for outer/inner planets
        $tropMars = self::normDeg(355.433 + 0.52402068 * $d + 10.691 * sin(deg2rad(19.373 + 0.52402068 * $d)) - 22.0 * sin(deg2rad(self::normDeg($qSun - (355.433 + 0.52402068 * $d)))) * 0.45);
        $marsSid = self::normDeg($tropMars - $ayanamsa);

        $mercElong = 22.0 * sin(deg2rad(174.795 + 4.09233445 * $d));
        $mercSid = self::normDeg($sunSid + $mercElong);

        $venusElong = 45.0 * sin(deg2rad(50.416 + 1.60213034 * $d));
        $venusSid = self::normDeg($sunSid + $venusElong);

        $mJup = deg2rad(self::normDeg(20.020 + 0.08308529 * $d));
        $jupSid = self::normDeg(34.351 + 0.083091 * $d + 5.555 * sin($mJup) - $ayanamsa);

        $mSat = deg2rad(self::normDeg(317.020 + 0.03344414 * $d));
        $satSid = self::normDeg(50.077 + 0.033459 * $d + 6.358 * sin($mSat) - $ayanamsa);

        // Rahu (Mean Lunar Node) & Ketu (180 deg opposite)
        $rahuTrop = self::normDeg(125.0445 - 0.05295377 * $d);
        $rahuSid = self::normDeg($rahuTrop - $ayanamsa);
        $ketuSid = self::normDeg($rahuSid + 180.0);

        // Ascendant (Lagna) calculation via Local Sidereal Time
        $gmst = self::normDeg(280.46061837 + 360.98564736629 * $d);
        $lstDeg = self::normDeg($gmst + $lon);
        $ramc = deg2rad($lstDeg);
        $eps = deg2rad(23.4393 - 0.0130 * $t);
        $phi = deg2rad($lat);
        $ascRad = atan2(cos($ramc), -(sin($eps) * tan($phi) + cos($eps) * sin($ramc)));
        $tropAsc = self::normDeg(rad2deg($ascRad));
        $lagnaSid = self::normDeg($tropAsc - $ayanamsa);

        $rawPlanets = [
            'Lagna'   => $lagnaSid,
            'Sun'     => $sunSid,
            'Moon'    => $moonSid,
            'Mars'    => $marsSid,
            'Mercury' => $mercSid,
            'Jupiter' => $jupSid,
            'Venus'   => $venusSid,
            'Saturn'  => $satSid,
            'Rahu'    => $rahuSid,
            'Ketu'    => $ketuSid,
        ];

        $lagnaRasiIdx = (int)floor($lagnaSid / 30.0) % 12;
        $moonRasiIdx = (int)floor($moonSid / 30.0) % 12;

        // Nakshatra calculation from Moon Sidereal longitude (each 13°20' = 13.333333°)
        $nakSpan = 360.0 / 27.0;
        $nakIdx = (int)floor($moonSid / $nakSpan) % 27;
        $nakOffset = fmod($moonSid, $nakSpan);
        $pada = (int)floor($nakOffset / ($nakSpan / 4.0)) + 1;
        $nakRemainingFrac = max(0.01, ($nakSpan - $nakOffset) / $nakSpan);

        // Planetary rows and 12-house map (1-indexed Rasi boxes 0..11)
        $planets = [];
        $rasiBoxes = array_fill(0, 12, []);

        foreach ($rawPlanets as $pKey => $deg) {
            $rasiIdx = (int)floor($deg / 30.0) % 12;
            $degInRasi = fmod($deg, 30.0);
            $houseNum = (($rasiIdx - $lagnaRasiIdx + 12) % 12) + 1;
            $pNakIdx = (int)floor($deg / $nakSpan) % 27;

            $meta = self::PLANET_LABELS[$pKey];
            $rasiBoxes[$rasiIdx][] = $meta['short'];

            $planets[] = [
                'key'         => $pKey,
                'name'        => $meta[$lang],
                'short'       => $meta['short'],
                'rasi_index'  => $rasiIdx,
                'rasi'        => self::RASIS[$rasiIdx][$lang],
                'rasi_en'     => self::RASIS[$rasiIdx]['en'],
                'degree'      => round($degInRasi, 2),
                'house'       => $houseNum,
                'nakshatra'   => self::NAKSHATRAS[$pNakIdx][$lang],
                'lord'        => self::RASIS[$rasiIdx]['lord'],
            ];
        }

        // Vimshottari Mahadasha sequence starting from Moon Nakshatra Lord
        $dashaOrder = ['Ketu', 'Venus', 'Sun', 'Moon', 'Mars', 'Rahu', 'Jupiter', 'Saturn', 'Mercury'];
        $startLord = self::NAKSHATRAS[$nakIdx]['lord'];
        $startPos = array_search($startLord, $dashaOrder, true) ?: 0;
        $balanceYears = round(self::DASHA_YEARS[$startLord] * $nakRemainingFrac, 1);

        $dashas = [];
        $curAge = 0.0;
        $birthYear = $year;
        $userAge = max(0, (int)date('Y') - $birthYear);
        $currentDashaLord = $startLord;

        for ($i = 0; $i < 9; $i++) {
            $lord = $dashaOrder[($startPos + $i) % 9];
            $dur = ($i === 0) ? $balanceYears : (float)self::DASHA_YEARS[$lord];
            $startYr = (int)round($birthYear + $curAge);
            $endYr = (int)round($birthYear + $curAge + $dur);
            $isCurrent = ((int)date('Y') >= $startYr && (int)date('Y') <= $endYr);
            if ($isCurrent) {
                $currentDashaLord = $lord;
            }
            $dashas[] = [
                'lord'       => self::PLANET_LABELS[$lord][$lang] ?? $lord,
                'lord_en'    => $lord,
                'years'      => $dur,
                'start_year' => $startYr,
                'end_year'   => $endYr,
                'is_current' => $isCurrent,
            ];
            $curAge += $dur;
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
        return sprintf('%d° %02d\' %02d"', $d, $m, $s);
    }

    /**
     * Compute heliocentric -> geocentric ecliptic tropical longitudes for Sun..Saturn + Nodes + Ascendant.
     */
    private static function computeTropicalSnapshot(float $jd, float $lat, float $lng): array {
        $d = $jd - 2451545.0;
        $t = $d / 36525.0;
        $eps = deg2rad(23.439291 - 0.0130042 * $t);

        // Earth heliocentric ecliptic (L0, R0)
        $gEarth = deg2rad(self::normDeg(357.5291 + 0.98560028 * $d));
        $qEarth = self::normDeg(280.4664 + 0.98564736 * $d);
        $sunTrop = self::normDeg($qEarth + 1.9146 * sin($gEarth) + 0.0200 * sin(2.0 * $gEarth));
        $lEarth = deg2rad(self::normDeg($sunTrop + 180.0));
        $rEarth = 1.00014 - 0.01671 * cos($gEarth) - 0.00014 * cos(2.0 * $gEarth);
        $xE = $rEarth * cos($lEarth);
        $yE = $rEarth * sin($lEarth);

        // Moon geocentric tropical
        $lMoon = self::normDeg(218.3165 + 13.17639648 * $d);
        $mMoon = deg2rad(self::normDeg(134.9634 + 13.06499295 * $d));
        $dMoon = deg2rad(self::normDeg(297.8502 + 12.19074912 * $d));
        $fMoon = deg2rad(self::normDeg(93.2721 + 13.22935024 * $d));
        $moonTrop = self::normDeg(
            $lMoon
            + 6.2886 * sin($mMoon)
            + 1.2740 * sin(2.0 * $dMoon - $mMoon)
            + 0.6583 * sin(2.0 * $dMoon)
            + 0.2136 * sin(2.0 * $mMoon)
            - 0.1851 * sin($gEarth)
            - 0.1143 * sin(2.0 * $fMoon)
        );

        // Helper for planetary geocentric longitude from Keplerian elements (J2000)
        $geoLon = function (float $a, float $e, float $iDeg, float $wDeg, float $nDeg, float $m0Deg, float $nMotion) use ($d, $xE, $yE): float {
            $m = deg2rad(self::normDeg($m0Deg + $nMotion * $d));
            $E = $m + $e * sin($m) * (1.0 + $e * cos($m));
            for ($iter = 0; $iter < 3; $iter++) {
                $E = $E - ($E - $e * sin($E) - $m) / (1.0 - $e * cos($E));
            }
            $xv = $a * (cos($E) - $e);
            $yv = $a * (sqrt(1.0 - $e * $e) * sin($E));
            $v = atan2($yv, $xv);
            $r = sqrt($xv * $xv + $yv * $yv);

            $N = deg2rad($nDeg);
            $w = deg2rad($wDeg);
            $i = deg2rad($iDeg);
            $xh = $r * (cos($N) * cos($v + $w) - sin($N) * sin($v + $w) * cos($i));
            $yh = $r * (sin($N) * cos($v + $w) + cos($N) * sin($v + $w) * cos($i));

            return self::normDeg(rad2deg(atan2($yh - $yE, $xh - $xE)));
        };

        $mercuryTrop = $geoLon(0.387098, 0.205635, 7.0047, 29.1241, 48.3313, 168.6562, 4.0923344368);
        $venusTrop   = $geoLon(0.723330, 0.006773, 3.3946, 54.8910, 76.6799, 48.0052, 1.6021302244);
        $marsTrop    = $geoLon(1.523688, 0.093405, 1.8497, 286.5016, 49.5574, 18.6021, 0.5240207766);
        $jupTrop     = $geoLon(5.20256,  0.048498, 1.3030, 273.8777, 100.4542, 19.8950, 0.0830853001);
        $satTrop     = $geoLon(9.55475,  0.055546, 2.4886, 339.3939, 113.6634, 316.9670, 0.0334442282);

        $rahuTrop = self::normDeg(125.04452 - 0.05295376 * $d);
        $ketuTrop = self::normDeg($rahuTrop + 180.0);

        $gmst = self::normDeg(280.46061837 + 360.98564736629 * $d);
        $lst = deg2rad(self::normDeg($gmst + $lng));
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

        $tsDate = strtotime($dateStr) ?: time();
        $year = (int)date('Y', $tsDate);
        $month = (int)date('m', $tsDate);
        $day = (int)date('d', $tsDate);

        $hour = 10;
        $min = 30;
        if (preg_match('/(\d{1,2}):(\d{2})/', $timeStr, $m)) {
            $hour = max(0, min(23, (int)$m[1]));
            $min = max(0, min(59, (int)$m[2]));
        }

        $utHours = ($hour + $min / 60.0) - $tz;
        $jd = self::toJulianDay($year, $month, $day, $utHours);
        $t = ($jd - 2451545.0) / 36525.0;

        // Ayanamsa: Lahiri (~23°51'11" at J2000) vs KP (~23°45'11" at J2000)
        $ayanamsaDeg = ($ayanamsaType === 'KP')
            ? (23.753055 + ($t * 1.39697))
            : (23.853055 + ($t * 1.39697));

        $tropNow = self::computeTropicalSnapshot($jd, $lat, $lng);
        $tropNext = self::computeTropicalSnapshot($jd + 0.02, $lat, $lng);

        $sidNow = [];
        foreach ($tropNow as $k => $v) {
            $sidNow[$k] = self::normDeg($v - $ayanamsaDeg);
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

            $planets[] = [
                'name'            => $pName,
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
                'starLord'        => self::NAKSHATRAS[$nakIdx]['lord'],
                'subLord'         => self::computeKpSubLord($lon),
                'isRetrograde'    => $isRetro,
                'isCombust'       => $isCombust,
                'isExalted'       => $isExalted,
                'isDebilitated'   => $isDebilitated,
            ];

            // Navamsa (D9) calculation: each pada is 3°20' (30/9)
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

        // Panchanga
        $tithiAngle = self::normDeg($moonLon - $sunLon);
        $tithiNum = (int)floor($tithiAngle / 12.0) + 1;
        $tithiNames = [
            'Pratipada', 'Dwitiya', 'Tritiya', 'Chaturthi', 'Panchami', 'Shashthi', 'Saptami', 'Ashtami',
            'Navami', 'Dashami', 'Ekadashi', 'Dwadashi', 'Trayodashi', 'Chaturdashi', 'Purnima / Amavasya',
        ];
        $paksha = ($tithiNum <= 15) ? 'Shukla' : 'Krishna';
        $tithiName = $paksha . ' ' . $tithiNames[($tithiNum - 1) % 15];

        $yogaNames = [
            'Vishkambha', 'Priti', 'Ayushman', 'Saubhagya', 'Shobhana', 'Atiganda', 'Sukarma', 'Dhriti', 'Shoola',
            'Ganda', 'Vriddhi', 'Dhruva', 'Vyaghata', 'Harshana', 'Vajra', 'Siddhi', 'Vyatipata', 'Variyan',
            'Parigha', 'Shiva', 'Siddha', 'Sadhya', 'Shubha', 'Shukla', 'Brahma', 'Indra', 'Vaidhriti',
        ];
        $yogaIdx = (int)floor(self::normDeg($sunLon + $moonLon) / $nakSpan) % 27;

        $karanaNames = ['Bava', 'Balava', 'Kaulava', 'Taitila', 'Garaja', 'Vanija', 'Vishti', 'Shakuni', 'Chatushpada', 'Naga', 'Kimstughna'];
        $karanaIdx = (int)floor($tithiAngle / 6.0);
        if ($karanaIdx === 0) $karanaName = 'Kimstughna';
        elseif ($karanaIdx >= 57) $karanaName = $karanaNames[7 + ($karanaIdx - 57)];
        else $karanaName = $karanaNames[($karanaIdx - 1) % 7];

        $moonNakIdx = (int)floor($moonLon / $nakSpan) % 27;
        $moonOffset = fmod($moonLon, $nakSpan);
        $moonPada = (int)floor($moonOffset / ($nakSpan / 4.0)) + 1;
        $nakRemFrac = max(0.01, ($nakSpan - $moonOffset) / $nakSpan);

        // Vimshottari Dasha
        $dashaOrder = ['Ketu', 'Venus', 'Sun', 'Moon', 'Mars', 'Rahu', 'Jupiter', 'Saturn', 'Mercury'];
        $startLord = self::NAKSHATRAS[$moonNakIdx]['lord'];
        $startPos = array_search($startLord, $dashaOrder, true) ?: 0;
        $balanceYears = round(self::DASHA_YEARS[$startLord] * $nakRemFrac, 2);

        $mahadashas = [];
        $cursorYear = (float)$year + ($month - 1) / 12.0;
        $nowYear = (int)date('Y');
        $currentMahadasha = $startLord;
        for ($i = 0; $i < 9; $i++) {
            $lord = $dashaOrder[($startPos + $i) % 9];
            $dur = ($i === 0) ? $balanceYears : (float)self::DASHA_YEARS[$lord];
            $sYr = (int)round($cursorYear);
            $eYr = (int)round($cursorYear + $dur);
            if ($nowYear >= $sYr && $nowYear <= $eYr) {
                $currentMahadasha = $lord;
            }
            $mahadashas[] = [
                'lord'      => $lord,
                'years'     => $dur,
                'startYear' => $sYr,
                'endYear'   => $eYr,
            ];
            $cursorYear += $dur;
        }

        $utcTs = strtotime(sprintf('%04d-%02d-%02d %02d:%02d:00 UTC', $year, $month, $day, $hour, $min)) - (int)round($tz * 3600);

        // Tharabalam (Birth Nakshatra vs Current Transit Moon Nakshatra)
        $nowUtcTs = time();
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
            1 => ['ta' => 'ஜென்ம தாரை', 'en' => 'Janma Tara', 'hi' => 'जन्म तारा', 'status' => 'Caution', 'ok' => true],
            2 => ['ta' => 'சம்பத் தாரை', 'en' => 'Sampat Tara', 'hi' => 'संपत तारा', 'status' => 'Good', 'ok' => true],
            3 => ['ta' => 'விபத் தாரை', 'en' => 'Vipat Tara', 'hi' => 'विपत तारा', 'status' => 'Avoid', 'ok' => false],
            4 => ['ta' => 'க்ஷேம தாரை', 'en' => 'Kshema Tara', 'hi' => 'क्षेम तारा', 'status' => 'Good', 'ok' => true],
            5 => ['ta' => 'பிரத்யக் தாரை', 'en' => 'Pratyak Tara', 'hi' => 'प्रत्यक तारा', 'status' => 'Avoid', 'ok' => false],
            6 => ['ta' => 'சாதக தாரை', 'en' => 'Sadhaka Tara', 'hi' => 'साधक तारा', 'status' => 'Good', 'ok' => true],
            7 => ['ta' => 'வத தாரை', 'en' => 'Vadha Tara', 'hi' => 'वध तारा', 'status' => 'Avoid', 'ok' => false],
            8 => ['ta' => 'மைத்ர தாரை', 'en' => 'Maitra Tara', 'hi' => 'मैत्र तारा', 'status' => 'Good', 'ok' => true],
            9 => ['ta' => 'பரம மைத்ர தாரை', 'en' => 'Parama Maitra Tara', 'hi' => 'परम मैत्र तारा', 'status' => 'Good', 'ok' => true],
        ];
        $taraInfo = $taraDefs[$taraNum];

        // Horai (Chaldean Planetary Hour starting 06:00 AM local timezone)
        $localNowTs = $nowUtcTs + (int)round($tz * 3600);
        $localHour = (int)gmdate('G', $localNowTs);
        $weekday = (int)gmdate('w', $localNowTs); // 0=Sun..6=Sat
        $chaldean = ['Sun', 'Venus', 'Mercury', 'Moon', 'Saturn', 'Jupiter', 'Mars'];
        $dayRulerMap = [0 => 'Sun', 1 => 'Moon', 2 => 'Mars', 3 => 'Mercury', 4 => 'Jupiter', 5 => 'Venus', 6 => 'Saturn'];
        $dayRuler = $dayRulerMap[$weekday] ?? 'Sun';
        $dayStartIdx = array_search($dayRuler, $chaldean, true) ?: 0;
        $hoursSinceSunrise = ($localHour - 6 + 24) % 24;
        $horaiIdx = ($dayStartIdx + $hoursSinceSunrise) % 7;
        $nextHoraiIdx = ($horaiIdx + 1) % 7;

        $horaiMeta = [
            'Sun'     => ['ta' => 'சூரிய ஹோரை', 'en' => 'Sun Hora', 'hi' => 'सूर्य होरा', 'nature' => 'Neutral'],
            'Venus'   => ['ta' => 'சுக்கிர ஹோரை', 'en' => 'Venus Hora', 'hi' => 'शुक्र होरा', 'nature' => 'Good'],
            'Mercury' => ['ta' => 'புத ஹோரை', 'en' => 'Mercury Hora', 'hi' => 'बुध होरा', 'nature' => 'Good'],
            'Moon'    => ['ta' => 'சந்திர ஹோரை', 'en' => 'Moon Hora', 'hi' => 'चंद्र होरा', 'nature' => 'Good'],
            'Saturn'  => ['ta' => 'சனி ஹோரை', 'en' => 'Saturn Hora', 'hi' => 'शनि होरा', 'nature' => 'Caution'],
            'Jupiter' => ['ta' => 'குரு ஹோரை', 'en' => 'Jupiter Hora', 'hi' => 'गुरु होरा', 'nature' => 'Good'],
            'Mars'    => ['ta' => 'செவ்வாய் ஹோரை', 'en' => 'Mars Hora', 'hi' => 'मंगल होरा', 'nature' => 'Caution'],
        ];
        $curHoraiLord = $chaldean[$horaiIdx];
        $nxtHoraiLord = $chaldean[$nextHoraiIdx];
        $upcomingHorais = [];
        for ($h = 0; $h < 4; $h++) {
            $hStart = ($localHour + $h) % 24;
            $hEnd = ($hStart + 1) % 24;
            $hLord = $chaldean[($horaiIdx + $h) % 7];
            $upcomingHorais[] = [
                'lord'   => $hLord,
                'lordTa' => $horaiMeta[$hLord]['ta'],
                'lordEn' => $horaiMeta[$hLord]['en'],
                'lordHi' => $horaiMeta[$hLord]['hi'],
                'nature' => $horaiMeta[$hLord]['nature'],
                'slot'   => sprintf('%02d:00–%02d:00', $hStart, $hEnd),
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
                'tithi'         => $tithiName,
                'nakshatra'     => self::NAKSHATRAS[$moonNakIdx]['en'],
                'nakshatraTa'   => self::NAKSHATRAS[$moonNakIdx]['ta'],
                'nakshatraHi'   => self::NAKSHATRAS[$moonNakIdx]['hi'],
                'nakshatraPada' => $moonPada,
                'yoga'          => $yogaNames[$yogaIdx],
                'karana'        => $karanaName,
            ],
            'tharabalam' => [
                'birthNakshatra'   => self::NAKSHATRAS[$moonNakIdx]['en'],
                'birthNakshatraTa' => self::NAKSHATRAS[$moonNakIdx]['ta'],
                'todayNakshatra'   => self::NAKSHATRAS[$todayMoonNakIdx]['en'],
                'todayNakshatraTa' => self::NAKSHATRAS[$todayMoonNakIdx]['ta'],
                'taraNumber'       => $taraNum,
                'nameTa'           => $taraInfo['ta'],
                'nameEn'           => $taraInfo['en'],
                'nameHi'           => $taraInfo['hi'],
                'status'           => $taraInfo['status'],
                'isFavorable'      => $taraInfo['ok'],
            ],
            'horai' => [
                'currentLord' => $curHoraiLord,
                'lordTa'      => $horaiMeta[$curHoraiLord]['ta'],
                'lordEn'      => $horaiMeta[$curHoraiLord]['en'],
                'lordHi'      => $horaiMeta[$curHoraiLord]['hi'],
                'nature'      => $horaiMeta[$curHoraiLord]['nature'],
                'startTime'   => sprintf('%02d:00', $localHour),
                'endTime'     => sprintf('%02d:00', ($localHour + 1) % 24),
                'nextLord'    => $nxtHoraiLord,
                'nextLordTa'  => $horaiMeta[$nxtHoraiLord]['ta'],
                'upcoming'    => $upcomingHorais,
            ],
            'dasha' => [
                'currentMahadasha'  => $currentMahadasha,
                'birthBalanceYears' => $balanceYears,
                'mahadashas'        => $mahadashas,
            ],
        ];
    }
}
