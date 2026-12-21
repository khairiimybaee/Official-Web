<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
db();
if (logged_in()) redirect('attendance.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $stmt = db()->prepare('SELECT * FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        try { db()->exec('ALTER TABLE users ADD COLUMN last_login_at VARCHAR(40) NULL'); } catch (PDOException $exception) { }
        $loginTime = (new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta')))->format(DateTimeInterface::ATOM);
        try { $loginUpdate = db()->prepare('UPDATE users SET last_login_at = ? WHERE id = ?'); $loginUpdate->execute([$loginTime, (int) $user['id']]); } catch (PDOException $exception) { }
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
    redirect('dashboard.php');
    }
    $error = 'Username atau password tidak sesuai.';
}
?><!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login Absensi | KEMENHAN</title>
<style>
:root{--bg:#090d0a;--panel:rgba(19,25,18,.88);--gold:#f1d27a;--muted:#aeb3a4;--line:rgba(241,210,122,.22)}*{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;padding:24px;color:#fff8df;font-family:Arial,sans-serif;background:linear-gradient(rgba(7,11,8,.66),rgba(7,11,8,.86)),url('government-background.png') center/cover fixed}.login{width:min(430px,100%);padding:34px;border:1px solid var(--line);border-left:3px solid var(--gold);background:var(--panel);backdrop-filter:blur(14px);box-shadow:0 22px 70px #0008}.eyebrow{color:var(--gold);font-size:12px;letter-spacing:3px;text-transform:uppercase}.login h1{margin:12px 0 8px;font-size:32px;line-height:1.05}.login p{color:var(--muted);line-height:1.6}.field{display:grid;gap:8px;margin:18px 0}.field label{font-size:12px;color:var(--gold);letter-spacing:1px;text-transform:uppercase}.field input{width:100%;padding:13px 14px;color:#fff;background:#0c120d;border:1px solid var(--line);outline:0}.field input:focus{border-color:var(--gold);box-shadow:0 0 0 3px #f1d27a22}.submit{width:100%;padding:14px;border:0;background:var(--gold);color:#11180f;font-weight:800;cursor:pointer}.error{padding:11px;border:1px solid #ef777755;background:#8d242422;color:#ffb4a8;font-size:13px}.note{font-size:12px;color:#7f8777;margin-top:18px}.back{display:inline-block;margin-top:22px;color:var(--gold);font-size:13px;text-decoration:none}
</style></head><body><main class="login"><div class="eyebrow">Abdi Negara Simulator</div><h1>Portal Absensi</h1><p>Masuk untuk mengisi absensi dan melihat rekap kehadiran bulanan.</p><?php if ($error): ?><div class="error"><?= e($error) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><div class="field"><label for="username">Username</label><input id="username" name="username" autocomplete="username" required></div><div class="field"><label for="password">Password</label><input id="password" name="password" type="password" autocomplete="current-password" required></div><button class="submit" type="submit">Masuk ke Dashboard</button></form><a class="back" href="index.html">← Kembali ke beranda</a></main></body></html>
