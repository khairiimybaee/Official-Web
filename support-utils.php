<?php
declare(strict_types=1);
function ensure_support_schema(PDO $pdo): void
{
    $pdo->exec("CREATE TABLE IF NOT EXISTS support_tickets (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, personnel_id INT UNSIGNED NOT NULL, category VARCHAR(40) NOT NULL, help_case TEXT NULL, report_username VARCHAR(120) NULL, report_case TEXT NULL, image_path VARCHAR(255) NULL, status VARCHAR(20) NOT NULL DEFAULT 'open', created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP, INDEX idx_support_personnel (personnel_id), INDEX idx_support_status (status)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $pdo->exec("CREATE TABLE IF NOT EXISTS support_messages (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, ticket_id INT UNSIGNED NOT NULL, sender_type VARCHAR(10) NOT NULL, sender_id INT UNSIGNED NULL, message TEXT NOT NULL, created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP, INDEX idx_support_ticket (ticket_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}
function support_category_label(string $category): string { return ['bug'=>'Bug Report','help'=>'Butuh Pertolongan','report'=>'Laporkan Seseorang'][$category] ?? $category; }
