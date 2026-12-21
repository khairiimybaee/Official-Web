<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
require_once __DIR__ . '/member-card-utils.php';
require_once __DIR__ . '/member-auth.php';
require_login();
$role = (string) ($_SESSION['role'] ?? '');
if (!in_array($role, ['admin', 'moderator'], true)) { http_response_code(403); exit('Khusus admin/moderator.'); }
echo '<script>window.panelRole=' . json_encode($role) . ';</script><link rel="stylesheet" href="admin-mobile.css?v=8"><script src="admin-mobile.js?v=8" defer></script>';
$pdo = db(); ensure_member_card_schema($pdo); ensure_member_login_schema($pdo); $message = ''; $error = ''; $isAdmin = $role === 'admin';
try { $pdo->exec("ALTER TABLE personnel ADD COLUMN member_card_photo VARCHAR(255) NULL"); } catch (Throwable $ignored) {}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (($_POST['action'] ?? '') === 'delete') {
        if (!$isAdmin) { http_response_code(403); exit('Hanya admin yang dapat menghapus anggota.'); }
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) { $pdo->beginTransaction(); $stmt = $pdo->prepare('DELETE FROM attendance WHERE personnel_id = ?'); $stmt->execute([$id]); $stmt = $pdo->prepare('DELETE FROM personnel WHERE id = ?'); $stmt->execute([$id]); $pdo->commit(); $message = 'Data anggota dan rekap absensinya berhasil dihapus.'; }
    } else {
        $id = (int) ($_POST['id'] ?? 0);
        $values = [trim((string) ($_POST['member_number'] ?? '')), trim((string) ($_POST['display_name'] ?? '')), trim((string) ($_POST['roblox_username'] ?? '')), trim((string) ($_POST['discord_username'] ?? '')), trim((string) ($_POST['position'] ?? '')) ?: 'Personel', trim((string) ($_POST['division'] ?? '')) ?: '-'];
        if ($values[0] === '' || $values[1] === '' || $values[2] === '' || $values[3] === '') $error = 'Nomor Anggota, nama, Roblox, dan Discord wajib diisi.';
        else try {
            $photoPath = '';
            if ($id > 0) { $old = $pdo->prepare('SELECT member_card_photo FROM personnel WHERE id=?'); $old->execute([$id]); $photoPath = (string)($old->fetchColumn() ?: ''); }
            if (!empty($_FILES['member_photo']['tmp_name']) && (int)$_FILES['member_photo']['error'] === UPLOAD_ERR_OK) {
                if ((int)$_FILES['member_photo']['size'] > 5 * 1024 * 1024 || @getimagesize($_FILES['member_photo']['tmp_name']) === false) throw new RuntimeException('Foto harus berupa gambar maksimal 5 MB.');
                $mime = (string)($_FILES['member_photo']['type'] ?? ''); $ext = match ($mime) { 'image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', default => throw new RuntimeException('Format foto harus JPG, PNG, atau WEBP.') };
                $dir = __DIR__ . '/member-uploads'; if (!is_dir($dir)) mkdir($dir, 0755, true);
                $photoPath = 'member-uploads/' . bin2hex(random_bytes(10)) . '.' . $ext;
                if (!move_uploaded_file($_FILES['member_photo']['tmp_name'], __DIR__ . '/' . $photoPath)) throw new RuntimeException('Foto gagal disimpan.');
            }
            if ($id > 0) {
                $cardStmt = $pdo->prepare('SELECT card_number FROM personnel WHERE id=? LIMIT 1');
                $cardStmt->execute([$id]);
                $cardNumber = (string)($cardStmt->fetchColumn() ?: generate_member_card_number($pdo));
                $stmt = $pdo->prepare('UPDATE personnel SET member_number=?, display_name=?, roblox_username=?, discord_username=?, position=?, division=?, member_card_photo=?, card_number=?, updated_at=? WHERE id=?');
                $stmt->execute([...$values, $photoPath ?: null, $cardNumber, date('c'), $id]);
                $message = 'Data anggota berhasil diperbarui.';
            } else {
                $stmt = $pdo->prepare('INSERT INTO personnel (member_number, display_name, roblox_username, discord_username, position, division, member_card_photo, card_number, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
                $stmt->execute([...$values, $photoPath ?: null, generate_member_card_number($pdo), date('c')]);
                $message = 'Data anggota berhasil ditambahkan.';
            }
        } catch (Throwable $exception) { $error = $exception instanceof RuntimeException ? $exception->getMessage() : 'Nomor Anggota atau Username Roblox sudah terdaftar.'; }
    }
}
$editId = (int) ($_GET['edit'] ?? 0); $editing = null;
if ($editId > 0) { $stmt = $pdo->prepare('SELECT * FROM personnel WHERE id = ? LIMIT 1'); $stmt->execute([$editId]); $editing = $stmt->fetch(); }
$people = $pdo->query('SELECT * FROM personnel ORDER BY CAST(member_number AS UNSIGNED), member_number')->fetchAll();
$form = $editing ?: ['id'=>0,'member_number'=>'','display_name'=>'','roblox_username'=>'','discord_username'=>'','position'=>'Personel','division'=>''];
?>
<link rel="stylesheet" href="admin-mobile.css?v=7"><script src="admin-mobile.js?v=7" defer></script>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Data Anggota | KEMENHAN</title><style>body{margin:0;color:#fff8df;font-family:Arial,sans-serif;background:linear-gradient(#071008dd,#071008f2),url('government-background.png') center/cover fixed}.top{display:flex;justify-content:space-between;align-items:center;padding:18px 5vw;background:#0b110df0;border-bottom:1px solid #f1d27a33}.top nav{display:flex;gap:16px;align-items:center}.top a{color:#f1d27a;text-decoration:none}.wrap{width:min(1200px,92vw);margin:40px auto}.panel{background:#101810e8;border:1px solid #f1d27a33;padding:26px;box-shadow:0 18px 55px #0006;margin-bottom:24px}.eyebrow{color:#f1d27a;font-size:11px;letter-spacing:3px;text-transform:uppercase}.panel h1{margin:8px 0 24px}.form{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}.field{display:grid;gap:6px}.field label{font-size:11px;color:#f1d27a;text-transform:uppercase}.field input{padding:11px;background:#0b120d;border:1px solid #f1d27a33;color:#fff}.submit{grid-column:1/-1;padding:13px;background:#f1d27a;border:0;color:#111;font-weight:800}.cancel,.edit,.delete{display:inline-block;margin:4px;color:#f1d27a;text-decoration:none;border:1px solid #f1d27a55;padding:6px 9px;background:transparent}.delete{color:#ffb7b7;border-color:#ff777755;cursor:pointer}.message,.error{padding:11px;margin-bottom:16px}.message{background:#69d59b22;color:#b9f2cd}.error{background:#ee777722;color:#ffc4c4}.table-wrap{overflow:auto}table{width:100%;border-collapse:collapse;font-size:13px}th,td{padding:11px 9px;border-bottom:1px solid #ffffff16;text-align:left;white-space:nowrap}th{color:#f1d27a;background:#1c2920}@media(max-width:780px){.form{grid-template-columns:1fr}.submit{grid-column:auto}.top{display:block}.top nav{margin-top:12px}}</style></head><body><header class="top"><strong style="color:#f1d27a;letter-spacing:2px">KEMENHAN / DATA ANGGOTA</strong><nav><a href="attendance.php">Absensi</a><a href="settings.php">Pengaturan Jam</a><a href="logout.php">Keluar</a></nav></header><main class="wrap"><section class="panel"><div class="eyebrow">Master Data</div><h1><?= $editing ? 'Edit Data Anggota' : 'Daftarkan Nomor Anggota' ?></h1><?php if ($message): ?><div class="message">✓ <?= e($message) ?></div><?php endif; ?><?php if ($error): ?><div class="error">! <?= e($error) ?></div><?php endif; ?><form class="form" method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= (int) $form['id'] ?>"><div class="field"><label>Nomor Anggota</label><input name="member_number" value="<?= e((string)$form['member_number']) ?>" placeholder="001" required></div><div class="field"><label>Nama</label><input name="display_name" value="<?= e((string)$form['display_name']) ?>" required></div><div class="field"><label>Username Roblox</label><input name="roblox_username" value="<?= e((string)$form['roblox_username']) ?>" required></div><div class="field"><label>Username Discord</label><input name="discord_username" value="<?= e((string)$form['discord_username']) ?>" required></div><div class="field"><label>Jabatan</label><input name="position" value="<?= e((string)$form['position']) ?>"></div><div class="field"><label>Divisi</label><input name="division" value="<?= e((string)$form['division']) ?>" placeholder="HUMAS / SDM / OPS PAM"></div><div class="field"><label>Foto KTA</label><input type="file" name="member_photo" accept="image/jpeg,image/png,image/webp"><small style="color:#b9b59c">JPG/PNG/WEBP maksimal 5 MB.</small></div><button class="submit" type="submit"><?= $editing ? 'Simpan Perubahan' : 'Simpan Anggota' ?></button><?php if ($editing): ?><a class="cancel" href="members.php">Batalkan Edit</a><?php endif; ?></form></section><section class="panel"><div class="eyebrow">Master Data</div><h1>Anggota Terdaftar</h1><div class="table-wrap"><table><thead><tr><th>Nomor</th><th>Nama</th><th>Roblox</th><th>Discord</th><th>Jabatan</th><th>Divisi</th><th>Aksi</th></tr></thead><tbody><?php foreach ($people as $person): ?><tr><td><?= e((string)$person['member_number']) ?></td><td><?= e((string)$person['display_name']) ?></td><td><?= e((string)$person['roblox_username']) ?></td><td><?= e((string)$person['discord_username']) ?></td><td><?= e((string)$person['position']) ?></td><td><?= e((string)$person['division']) ?></td><td><a class="edit" href="member-card.php?id=<?= (int)$person['id'] ?>">Generate KTA</a><a class="edit" href="members.php?edit=<?= (int)$person['id'] ?>">Edit</a><?php if ($isAdmin): ?><form method="post" style="display:inline" onsubmit="return confirm('Hapus anggota beserta seluruh rekap absensinya?')"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$person['id'] ?>"><button class="delete" type="submit">Hapus</button></form><?php endif; ?></td></tr><?php endforeach; ?></tbody></table></div></section></main></body></html>

