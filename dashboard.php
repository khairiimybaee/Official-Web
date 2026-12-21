<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
require_login();
$role = (string) ($_SESSION['role'] ?? '');
if (!in_array($role, ['admin', 'moderator', 'ka_waka'], true)) { http_response_code(403); exit('Akses dashboard tidak diizinkan.'); }
$pdo = db();
$month = month_key($_GET['month'] ?? null);
$monthLabel = date('F Y', strtotime($month . '-01'));
$daysInMonth = (int) date('t', strtotime($month . '-01'));
$now = new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta'));
$periodDays = $month === $now->format('Y-m') ? (int) $now->format('d') : ($month < $now->format('Y-m') ? $daysInMonth : 0);

$totalMembers = (int) $pdo->query('SELECT COUNT(*) FROM personnel')->fetchColumn();
$summary = ['Hadir' => 0, 'Izin/Cuti' => 0];
$stmt = $pdo->prepare('SELECT attendance_type, COUNT(*) AS total FROM attendance WHERE substr(attendance_date, 1, 7) = ? GROUP BY attendance_type');
$stmt->execute([$month]);
foreach ($stmt as $row) { if (isset($summary[$row['attendance_type']])) $summary[$row['attendance_type']] = (int) $row['total']; }
$expected = $totalMembers * $periodDays;
$alpha = max(0, $expected - $summary['Hadir'] - $summary['Izin/Cuti']);
$totalRecords = $summary['Hadir'] + $summary['Izin/Cuti'];
$attendanceRate = $expected > 0 ? round(($summary['Hadir'] / $expected) * 100, 1) : 0;

$divisions = [];
$people = $pdo->query("SELECT COALESCE(NULLIF(TRIM(division), ''), '-') AS division, COUNT(*) AS total FROM personnel GROUP BY division ORDER BY division");
foreach ($people as $row) {
    $division = (string) $row['division'];
    $divisions[$division] = ['members' => (int) $row['total'], 'hadir' => 0, 'izin' => 0];
}
$stmt = $pdo->prepare("SELECT COALESCE(NULLIF(TRIM(division), ''), '-') AS division, attendance_type, COUNT(*) AS total FROM attendance WHERE substr(attendance_date, 1, 7) = ? GROUP BY division, attendance_type");
$stmt->execute([$month]);
foreach ($stmt as $row) {
    $division = (string) $row['division'];
    if (!isset($divisions[$division])) $divisions[$division] = ['members' => 0, 'hadir' => 0, 'izin' => 0];
    if ($row['attendance_type'] === 'Hadir') $divisions[$division]['hadir'] = (int) $row['total'];
    if ($row['attendance_type'] === 'Izin/Cuti') $divisions[$division]['izin'] = (int) $row['total'];
}
uksort($divisions, static fn(string $a, string $b): int => strcasecmp($a, $b));
foreach ($divisions as $division => &$data) { $data['alpha'] = max(0, ($data['members'] * $periodDays) - $data['hadir'] - $data['izin']); }
unset($data);
function dhtml(string $value): string { return e($value); }
?>
<script>window.panelRole=<?= json_encode($role) ?>;</script>
<link rel="stylesheet" href="admin-mobile.css?v=7"><script src="admin-mobile.js?v=7" defer></script>
<?php if ($role === 'ka_waka'): ?><script>document.addEventListener('DOMContentLoaded',function(){var nav=document.querySelector('.top nav');if(nav)nav.innerHTML='<a href="dashboard.php">Dashboard</a><a href="attendance.php">Absensi</a><a href="ka-dashboard.php">Buat Laporan</a><a href="submit-report.php">Submit Laporan</a><a href="ka-password.php">Ganti Password</a><a href="logout.php">Keluar</a>';});</script><?php endif; ?>
<style>
.top{position:fixed!important;left:0!important;top:0!important;bottom:0!important;width:250px!important;z-index:10!important;display:block!important;padding:30px 26px!important;background:#0b110df5!important;border-right:1px solid var(--line)!important}
.top strong{display:block!important;font-size:20px!important;line-height:1.6!important}
.top nav{display:grid!important;gap:8px!important;margin-top:42px!important}
.top a{display:block!important;padding:13px 4px!important;margin:0!important}
.wrap{width:min(1250px,calc(100vw - 310px))!important;margin:40px 30px 80px 290px!important}
@media(max-width:650px){.top{width:190px!important;padding:22px 16px!important}.top strong{font-size:16px!important}.top nav{margin-top:26px!important}.top a{font-size:13px!important;padding:11px 2px!important}.wrap{width:calc(100vw - 214px)!important;margin-left:206px!important;margin-right:8px!important}}
</style>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Dashboard Statistik | KEMENHAN</title><style>
:root{--bg:#071008;--panel:#101810e8;--gold:#f1d27a;--muted:#aab2a2;--line:#f1d27a33;--green:#8be1b7;--blue:#73b7e8;--red:#db6566}*{box-sizing:border-box}body{margin:0;color:#fff8df;font-family:Arial,sans-serif;background:linear-gradient(#071008dd,#071008f2),url('government-background.png') center/cover fixed}.top{display:flex;justify-content:space-between;align-items:center;padding:18px 5vw;background:#0b110df0;border-bottom:1px solid var(--line)}.top nav{display:flex;gap:16px;align-items:center;flex-wrap:wrap}.top a{color:var(--gold);text-decoration:none;font-size:13px}.wrap{width:min(1250px,92vw);margin:40px auto 80px}.eyebrow{color:var(--gold);font-size:11px;letter-spacing:3px;text-transform:uppercase}.heading h1{font-size:clamp(30px,4vw,52px);margin:8px 0}.heading p{color:var(--muted)}.toolbar{display:flex;justify-content:space-between;align-items:end;gap:14px;margin:26px 0 18px}.toolbar form{display:flex;gap:8px}.toolbar input,.toolbar button{padding:11px;background:#0b120d;border:1px solid var(--line);color:#fff}.toolbar button{background:#f1d27a;color:#111;font-weight:800;cursor:pointer}.stats{display:grid;grid-template-columns:repeat(5,1fr);gap:14px}.stat{padding:20px;background:var(--panel);border:1px solid var(--line);border-top:3px solid var(--gold);box-shadow:0 15px 40px #0005}.stat label{display:block;color:var(--muted);font-size:12px;text-transform:uppercase;letter-spacing:1px}.stat strong{display:block;margin-top:10px;font-size:30px}.stat.hadir{border-top-color:var(--green)}.stat.hadir strong{color:var(--green)}.stat.izin{border-top-color:var(--blue)}.stat.izin strong{color:var(--blue)}.stat.alpha{border-top-color:var(--red)}.stat.alpha strong{color:#ffb7b7}.panel{margin-top:24px;padding:24px;background:var(--panel);border:1px solid var(--line);box-shadow:0 18px 55px #0006}.panel h2{margin:0 0 18px;color:var(--gold)}.table-wrap{overflow:auto}table{width:100%;border-collapse:collapse;font-size:13px}th,td{padding:12px 10px;border-bottom:1px solid #ffffff16;text-align:left;white-space:nowrap}th{color:var(--gold);background:#1c2920}td.num{text-align:center;font-weight:800}.bar{height:8px;min-width:100px;background:#202b22;overflow:hidden}.bar i{display:block;height:100%;background:linear-gradient(90deg,#f1d27a,#8be1b7)}.note{margin-top:14px;color:var(--muted);font-size:12px}@media(max-width:900px){.stats{grid-template-columns:repeat(3,1fr)}}@media(max-width:650px){.top{display:block}.top nav{margin-top:12px}.toolbar{display:block}.toolbar form{margin-top:14px}.stats{grid-template-columns:repeat(2,1fr)}.stat strong{font-size:24px}}
</style></head><body><header class="top"><strong style="color:var(--gold);letter-spacing:2px">KEMENHAN / DASHBOARD</strong><nav><a href="attendance.php">Absensi</a><a href="dashboard.php">Dashboard</a><a href="attendance-results.php">Hasil Absensi</a><a href="members.php">Data Anggota</a><?php if ($role === 'admin'): ?><a href="users.php">Manajemen User</a><?php endif; ?><a href="logout.php">Keluar</a></nav></header><main class="wrap"><div class="heading"><div class="eyebrow">Abdi Negara Simulator</div><h1>Dashboard Statistik</h1><p>Ringkasan kehadiran berdasarkan periode WIB yang dipilih.</p></div><div class="toolbar"><h2><?= dhtml($monthLabel) ?></h2><form method="get"><input type="month" name="month" value="<?= dhtml($month) ?>"><button type="submit">Tampilkan</button></form></div><section class="stats"><div class="stat"><label>Total Anggota</label><strong><?= $totalMembers ?></strong></div><div class="stat"><label>Total Data Absen</label><strong><?= $totalRecords ?></strong></div><div class="stat hadir"><label>Total Hadir</label><strong><?= $summary['Hadir'] ?></strong></div><div class="stat izin"><label>Total Izin/Cuti</label><strong><?= $summary['Izin/Cuti'] ?></strong></div><div class="stat alpha"><label>Total Alpha</label><strong><?= $alpha ?></strong></div></section><section class="panel"><h2>Rekap Per Divisi</h2><div class="table-wrap"><table><thead><tr><th>Divisi</th><th>Anggota</th><th>Hadir</th><th>Izin/Cuti</th><th>Alpha</th><th>Kehadiran</th></tr></thead><tbody><?php if (!$divisions): ?><tr><td colspan="6">Belum ada data anggota.</td></tr><?php endif; ?><?php foreach ($divisions as $division => $data): ?><?php $divisionExpected = $data['members'] * $periodDays; $divisionRate = $divisionExpected > 0 ? round(($data['hadir'] / $divisionExpected) * 100) : 0; ?><tr><td><?= dhtml($division) ?></td><td class="num"><?= $data['members'] ?></td><td class="num" style="color:var(--green)"><?= $data['hadir'] ?></td><td class="num" style="color:var(--blue)"><?= $data['izin'] ?></td><td class="num" style="color:#ffb7b7"><?= $data['alpha'] ?></td><td><div class="bar" title="<?= $divisionRate ?>%"><i style="width:<?= $divisionRate ?>%"></i></div><small><?= $divisionRate ?>%</small></td></tr><?php endforeach; ?></tbody></table></div><div class="note">Alpha dihitung dari hari yang sudah berjalan pada bulan aktif, atau seluruh hari untuk bulan yang telah selesai.</div></section></main></body></html>
