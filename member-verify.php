<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
require_once __DIR__ . '/member-card-utils.php';
$pdo = db();
ensure_member_card_schema($pdo);
$card = trim((string)($_GET['card'] ?? ''));
$stmt = $pdo->prepare('SELECT display_name, member_number, position, division, card_number FROM personnel WHERE card_number=? LIMIT 1');
$stmt->execute([$card]);
$person = $stmt->fetch();
function ve(string $value): string { return e($value); }
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Verified Member | KEMENHAN</title><style>*{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;padding:24px;background:linear-gradient(135deg,#030504,#101b12 52%,#72531b);color:#fff8df;font-family:Arial,sans-serif}.verify{width:min(460px,94vw);padding:32px;border:1px solid #d6ae4b;border-radius:18px;background:#09110ce8;box-shadow:0 20px 60px #0009;text-align:center}.mark{width:76px;height:76px;object-fit:contain}.ok{color:#9bf0ba;font-weight:800;letter-spacing:2px;text-transform:uppercase}.name{font-size:clamp(24px,7vw,36px);font-weight:900;margin:12px 0}.data{display:grid;gap:8px;text-align:left;margin-top:22px;padding:16px;border:1px solid #f1d27a44;background:#f1d27a0d}.label{font-size:10px;letter-spacing:2px;color:#f1d27a;text-transform:uppercase}.back{display:inline-block;margin-top:22px;color:#f1d27a}</style></head><body><main class="verify"><?php if($person): ?><img class="mark" src="KEMENHAN-transparent.png" alt="KEMENHAN"><div class="ok">✓ Verified Member</div><div class="name"><?=ve((string)$person['display_name'])?></div><section class="data"><div><span class="label">Nomor Kartu</span><br><?=ve((string)$person['card_number'])?></div><div><span class="label">Nomor Anggota</span><br><?=ve((string)$person['member_number'])?></div><div><span class="label">Jabatan / Divisi</span><br><?=ve((string)$person['position'])?> • <?=ve((string)$person['division'])?></div></section><?php else: ?><img class="mark" src="KEMENHAN-transparent.png" alt="KEMENHAN"><div class="ok" style="color:#ffb7b7">Member Tidak Ditemukan</div><p>QR code tidak valid atau kartu sudah tidak terdaftar.</p><?php endif; ?><a class="back" href="index.html">Kembali ke Beranda</a></main></body></html>
