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
     * Compute high-precision geocentric ecliptic tropical longitudes (Standish/Meeus elements + secular rates + Great Inequality + Nutation).
     */
    private static function computeTropicalSnapshot(float $jd, float $lat, float $lng): array {
        // Dynamical Time (TT) offset ~69s from UT for accurate Moon & planet longitudes
        $jdTT = $jd + (69.0 / 86400.0);
        $d = $jdTT - 2451545.0;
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

        // Moon geocentric tropical (Meeus Ch. 47 main periodic terms + Nutation)
        $lMoon = self::normDeg(218.3164477 + 481267.88123421 * $t - 0.0015786 * $t * $t);
        $dMoonDeg = self::normDeg(297.8501921 + 445267.1114034 * $t - 0.0018819 * $t * $t);
        $mMoonDeg = self::normDeg(134.9633964 + 477198.8675055 * $t + 0.0087414 * $t * $t);
        $fMoonDeg = self::normDeg(93.2720950 + 483202.0175233 * $t - 0.0036539 * $t * $t);
        $dM = deg2rad($dMoonDeg);
        $mM = deg2rad($mMoonDeg);
        $fM = deg2rad($fMoonDeg);
        $eCorr = 1.0 - 0.002516 * $t - 0.0000074 * $t * $t;
        $moonTrop = self::normDeg(
            $lMoon
            + 6.288774 * sin($mM)
            + 1.274027 * sin(2.0 * $dM - $mM)
            + 0.658314 * sin(2.0 * $dM)
            + 0.213618 * sin(2.0 * $mM)
            - 0.185116 * $eCorr * sin($gEarth)
            - 0.114332 * sin(2.0 * $fM)
            + 0.058793 * sin(2.0 * $dM - 2.0 * $mM)
            + 0.057066 * $eCorr * sin(2.0 * $dM - $gEarth - $mM)
            + 0.053322 * sin(2.0 * $dM + $mM)
            + 0.045758 * $eCorr * sin(2.0 * $dM - $gEarth)
            - 0.040923 * $eCorr * sin($gEarth - $mM)
            - 0.034720 * sin($dM)
            - 0.030383 * $eCorr * sin($gEarth + $mM)
            + $deltaPsi
        );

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

        // Panchanga + Kilamai (Weekday)
        $tithiAngle = self::normDeg($moonLon - $sunLon);
        $tithiNum = (int)floor($tithiAngle / 12.0) + 1;
        $tithiNames = [
            ['en' => 'Pratipada', 'ta' => 'பிரதமை', 'hi' => 'प्रतिपदा'],
            ['en' => 'Dwitiya', 'ta' => 'துவிதியை', 'hi' => 'द्वितीया'],
            ['en' => 'Tritiya', 'ta' => 'திருதியை', 'hi' => 'तृतीया'],
            ['en' => 'Chaturthi', 'ta' => 'சதுர்த்தி', 'hi' => 'चतुर्थी'],
            ['en' => 'Panchami', 'ta' => 'பஞ்சமி', 'hi' => 'पंचमी'],
            ['en' => 'Shashthi', 'ta' => 'சஷ்டி', 'hi' => 'षष्ठी'],
            ['en' => 'Saptami', 'ta' => 'சப்தமி', 'hi' => 'सप्तमी'],
            ['en' => 'Ashtami', 'ta' => 'அஷ்டமி', 'hi' => 'अष्टमी'],
            ['en' => 'Navami', 'ta' => 'நவமி', 'hi' => 'नवमी'],
            ['en' => 'Dashami', 'ta' => 'தசமி', 'hi' => 'दशमी'],
            ['en' => 'Ekadashi', 'ta' => 'ஏகாதசி', 'hi' => 'एकादशी'],
            ['en' => 'Dwadashi', 'ta' => 'துவாதசி', 'hi' => 'द्वादशी'],
            ['en' => 'Trayodashi', 'ta' => 'திரயோதசி', 'hi' => 'त्रयोदशी'],
            ['en' => 'Chaturdashi', 'ta' => 'சதுர்தசி', 'hi' => 'चतुर्दशी'],
            ['en' => 'Purnima / Amavasya', 'ta' => 'பௌர்ணமி / அமாவாசை', 'hi' => 'पूर्णिमा / अमावस्या'],
        ];
        $paksha = ($tithiNum <= 15) ? 'Shukla' : 'Krishna';
        $pakshaTa = ($tithiNum <= 15) ? 'சுக்ல பக்ஷம்' : 'கிருஷ்ண பக்ஷம்';
        $pakshaHi = ($tithiNum <= 15) ? 'शुक्ल पक्ष' : 'कृष्ण पक्ष';
        $tIdx = ($tithiNum - 1) % 15;
        if ($tithiNum === 15) {
            $tithiName = 'Shukla Purnima';
            $tithiNameTa = 'பௌர்ணமி';
            $tithiNameHi = 'पूर्णिमा';
        } elseif ($tithiNum === 30) {
            $tithiName = 'Krishna Amavasya';
            $tithiNameTa = 'அமாவாசை';
            $tithiNameHi = 'अमावस्या';
        } else {
            $tithiName = $paksha . ' ' . $tithiNames[$tIdx]['en'];
            $tithiNameTa = $pakshaTa . ' ' . $tithiNames[$tIdx]['ta'];
            $tithiNameHi = $pakshaHi . ' ' . $tithiNames[$tIdx]['hi'];
        }

        $yogaNames = [
            ['en' => 'Vishkambha', 'ta' => 'விஷ்கம்பம்', 'hi' => 'विष्कम्भ'],
            ['en' => 'Priti', 'ta' => 'பிரீதி', 'hi' => 'प्रीति'],
            ['en' => 'Ayushman', 'ta' => 'ஆயுஷ்மான்', 'hi' => 'आयुष्मान'],
            ['en' => 'Saubhagya', 'ta' => 'சௌபாக்கியம்', 'hi' => 'सौभाग्य'],
            ['en' => 'Shobhana', 'ta' => 'சோபனம்', 'hi' => 'शोभन'],
            ['en' => 'Atiganda', 'ta' => 'அதிகண்டம்', 'hi' => 'अतिगण्ड'],
            ['en' => 'Sukarma', 'ta' => 'சுகர்மம்', 'hi' => 'सुकर्मा'],
            ['en' => 'Dhriti', 'ta' => 'திருதி', 'hi' => 'धृति'],
            ['en' => 'Shoola', 'ta' => 'சூலம்', 'hi' => 'शूल'],
            ['en' => 'Ganda', 'ta' => 'கண்டம்', 'hi' => 'गण्ड'],
            ['en' => 'Vriddhi', 'ta' => 'விருத்தி', 'hi' => 'वृद्धि'],
            ['en' => 'Dhruva', 'ta' => 'துருவம்', 'hi' => 'ध्रुव'],
            ['en' => 'Vyaghata', 'ta' => 'வியாகாதம்', 'hi' => 'व्याघात'],
            ['en' => 'Harshana', 'ta' => 'ஹர்ஷணம்', 'hi' => 'हर्षण'],
            ['en' => 'Vajra', 'ta' => 'வஜ்ரம்', 'hi' => 'वज्र'],
            ['en' => 'Siddhi', 'ta' => 'சித்தி', 'hi' => 'सिद्धि'],
            ['en' => 'Vyatipata', 'ta' => 'வியதீபாதம்', 'hi' => 'व्यतीपात'],
            ['en' => 'Variyan', 'ta' => 'வாரியான்', 'hi' => 'वरीयान'],
            ['en' => 'Parigha', 'ta' => 'பரிகம்', 'hi' => 'परिघ'],
            ['en' => 'Shiva', 'ta' => 'சிவம்', 'hi' => 'शिव'],
            ['en' => 'Siddha', 'ta' => 'சித்தம்', 'hi' => 'सिद्ध'],
            ['en' => 'Sadhya', 'ta' => 'சாத்தியம்', 'hi' => 'साध्य'],
            ['en' => 'Shubha', 'ta' => 'சுபம்', 'hi' => 'शुभ'],
            ['en' => 'Shukla', 'ta' => 'சுக்லம்', 'hi' => 'शुक्ल'],
            ['en' => 'Brahma', 'ta' => 'பிரம்மம்', 'hi' => 'ब्रह्म'],
            ['en' => 'Indra', 'ta' => 'இந்திரம்', 'hi' => 'इन्द्र'],
            ['en' => 'Vaidhriti', 'ta' => 'வைதிருதி', 'hi' => 'वैधृति'],
        ];
        $yogaIdx = (int)floor(self::normDeg($sunLon + $moonLon) / $nakSpan) % 27;

        $karanaNames = [
            ['en' => 'Bava', 'ta' => 'பவம்', 'hi' => 'बव'],
            ['en' => 'Balava', 'ta' => 'பாலவம்', 'hi' => 'बालव'],
            ['en' => 'Kaulava', 'ta' => 'கௌலவம்', 'hi' => 'कौलव'],
            ['en' => 'Taitila', 'ta' => 'தைதுலம்', 'hi' => 'तैतिल'],
            ['en' => 'Garaja', 'ta' => 'கரசை', 'hi' => 'गरज'],
            ['en' => 'Vanija', 'ta' => 'வணிசை', 'hi' => 'वणिज'],
            ['en' => 'Vishti', 'ta' => 'பத்திரை (விஷ்டி)', 'hi' => 'विष्टि (भद्रा)'],
            ['en' => 'Shakuni', 'ta' => 'சகுனி', 'hi' => 'शकुनि'],
            ['en' => 'Chatushpada', 'ta' => 'சதுஷ்பாதம்', 'hi' => 'चतुष्पाद'],
            ['en' => 'Naga', 'ta' => 'நாகவம்', 'hi' => 'नाग'],
            ['en' => 'Kimstughna', 'ta' => 'கிம்ஸ்துக்னம்', 'hi' => 'किंस्तुघ्न'],
        ];
        $karanaIdx = (int)floor($tithiAngle / 6.0);
        if ($karanaIdx === 0) $kSlot = 10;
        elseif ($karanaIdx >= 57) $kSlot = min(10, 7 + ($karanaIdx - 57));
        else $kSlot = ($karanaIdx - 1) % 7;
        $karanaEntry = $karanaNames[$kSlot];

        $birthLocalTs = strtotime(sprintf('%04d-%02d-%02d %02d:%02d:00 UTC', $year, $month, $day, $hour, $min));
        $birthWeekdayIdx = (int)gmdate('w', $birthLocalTs);
        $weekdayMap = [
            0 => ['en' => 'Sunday',    'ta' => 'ஞாயிறு',   'hi' => 'रविवार',    'lord' => 'Sun'],
            1 => ['en' => 'Monday',    'ta' => 'திங்கள்',   'hi' => 'सोमवार',    'lord' => 'Moon'],
            2 => ['en' => 'Tuesday',   'ta' => 'செவ்வாய்',  'hi' => 'मंगलवार',   'lord' => 'Mars'],
            3 => ['en' => 'Wednesday', 'ta' => 'புதன்',     'hi' => 'बुधवार',    'lord' => 'Mercury'],
            4 => ['en' => 'Thursday',  'ta' => 'வியாழன்',   'hi' => 'गुरुवार',   'lord' => 'Jupiter'],
            5 => ['en' => 'Friday',    'ta' => 'வெள்ளி',    'hi' => 'शुक्रवार',  'lord' => 'Venus'],
            6 => ['en' => 'Saturday',  'ta' => 'சனி',       'hi' => 'शनिवार',    'lord' => 'Saturn'],
        ];
        $birthWeekday = $weekdayMap[$birthWeekdayIdx] ?? $weekdayMap[0];

        $moonNakIdx = (int)floor($moonLon / $nakSpan) % 27;
        $moonOffset = fmod($moonLon, $nakSpan);
        $moonPada = (int)floor($moonOffset / ($nakSpan / 4.0)) + 1;
        $nakRemFrac = max(0.01, ($nakSpan - $moonOffset) / $nakSpan);

        // Vimshottari Dasha (exact timestamps + 5-level current chain: Dasha -> Bhukti -> Antaram -> Sookshma -> Prana)
        $utcTs = strtotime(sprintf('%04d-%02d-%02d %02d:%02d:00 UTC', $year, $month, $day, $hour, $min)) - (int)round($tz * 3600);
        $secPerYear = 31556952.0; // 365.2425 days
        $dashaOrder = ['Ketu', 'Venus', 'Sun', 'Moon', 'Mars', 'Rahu', 'Jupiter', 'Saturn', 'Mercury'];
        $startLord = self::NAKSHATRAS[$moonNakIdx]['lord'];
        $startPos = array_search($startLord, $dashaOrder, true) ?: 0;
        $balanceYears = round(self::DASHA_YEARS[$startLord] * $nakRemFrac, 2);

        $mahadashas = [];
        $cursorYear = (float)$year + ($month - 1) / 12.0;
        $cursorTs = (float)$utcTs;
        $nowUtcTs = time();
        $currentMahadasha = $startLord;
        $activeMahaItem = null;

        for ($i = 0; $i < 9; $i++) {
            $lord = $dashaOrder[($startPos + $i) % 9];
            $fullYears = (float)self::DASHA_YEARS[$lord];
            $dur = ($i === 0) ? (self::DASHA_YEARS[$startLord] * $nakRemFrac) : $fullYears;
            $sYr = (int)round($cursorYear);
            $eYr = (int)round($cursorYear + $dur);
            $sTs = $cursorTs;
            $eTs = $cursorTs + ($dur * $secPerYear);
            $fullStartTs = ($i === 0) ? ($eTs - ($fullYears * $secPerYear)) : $sTs;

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
                'startDate'   => gmdate('d-m-Y', (int)round($sTs + ($tz * 3600))),
                'endDate'     => gmdate('d-m-Y', (int)round($eTs + ($tz * 3600))),
            ];
            if ($nowUtcTs >= $item['startTs'] && $nowUtcTs <= $item['endTs']) {
                $currentMahadasha = $lord;
                $activeMahaItem = $item;
            }
            $mahadashas[] = $item;
            $cursorYear += $dur;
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
                'ta' => 'ஜென்ம தாரை', 'en' => 'Janma Tara', 'hi' => 'जन्म तारा',
                'status' => 'Caution', 'statusTa' => 'எச்சரிக்கை', 'statusHi' => 'सावधानी', 'ok' => true,
                'meaningTa' => 'மத்திம பலன் — சுப காரியங்களில் நிதானம் தேவை.',
                'meaningEn' => 'Moderate energy — proceed calmly on major decisions.',
                'meaningHi' => 'मध्यम फल — महत्वपूर्ण कार्यों में धैर्य रखें।',
            ],
            2 => [
                'ta' => 'சம்பத் தாரை', 'en' => 'Sampat Tara', 'hi' => 'संपत तारा',
                'status' => 'Good', 'statusTa' => 'மிக நல்லது', 'statusHi' => 'अति शुभ', 'ok' => true,
                'meaningTa' => 'செல்வம், தொழில், பணவரவு மற்றும் புதிய முயற்சிகளுக்கு சிறந்தது.',
                'meaningEn' => 'Auspicious for wealth, business, and new beginnings.',
                'meaningHi' => 'धन, व्यापार और नए कार्यों के लिए अत्यंत शुभ।',
            ],
            3 => [
                'ta' => 'விபத் தாரை', 'en' => 'Vipat Tara', 'hi' => 'विपत तारा',
                'status' => 'Avoid', 'statusTa' => 'தவிர்க்கவும்', 'statusHi' => 'वर्ज्य', 'ok' => false,
                'meaningTa' => 'தடைகள் ஏற்படலாம் — புதிய ஒப்பந்தங்கள், பயணங்களைத் தவிர்க்கவும்.',
                'meaningEn' => 'Obstacles possible — avoid risky travel or major contracts.',
                'meaningHi' => 'बाधाओं की संभावना — बड़े निर्णय और यात्रा टालें।',
            ],
            4 => [
                'ta' => 'க்ஷேம தாரை', 'en' => 'Kshema Tara', 'hi' => 'क्षेम तारा',
                'status' => 'Good', 'statusTa' => 'நல்லது', 'statusHi' => 'शुभ', 'ok' => true,
                'meaningTa' => 'மன அமைதி, ஆரோக்கியம் மற்றும் குடும்ப நலனுக்கு மிகவும் நல்லது.',
                'meaningEn' => 'Brings peace, health, stability, and family well-being.',
                'meaningHi' => 'शांति, स्वास्थ्य और पारिवारिक सुख के लिए शुभ।',
            ],
            5 => [
                'ta' => 'பிரத்யக் தாரை', 'en' => 'Pratyak Tara', 'hi' => 'प्रत्यक तारा',
                'status' => 'Avoid', 'statusTa' => 'தவிர்க்கவும்', 'statusHi' => 'वर्ज्य', 'ok' => false,
                'meaningTa' => 'எதிர்ப்புகள் / மன உளைச்சல் — விவாதங்கள் மற்றும் புது முயற்சிகளைத் தவிர்க்கவும்.',
                'meaningEn' => 'Delays or friction — avoid arguments and major launches.',
                'meaningHi' => 'अवरोध या तनाव — विवाद और नए आरंभ से बचें।',
            ],
            6 => [
                'ta' => 'சாதக தாரை', 'en' => 'Sadhaka Tara', 'hi' => 'साधक तारा',
                'status' => 'Good', 'statusTa' => 'மிக நல்லது', 'statusHi' => 'अति शुभ', 'ok' => true,
                'meaningTa' => 'காரிய வெற்றி, பிரார்த்தனை மற்றும் இலக்குகள் நிறைவேறும் நாள்.',
                'meaningEn' => 'High success — ideal for achieving goals and spiritual work.',
                'meaningHi' => 'कार्य सिद्धि और लक्ष्य प्राप्ति के लिए उत्तम।',
            ],
            7 => [
                'ta' => 'வத தாரை', 'en' => 'Vadha Tara', 'hi' => 'वध तारा',
                'status' => 'Avoid', 'statusTa' => 'தவிர்க்கவும்', 'statusHi' => 'वर्ज्य', 'ok' => false,
                'meaningTa' => 'மிகவும் கவனமாக இருக்க வேண்டிய நாள் — முக்கிய முடிவுகளை ஒத்திவைக்கவும்.',
                'meaningEn' => 'Challenging day — postpone major commitments and stay cautious.',
                'meaningHi' => 'सावधानी का दिन — बड़े निर्णय स्थगित करें।',
            ],
            8 => [
                'ta' => 'மைத்ர தாரை', 'en' => 'Maitra Tara', 'hi' => 'मैत्र तारा',
                'status' => 'Good', 'statusTa' => 'நல்லது', 'statusHi' => 'शुभ', 'ok' => true,
                'meaningTa' => 'நட்பு, கூட்டணி, திருமணப் பேச்சு மற்றும் சுப சந்திப்புகளுக்கு சிறந்தது.',
                'meaningEn' => 'Favorable for friendships, partnerships, and harmony.',
                'meaningHi' => 'मित्रता, साझेदारी और शुभ मेलजोल के लिए अनुकूल।',
            ],
            9 => [
                'ta' => 'பரம மைத்ர தாரை', 'en' => 'Parama Maitra Tara', 'hi' => 'परम मैत्र तारा',
                'status' => 'Good', 'statusTa' => 'மிக நல்லது', 'statusHi' => 'अति शुभ', 'ok' => true,
                'meaningTa' => 'சர்வ காரிய சித்தி — பெரியோர்களின் ஆசி மற்றும் வெற்றி கிட்டும்.',
                'meaningEn' => 'Highly auspicious — great support, blessings, and prosperity.',
                'meaningHi' => 'परम शुभ — बड़ों का आशीर्वाद और सफलता प्राप्त होती है।',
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
            'Sun'     => ['ta' => 'சூரிய ஹோரை', 'en' => 'Sun Hora', 'hi' => 'सूर्य होरा', 'nature' => 'Neutral', 'natureTa' => 'மத்திமம்', 'natureHi' => 'मध्यम', 'goodTa' => 'அரசு காரியம், பதவி, நிர்வாகம்', 'goodEn' => 'Government work & leadership', 'goodHi' => 'सरकारी कार्य और नेतृत्व'],
            'Venus'   => ['ta' => 'சுக்கிர ஹோரை', 'en' => 'Venus Hora', 'hi' => 'शुक्र होरा', 'nature' => 'Good', 'natureTa' => 'நல்லது', 'natureHi' => 'शुभ', 'goodTa' => 'திருமணப் பேச்சு, ஆடை ஆபரணம், கலை', 'goodEn' => 'Marriage talks, arts & luxury', 'goodHi' => 'विवाह वार्ता, कला और वस्त्र-आभूषण'],
            'Mercury' => ['ta' => 'புத ஹோரை', 'en' => 'Mercury Hora', 'hi' => 'बुध होरा', 'nature' => 'Good', 'natureTa' => 'நல்லது', 'natureHi' => 'शुभ', 'goodTa' => 'கல்வி, வியாபாரம், கணக்கு, ஒப்பந்தம்', 'goodEn' => 'Education, trade & contracts', 'goodHi' => 'शिक्षा, व्यापार और अनुबंध'],
            'Moon'    => ['ta' => 'சந்திர ஹோரை', 'en' => 'Moon Hora', 'hi' => 'चंद्र होरा', 'nature' => 'Good', 'natureTa' => 'நல்லது', 'natureHi' => 'शुभ', 'goodTa' => 'பயணம், உணவு, மன அமைதி, சுபம்', 'goodEn' => 'Travel, food & emotional harmony', 'goodHi' => 'यात्रा, भोजन और मानसिक शांति'],
            'Saturn'  => ['ta' => 'சனி ஹோரை', 'en' => 'Saturn Hora', 'hi' => 'शनि होरा', 'nature' => 'Caution', 'natureTa' => 'கவனம்', 'natureHi' => 'सावधानी', 'goodTa' => 'இரும்பு, நிலம், கடின உழைப்பு (சுபம் தவிர்க்க)', 'goodEn' => 'Property/labor (avoid auspicious starts)', 'goodHi' => 'भूमि/श्रम (शुभ आरंभ टालें)'],
            'Jupiter' => ['ta' => 'குரு ஹோரை', 'en' => 'Jupiter Hora', 'hi' => 'गुरु होरा', 'nature' => 'Good', 'natureTa' => 'மிக நல்லது', 'natureHi' => 'अति शुभ', 'goodTa' => 'சர்வ சுப காரியம், ஆலய வழிபாடு, முதலீடு', 'goodEn' => 'All auspicious works & investments', 'goodHi' => 'सभी शुभ कार्य, पूजा और निवेश'],
            'Mars'    => ['ta' => 'செவ்வாய் ஹோரை', 'en' => 'Mars Hora', 'hi' => 'मंगल होरा', 'nature' => 'Caution', 'natureTa' => 'கவனம்', 'natureHi' => 'सावधानी', 'goodTa' => 'வீரம், வழக்கு, விளையாட்டு (சுபம் தவிர்க்க)', 'goodEn' => 'Courage & sports (avoid marriage/peace talks)', 'goodHi' => 'साहस कार्य (शांति/विवाह टालें)'],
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
                'slot'     => sprintf('%02d:00–%02d:00', $hStart, $hEnd),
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
                'currentMahadasha'   => $currentMahadasha,
                'currentMahadashaTa' => self::PLANET_LABELS[$currentMahadasha]['ta'] ?? $currentMahadasha,
                'currentMahadashaHi' => self::PLANET_LABELS[$currentMahadasha]['hi'] ?? $currentMahadasha,
                'birthBalanceYears'  => $balanceYears,
                'currentChain'       => $currentChain,
                'mahadashas'         => $mahadashas,
            ],
        ];
    }
}
