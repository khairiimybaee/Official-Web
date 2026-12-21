<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
require_login();
$role = (string) ($_SESSION['role'] ?? '');
$isStaff = in_array($role, ['admin', 'moderator'], true);
$isAdmin = $role === 'admin';
$pdo = db();
$month = month_key($_GET['month'] ?? null);
$days = (int) date('t', strtotime($month . '-01'));
$monthLabel = date('F Y', strtotime($month . '-01'));
$stmt = $pdo->prepare('SELECT p.*, a.id AS attendance_id, a.attendance_date, a.attendance_type, a.screenshot_path FROM personnel p LEFT JOIN attendance a ON a.personnel_id = p.id AND substr(a.attendance_date, 1, 7) = ? ORDER BY CAST(p.member_number AS UNSIGNED), p.member_number');
$stmt->execute([$month]);
$rows = [];
foreach ($stmt as $row) {
    $id = (int) $row['id'];
    if (!isset($rows[$id])) $rows[$id] = ['person' => $row, 'dates' => []];
    if ($row['attendance_date']) {
        $day = (int) substr($row['attendance_date'], 8, 2);
        $rows[$id]['dates'][$day] = ['id' => (int) $row['attendance_id'], 'type' => (string) ($row['attendance_type'] ?: 'Hadir'), 'photo' => (string) $row['screenshot_path']];
    }
}
$groups = [];
foreach ($rows as $row) {
    $raw = strtoupper(trim((string) $row['person']['division']));
    $group = str_contains($raw, 'PEMERINTAH') ? 'PEMERINTAHAN' : (str_contains($raw, 'OPS PAM') ? 'OPS PAM' : (str_contains($raw, 'SDM') ? 'SDM' : (str_contains($raw, 'HUMAS') ? 'HUMAS' : (str_contains($raw, 'PROTOKOL') ? 'PROTOKOL' : ($raw ?: 'LAINNYA')))));
    $groups[$group][] = $row;
}
$order = ['PEMERINTAHAN'=>1, 'OPS PAM'=>2, 'SDM'=>3, 'HUMAS'=>4, 'PROTOKOL'=>5, 'MEDIC KEMENHAN'=>6, 'LAINNYA'=>99];
uksort($groups, static fn(string $a, string $b): int => ($order[$a] ?? 50) <=> ($order[$b] ?? 50) ?: strcmp($a, $b));
function ah(string $value): string { return e($value); }
?>
<script>window.panelRole=<?= json_encode($role) ?>;</script>
<link rel="stylesheet" href="admin-mobile.css?v=7"><script src="admin-mobile.js?v=7" defer></script>
<style>
.top{position:fixed!important;left:0!important;top:0!important;bottom:0!important;width:250px!important;z-index:10!important;display:block!important;padding:30px 26px!important;background:#0b110df5!important;border-right:1px solid #f1d27a33!important;box-sizing:border-box!important}
.top strong{display:block!important;font-size:20px!important;line-height:1.6!important;padding:0!important}
.top nav{display:grid!important;gap:8px!important;margin-top:42px!important}
.top a{display:block!important;margin:0!important;padding:13px 4px!important}
.wrap{width:min(1450px,calc(100vw - 310px))!important;margin:40px 30px 80px 290px!important}
@media(max-width:800px){.top{width:190px!important;padding:22px 16px!important}.top strong{font-size:16px!important}.top nav{margin-top:26px!important}.top a{font-size:13px!important;padding:11px 2px!important}.wrap{width:calc(100vw - 214px)!important;margin-left:206px!important;margin-right:8px!important}}
</style>
<script>
window.addEventListener('DOMContentLoaded',function(){var nav=document.querySelector('.top nav');if(nav&&!nav.querySelector('a[href="dashboard.php"]')){var link=document.createElement('a');link.href='dashboard.php';link.textContent='Dashboard';nav.insertBefore(link,nav.children[2]||null);}var exportLink=document.querySelector('.export');if(exportLink&&!document.querySelector('a[href^="export-pdf.php"]')){var pdf=document.createElement('a');pdf.className='export';pdf.href='export-pdf.php?month='+encodeURIComponent(new URLSearchParams(location.search).get('month')||'');pdf.textContent='PDF';exportLink.after(pdf);}});
</script>
<style>
.attendance-preview{display:none;position:fixed;inset:0;z-index:9999;align-items:center;justify-content:center;padding:24px;background:rgba(0,0,0,.82)}
.attendance-preview.open{display:flex}.attendance-preview-box{position:relative;max-width:min(900px,94vw);max-height:90vh;padding:12px;background:#101810;border:1px solid #f1d27a88;box-shadow:0 20px 80px #000}.attendance-preview-box img{display:block;max-width:100%;max-height:82vh;object-fit:contain}.attendance-preview-close{position:absolute;right:8px;top:8px;width:34px;height:34px;border:0;background:#f1d27a;color:#111;font-size:22px;font-weight:800;cursor:pointer}.photo{cursor:pointer}
</style>
<script>
window.addEventListener('DOMContentLoaded',function(){var modal=document.createElement('div');modal.className='attendance-preview';modal.innerHTML='<div class="attendance-preview-box"><button class="attendance-preview-close" type="button">×</button><img alt="Preview screenshot absensi"></div>';document.body.appendChild(modal);var image=modal.querySelector('img');document.querySelectorAll('a.photo').forEach(function(link){link.addEventListener('click',function(event){event.preventDefault();image.src=link.href;modal.classList.add('open');});});function close(){modal.classList.remove('open');image.removeAttribute('src');}modal.querySelector('button').addEventListener('click',close);modal.addEventListener('click',function(event){if(event.target===modal)close();});document.addEventListener('keydown',function(event){if(event.key==='Escape')close();});});
</script>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Absensi Data | KEMENHAN</title><style>
body{margin:0;color:#fff8df;font-family:Arial,sans-serif;background:linear-gradient(#061008d9,#061008ed),url('government-background.png') center/cover fixed}.top{position:fixed;left:0;top:0;bottom:0;width:228px;z-index:10;display:block;padding:26px 18px;background:#0b110df5;border-right:1px solid #f1d27a33;box-sizing:border-box}.top strong{display:block;line-height:1.5;padding:0 8px}.top nav{display:grid;gap:8px;margin-top:30px}.top a{display:block;color:#f1d27a;text-decoration:none;margin:0;padding:12px 10px;border:1px solid transparent;font-size:13px;transition:.2s}.top a:hover,.top a:focus{background:#1c2920;border-color:#f1d27a66}.wrap{width:min(1450px,calc(100vw - 290px));margin:40px 32px 80px 260px}.panel{background:#101710dd;border:1px solid #f1d27a33;padding:24px;box-shadow:0 18px 55px #0006}.eyebrow{color:#f1d27a;font-size:11px;letter-spacing:3px;text-transform:uppercase}.headline h1{font-size:clamp(30px,4vw,54px);margin:8px 0}.headline p{color:#aab2a2}.toolbar{display:flex;justify-content:space-between;align-items:end;gap:12px;margin:24px 0 16px}.toolbar h2{color:#f1d27a}.toolbar form{display:flex;gap:8px}.toolbar input,.toolbar button,.export{padding:10px;background:#0b120d;border:1px solid #f1d27a55;color:#fff}.toolbar button,.export{background:#263629;text-decoration:none;cursor:pointer}.group{margin-top:26px;border:1px solid #f1d27a33;overflow:hidden}.group:first-child{margin-top:0}.group h3{margin:0;padding:14px;color:#f1d27a;background:#1c2920;border-left:3px solid #f1d27a}.scroll{overflow:auto}table{border-collapse:collapse;min-width:920px;width:100%;font-size:12px}th,td{border:1px solid #ffffff16;padding:9px 8px;text-align:center;white-space:nowrap}th{background:#202d3e}th.info,td.info{text-align:left}td.hadir{background:#8be1b766;color:#b9ffd0;font-weight:800}td.izin{background:#73b7e866;color:#c5e7ff;font-weight:800}td.alpa{background:#db656633;color:#ffb7b7}.photo{color:inherit;text-decoration:none}.legend{margin-top:14px;color:#aab2a2}.legend b{padding:4px 8px}.h{background:#8be1b766;color:#b9ffd0}.i{background:#73b7e866;color:#c5e7ff}.a{background:#db656633;color:#ffb7b7}@media(max-width:800px){.top{width:190px;padding:20px 12px}.wrap{width:calc(100vw - 222px);margin-left:214px;margin-right:8px}.toolbar{display:block}.toolbar form{margin-top:12px}.top a{font-size:11px;padding:10px 6px}}
</style></head><body><header class="top"><strong style="color:#f1d27a;letter-spacing:2px">KEMENHAN / ABSENSI</strong><nav><a href="index.html">Beranda</a><a href="attendance.php">Absensi</a><?php if ($isStaff): ?><a href="attendance-results.php">Hasil Absensi</a><a href="members.php">Data Anggota</a><a href="settings.php">Pengaturan Jam</a><?php endif; ?><?php if ($isAdmin): ?><a href="reports.php">Hasil Laporan</a><a href="users.php">Manajemen User</a><?php endif; ?><a href="logout.php">Keluar</a></nav></header><main class="wrap"><div class="headline"><div class="eyebrow">Abdi Negara Simulator</div><h1>Absensi Data</h1><p>Rekap bulanan otomatis mengikuti WIB. H = Hadir, I = Izin/Cuti, A = Belum absen. Ikon foto membuka screenshot.</p></div><section class="panel"><div class="toolbar"><h2>Rekap <?= ah($monthLabel) ?></h2><div style="display:flex;gap:8px"><form method="get"><input type="month" name="month" value="<?= ah($month) ?>"><button type="submit">Tampilkan</button></form><a class="export" href="export.php?month=<?= ah($month) ?>">Excel XLS</a></div></div><?php foreach ($groups as $name => $list): ?><section class="group"><h3>REKAP DIVISI <?= ah($name) ?></h3><div class="scroll"><table><thead><tr><th>No.</th><th>Nama / Username</th><th>Discord</th><th>Jabatan</th><th>Divisi</th><?php for ($d = 1; $d <= $days; $d++): ?><th><?= $d ?></th><?php endfor; ?></tr></thead><tbody><?php $no = 1; foreach ($list as $item): $person = $item['person']; ?><tr><td><?= $no++ ?></td><td class="info"><strong><?= ah((string) ($person['display_name'] ?: $person['roblox_username'])) ?></strong><br><small><?= ah((string) $person['roblox_username']) ?></small></td><td><?= ah((string) $person['discord_username']) ?></td><td><?= ah((string) $person['position']) ?></td><td><?= ah((string) $person['division']) ?></td><?php for ($d = 1; $d <= $days; $d++): ?><?php if (isset($item['dates'][$d])): ?><?php $status = $item['dates'][$d]['type'] === 'Izin/Cuti' ? 'I' : 'H'; ?><td class="<?= $status === 'I' ? 'izin' : 'hadir' ?>"><?php if ($item['dates'][$d]['photo'] !== ''): ?><a class="photo" href="attendance-photo.php?id=<?= (int) $item['dates'][$d]['id'] ?>" target="_blank"><?= $status ?> 📷</a><?php else: ?><?= $status ?><?php endif; ?></td><?php else: ?><td class="alpa">A</td><?php endif; ?><?php endfor; ?></tr><?php endforeach; ?></tbody></table></div></section><?php endforeach; ?><div class="legend"><b class="h">H</b> Hadir &nbsp; <b class="i">I</b> Izin/Cuti &nbsp; <b class="a">A</b> Belum absen</div></section></main></body></html>
