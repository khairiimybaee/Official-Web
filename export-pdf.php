<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
require_login();
$role = (string) ($_SESSION['role'] ?? '');
if (!in_array($role, ['admin', 'moderator'], true)) { http_response_code(403); exit('Khusus admin/moderator.'); }
$month = month_key($_GET['month'] ?? null);
$days = (int) date('t', strtotime($month . '-01'));
$stmt = db()->prepare('SELECT p.*, a.attendance_date, a.attendance_type FROM personnel p LEFT JOIN attendance a ON a.personnel_id = p.id AND substr(a.attendance_date, 1, 7) = ? ORDER BY CAST(p.member_number AS UNSIGNED), p.member_number');
$stmt->execute([$month]);
$people = [];
foreach ($stmt as $row) {
    $id = (int) $row['id'];
    if (!isset($people[$id])) $people[$id] = ['person' => $row, 'dates' => []];
    if ($row['attendance_date']) $people[$id]['dates'][(int) substr($row['attendance_date'], 8, 2)] = (string) ($row['attendance_type'] ?: 'Hadir');
}
$groups = [];
foreach ($people as $row) {
    $raw = strtoupper(trim((string) ($row['person']['division'] ?? '')));
    $group = str_contains($raw, 'PEMERINTAH') ? 'PEMERINTAHAN' : (str_contains($raw, 'OPS PAM') ? 'OPS PAM' : (str_contains($raw, 'SDM') ? 'SDM' : (str_contains($raw, 'HUMAS') ? 'HUMAS' : (str_contains($raw, 'PROTOKOL') ? 'PROTOKOL' : ($raw ?: 'LAINNYA')))));
    $groups[$group][] = $row;
}
$order = ['PEMERINTAHAN'=>1, 'OPS PAM'=>2, 'SDM'=>3, 'HUMAS'=>4, 'PROTOKOL'=>5, 'MEDIC KEMENHAN'=>6, 'LAINNYA'=>99];
uksort($groups, static fn(string $a, string $b): int => ($order[$a] ?? 50) <=> ($order[$b] ?? 50) ?: strcmp($a, $b));
function pdfh(string $value): string { return e($value); }
$totalHadir = 0; $totalIzin = 0;
foreach ($people as $row) foreach ($row['dates'] as $type) { if ($type === 'Izin/Cuti') $totalIzin++; else $totalHadir++; }
$totalAlpha = max(0, count($people) * $days - $totalHadir - $totalIzin);
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>PDF Rekap Absensi <?= pdfh(date('F Y', strtotime($month . '-01'))) ?></title><style>
@page{size:landscape;margin:10mm}*{box-sizing:border-box}body{margin:0;color:#172018;font-family:Arial,sans-serif;background:#eef4f6}.actions{display:flex;gap:10px;justify-content:flex-end;padding:18px 2vw;background:#122219;position:sticky;top:0;z-index:5}.actions button,.actions a{padding:10px 16px;border:0;background:#f1d27a;color:#111;font-weight:800;text-decoration:none;cursor:pointer}.actions a{background:#263629;color:#fff8df}.report{width:98%;margin:24px auto;background:#fff;padding:24px;box-shadow:0 8px 30px #0002}h1{margin:0;color:#6aafc9;font-size:25px;border-bottom:4px solid #6aafc9;padding-bottom:10px}h2{margin:26px 0 10px;padding:10px 14px;color:#fff;background:#6aafc9;border-left:7px solid #f08a24;font-size:17px}.legend{margin:10px 0 20px;font-weight:700;color:#4a5750}.summary{border-collapse:collapse;margin:10px 0 22px}.summary th,.summary td{border:1px solid #bdccd3;padding:8px 14px;text-align:center}.summary th{background:#6aafc9;color:#fff}.summary th:nth-child(2){background:#c6efce;color:#006100}.summary th:nth-child(3){background:#cfe8ff;color:#005b96}.summary th:nth-child(4){background:#ffc7ce;color:#9c0006}.division{break-inside:avoid;page-break-inside:avoid}.division table{width:100%;border-collapse:collapse;font-size:9px;margin-bottom:18px;table-layout:fixed}.division th,.division td{border:1px solid #cbd5dc;padding:5px 3px;text-align:center;white-space:nowrap;overflow:hidden}.division th{background:#f08a24;color:#fff}.division th:nth-child(1){width:28px}.division th:nth-child(2){width:60px}.division th:nth-child(3){width:105px}.division th:nth-child(4){width:105px}.division th:nth-child(5){width:105px}.division th:nth-child(6){width:95px}.division th:nth-child(7){width:95px}.division td.info{text-align:left}.h{background:#c6efce;color:#006100;font-weight:800}.i{background:#cfe8ff;color:#005b96;font-weight:800}.a{background:#ffc7ce;color:#9c0006;font-weight:800}.footer{margin-top:20px;color:#65736b;font-size:11px}@media print{body{background:#fff}.actions{display:none}.report{width:100%;margin:0;padding:0;box-shadow:none}h1{font-size:20px}.division table{font-size:8px}}
</style></head><body><div class="actions"><button type="button" onclick="window.print()">Cetak / Simpan PDF</button><a href="attendance.php">Kembali</a></div><main class="report"><h1>Rekap Absensi <?= pdfh(date('F Y', strtotime($month . '-01'))) ?></h1><div class="legend">H = Hadir (hijau) &nbsp; I = Izin/Cuti (biru) &nbsp; A = Alpha (merah)</div><table class="summary"><tr><th>Total Anggota</th><th>Hadir</th><th>Izin/Cuti</th><th>Alpha</th></tr><tr><td><?= count($people) ?></td><td><?= $totalHadir ?></td><td><?= $totalIzin ?></td><td><?= $totalAlpha ?></td></tr></table><?php foreach ($groups as $groupName => $rows): ?><section class="division"><h2>DIVISI <?= pdfh($groupName) ?></h2><table><thead><tr><th>No.</th><th>Nomor Anggota</th><th>Nama</th><th>Username Roblox</th><th>Username Discord</th><th>Jabatan</th><th>Divisi</th><?php for ($day=1;$day<=$days;$day++): ?><th><?= $day ?></th><?php endfor; ?></tr></thead><tbody><?php $no=1; foreach($rows as $row): $person=$row['person']; ?><tr><td><?= $no++ ?></td><td class="info"><?= pdfh((string)$person['member_number']) ?></td><td class="info"><?= pdfh((string)($person['display_name'] ?: $person['roblox_username'])) ?></td><td class="info"><?= pdfh((string)$person['roblox_username']) ?></td><td class="info"><?= pdfh((string)$person['discord_username']) ?></td><td class="info"><?= pdfh((string)$person['position']) ?></td><td class="info"><?= pdfh((string)$person['division']) ?></td><?php for($day=1;$day<=$days;$day++): $type=$row['dates'][$day]??null; $status=$type==='Izin/Cuti'?'I':($type?'H':'A'); ?><td class="<?= $status==='H'?'h':($status==='I'?'i':'a') ?>"><?= $status ?></td><?php endfor; ?></tr><?php endforeach; ?></tbody></table></section><?php endforeach; ?><div class="footer">KEMENHAN / PEMERINTAHAN - Dokumen rekap absensi</div></main></body></html>
