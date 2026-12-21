<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

$username = trim((string) ($_GET['username'] ?? ''));
$person = null;
$error = '';

if ($username !== '') {
    if (mb_strlen($username) > 100) {
        $error = 'Username Roblox terlalu panjang.';
    } else {
        $stmt = db()->prepare('SELECT member_number, roblox_username FROM personnel WHERE LOWER(roblox_username) = LOWER(?) LIMIT 1');
        $stmt->execute([$username]);
        $person = $stmt->fetch() ?: null;
        if (!$person) $error = 'Username Roblox tidak ditemukan dalam data anggota.';
    }
}
if (isset($_GET['format']) && $_GET['format'] === 'json') {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($person ? ['ok' => true, 'username' => (string) $person['roblox_username'], 'member_number' => (string) $person['member_number']] : ['ok' => false, 'error' => $error ?: 'Username Roblox tidak ditemukan dalam data anggota.'], JSON_UNESCAPED_UNICODE);
    exit;
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Nomor Anggota | KEMENHAN</title>
  <style>
    body{margin:0;min-height:100vh;display:grid;place-items:center;padding:20px;color:#fff8df;font-family:Arial,sans-serif;background:linear-gradient(#071008d9,#071008f2),url('government-background.png') center/cover fixed}
    .panel{width:min(620px,100%);padding:32px;background:#101810e8;border:1px solid #f1d27a55;border-left:3px solid #f1d27a;box-shadow:0 20px 60px #0008}
    .eyebrow{color:#f1d27a;letter-spacing:3px;font-size:11px;text-transform:uppercase}.panel h1{margin:10px 0 24px}.panel p{color:#b9c2b3;line-height:1.6}
    form{display:flex;gap:10px}input{flex:1;padding:13px;background:#0b120d;border:1px solid #f1d27a55;color:#fff;font:inherit}button{padding:13px 18px;background:#f1d27a;border:0;color:#11180f;font-weight:800;cursor:pointer}
    .result,.error{margin-top:20px;padding:16px}.result{background:#69d59b22;color:#b9f2cd;border:1px solid #69d59b55}.result strong{display:block;margin-top:6px;font-size:28px;color:#fff8df}.error{background:#ee777722;color:#ffc4c4;border:1px solid #ee777755}.back{display:inline-block;margin-top:22px;color:#f1d27a;text-decoration:none}
    @media(max-width:560px){form{display:grid}button{width:100%}}
  </style>
</head>
<body>
  <main class="panel">
    <div class="eyebrow">KEMENHAN / DATA ANGGOTA</div>
    <h1>Melihat Nomor Anggota</h1>
    <p>Masukkan Username Roblox yang sudah terdaftar untuk melihat nomor anggotanya.</p>
    <form method="get">
      <input name="username" value="<?= e($username) ?>" placeholder="Contoh: KhairiiMyBaee" autocomplete="off" required>
      <button type="submit">Cari Nomor</button>
    </form>
    <?php if ($person): ?>
      <div class="result">Username Roblox <b><?= e((string) $person['roblox_username']) ?></b><strong><?= e((string) $person['member_number']) ?></strong></div>
    <?php elseif ($error): ?>
      <div class="error"><?= e($error) ?></div>
    <?php endif; ?>
    <a class="back" href="index.html#absensi">← Kembali ke Absensi</a>
  </main>
</body>
</html>
