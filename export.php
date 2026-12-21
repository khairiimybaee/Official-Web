<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
require_login();

$month = month_key($_GET['month'] ?? null);
$days = (int) date('t', strtotime($month . '-01'));
$stmt = db()->prepare('SELECT p.*, a.attendance_date, a.attendance_type FROM personnel p LEFT JOIN attendance a ON a.personnel_id = p.id AND substr(a.attendance_date, 1, 7) = ? ORDER BY CAST(p.member_number AS UNSIGNED), p.member_number');
$stmt->execute([$month]);
$people = [];
foreach ($stmt as $row) {
    $id = (int) $row['id'];
    if (!isset($people[$id])) {
        $people[$id] = ['person' => $row, 'dates' => []];
    }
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

$totalMembers = count($people); $totalHadir = 0; $totalIzin = 0; $totalAlpha = 0;
foreach ($people as $entry) {
    for ($day = 1; $day <= $days; $day++) {
        $type = $entry['dates'][$day] ?? null;
        if ($type === 'Izin/Cuti') $totalIzin++;
        elseif ($type) $totalHadir++;
        else $totalAlpha++;
    }
}

function xls(string $value): string { return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
$logoPath = __DIR__ . DIRECTORY_SEPARATOR . 'KEMENHAN-transparent.png';
$logoUri = 'https://pemerintahan.id/KEMENHAN-transparent.png';
header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
header('Content-Disposition: attachment; filename="rekap-absensi-' . $month . '.xls"');
echo '<!doctype html><html><head><meta charset="UTF-8"><style>
body{font-family:Arial,sans-serif;color:#172018;background:#f4f8fb url(' . xls($logoUri) . ') center 180px no-repeat;background-size:620px 620px;background-attachment:fixed}h1{color:#6fc5e8;font-size:22pt;border-bottom:4px solid #6fc5e8;padding-bottom:8px}h2{color:#fff;background:#6fc5e8;padding:10px;margin-top:24px;border-left:8px solid #f08a24}p{color:#566256;font-weight:bold}.division{background-color:#ffffff;margin-bottom:22px;padding:8px;page-break-before:auto}table{border-collapse:collapse;margin-bottom:18px;font-size:10pt;background-color:#ffffff}th{background:#f08a24;color:#fff;font-weight:bold;border:1px solid #c96a13;padding:8px;text-align:center}td{border:1px solid #cbd5dc;padding:6px;white-space:nowrap;text-align:center}td.info{text-align:left}td.hadir{background:#c6efce;color:#006100;font-weight:bold}td.alpa{background:#ffc7ce;color:#9c0006;font-weight:bold}</style></head><body>';
echo '<h1>Rekap Absensi ' . xls(date('F Y', strtotime($month . '-01'))) . '</h1><p>H = Hadir (hijau) &nbsp;&nbsp; I = Izin/Cuti (biru) &nbsp;&nbsp; A = Belum hadir (merah)</p>';
echo '<table style="border-collapse:collapse;margin:14px 0 24px;background:#ffffff"><tr><th style="background:#6fc5e8;color:#ffffff;padding:9px;border:1px solid #cbd5dc">Total Anggota</th><th style="background:#c6efce;color:#006100;padding:9px;border:1px solid #cbd5dc">Hadir Semua Tanggal</th><th style="background:#cfe8ff;color:#005b96;padding:9px;border:1px solid #cbd5dc">Izin/Cuti Semua Tanggal</th><th style="background:#ffc7ce;color:#9c0006;padding:9px;border:1px solid #cbd5dc">Alpha Semua Tanggal</th></tr><tr><td style="padding:9px;border:1px solid #cbd5dc;text-align:center">' . $totalMembers . '</td><td style="padding:9px;border:1px solid #cbd5dc;text-align:center;color:#006100;font-weight:bold">' . $totalHadir . '</td><td style="padding:9px;border:1px solid #cbd5dc;text-align:center;color:#005b96;font-weight:bold">' . $totalIzin . '</td><td style="padding:9px;border:1px solid #cbd5dc;text-align:center;color:#9c0006;font-weight:bold">' . $totalAlpha . '</td></tr></table>';
foreach ($groups as $groupName => $rows) {
    echo '<div class="division"><h2 style="color:#ffffff;background-color:#6fc5e8;padding:10px;margin-top:24px;border-left:8px solid #f08a24">DIVISI ' . xls($groupName) . '</h2><table><thead><tr><th style="background-color:#f08a24;color:#ffffff;border:1px solid #c96a13;padding:8px">No.</th><th style="background-color:#f08a24;color:#ffffff;border:1px solid #c96a13;padding:8px">Nomor Anggota</th><th style="background-color:#f08a24;color:#ffffff;border:1px solid #c96a13;padding:8px">Nama</th><th style="background-color:#f08a24;color:#ffffff;border:1px solid #c96a13;padding:8px">Username Roblox</th><th style="background-color:#f08a24;color:#ffffff;border:1px solid #c96a13;padding:8px">Username Discord</th><th style="background-color:#f08a24;color:#ffffff;border:1px solid #c96a13;padding:8px">Jabatan</th><th style="background-color:#f08a24;color:#ffffff;border:1px solid #c96a13;padding:8px">Divisi</th>'; 
    for ($day = 1; $day <= $days; $day++) echo '<th style="background-color:#f08a24;color:#ffffff;border:1px solid #c96a13;padding:8px">' . $day . '</th>';
    echo '</tr></thead><tbody>';
    $no = 1;
    foreach ($rows as $row) {
        $person = $row['person'];
        echo '<tr><td>' . $no++ . '</td><td class="info">' . xls((string) $person['member_number']) . '</td><td class="info">' . xls((string) ($person['display_name'] ?: $person['roblox_username'])) . '</td><td class="info">' . xls((string) $person['roblox_username']) . '</td><td class="info">' . xls((string) $person['discord_username']) . '</td><td class="info">' . xls((string) $person['position']) . '</td><td class="info">' . xls((string) $person['division']) . '</td>';
        for ($day = 1; $day <= $days; $day++) {
            $type = $row['dates'][$day] ?? null;
            $status = $type === 'Izin/Cuti' ? 'I' : ($type ? 'H' : 'A');
            $color = $status === 'H' ? '#c6efce;color:#006100' : ($status === 'I' ? '#cfe8ff;color:#005b96' : '#ffc7ce;color:#9c0006');
            echo '<td style="background-color:' . $color . ';font-weight:bold;border:1px solid #cbd5dc;padding:6px;text-align:center">' . $status . '</td>';
        }
        echo '</tr>';
    }
    echo '</tbody></table></div>';
}
echo '</body></html>';




