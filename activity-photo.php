<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
require_login();
if (!in_array(($_SESSION['role'] ?? ''), ['admin','moderator'], true)) { http_response_code(403); exit('Akses ditolak.'); }
$id = (int) ($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT screenshot_path FROM activity_attendance WHERE id = ? LIMIT 1');
$stmt->execute([$id]); $row = $stmt->fetch();
$file = __DIR__ . DIRECTORY_SEPARATOR . 'activity-uploads' . DIRECTORY_SEPARATOR . basename((string) ($row['screenshot_path'] ?? ''));
if (!$row || !is_file($file)) { http_response_code(404); exit('Screenshot tidak ditemukan.'); }
$finfo = finfo_open(FILEINFO_MIME_TYPE); $mime = (string) finfo_file($finfo, $file); finfo_close($finfo);
if (!in_array($mime, ['image/jpeg','image/png','image/webp'], true)) { http_response_code(415); exit('Format tidak didukung.'); }
header('Content-Type: ' . $mime); header('X-Content-Type-Options: nosniff'); readfile($file);
