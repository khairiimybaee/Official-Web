<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
require_login();
if (($_SESSION['role'] ?? '') !== 'admin') { http_response_code(403); exit('Khusus admin.'); }
$pdo = db(); $message = ''; $error = ''; $generated = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = (string) ($_POST['action'] ?? '');
    if ($action === 'change_own') {
        $current = (string) ($_POST['current_password'] ?? '');
        $new = (string) ($_POST['new_password'] ?? '');
        $stmt = $pdo->prepare('SELECT password_hash FROM users WHERE id = ? LIMIT 1');
        $stmt->execute([(int) $_SESSION['user_id']]); $user = $stmt->fetch();
        if (!$user || !password_verify($current, $user['password_hash'])) $error = 'Password saat ini salah.';
        elseif (strlen($new) < 8) $error = 'Password baru minimal 8 karakter.';
        else { $stmt = $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?'); $stmt->execute([password_hash($new, PASSWORD_DEFAULT), (int) $_SESSION['user_id']]); $message = 'Password Anda berhasil diganti.'; }
    } elseif ($action === 'create_user') {
        $username = trim((string) ($_POST['username'] ?? ''));
        $role = (string) ($_POST['role'] ?? 'moderator');
        if (!in_array($role, ['admin', 'moderator', 'ka_waka'], true) || $username === '') $error = 'Username dan role wajib diisi.';
        else {
            $generated = (string) ($_POST['password'] ?? '');
            if ($generated === '') $generated = bin2hex(random_bytes(5)) . 'A!';
            if (strlen($generated) < 8) $error = 'Password minimal 8 karakter.';
            else try { $stmt = $pdo->prepare('INSERT INTO users (username, password_hash, role, created_at) VALUES (?, ?, ?, ?)'); $stmt->execute([$username, password_hash($generated, PASSWORD_DEFAULT), $role, date('c')]); $message = 'User berhasil dibuat. Simpan password sementara berikut:'; } catch (Throwable $exception) { $error = 'Username sudah digunakan.'; }
        }
    } elseif ($action === 'reset_user') {
        $id = (int) ($_POST['id'] ?? 0); $generated = bin2hex(random_bytes(5)) . 'A!';
        if ($id === (int) $_SESSION['user_id']) $error = 'Gunakan form ganti password Anda sendiri.';
        else { $stmt = $pdo->prepare('UPDATE users SET password_hash = ? WHERE id = ?'); $stmt->execute([password_hash($generated, PASSWORD_DEFAULT), $id]); $message = 'Password berhasil direset. Password sementara:'; }
    }
}
$users = $pdo->query('SELECT id, username, role, created_at, last_login_at FROM users ORDER BY role, username')->fetchAll();
?>
<link rel="stylesheet" href="admin-mobile.css?v=7"><script src="admin-mobile.js?v=7" defer></script>
<script>
window.addEventListener('DOMContentLoaded',function(){
  var users=<?= json_encode($users, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) ?>;
  var table=document.querySelector('table');
  if(!table) return;
  var head=table.querySelector('thead tr');
  var rows=table.querySelectorAll('tbody tr');
  var th=document.createElement('th'); th.textContent='Last Login WIB'; head.insertBefore(th,head.children[3]);
  rows.forEach(function(row,index){var td=document.createElement('td');var value=users[index]&&users[index].last_login_at?users[index].last_login_at.replace('T',' ').replace('+07:00',' WIB'):'Belum login';row.insertBefore(td,row.children[3]);td.textContent=value;});
});
</script>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Manajemen User | KEMENHAN</title><style>
:root{--panel:#101810e8;--gold:#f1d27a;--line:#f1d27a33}*{box-sizing:border-box}body{margin:0;color:#fff8df;font-family:Arial,sans-serif;background:linear-gradient(#071008dd,#071008f2),url('government-background.png') center/cover fixed}.top{display:flex;justify-content:space-between;align-items:center;padding:18px 5vw;background:#0b110df0;border-bottom:1px solid var(--line)}.top nav{display:flex;gap:16px}.top a{color:var(--gold);text-decoration:none}.wrap{width:min(1000px,92vw);margin:40px auto}.panel{background:var(--panel);border:1px solid var(--line);padding:26px;margin-bottom:24px}.panel h1{margin-top:8px}.form{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}.field{display:grid;gap:6px}.field label{color:var(--gold);font-size:11px;text-transform:uppercase}.field input,.field select{padding:11px;background:#0b120d;border:1px solid var(--line);color:#fff}.submit{padding:12px;background:var(--gold);border:0;font-weight:800;cursor:pointer}.message,.error{padding:12px;margin-bottom:16px}.message{color:#b9f2cd;background:#69d59b22}.error{color:#ffc4c4;background:#ee777722}.secret{color:#fff0a7;font-weight:800;font-size:16px}table{width:100%;border-collapse:collapse}th,td{padding:11px;border-bottom:1px solid #ffffff16;text-align:left}th{color:var(--gold);background:#1c2920}.reset{padding:6px 9px;background:#263629;color:#fff8df;border:1px solid var(--line);cursor:pointer}@media(max-width:760px){.top{display:block}.top nav{margin-top:12px}.form{grid-template-columns:1fr}.submit{width:100%}}
</style></head><body><header class="top"><strong style="color:var(--gold);letter-spacing:2px">KEMENHAN / USER MANAGEMENT</strong><nav><a href="attendance.php">Absensi</a><a href="members.php">Data Anggota</a><a href="settings.php">Pengaturan Jam</a><a href="logout.php">Keluar</a></nav></header><main class="wrap"><?php if ($message): ?><div class="message">✓ <?= e($message) ?><?php if ($generated): ?><br><span class="secret"><?= e($generated) ?></span><?php endif; ?></div><?php endif; ?><?php if ($error): ?><div class="error">! <?= e($error) ?></div><?php endif; ?><section class="panel"><div style="color:var(--gold);letter-spacing:3px;font-size:11px">ADMIN PANEL</div><h1>Tambah Admin / Moderator / KA-WAKA DIV</h1><form class="form" method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="create_user"><div class="field"><label>Username</label><input name="username" required></div><div class="field"><label>Role</label><select name="role"><option value="moderator">Moderator</option><option value="admin">Admin</option><option value="ka_waka">KA/WAKA DIV</option></select></div><div class="field"><label>Password</label><input name="password" minlength="8" placeholder="Kosongkan untuk otomatis"></div><button class="submit" type="submit">Buat User</button></form></section><section class="panel"><h1>Ganti Password Saya</h1><form class="form" method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="change_own"><div class="field"><label>Password Saat Ini</label><input type="password" name="current_password" required></div><div class="field"><label>Password Baru</label><input type="password" name="new_password" minlength="8" required></div><button class="submit" type="submit">Ganti Password</button></form></section><section class="panel"><h1>User Terdaftar</h1><table><thead><tr><th>Username</th><th>Role</th><th>Dibuat</th><th>Aksi</th></tr></thead><tbody><?php foreach ($users as $user): ?><tr><td><?= e($user['username']) ?></td><td><?= e(strtoupper($user['role'])) ?></td><td><?= e($user['created_at']) ?></td><td><?php if ((int) $user['id'] !== (int) $_SESSION['user_id']): ?><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="reset_user"><input type="hidden" name="id" value="<?= (int) $user['id'] ?>"><button class="reset" type="submit">Reset Password</button></form><?php else: ?>Akun Anda<?php endif; ?></td></tr><?php endforeach; ?></tbody></table></section></main></body></html>
