<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, max-age=0');

$universeId = '10765858129';
$url = 'https://games.roblox.com/v1/games?universeIds=' . $universeId;
$json = false;

if (function_exists('curl_init')) {
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 8, CURLOPT_FOLLOWLOCATION => true, CURLOPT_USERAGENT => 'KEMENHAN Player Counter/1.0']);
    $json = curl_exec($ch);
    curl_close($ch);
} else {
    $json = @file_get_contents($url);
}

$payload = is_string($json) ? json_decode($json, true) : null;
$game = is_array($payload) && !empty($payload['data'][0]) ? $payload['data'][0] : null;
echo json_encode(['ok' => is_array($game), 'players' => (int)($game['playing'] ?? 0), 'universe_id' => $universeId], JSON_UNESCAPED_SLASHES);
