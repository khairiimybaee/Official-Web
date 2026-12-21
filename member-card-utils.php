<?php
declare(strict_types=1);

function ensure_member_card_schema(PDO $pdo): void
{
    try { $pdo->exec('ALTER TABLE personnel ADD COLUMN member_card_photo VARCHAR(255) NULL'); } catch (Throwable $ignored) {}
    try { $pdo->exec('ALTER TABLE personnel ADD COLUMN card_number VARCHAR(17) NULL'); } catch (Throwable $ignored) {}
    try { $pdo->exec('ALTER TABLE personnel ADD UNIQUE KEY unique_card_number (card_number)'); } catch (Throwable $ignored) {}
    $rows = $pdo->query("SELECT id FROM personnel WHERE card_number IS NULL OR card_number = ''")->fetchAll(PDO::FETCH_COLUMN);
    if ($rows) {
        $update = $pdo->prepare('UPDATE personnel SET card_number=? WHERE id=?');
        foreach ($rows as $id) $update->execute([generate_member_card_number($pdo), (int)$id]);
    }
}

function generate_member_card_number(PDO $pdo): string
{
    do {
        $number = 'PMRNTHN-' . str_pad((string)random_int(0, 99999999), 8, '0', STR_PAD_LEFT);
        $check = $pdo->prepare('SELECT 1 FROM personnel WHERE card_number=? LIMIT 1');
        $check->execute([$number]);
    } while ($check->fetchColumn());
    return $number;
}
