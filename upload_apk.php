<?php
// upload_apk.php - Upload built APK to live server with non-blocking progress & extended timeout
declare(strict_types=1);
set_time_limit(0);

$file = $argv[1] ?? 'AstroSubam.apk';
$filePath = __DIR__ . '/' . $file;

if (!file_exists($filePath)) {
    echo "❌ Error: File {$filePath} does not exist!\n";
    exit(1);
}

$fileSize = filesize($filePath);
$sizeMB = round($fileSize / (1024 * 1024), 2);
echo "Uploading {$file} ({$sizeMB} MB) to Hostinger live server via FTP...\n";

$conn = @ftp_connect('217.21.94.159', 21, 60);
if (!$conn) {
    echo "❌ FTP connect failed\n";
    exit(1);
}

if (!@ftp_login($conn, 'u170490412.astrosubam.com', 'aGreen@2026a')) {
    echo "❌ FTP login failed\n";
    ftp_close($conn);
    exit(1);
}

ftp_pasv($conn, true);
ftp_set_option($conn, FTP_TIMEOUT_SEC, 2400);

$pwd = ftp_pwd($conn);
if ($pwd !== '/public_html') {
    $list = ftp_nlist($conn, '.') ?: [];
    if (in_array('public_html', $list) || in_array('./public_html', $list)) {
        ftp_chdir($conn, 'public_html');
    }
}
echo "Remote working directory: " . ftp_pwd($conn) . "\n";

// Clean stale ProFTPD hidden temp file if an earlier upload was interrupted
@ftp_delete($conn, '.in.' . basename($file) . '.');

$startTime = microtime(true);
$fp = fopen($filePath, 'rb');
$ret = ftp_nb_fput($conn, $file, $fp, FTP_BINARY);
$lastPercent = -5;

while ($ret === FTP_MOREDATA) {
    $pos = ftell($fp);
    $pct = (int)floor(($pos / max(1, $fileSize)) * 100);
    if ($pct >= $lastPercent + 10) {
        $lastPercent = $pct;
        $mb = round($pos / (1024 * 1024), 1);
        $elapsed = round(microtime(true) - $startTime, 1);
        echo "  ⏳ Progress: {$pct}% ({$mb} / {$sizeMB} MB) in {$elapsed}s\n";
    }
    $ret = ftp_nb_continue($conn);
}
fclose($fp);

if ($ret === FTP_FINISHED) {
    $remoteSize = ftp_size($conn, $file);
    $elapsed = round(microtime(true) - $startTime, 2);
    echo "✅ Successfully uploaded {$file} in {$elapsed}s! Remote size: {$remoteSize} bytes\n";
} else {
    echo "❌ FTP upload failed for {$file}\n";
    ftp_close($conn);
    exit(1);
}

ftp_close($conn);
