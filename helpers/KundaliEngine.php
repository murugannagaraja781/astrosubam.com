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
}
