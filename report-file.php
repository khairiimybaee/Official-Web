<?php
declare(strict_types=1);
require __DIR__ . '/config.php'; require_login();
if (($_SESSION['role'] ?? '') !== 'admin') { http_response_code(403); exit('Hanya admin.'); }
$pdo=db(); $pdo->exec('CREATE TABLE IF NOT EXISTS weekly_reports (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, user_id INT UNSIGNED NOT NULL, username VARCHAR(100) NOT NULL, original_name VARCHAR(255) NOT NULL, stored_name VARCHAR(255) NOT NULL, mime_type VARCHAR(120) NOT NULL, submitted_at VARCHAR(40) NOT NULL, INDEX (user_id), INDEX (submitted_at))');
$stmt=$pdo->prepare('SELECT * FROM weekly_reports WHERE id=? LIMIT 1'); $stmt->execute([(int)($_GET['id']??0)]); $report=$stmt->fetch();
if(!$report){http_response_code(404);exit('Laporan tidak ditemukan.');}
$path=PRIVATE_DIR . DIRECTORY_SEPARATOR . 'weekly-reports' . DIRECTORY_SEPARATOR . basename((string)$report['stored_name']);
if(!is_file($path)){http_response_code(404);exit('File laporan tidak ditemukan.');}
$ext=strtolower(pathinfo($path,PATHINFO_EXTENSION));
if($ext==='pdf'){header('Content-Type: application/pdf');header('Content-Disposition: inline; filename="'.basename((string)$report['original_name']).'"');readfile($path);exit;}
$html='';
if($ext==='docx' && class_exists('ZipArchive')){ $zip=new ZipArchive(); if($zip->open($path)===true){$xml=$zip->getFromName('word/document.xml')?:'';$zip->close();$html=nl2br(e(trim(preg_replace('/<w:br[^>]*\/>/','\n',strip_tags($xml)))));}}
if($html==='')$html='<p>Preview Word tidak tersedia di server ini. Gunakan tombol buka file untuk melihatnya di aplikasi Word.</p>';
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=e((string)$report['original_name'])?></title><style>body{margin:0;padding:32px;color:#182018;background:#eef4f7;font-family:Arial,sans-serif}.doc{max-width:900px;margin:auto;padding:36px;background:#fff;box-shadow:0 10px 30px #0002;line-height:1.7}.meta{color:#64726a;border-bottom:1px solid #ccd7dc;padding-bottom:14px;margin-bottom:24px}</style></head><body><article class="doc"><div class="meta"><strong><?=e((string)$report['original_name'])?></strong><br>Pengaju: <?=e((string)$report['username'])?></div><?=$html?></article></body></html>
