<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
require_once __DIR__ . '/member-auth.php';
require_once __DIR__ . '/member-card-utils.php';
require_member_login();
$pdo = db(); ensure_member_login_schema($pdo); ensure_member_card_schema($pdo);
$id = (int) $_SESSION['member_id'];
$stmt = $pdo->prepare('SELECT * FROM personnel WHERE id=? AND member_account_active=1 LIMIT 1');
$stmt->execute([$id]); $person = $stmt->fetch();
if (!$person) { unset($_SESSION['member_id']); redirect('member-login.php'); }
$message = ''; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    try {
        $action = (string)($_POST['action'] ?? '');
        if ($action === 'photo') {
            if (empty($_FILES['member_photo']['tmp_name']) || (int)$_FILES['member_photo']['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Pilih foto terlebih dahulu.');
            if ((int)$_FILES['member_photo']['size'] > 5 * 1024 * 1024 || @getimagesize($_FILES['member_photo']['tmp_name']) === false) throw new RuntimeException('Foto harus berupa gambar maksimal 5 MB.');
            $mime = (string)($_FILES['member_photo']['type'] ?? '');
            $ext = match ($mime) { 'image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', default => throw new RuntimeException('Format foto harus JPG, PNG, atau WEBP.') };
            $dir = __DIR__ . '/member-uploads'; if (!is_dir($dir)) mkdir($dir, 0755, true);
            $path = 'member-uploads/' . bin2hex(random_bytes(10)) . '.' . $ext;
            if (!move_uploaded_file($_FILES['member_photo']['tmp_name'], __DIR__ . '/' . $path)) throw new RuntimeException('Foto gagal disimpan.');
            $stmt = $pdo->prepare('UPDATE personnel SET member_card_photo=? WHERE id=?'); $stmt->execute([$path, $id]);
            $message = 'Foto profil berhasil diperbarui dan otomatis dipakai di KTA terbaru.';
        } elseif ($action === 'password') {
            $old = (string)($_POST['old_password'] ?? ''); $new = (string)($_POST['new_password'] ?? '');
            if (empty($person['member_password_hash']) || !password_verify($old, (string)$person['member_password_hash'])) throw new RuntimeException('Password lama salah.');
            if (strlen($new) < 8) throw new RuntimeException('Password baru minimal 8 karakter.');
            $stmt = $pdo->prepare('UPDATE personnel SET member_password_hash=? WHERE id=?'); $stmt->execute([password_hash($new, PASSWORD_DEFAULT), $id]);
            $message = 'Password berhasil diganti.';
        }
        $stmt = $pdo->prepare('SELECT * FROM personnel WHERE id=?'); $stmt->execute([$id]); $person = $stmt->fetch();
    } catch (Throwable $e) { $error = $e->getMessage(); }
}
$photo = !empty($person['member_card_photo']) && is_file(__DIR__.'/'.$person['member_card_photo']) ? (string)$person['member_card_photo'] : 'KEMENHAN-transparent.png';
echo '<script>document.addEventListener("DOMContentLoaded",function(){var title=document.querySelector(".profile h2");if(title)title.textContent="Photo Profile";var note=document.querySelector(".profile p");if(note)note.remove();});</script>';
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Settings Member | KEMENHAN</title><style>
:root{--gold:#f1d27a;--muted:#b9b59c;--panel:#101810e8}*{box-sizing:border-box}body{margin:0;min-height:100vh;color:#fff8df;font-family:Arial,sans-serif;background:linear-gradient(#071008dc,#071008f5),url('government-background.png') center/cover fixed}.sidebar{position:fixed;inset:0 auto 0 0;width:250px;padding:28px 18px;background:#09110df5;border-right:1px solid #f1d27a33;z-index:20;transform:translateX(0);transition:transform .25s}.sidebar.closed{transform:translateX(-100%)}.sidebar h2{color:var(--gold);font-size:16px;letter-spacing:2px;margin:0 8px 30px}.sidebar a{display:block;padding:13px 12px;margin:5px 0;color:#fff8df;text-decoration:none;border-radius:6px}.sidebar a:hover,.sidebar a.active{background:#f1d27a1c;color:var(--gold)}.close{position:absolute;right:12px;top:12px;background:none;border:0;color:var(--gold);font-size:24px;cursor:pointer}.main{margin-left:250px;padding:28px 4vw;transition:margin .25s}.main.full{margin-left:0}.toggle{position:fixed;top:18px;left:18px;z-index:30;padding:10px 12px;background:#101810;border:1px solid #f1d27a66;color:var(--gold);cursor:pointer}.grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px}.panel{padding:25px;background:var(--panel);border:1px solid #f1d27a33;box-shadow:0 18px 50px #0007}.panel h1,.panel h2{margin-top:0;color:var(--gold)}.eyebrow,label{color:var(--gold);font-size:11px;letter-spacing:2px;text-transform:uppercase}.profile{display:flex;gap:18px;align-items:center;margin-bottom:20px}.profile img{width:108px;height:108px;border-radius:16px;object-fit:cover;border:3px solid var(--gold)}.muted{color:var(--muted);line-height:1.6}.field{display:grid;gap:7px;margin:17px 0}.field input{padding:13px;background:#071008;border:1px solid #f1d27a44;color:#fff;font:inherit;width:100%}.button{padding:13px 15px;background:var(--gold);border:0;color:#111;font-weight:800;cursor:pointer}.message,.error{padding:11px;margin-bottom:18px}.message{background:#69d59b22;color:#b9f2cd}.error{background:#8d242422;color:#ffb4a8}.back{display:inline-block;margin-top:18px;color:var(--gold)}@media(max-width:800px){.sidebar{transform:translateX(-100%)}.sidebar.open{transform:translateX(0)}.main{margin-left:0;padding:76px 16px 24px}.grid{grid-template-columns:1fr}.panel{padding:20px}.profile img{width:86px;height:86px}}
</style></head><body><button class="toggle" id="menuToggle" type="button">☰ Menu</button><aside class="sidebar" id="sidebar"><button class="close" id="menuClose" type="button">×</button><h2>PEMERINTAHAN<br>ANS / MEMBER</h2><a href="member-dashboard.php">Dashboard</a><a href="member-card-public.php?number=<?=e((string)$person['member_number'])?>">KTA Saya</a><a class="active" href="member-settings.php">Settings</a><a href="index.html">Beranda</a><a href="logout.php">Keluar</a></aside><main class="main" id="main"><section class="panel"><div class="eyebrow">Pengaturan Member</div><h1>Settings</h1><?php if($message):?><div class="message">✓ <?=e($message)?></div><?php endif;?><?php if($error):?><div class="error">! <?=e($error)?></div><?php endif;?><div class="grid"><form class="panel" method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="photo"><div class="profile"><img src="<?=e($photo)?>" alt="Foto profil"><div><h2>Foto Profil KTA</h2><p class="muted">Foto ini akan langsung tampil pada KTA terbaru.</p></div></div><div class="field"><label>Pilih Foto</label><input type="file" name="member_photo" accept="image/jpeg,image/png,image/webp" required></div><button class="button" type="submit">Simpan Foto Profil</button></form><form class="panel" method="post"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><input type="hidden" name="action" value="password"><h2>Password</h2><p class="muted">Gunakan minimal 8 karakter untuk password baru.</p><div class="field"><label>Password Lama</label><input type="password" name="old_password" required></div><div class="field"><label>Password Baru</label><input type="password" name="new_password" minlength="8" required></div><button class="button" type="submit">Simpan Password</button></form></div><a class="back" href="member-dashboard.php">← Kembali ke Dashboard</a></section></main><script>const s=document.getElementById('sidebar'),m=document.getElementById('main');document.getElementById('menuToggle').onclick=()=>{s.classList.toggle('open');s.classList.toggle('closed');m.classList.toggle('full')};document.getElementById('menuClose').onclick=()=>{s.classList.add('closed');s.classList.remove('open');m.classList.add('full')};</script></body></html>
