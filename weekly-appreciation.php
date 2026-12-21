<?php
declare(strict_types=1);
require __DIR__ . '/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, max-age=0');

try {
    $now = new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta'));
    $today = $now->format('Y-m-d');
    $fromDate = $now->modify('-7 days')->format('Y-m-d');

    $stmt = db()->prepare('SELECT p.id, p.member_number, p.display_name, p.discord_username,
            a.attendance_date, a.attendance_type
        FROM attendance a
        INNER JOIN personnel p ON p.id = a.personnel_id
        WHERE a.attendance_date >= ? AND a.attendance_date <= ?
        ORDER BY p.id, a.attendance_date DESC');
    $stmt->execute([$fromDate, $today]);
    $byMember = [];
    foreach ($stmt->fetchAll() as $row) {
        $id = (int) $row['id'];
        if (!isset($byMember[$id])) {
            $byMember[$id] = [
                'member_number' => (string) $row['member_number'],
                'display_name' => (string) $row['display_name'],
                'discord_username' => (string) $row['discord_username'],
                'days' => [],
            ];
        }
        $byMember[$id]['days'][(string) $row['attendance_date']] = (string) $row['attendance_type'];
    }

    $qualified = [];
    foreach ($byMember as $member) {
        $days = $member['days'];
        $member['attendance_days'] = count(array_filter($days, static fn(string $type): bool => $type === 'Hadir'));
        unset($member['days']);
        if ($member['attendance_days'] >= 7) $qualified[] = $member;
    }
    $topDays = 0;
    foreach ($qualified as $member) $topDays = max($topDays, (int) $member['attendance_days']);
    usort($qualified, static function (array $a, array $b): int {
        return strnatcasecmp($a['member_number'], $b['member_number']);
    });
    $activeMembers = array_values(array_filter($qualified, static fn(array $member): bool => (int) $member['attendance_days'] === $topDays));

    echo json_encode(['members' => $qualified, 'active_members' => $activeMembers], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
} catch (Throwable $error) {
    http_response_code(503);
    echo json_encode(['member_number' => null, 'discord_username' => null, 'attendance_total' => 0]);
}
