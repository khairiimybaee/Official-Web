<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
header('Content-Type: application/json; charset=utf-8');
$pdo = db();
$today = (new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta')))->format('Y-m-d');
$total = (int) $pdo->query('SELECT COUNT(*) FROM personnel')->fetchColumn();
$stmt = $pdo->prepare("SELECT attendance_type, COUNT(*) AS total FROM attendance WHERE attendance_date = ? GROUP BY attendance_type");
$stmt->execute([$today]);
$counts = ['Hadir' => 0, 'Izin/Cuti' => 0];
foreach ($stmt->fetchAll() as $row) { $type = (string) $row['attendance_type']; if (isset($counts[$type])) $counts[$type] = (int) $row['total']; }
echo json_encode(['total_members' => $total, 'present_today' => $counts['Hadir'], 'leave_today' => $counts['Izin/Cuti'], 'date' => $today], JSON_UNESCAPED_UNICODE);
