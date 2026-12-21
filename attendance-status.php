<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
require_once __DIR__ . '/discord-notify.php';
header('Content-Type: application/json; charset=utf-8');
$pdo = db();

$pdo->exec('CREATE TABLE IF NOT EXISTS attendance_settings (
    id TINYINT UNSIGNED PRIMARY KEY,
    open_time TIME NOT NULL,
    close_time TIME NOT NULL,
    updated_at VARCHAR(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
$pdo->exec("INSERT IGNORE INTO attendance_settings (id, open_time, close_time, updated_at) VALUES (1, '07:00:00', '21:00:00', '" . date('c') . "')");
$settings = $pdo->query('SELECT open_time, close_time FROM attendance_settings WHERE id = 1')->fetch();

if (!$settings) {
    http_response_code(500);
    echo json_encode(['error' => 'Pengaturan jam tidak tersedia']);
    exit;
}

$open = substr((string) $settings['open_time'], 0, 5);
$close = substr((string) $settings['close_time'], 0, 5);
$now = new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta'));
$openParts = array_map('intval', explode(':', $open));
$closeParts = array_map('intval', explode(':', $close));
$openTime = $now->setTime($openParts[0], $openParts[1]);
$closeTime = $now->setTime($closeParts[0], $closeParts[1]);
if ($closeTime <= $openTime) $closeTime = $closeTime->modify('+1 day');
$isOpen = $now >= $openTime && $now <= $closeTime;

$pdo->exec('CREATE TABLE IF NOT EXISTS attendance_webhook_events (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    event_date DATE NOT NULL,
    event_state VARCHAR(10) NOT NULL,
    created_at VARCHAR(40) NOT NULL,
    UNIQUE KEY unique_daily_state (event_date, event_state)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
$state = $isOpen ? 'open' : 'closed';
$eventDate = $now->format('Y-m-d');
$eventCheck = $pdo->prepare('SELECT id FROM attendance_webhook_events WHERE event_date = ? AND event_state = ? LIMIT 1');
$eventCheck->execute([$eventDate, $state]);
if (!$eventCheck->fetch()) {
    $eventInsert = $pdo->prepare('INSERT IGNORE INTO attendance_webhook_events (event_date, event_state, created_at) VALUES (?, ?, ?)');
    $eventInsert->execute([$eventDate, $state, $now->format('c')]);
    if ($eventInsert->rowCount() > 0) {
        $label = $isOpen ? 'dibuka' : 'ditutup';
        $color = $isOpen ? 0x55D98B : 0xE76F73;
        $message = $isOpen
            ? 'Absensi dibuka @everyone, Silahkan lakukan Absensi di https://pemerintahan.id/'
            : 'Absensi ditutup @everyone, Silahkan Absen dikemudian hari yaa ^-^';
        discord_notify_embed(DISCORD_ATTENDANCE_WEBHOOK, $message, '🔔 Absensi ' . ucfirst($label), 'Sistem absensi KEMENHAN telah **' . $label . '**.', $color, [
            ['name' => 'Jadwal Absensi', 'value' => $open . '–' . $close . ' WIB', 'inline' => true],
            ['name' => 'Tanggal', 'value' => $now->format('d-m-Y'), 'inline' => true],
            ['name' => 'Zona Waktu', 'value' => 'WIB / Asia Jakarta', 'inline' => true],
        ]);
    }
}

echo json_encode([
    'open' => $isOpen,
    'open_time' => $open,
    'close_time' => $close,
    'timezone' => 'Asia/Jakarta'
], JSON_UNESCAPED_UNICODE);
