<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
require_once __DIR__ . '/member-auth.php';
$pdo = db(); ensure_member_login_schema($pdo);
if (!empty($_SESSION['member_id'])) redirect('member-dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $number = trim((string)($_POST['member_number'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    $stmt = $pdo->prepare('SELECT * FROM personnel WHERE member_number=? AND member_account_active=1 LIMIT 1');
    $stmt->execute([$number]); $person = $stmt->fetch();
    if ($person && !empty($person['member_password_hash']) && password_verify($password, (string)$person['member_password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['member_id'] = (int)$person['id'];
        $_SESSION['member_number'] = (string)$person['member_number'];
        $_SESSION['member_name'] = (string)$person['display_name'];
        redirect('member-dashboard.php');
    }
    $error = 'Nomor Anggota atau password tidak sesuai, atau akun belum diaktifkan admin.';
}
?><script src="gsap-scroll.js" defer></script><!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login Anggota | KEMENHAN</title>
<style>
:root{--gold:#f1d27a;--muted:#b9b59c}*{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;padding:22px;color:#fff8df;font-family:Arial,sans-serif;background:linear-gradient(#071008d9,#071008f5),url('government-background.png') center/cover fixed}.login{width:min(430px,100%);padding:32px;background:#101810e8;border:1px solid #f1d27a44;border-left:3px solid var(--gold);box-shadow:0 22px 70px #0008}.brand{display:flex;align-items:center;gap:13px;color:var(--gold);font-weight:800;letter-spacing:2px;text-transform:uppercase;margin-bottom:30px}.brand img{width:42px;height:42px;object-fit:contain}.eyebrow{color:var(--gold);font-size:11px;letter-spacing:3px;text-transform:uppercase}.login h1{margin:12px 0 8px}.login p{color:var(--muted);line-height:1.6}.field{display:grid;gap:7px;margin:18px 0}.field label{color:var(--gold);font-size:11px;letter-spacing:1px;text-transform:uppercase}.field input{width:100%;padding:13px;background:#071008;border:1px solid #f1d27a44;color:#fff;font:inherit}.submit{width:100%;padding:14px;background:var(--gold);border:0;color:#111;font-weight:800;cursor:pointer}.error{padding:11px;background:#8d242422;border:1px solid #ef777755;color:#ffb4a8;font-size:13px}.back{display:inline-block;margin-top:20px;color:var(--gold);text-decoration:none;font-size:13px}
</style></head><body><main class="login"><div class="brand"><img src="KEMENHAN-transparent.png" alt="KEMENHAN"><span>PEMERINTAHAN ANS</span></div><div class="eyebrow">Akses Personel</div><h1>Login Anggota</h1><p>Masukkan Nomor Anggota dan password untuk melanjutkan.</p><?php if($error): ?><div class="error"><?=e($error)?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><div class="field"><label>Nomor Anggota</label><input name="member_number" inputmode="numeric" placeholder="Contoh: 001" required></div><div class="field"><label>Password</label><input name="password" type="password" autocomplete="current-password" required></div><button class="submit" type="submit">Login Anggota</button></form><a class="back" href="index.html">← Kembali ke Beranda</a></main></body></html>
