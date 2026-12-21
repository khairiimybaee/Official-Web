<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

$pdo = db();
$pdo->exec('CREATE TABLE IF NOT EXISTS activity_attendance (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    personnel_id INT UNSIGNED NOT NULL,
    member_number VARCHAR(40) NOT NULL,
    roblox_username VARCHAR(100) NOT NULL,
    activity_name VARCHAR(180) NOT NULL,
    screenshot_path VARCHAR(255) NOT NULL,
    submitted_at VARCHAR(40) NOT NULL,
    INDEX (submitted_at), INDEX (member_number)
)');

$error = ''; $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $memberNumber = trim((string) ($_POST['member_number'] ?? ''));
    $activity = trim((string) ($_POST['activity_name'] ?? ''));
    $lookup = $pdo->prepare('SELECT id, member_number, roblox_username FROM personnel WHERE member_number = ? LIMIT 1');
    $lookup->execute([$memberNumber]); $person = $lookup->fetch();
    if (!$person) $error = 'Nomor Anggota tidak ditemukan.';
    elseif ($activity === '' || mb_strlen($activity) > 180) $error = 'Nama kegiatan wajib diisi dan maksimal 180 karakter.';
    else {
        $file = $_FILES['screenshot'] ?? null;
        $allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
        $mime = '';
        if (!$file || $file['error'] !== UPLOAD_ERR_OK) $error = 'Screenshot kegiatan wajib diunggah.';
        else {
            $finfo = finfo_open(FILEINFO_MIME_TYPE); $mime = (string) finfo_file($finfo, $file['tmp_name']); finfo_close($finfo);
            if ($file['size'] > MAX_UPLOAD_BYTES || !isset($allowed[$mime]) || @getimagesize($file['tmp_name']) === false) $error = 'Screenshot harus JPG, PNG, atau WEBP maksimal 5 MB.';
        }
        if ($error === '') {
            $dir = __DIR__ . DIRECTORY_SEPARATOR . 'activity-uploads';
            if (!is_dir($dir)) mkdir($dir, 0750, true);
            $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
            if (!move_uploaded_file($file['tmp_name'], $dir . DIRECTORY_SEPARATOR . $filename)) $error = 'Screenshot gagal disimpan.';
            else {
                $stmt = $pdo->prepare('INSERT INTO activity_attendance (personnel_id, member_number, roblox_username, activity_name, screenshot_path, submitted_at) VALUES (?, ?, ?, ?, ?, ?)');
                $stmt->execute([(int) $person['id'], $person['member_number'], $person['roblox_username'], $activity, $filename, date('c')]);
                $success = 'Absensi kegiatan berhasil dikirim.';
            }
        }
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Absensi Kegiatan | KEMENHAN</title><style>body{margin:0;min-height:100vh;display:grid;place-items:center;padding:20px;color:#fff8df;font-family:Arial,sans-serif;background:linear-gradient(#071008d9,#071008f2),url('government-background.png') center/cover fixed}.panel{width:min(620px,100%);padding:32px;background:#101810e8;border:1px solid #f1d27a55;border-left:3px solid #f1d27a;box-shadow:0 20px 60px #0008}.eyebrow,label{color:#f1d27a;font-size:11px;letter-spacing:2px;text-transform:uppercase}.panel h1{font-size:34px;margin:10px 0}.field{display:grid;gap:8px;margin:20px 0}.field input{padding:13px;background:#0b120d;border:1px solid #f1d27a55;color:#fff;font:inherit}.submit{width:100%;padding:14px;background:#f1d27a;border:0;color:#111;font-weight:800}.message,.error{padding:12px;margin:18px 0}.message{background:#69d59b22;color:#b9f2cd}.error{background:#ee777722;color:#ffc4c4}.back{display:inline-block;margin-top:18px;color:#f1d27a;text-decoration:none}</style></head><body><main class="panel"><div class="eyebrow">Absensi Personel</div><h1>Absensi Kegiatan</h1><p>Catat kehadiran anggota dalam rapat, kunjungan, atau kegiatan lainnya.</p><?php if($success):?><div class="message">✓ <?=e($success)?></div><?php endif;?><?php if($error):?><div class="error">! <?=e($error)?></div><?php endif;?><form method="post" enctype="multipart/form-data"><div class="field"><label>Nomor Anggota</label><input name="member_number" inputmode="numeric" placeholder="Contoh: 001" required></div><div class="field"><label>Kegiatan</label><input name="activity_name" maxlength="180" placeholder="Rapat Umum / Kunjungan / dll" required></div><div class="field"><label>Screenshot Kegiatan</label><input type="file" name="screenshot" accept="image/jpeg,image/png,image/webp" required></div><button class="submit" type="submit">Kirim Absensi Kegiatan</button></form><a class="back" href="index.html#absensi-kegiatan">← Kembali</a></main></body></html>
