<?php
// helpers/FCM.php - Firebase Cloud Messaging Push Notification Service
declare(strict_types=1);

require_once __DIR__ . '/Env.php';
require_once __DIR__ . '/Settings.php';
require_once __DIR__ . '/../config/database.php';

class FCM {
    /**
     * Send High-Priority Incoming Call Push Notification to Astrologer Device
     */
    public static function sendIncomingCallToAstrologer(int $astrologerId, array $sessionData): array {
        $db = getDb();
        $stmt = $db->prepare("SELECT fcm_token, name FROM astrologers WHERE id = ?");
        $stmt->execute([$astrologerId]);
        $astro = $stmt->fetch();

        $token = $astro['fcm_token'] ?? '';
        $userName = $sessionData['user_name'] ?? 'Devotee';
        $type = strtoupper($sessionData['type'] ?? 'AUDIO');

        $title = "🔔 New {$type} Consultation Request";
        $body = "{$userName} is requesting a {$type} session (₹" . ($sessionData['rate_per_min'] ?? '20') . "/min).";

        $data = [
            'type'         => 'incoming_request',
            'action'       => 'FULL_SCREEN_INCOMING_CALL',
            'session_id'   => (string)($sessionData['session_id'] ?? ''),
            'channel_name' => (string)($sessionData['channel_name'] ?? ''),
            'user_id'      => (string)($sessionData['user_id'] ?? '2'),
            'user_name'    => (string)$userName,
            'call_type'    => (string)($sessionData['type'] ?? 'audio'),
            'rate_per_min' => (string)($sessionData['rate_per_min'] ?? '20.00'),
            'timeout_seconds' => '30',
            'timestamp'    => (string)time()
        ];

        return self::sendRaw($token, $title, $body, $data, true);
    }

    /**
     * Send High-Priority Incoming Call Push Notification to Devotee Device
     */
    public static function sendIncomingCallToUser(int $userId, array $sessionData): array {
        $db = getDb();
        $stmt = $db->prepare("SELECT fcm_token, name, phone FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        $token = $user['fcm_token'] ?? '';
        $astroName = $sessionData['astrologer_name'] ?? 'Vedic Astrologer';
        $type = strtoupper($sessionData['type'] ?? 'AUDIO');

        $title = "📞 Incoming {$type} Call";
        $body = "{$astroName} is calling you for consultation. Tap to answer.";

        $data = [
            'type'            => 'incoming_call',
            'action'          => 'FULL_SCREEN_INCOMING_CALL',
            'session_id'      => (string)($sessionData['session_id'] ?? ''),
            'channel_name'    => (string)($sessionData['channel_name'] ?? ''),
            'astrologer_id'   => (string)($sessionData['astrologer_id'] ?? '1'),
            'astrologer_name' => (string)$astroName,
            'astrologer_avatar'=> (string)($sessionData['astrologer_avatar'] ?? 'assets/logo.jpg'),
            'call_type'       => (string)($sessionData['type'] ?? 'audio'),
            'rate_per_min'    => (string)($sessionData['rate_per_min'] ?? '20.00'),
            'timeout_seconds' => '30',
            'timestamp'       => (string)time()
        ];

        return self::sendRaw($token, $title, $body, $data, true);
    }

    private static function base64UrlEncode(string $data): string {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    /**
     * Load Firebase Service Account credentials from config/firebase-service-account.json or .env/Settings
     */
    private static function getServiceAccount(): ?array {
        $jsonPath = __DIR__ . '/../config/firebase-service-account.json';
        if (file_exists($jsonPath)) {
            $decoded = json_decode((string)file_get_contents($jsonPath), true);
            if (is_array($decoded) && !empty($decoded['project_id']) && !empty($decoded['client_email']) && !empty($decoded['private_key'])) {
                return $decoded;
            }
        }
        $rawSetting = (string)Settings::get('firebase_service_account_json', Env::get('FIREBASE_SERVICE_ACCOUNT_JSON', ''));
        if (!empty($rawSetting)) {
            $decoded = json_decode($rawSetting, true);
            if (is_array($decoded) && !empty($decoded['project_id']) && !empty($decoded['client_email']) && !empty($decoded['private_key'])) {
                return $decoded;
            }
        }
        return null;
    }

    /**
     * Mint a short-lived Google OAuth2 Access Token for FCM HTTP v1 using OpenSSL RS256
     */
    private static function fetchOAuth2Token(array $sa): ?string {
        if (!function_exists('openssl_sign')) return null;

        $now = time();
        $header = self::base64UrlEncode(json_encode(['alg' => 'RS256', 'typ' => 'JWT']));
        $claim = self::base64UrlEncode(json_encode([
            'iss'   => $sa['client_email'],
            'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
            'aud'   => $sa['token_uri'] ?? 'https://oauth2.googleapis.com/token',
            'iat'   => $now,
            'exp'   => $now + 3600,
        ]));

        $signatureInput = $header . '.' . $claim;
        $signature = '';
        if (!@openssl_sign($signatureInput, $signature, $sa['private_key'], OPENSSL_ALGO_SHA256)) {
            return null;
        }
        $jwt = $signatureInput . '.' . self::base64UrlEncode($signature);

        $ch = curl_init($sa['token_uri'] ?? 'https://oauth2.googleapis.com/token');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion'  => $jwt,
        ]));
        curl_setopt($ch, CURLOPT_TIMEOUT, 8);
        $resp = curl_exec($ch);
        curl_close($ch);

        $json = is_string($resp) ? json_decode($resp, true) : null;
        return is_array($json) ? ($json['access_token'] ?? null) : null;
    }

    /**
     * Dispatch FCM Push Notification (supports HTTP v1 Service Account, Legacy Key, and Dev Fallback)
     */
    public static function sendRaw(string $deviceToken, string $title, string $body, array $data = [], bool $isFullScreenCall = false): array {
        Env::load();
        $serverKey = (string)Settings::get('firebase_server_key', Env::get('FIREBASE_SERVER_KEY', ''));
        $serviceAccount = self::getServiceAccount();

        // If no device token provided or in development mode, log and return simulated success
        if (empty($deviceToken)) {
            $logDir = __DIR__ . '/../logs';
            if (!is_dir($logDir)) {
                @mkdir($logDir, 0777, true);
            }
            $logEntry = date('Y-m-d H:i:s') . " [FCM DEV SIMULATION] Title: {$title} | Body: {$body} | Data: " . json_encode($data) . "\n";
            @file_put_contents($logDir . '/fcm.log', $logEntry, FILE_APPEND);

            return [
                'success' => true,
                'mode'    => 'simulation_no_device_token',
                'message' => 'FCM queued in simulation mode (no device token registered yet).',
                'payload' => $data
            ];
        }

        // 1. Prefer Modern FCM HTTP v1 API via Service Account JSON
        if ($serviceAccount !== null) {
            $accessToken = self::fetchOAuth2Token($serviceAccount);
            if (!empty($accessToken)) {
                $stringData = [];
                foreach ($data as $k => $v) {
                    $stringData[(string)$k] = (string)$v;
                }
                if ($isFullScreenCall) {
                    $stringData['title'] = $stringData['title'] ?? $title;
                    $stringData['body']  = $stringData['body']  ?? $body;
                }

                $v1Message = [
                    'token'   => $deviceToken,
                    'data'    => $stringData,
                    'android' => [
                        'priority' => 'HIGH',
                        'ttl'      => $isFullScreenCall ? '35s' : '300s',
                    ],
                ];

                // For WhatsApp-style full-screen CallKit wakeups (when screen is off / app killed),
                // omit top-level 'notification' so Android immediately invokes the background handler!
                if (!$isFullScreenCall) {
                    $v1Message['notification'] = [
                        'title' => $title,
                        'body'  => $body,
                    ];
                    $v1Message['android']['notification'] = [
                        'channel_id'            => 'astro_consultation_calls',
                        'sound'                 => 'default',
                        'notification_priority' => 'PRIORITY_HIGH',
                    ];
                }

                $v1Payload = ['message' => $v1Message];

                $projectId = $serviceAccount['project_id'];
                $v1Url = "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send";
                $ch = curl_init($v1Url);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, [
                    'Authorization: Bearer ' . $accessToken,
                    'Content-Type: application/json',
                ]);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($v1Payload));
                curl_setopt($ch, CURLOPT_TIMEOUT, 8);
                $resp = curl_exec($ch);
                $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
                $err = curl_error($ch);
                curl_close($ch);

                if ($err) {
                    return ['success' => false, 'mode' => 'http_v1', 'error' => $err];
                }
                return [
                    'success'  => ($httpCode >= 200 && $httpCode < 300),
                    'mode'     => 'http_v1',
                    'http'     => $httpCode,
                    'response' => json_decode((string)$resp, true),
                ];
            }
        }

        if (empty($serverKey)) {
            return [
                'success' => true,
                'mode'    => 'simulation_no_server_key',
                'message' => 'FCM simulated. Upload Firebase Service Account JSON in Super Admin Settings for live HTTP v1 delivery.',
                'payload' => $data
            ];
        }

        // 2. Fallback Legacy FCM Dispatch via cURL (if only legacy key present)
        $url = 'https://fcm.googleapis.com/fcm/send';
        $payload = [
            'to'            => $deviceToken,
            'priority'      => 'high',
            'content_available' => true,
            'notification'  => [
                'title'     => $title,
                'body'      => $body,
                'sound'     => 'call_ringtone',
                'channel_id'=> 'astro_consultation_calls',
                'click_action' => 'FLUTTER_NOTIFICATION_CLICK'
            ],
            'data'          => $data
        ];

        if ($isFullScreenCall) {
            $payload['android'] = [
                'priority' => 'high',
                'notification' => [
                    'channel_id' => 'astro_consultation_calls',
                    'full_screen_intent' => true,
                    'sound' => 'call_ringtone',
                    'default_vibrate_timings' => true
                ]
            ];
        }

        try {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: key=' . $serverKey,
                'Content-Type: application/json'
            ]);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
            curl_setopt($ch, CURLOPT_TIMEOUT, 5);

            $response = curl_exec($ch);
            $err = curl_error($ch);
            curl_close($ch);

            if ($err) {
                return ['success' => false, 'error' => $err];
            }

            return ['success' => true, 'mode' => 'legacy', 'response' => json_decode($response, true)];
        } catch (\Throwable $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}
