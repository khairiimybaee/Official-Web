<?php
declare(strict_types=1);

function ensure_member_login_schema(PDO $pdo): void
{
    try { $pdo->exec('ALTER TABLE personnel ADD COLUMN member_password_hash VARCHAR(255) NULL'); } catch (Throwable $ignored) {}
    try { $pdo->exec('ALTER TABLE personnel ADD COLUMN member_account_active TINYINT(1) NOT NULL DEFAULT 1'); } catch (Throwable $ignored) {}
}

function require_member_login(): void
{
    if (empty($_SESSION['member_id'])) {
        header('Location: member-login.php');
        exit;
    }
}
