<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
$pdo = db();
$pdo->exec('CREATE TABLE IF NOT EXISTS attendance_settings (
    id TINYINT UNSIGNED PRIMARY KEY,
    open_time TIME NOT NULL,
    close_time TIME NOT NULL,
    updated_at VARCHAR(40) NOT NULL
)');
$pdo->exec("INSERT INTO attendance_settings (id, open_time, close_time, updated_at)
    VALUES (1, '07:00:00', '21:00:00', NOW())
    ON DUPLICATE KEY UPDATE id=id");
$settings = $pdo->query('SELECT open_time, close_time FROM attendance_settings WHERE id = 1')->fetch();
$error = ''; $success = '';
$wib = new DateTimeZone('Asia/Jakarta');
$nowWib = new DateTimeImmutable('now', $wib);
$openParts = array_map('intval', explode(':', (string) $settings['open_time']));
$closeParts = array_map('intval', explode(':', (string) $settings['close_time']));
$openTime = $nowWib->setTime($openParts[0], $openParts[1], 0);
$closeTime = $nowWib->setTime($closeParts[0], $closeParts[1], 0);
// 00:00 berarti tengah malam setelah hari berjalan, bukan awal hari yang sama.
if ($closeTime <= $openTime) $closeTime = $closeTime->modify('+1 day');
$isOpen = $nowWib >= $openTime && $nowWib <= $closeTime;
$windowLabel = substr((string) $settings['open_time'], 0, 5) . ' sampai ' . substr((string) $settings['close_time'], 0, 5);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $memberNumber = trim((string) ($_POST['member_number'] ?? ''));
    $type = (string) ($_POST['attendance_type'] ?? 'Hadir');
    if (!in_array($type, ['Hadir', 'Izin/Cuti'], true)) $type = 'Hadir';
    if (!$isOpen) {
        $error = 'Absensi hanya dibuka pukul ' . $windowLabel . ' WIB.';
    } else {
        $lookup = $pdo->prepare('SELECT * FROM personnel WHERE member_number = ? LIMIT 1');
        $lookup->execute([$memberNumber]); $person = $lookup->fetch();
        if (!$person) {
            $error = 'Nomor Anggota tidak ditemukan.';
        } else {
            $today = $nowWib->format('Y-m-d');
            $already = $pdo->prepare('SELECT id FROM attendance WHERE member_number = ? AND attendance_date = ? LIMIT 1');
            $already->execute([$person['member_number'], $today]);
            if ($already->fetch()) {
                $error = 'Nomor Anggota ini sudah melakukan absensi hari ini. Absensi hanya boleh satu kali sehari.';
            } else {
                $file = $_FILES['screenshot'] ?? null; $screenshot = '';
                if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
                    $error = 'Screenshot absensi wajib dikirim.';
                } else {
                    $allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
                    $finfo = finfo_open(FILEINFO_MIME_TYPE);
                    $mime = (string) finfo_file($finfo, $file['tmp_name']); finfo_close($finfo);
                    if ($file['size'] > MAX_UPLOAD_BYTES || !isset($allowed[$mime]) || @getimagesize($file['tmp_name']) === false) {
                        $error = 'Screenshot harus JPG, PNG, atau WEBP maksimal 5 MB.';
                    } else {
                        $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
                        if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . DIRECTORY_SEPARATOR . $filename)) $error = 'Screenshot gagal disimpan.';
                        else $screenshot = $filename;
                    }
                }
                if ($error === '') {
                    $stmt = $pdo->prepare('INSERT INTO attendance (personnel_id, member_number, roblox_username, discord_username, attendance_type, division, position, attendance_date, submitted_at, screenshot_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
                    try {
                        $stmt->execute([(int) $person['id'], $person['member_number'], $person['roblox_username'], $person['discord_username'], $type, $person['division'], $person['position'], $today, $nowWib->format(DateTimeInterface::ATOM), $screenshot]);
                        $success = 'Absensi Nomor Anggota ' . $memberNumber . ' berhasil tersimpan untuk ' . $today . ' WIB.';
                    } catch (PDOException $exception) {
                        if ((int) ($exception->errorInfo[1] ?? 0) === 1062) $error = 'Nomor Anggota ini sudah melakukan absensi hari ini.';
                        else throw $exception;
                    }
                }
            }
        }
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Hasil Absensi | KEMENHAN</title><style>body{margin:0;min-height:100vh;display:grid;place-items:center;padding:20px;color:#fff8df;font-family:Arial,sans-serif;background:linear-gradient(#071008d9,#071008f2),url('government-background.png') center/cover fixed}.result{width:min(520px,100%);padding:34px;background:#101810e8;border:1px solid #f1d27a55;border-left:3px solid #f1d27a;box-shadow:0 20px 60px #0008}.result h1{margin-top:8px}.result p{line-height:1.7;color:#b9c2b3}.ok{color:#b9f2cd}.bad{color:#ffc4c4}.back{display:inline-block;margin-top:14px;color:#f1d27a;text-decoration:none}</style></head><body><main class="result"><div style="color:#f1d27a;letter-spacing:3px;font-size:11px;text-transform:uppercase">KEMENHAN / ABSENSI</div><?php if ($success): ?><h1 class="ok">Absensi Tersimpan</h1><p><?= e($success) ?><br>Nomor Anggota hanya dapat melakukan absensi satu kali dalam sehari.</p><?php else: ?><h1 class="bad">Absensi Belum Tersimpan</h1><p><?= e($error) ?></p><?php endif; ?><a class="back" href="index.html#absensi">← Kembali ke halaman utama</a></main></body></html>
