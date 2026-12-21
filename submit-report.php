<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
require_once __DIR__ . '/discord-notify.php';
require_login();
if (($_SESSION['role'] ?? '') !== 'ka_waka') { http_response_code(403); exit('Halaman ini khusus user KA/WAKA DIV.'); }
$pdo = db();
$pdo->exec('CREATE TABLE IF NOT EXISTS weekly_reports (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, user_id INT UNSIGNED NOT NULL, username VARCHAR(100) NOT NULL, original_name VARCHAR(255) NOT NULL, stored_name VARCHAR(255) NOT NULL, mime_type VARCHAR(120) NOT NULL, submitted_at VARCHAR(40) NOT NULL, INDEX (user_id), INDEX (submitted_at))');
$message = ''; $error = '';
$reportDir = PRIVATE_DIR . DIRECTORY_SEPARATOR . 'weekly-reports';
if (!is_dir($reportDir)) mkdir($reportDir, 0750, true);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf(); $file = $_FILES['report_file'] ?? null;
    $allowed = ['pdf'=>'application/pdf','doc'=>'application/msword','docx'=>'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
    if (!$file || $file['error'] !== UPLOAD_ERR_OK) $error = 'File laporan wajib dipilih.';
    else {
        $ext = strtolower(pathinfo((string)$file['name'], PATHINFO_EXTENSION));
        $finfo = finfo_open(FILEINFO_MIME_TYPE); $mime = (string) finfo_file($finfo, $file['tmp_name']); finfo_close($finfo);
        if ($file['size'] > 10485760 || !isset($allowed[$ext])) $error = 'File harus PDF atau Word dengan ukuran maksimal 10 MB.';
        else {
            $stored = bin2hex(random_bytes(18)) . '.' . $ext;
            if (!move_uploaded_file($file['tmp_name'], $reportDir . DIRECTORY_SEPARATOR . $stored)) $error = 'File gagal disimpan.';
            else { $originalName = basename((string)$file['name']); $submittedAt = date('c'); $stmt=$pdo->prepare('INSERT INTO weekly_reports (user_id, username, original_name, stored_name, mime_type, submitted_at) VALUES (?, ?, ?, ?, ?, ?)'); $stmt->execute([(int)$_SESSION['user_id'], (string)$_SESSION['username'], $originalName, $stored, $allowed[$ext], $submittedAt]); discord_notify_embed(DISCORD_REPORT_WEBHOOK, '@everyone', '📄 Laporan Mingguan Berhasil Dikirim', 'Laporan baru telah berhasil masuk ke sistem.', 0x6FA8DC, [['name' => 'Pengaju', 'value' => (string)$_SESSION['username'], 'inline' => true], ['name' => 'Nama File', 'value' => $originalName, 'inline' => false], ['name' => 'Waktu', 'value' => date('d-m-Y H:i') . ' WIB', 'inline' => true]]); $message='Laporan mingguan berhasil diajukan.'; }
        }
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Ajukan Laporan Mingguan | KEMENHAN</title><style>body{margin:0;min-height:100vh;display:grid;place-items:center;padding:20px;color:#fff8df;font-family:Arial,sans-serif;background:linear-gradient(#071008d9,#071008f2),url('government-background.png') center/cover fixed}.panel{width:min(650px,100%);padding:34px;background:#101810e8;border:1px solid #f1d27a55;border-left:3px solid #f1d27a;box-shadow:0 20px 60px #0008}.eyebrow{color:#f1d27a;letter-spacing:3px;font-size:11px;text-transform:uppercase}.panel h1{font-size:34px;margin:12px 0}.panel p{color:#b9c2b3;line-height:1.7}.field{display:grid;gap:8px;margin:22px 0}.field label{color:#f1d27a;font-size:12px;text-transform:uppercase;letter-spacing:1px}.field input{padding:13px;background:#0b120d;border:1px solid #f1d27a55;color:#fff}.submit{width:100%;padding:14px;border:0;background:#f1d27a;color:#11180f;font-weight:800;cursor:pointer}.message,.error{padding:12px;margin-bottom:18px}.message{color:#b9f2cd;background:#69d59b22}.error{color:#ffc4c4;background:#ee777722}.nav{margin-top:22px;display:flex;gap:18px}.nav a{color:#f1d27a;text-decoration:none}</style></head><body><main class="panel"><div class="eyebrow">KEMENHAN / LAPORAN</div><h1>Ajukan Laporan Mingguan</h1><p>Username KA/WAKA DIV: <strong><?=e((string)$_SESSION['username'])?></strong></p><?php if($message):?><div class="message">✓ <?=e($message)?></div><?php endif;?><?php if($error):?><div class="error">! <?=e($error)?></div><?php endif;?><form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?=e(csrf_token())?>"><div class="field"><label>File untuk Di-upload</label><input type="file" name="report_file" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document" required></div><button class="submit" type="submit">Ajukan Laporan</button></form><nav class="nav"><a href="submit-report.php">Ajukan Laporan</a><a href="logout.php">Keluar</a></nav></main></body></html>
