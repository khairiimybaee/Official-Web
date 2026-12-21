<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
require_login();
if (!in_array(($_SESSION['role'] ?? ''), ['admin', 'moderator'], true)) { http_response_code(403); exit('Khusus admin/moderator.'); }
$month = month_key($_GET['month'] ?? null);
$pdo = db();
$perPage = 10;
$page = max(1, (int) ($_GET['page'] ?? 1));
$countStmt = $pdo->prepare('SELECT COUNT(*) FROM attendance WHERE substr(attendance_date, 1, 7) = ?');
$countStmt->execute([$month]);
$totalRows = (int) $countStmt->fetchColumn();
$totalPages = max(1, (int) ceil($totalRows / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;
$stmt = $pdo->prepare('SELECT a.*, p.display_name FROM attendance a JOIN personnel p ON p.id = a.personnel_id WHERE substr(a.attendance_date, 1, 7) = ? ORDER BY CAST(a.member_number AS UNSIGNED), a.member_number, a.attendance_date DESC, a.submitted_at DESC LIMIT ' . $perPage . ' OFFSET ' . $offset);
$stmt->execute([$month]);
$results = $stmt->fetchAll();
?>
<link rel="stylesheet" href="admin-mobile.css?v=7"><script src="admin-mobile.js?v=7" defer></script>
<style>
.preview-modal{display:none;position:fixed;inset:0;z-index:9999;align-items:center;justify-content:center;padding:24px;background:rgba(0,0,0,.82)}
.preview-modal.open{display:flex}.preview-box{position:relative;max-width:min(900px,94vw);max-height:90vh;padding:12px;background:#101810;border:1px solid #f1d27a88;box-shadow:0 20px 80px #000}.preview-box img{display:block;max-width:100%;max-height:82vh;object-fit:contain}.preview-close{position:absolute;right:8px;top:8px;width:34px;height:34px;border:0;background:#f1d27a;color:#111;font-size:22px;font-weight:800;cursor:pointer}.preview-button{border:0;background:transparent;color:#b9f2cd;text-decoration:underline;font:inherit;font-weight:800;cursor:pointer;padding:0}
</style>
<script>
window.addEventListener('DOMContentLoaded',function(){
  var modal=document.createElement('div');modal.className='preview-modal';modal.innerHTML='<div class="preview-box"><button class="preview-close" type="button" aria-label="Tutup">×</button><img alt="Preview screenshot absensi"></div>';document.body.appendChild(modal);
  var image=modal.querySelector('img');
  document.querySelectorAll('a.photo').forEach(function(link){var button=document.createElement('button');button.type='button';button.className='preview-button';button.textContent='Lihat Foto';button.addEventListener('click',function(){image.src=link.href;modal.classList.add('open');});link.replaceWith(button);});
  function close(){modal.classList.remove('open');image.removeAttribute('src');} modal.querySelector('.preview-close').addEventListener('click',close);modal.addEventListener('click',function(event){if(event.target===modal)close();});document.addEventListener('keydown',function(event){if(event.key==='Escape')close();});
});
</script>
<style>
.pagination{display:flex;justify-content:center;align-items:center;gap:7px;flex-wrap:wrap;margin-top:22px}.pagination a,.pagination span{min-width:34px;padding:9px 11px;text-align:center;border:1px solid #f1d27a55;color:#f1d27a;text-decoration:none;background:#0b120d}.pagination a:hover,.pagination .current{background:#f1d27a;color:#111;font-weight:800}.pagination .disabled{opacity:.4;pointer-events:none}
</style>
<script>
window.addEventListener('DOMContentLoaded',function(){var totalPages=<?= $totalPages ?>,currentPage=<?= $page ?>,month=<?= json_encode($month) ?>;if(totalPages<=1)return;var box=document.createElement('div');box.className='pagination';function add(label,page,disabled,current){var el=document.createElement(disabled?'span':'a');el.textContent=label;if(current)el.className='current';if(disabled)el.className='disabled';if(!disabled)el.href='attendance-results.php?month='+encodeURIComponent(month)+'&page='+page;box.appendChild(el);}add('‹',currentPage-1,currentPage===1,false);for(var i=1;i<=totalPages;i++)add(String(i),i,false,i===currentPage);add('›',currentPage+1,currentPage===totalPages,false);document.querySelector('.table-wrap').after(box);});
</script>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Hasil Absensi | KEMENHAN</title><style>
:root{--panel:#101810e8;--gold:#f1d27a;--muted:#aab2a2;--line:#f1d27a33}*{box-sizing:border-box}body{margin:0;color:#fff8df;font-family:Arial,sans-serif;background:linear-gradient(#071008dd,#071008f2),url('government-background.png') center/cover fixed}.top{display:flex;justify-content:space-between;align-items:center;padding:18px 5vw;background:#0b110df0;border-bottom:1px solid var(--line)}.top nav{display:flex;gap:16px;align-items:center}.top a{color:var(--gold);text-decoration:none}.wrap{width:min(1450px,92vw);margin:40px auto}.panel{background:var(--panel);border:1px solid var(--line);padding:26px;box-shadow:0 18px 55px #0006}.toolbar{display:flex;justify-content:space-between;align-items:end;gap:14px;margin-bottom:22px}.eyebrow{color:var(--gold);font-size:11px;letter-spacing:3px;text-transform:uppercase}.panel h1{margin:8px 0 0}.toolbar form{display:flex;gap:8px}.toolbar input{padding:10px;background:#0b120d;border:1px solid var(--line);color:#fff}.toolbar button{padding:10px 13px;background:#f1d27a;border:0;color:#111;font-weight:800}.table-wrap{overflow:auto}table{width:100%;border-collapse:collapse;font-size:13px}th,td{padding:12px 10px;border-bottom:1px solid #ffffff16;text-align:left;white-space:nowrap}th{color:var(--gold);background:#1c2920}.photo{color:#b9f2cd;text-decoration:none;font-weight:800}.empty{text-align:center;color:var(--muted);padding:30px}@media(max-width:800px){.top{display:block}.top nav{margin-top:12px}.toolbar{display:block}.toolbar form{margin-top:15px}}
</style></head><body><header class="top"><strong style="color:var(--gold);letter-spacing:2px">KEMENHAN / HASIL ABSENSI</strong><nav><a href="attendance.php">Absensi</a><a href="attendance-results.php">Hasil Absensi</a><a href="members.php">Data Anggota</a><a href="settings.php">Pengaturan Jam</a><a href="logout.php">Keluar</a></nav></header><main class="wrap"><section class="panel"><div class="toolbar"><div><div class="eyebrow">Data Pengiriman</div><h1>Hasil Absensi <?= e(date('F Y', strtotime($month . '-01'))) ?></h1></div><form method="get"><input type="month" name="month" value="<?= e($month) ?>"><button type="submit">Tampilkan</button></form></div><div class="table-wrap"><table><thead><tr><th>No. Anggota</th><th>Nama</th><th>Roblox</th><th>Discord</th><th>Jabatan</th><th>Divisi</th><th>Tanggal</th><th>Waktu WIB</th><th>Screenshot</th></tr></thead><tbody><?php if (!$results): ?><tr><td class="empty" colspan="9">Belum ada hasil absensi pada bulan ini.</td></tr><?php endif; ?><?php foreach ($results as $row): ?><tr><td><?= e($row['member_number']) ?></td><td><?= e($row['display_name']) ?></td><td><?= e($row['roblox_username']) ?></td><td><?= e($row['discord_username']) ?></td><td><?= e($row['position']) ?></td><td><?= e($row['division']) ?></td><td><?= e($row['attendance_date']) ?></td><td><?= e(date('H:i:s', strtotime($row['submitted_at']))) ?></td><td><?php if ($row['screenshot_path']): ?><a class="photo" href="attendance-photo.php?id=<?= (int) $row['id'] ?>" target="_blank">Lihat Foto</a><?php else: ?>Tidak ada<?php endif; ?></td></tr><?php endforeach; ?></tbody></table></div></section></main></body></html>
