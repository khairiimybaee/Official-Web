<?php
declare(strict_types=1);

function discord_notify(string $webhook, string $content): void
{
    discord_notify_embed($webhook, $content, '', '', 0, []);
}

function discord_notify_embed(string $webhook, string $content, string $title, string $description, int $color, array $fields = []): void
{
    if ($webhook === '') return;
    $embed = ['title' => $title, 'description' => $description, 'color' => $color, 'footer' => ['text' => 'Pemerintahan ANS • Sistem Absensi Otomatis'], 'timestamp' => gmdate('c')];
    if ($fields) $embed['fields'] = $fields;
    $payload = json_encode(['content' => $content, 'allowed_mentions' => ['parse' => ['everyone']], 'embeds' => [$embed]], JSON_UNESCAPED_UNICODE);
    if (function_exists('curl_init')) {
        $ch = curl_init($webhook);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 8,
        ]);
        curl_exec($ch);
        curl_close($ch);
        return;
    }
    if (ini_get('allow_url_fopen')) {
        $context = stream_context_create(['http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/json\r\n",
            'content' => $payload,
            'timeout' => 8,
            'ignore_errors' => true,
        ]]);
        @file_get_contents($webhook, false, $context);
    }
}
