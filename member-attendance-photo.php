<?php
declare(strict_types=1);
require __DIR__ . '/config.php'; require_once __DIR__ . '/member-auth.php'; require_member_login();
$id=(int)($_GET['id']??0); $pdo=db(); $stmt=$pdo->prepare('SELECT a.screenshot_path FROM attendance a WHERE a.id=? AND a.personnel_id=? LIMIT 1'); $stmt->execute([$id,(int)$_SESSION['member_id']]); $row=$stmt->fetch();
if(!$row||$row['screenshot_path']===''){http_response_code(404);exit('Foto tidak ditemukan.');}$filename=basename((string)$row['screenshot_path']);$path=UPLOAD_DIR.DIRECTORY_SEPARATOR.$filename;if(!is_file($path)){http_response_code(404);exit('File foto tidak ditemukan.');}$finfo=finfo_open(FILEINFO_MIME_TYPE);$mime=(string)finfo_file($finfo,$path);finfo_close($finfo);if(!in_array($mime,['image/jpeg','image/png','image/webp'],true)){http_response_code(415);exit('Format foto tidak didukung.');}header('Content-Type: '.$mime);header('Content-Length: '.(string)filesize($path));header('X-Content-Type-Options: nosniff');readfile($path);
