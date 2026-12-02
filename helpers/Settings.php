<?php
// helpers/Settings.php - Database Settings with .env Fallback
declare(strict_types=1);

require_once __DIR__ . '/Env.php';
require_once __DIR__ . '/../config/database.php';

class Settings {
    private static array $cache = [];

    public static function get(string $key, $default = null) {
        Env::load();

        if (isset(self::$cache[$key])) {
            return self::$cache[$key];
        }

        try {
            $db = getDb();
            $stmt = $db->prepare("SELECT setting_value FROM system_settings WHERE setting_key = ?");
            $stmt->execute([$key]);
            $row = $stmt->fetch();

            if ($row && !empty($row['setting_value'])) {
                self::$cache[$key] = $row['setting_value'];
                return $row['setting_value'];
            }
        } catch (Exception $e) {
            // DB table might not exist yet, fallback to .env
        }

        // Fallback to .env / getenv()
        $envKey = strtoupper($key);
        $val = Env::get($envKey, Env::get($key, $default));
        self::$cache[$key] = $val;
        return $val;
    }

    public static function set(string $key, string $value, string $description = ''): bool {
        try {
            $db = getDb();
            $driver = $db->getAttribute(PDO::ATTR_DRIVER_NAME);
            if ($driver === 'sqlite') {
                $stmt = $db->prepare("INSERT INTO system_settings (setting_key, setting_value, description) 
                                      VALUES (?, ?, ?) 
                                      ON CONFLICT(setting_key) DO UPDATE SET setting_value = excluded.setting_value, updated_at = CURRENT_TIMESTAMP");
            } else {
                $stmt = $db->prepare("INSERT INTO system_settings (setting_key, setting_value, description) 
                                      VALUES (?, ?, ?) 
                                      ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value), updated_at = NOW()");
            }
            $stmt->execute([$key, $value, $description]);

            self::$cache[$key] = $value;

            // Also synchronize with .env file
            Env::updateKey(strtoupper($key), $value);

            return true;
        } catch (Exception $e) {
            return false;
        }
    }

    public static function getAll(): array {
        Env::load();
        $settings = [
            'agora_app_id'               => self::get('agora_app_id', Env::get('AGORA_APP_ID', '')),
            'agora_app_certificate'      => self::get('agora_app_certificate', Env::get('AGORA_APP_CERTIFICATE', '')),
            'agora_token_expire_seconds' => self::get('agora_token_expire_seconds', Env::get('AGORA_TOKEN_EXPIRE_SECONDS', '3600')),
            'agora_channel_prefix'       => self::get('agora_channel_prefix', Env::get('AGORA_CHANNEL_PREFIX', 'astrosubam_')),
            'razorpay_key_id'            => self::get('razorpay_key_id', Env::get('RAZORPAY_KEY_ID', '')),
            'razorpay_key_secret'        => self::get('razorpay_key_secret', Env::get('RAZORPAY_KEY_SECRET', '')),
            'razorpay_mode'              => self::get('razorpay_mode', Env::get('RAZORPAY_MODE', 'test')),
            'firebase_server_key'        => self::get('firebase_server_key', Env::get('FIREBASE_SERVER_KEY', '')),
            'astrologyapi_user_id'       => self::get('astrologyapi_user_id', Env::get('ASTROLOGYAPI_USER_ID', '')),
            'astrologyapi_key'           => self::get('astrologyapi_key', Env::get('ASTROLOGYAPI_KEY', '')),
        ];
        return $settings;
    }
}
