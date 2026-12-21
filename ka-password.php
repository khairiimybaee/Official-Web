<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
require_login();
if (($_SESSION['role'] ?? '') !== 'ka_waka') { http_response_code(403); exit('Khusus KA/WAKA DIV.'); }

$message = ''; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $current = (string) ($_POST['current_password'] ?? '');
    $new = (string) ($_POST['new_password'] ?? '');
    $confirm = (string) ($_POST['confirm_password'] ?? '');
    $stmt = db()->prepare('SELECT password_hash FROM users WHERE id = ? LIMIT 1');
    $stmt->execute([(int) $_SESSION['user_id']]);
    $user = $stmt->fetch();
    if (!$user || !password_verify($current, (string) $user['password_hash'])) $error = 'Password saat ini salah.';
    elseif (strlen($new) < 8) $error = 'Password baru minimal 8 karakter.';
    elseif ($new !== $confirm) $error = 'Konfirmasi password baru tidak sama.';
    else {
        $stmt = db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?');
        $stmt->execute([password_hash($new, PASSWORD_DEFAULT), (int) $_SESSION['user_id']]);
        $message = 'Password berhasil diganti.';
    }
}
?>
<link rel="stylesheet" href="admin-mobile.css?v=7"><script src="admin-mobile.js?v=7" defer></script>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Ganti Password | KEMENHAN</title><style>
body{margin:0;color:#fff8df;font-family:Arial,sans-serif;background:linear-gradient(#071008dd,#071008f2),url('government-background.png') center/cover fixed}.top{position:fixed;inset:0 auto 0 0;width:250px;padding:30px 26px;background:#0b110df5;border-right:1px solid #f1d27a33;box-sizing:border-box}.top strong{display:block;color:#f1d27a;font-size:20px;line-height:1.6}.top nav{display:grid;gap:8px;margin-top:42px}.top a{color:#f1d27a;text-decoration:none;padding:13px 4px}.wrap{margin:70px 30px 80px 290px;width:min(650px,calc(100vw - 330px))}.panel{padding:30px;background:#101810e8;border:1px solid #f1d27a33;border-left:3px solid #f1d27a}.eyebrow,label{color:#f1d27a;font-size:11px;letter-spacing:2px;text-transform:uppercase}.panel h1{font-size:38px;margin:10px 0 8px}.panel p{color:#aab2a2}.field{display:grid;gap:8px;margin:20px 0}.field input{padding:13px;background:#0b120d;border:1px solid #f1d27a55;color:#fff;font:inherit}.submit{width:100%;padding:14px;background:#f1d27a;border:0;color:#111;font-weight:800;cursor:pointer}.message,.error{padding:12px;margin:18px 0}.message{background:#69d59b22;color:#b9f2cd}.error{background:#ee777722;color:#ffc4c4}@media(max-width:650px){.top{width:190px;padding:22px 16px}.top strong{font-size:16px}.wrap{margin-left:206px;width:calc(100vw - 214px);margin-right:8px}}
</style></head><body><aside class="top"><strong>KEMENHAN /<br>KA-WAKA DIV</strong><nav><a href="dashboard.php">Dashboard Statistik</a><a href="attendance.php">Absensi</a><a href="ka-dashboard.php">Buat Laporan</a><a href="submit-report.php">Submit Laporan</a><a href="ka-password.php">Ganti Password</a><a href="logout.php">Keluar</a></nav></aside><main class="wrap"><section class="panel"><div class="eyebrow">Pengaturan Akun</div><h1>Ganti Password</h1><p>Akun: <strong><?= e((string) ($_SESSION['username'] ?? '')) ?></strong></p><?php if ($message): ?><div class="message">✓ <?= e($message) ?></div><?php endif; ?><?php if ($error): ?><div class="error">! <?= e($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><div class="field"><label>Password Saat Ini</label><input type="password" name="current_password" required autocomplete="current-password"></div><div class="field"><label>Password Baru</label><input type="password" name="new_password" minlength="8" required autocomplete="new-password"></div><div class="field"><label>Konfirmasi Password Baru</label><input type="password" name="confirm_password" minlength="8" required autocomplete="new-password"></div><button class="submit" type="submit">Simpan Password Baru</button></form></section></main></body></html>
