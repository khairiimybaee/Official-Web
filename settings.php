<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
require_login();
if (!in_array(($_SESSION['role'] ?? ''), ['admin', 'moderator'], true)) {
    http_response_code(403);
    exit('Akses hanya untuk admin/moderator.');
}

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

$message = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $open = trim((string) ($_POST['open_time'] ?? ''));
    $close = trim((string) ($_POST['close_time'] ?? ''));
    if (!preg_match('/^\d{2}:\d{2}$/', $open) || !preg_match('/^\d{2}:\d{2}$/', $close)) {
        $error = 'Format jam tidak valid.';
    } elseif ($open === $close) {
        $error = 'Jam buka dan jam tutup tidak boleh sama.';
    } else {
        $stmt = $pdo->prepare('UPDATE attendance_settings SET open_time = ?, close_time = ?, updated_at = ? WHERE id = 1');
        $stmt->execute([$open . ':00', $close . ':00', date('c')]);
        $message = 'Pengaturan jam absensi berhasil disimpan.';
    }
}
$settings = $pdo->query('SELECT open_time, close_time FROM attendance_settings WHERE id = 1')->fetch();
?>
<link rel="stylesheet" href="admin-mobile.css?v=7"><script src="admin-mobile.js?v=7" defer></script>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Pengaturan Absensi | KEMENHAN</title>
<style>
body{margin:0;min-height:100vh;padding:24px;color:#fff8df;font-family:Arial,sans-serif;background:linear-gradient(#071008d9,#071008f2),url('government-background.png') center/cover fixed}.top{display:flex;justify-content:space-between;align-items:center;padding:18px 5%;border-bottom:1px solid #f1d27a44}.top a{color:#f1d27a;text-decoration:none;margin-left:16px}.wrap{width:min(620px,92vw);margin:55px auto}.panel{padding:32px;background:#101810e8;border:1px solid #f1d27a55;border-left:3px solid #f1d27a;box-shadow:0 20px 60px #0008}.eyebrow{color:#f1d27a;font-size:11px;letter-spacing:3px;text-transform:uppercase}.panel h1{font-size:34px;margin:12px 0}.panel p{color:#b9c2b3;line-height:1.6}.field{display:grid;gap:8px;margin:22px 0}.field label{color:#f1d27a;font-size:12px;letter-spacing:1px;text-transform:uppercase}.field input{padding:13px;background:#0b120d;color:#fff;border:1px solid #f1d27a55;font:inherit}.submit{width:100%;padding:14px;border:0;background:#f1d27a;color:#11180f;font-weight:800;cursor:pointer}.message,.error{padding:12px;margin-bottom:18px}.message{color:#b9f2cd;background:#69d59b18}.error{color:#ffc4c4;background:#ee777718}
</style>
</head>
<body>
<header class="top"><strong style="color:#f1d27a;letter-spacing:2px">KEMENHAN / ADMIN</strong><nav><a href="attendance.php">Absensi</a><a href="members.php">Data Anggota</a><a href="logout.php">Keluar</a></nav></header>
<main class="wrap"><section class="panel">
<div class="eyebrow">Pengaturan Otomatis WIB</div>
<h1>Jam Absensi</h1>
<p>Atur jam buka dan tutup. Sistem akan otomatis menolak absensi di luar waktu tersebut setiap hari menggunakan zona waktu Indonesia Barat.</p>
<?php if ($message): ?><div class="message"><?= e($message) ?></div><?php endif; ?>
<?php if ($error): ?><div class="error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<div class="field"><label for="open_time">Pembukaan Absensi</label><input id="open_time" type="time" name="open_time" value="<?= e(substr((string) $settings['open_time'], 0, 5)) ?>" required></div>
<div class="field"><label for="close_time">Penutupan Absensi</label><input id="close_time" type="time" name="close_time" value="<?= e(substr((string) $settings['close_time'], 0, 5)) ?>" required></div>
<button class="submit" type="submit">Simpan Pengaturan WIB</button></form>
</section></main>
</body>
</html>
