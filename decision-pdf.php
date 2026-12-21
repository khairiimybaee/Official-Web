<?php
declare(strict_types=1);
require __DIR__ . '/config.php';
require_login();
if (!in_array((string)($_SESSION['role'] ?? ''), ['admin', 'moderator'], true)) { http_response_code(403); exit('Khusus admin/moderator.'); }
$d = $_SESSION['decision_draft'] ?? [];
if (!is_array($d) || !$d) redirect('decision-form.php');
function dv(string $key): string { return nl2br(e(trim((string)($GLOBALS['d'][$key] ?? '-')))); }
function ddate(): string { $raw=(string)($GLOBALS['d']['date']??''); return $raw ? date('d F Y', strtotime($raw)) : '-'; }
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Surat Keputusan <?=e((string)$d['sk_number'])?></title>
<style>
@page{size:A4;margin:0}*{box-sizing:border-box}body{margin:0;background:#252b28;color:#151515;font-family:Georgia,'Times New Roman',serif}.actions{display:flex;gap:10px;justify-content:center;padding:16px;background:#0d1911}.actions button,.actions a{padding:11px 18px;background:#f1d27a;color:#111;text-decoration:none;border:0;font-weight:800;cursor:pointer}.paper{position:relative;isolation:isolate;width:210mm;min-height:297mm;margin:25px auto;padding:25mm 20mm 22mm;background:#fffdf5;border:14px solid #741216;outline:3px solid #c99d3e;outline-offset:-19px;box-shadow:inset 0 0 0 3px #c99d3e,inset 0 0 0 9px #fffdf5,0 8px 30px #0008}.paper:before,.paper:after{content:'';position:absolute;width:56px;height:56px;border:4px solid #c99d3e;z-index:2}.paper:before{top:13px;left:13px;border-right:0;border-bottom:0}.paper:after{bottom:13px;right:13px;border-left:0;border-top:0}.watermark{position:absolute;z-index:-1;top:47%;left:50%;width:290px;height:290px;object-fit:contain;transform:translate(-50%,-50%);opacity:.07;filter:grayscale(1)}.head{text-align:center;border-bottom:3px double #bd8c35;padding-bottom:16px}.head img{width:104px;height:104px;object-fit:contain;margin-bottom:5px}.head h1{font-size:20px;margin:4px 0 2px;letter-spacing:.2px}.head h2{font-size:18px;margin:0}.head h3{font-size:16px;margin:19px 0 0}.number{text-align:center;font-weight:700;letter-spacing:.4px;font-size:14px;margin:12px 0 24px}.title{text-align:center;font-weight:bold;font-size:16px;line-height:1.4;margin-bottom:30px}.row{display:grid;grid-template-columns:105px 20px 1fr;gap:5px;margin:10px 0;line-height:1.4;font-size:14px}.row b{font-weight:700}.decision{text-transform:uppercase;font-weight:bold}.date{margin-top:24px;font-size:14px;line-height:1.55}.signs{display:grid;grid-template-columns:1fr 1fr;gap:30px;margin-top:38px;text-align:center;font-size:14px;font-weight:bold}.signature{font-family:'Brush Script MT','Segoe Script',cursive;font-size:40px;font-weight:normal;margin:17px 0 0}.signs small{display:block;font-family:Georgia,serif;font-size:12px;font-weight:normal;margin-top:3px}@media(max-width:800px){.paper{width:100%;min-height:auto;margin:0;padding:22mm 14mm 18mm;border-width:8px}.paper:before,.paper:after{display:none}.watermark{width:210px;height:210px}.head img{width:82px;height:82px}.head h1{font-size:16px}.head h2{font-size:14px}.head h3{font-size:14px}.row{grid-template-columns:88px 15px 1fr;font-size:12px}.title{font-size:14px}.signs{gap:10px}.signature{font-size:28px}}@media print{body{background:#fff}.actions{display:none}.paper{margin:0;box-shadow:none;-webkit-print-color-adjust:exact;print-color-adjust:exact}}
</style>
</head>
<body>
<div class="actions"><button type="button" onclick="window.print()">Cetak / Simpan PDF</button><a href="decision-form.php">Edit SK</a><a href="dashboard.php">Dashboard</a></div>
<main class="paper">
<div class="corner corner-tl"></div><div class="corner corner-tr"></div><div class="corner corner-bl"></div><div class="corner corner-br"></div><div class="frame-lines" aria-hidden="true"></div>
<img class="watermark" src="KEMENHAN-SK.png" alt="">
<header class="head"><div class="header-rule"><span></span><img src="KEMENHAN-SK.png" alt="Logo Kementerian Pertahanan"><span></span></div><h1>KEMENTERIAN PERTAHANAN</h1><h2>ABDI NEGARA SIMULATOR (ANS)</h2><h3>SURAT KEPUTUSAN MENTERI PERTAHANAN</h3></header>
<div class="number">NOMOR: <?=dv('sk_number')?></div>
<div class="title">TENTANG<br><?=dv('about')?></div>
<div class="preamble">MENTERI PERTAHANAN ABDI NEGARA SIMULATOR,</div>
<div class="row"><b>Menimbang</b><span>:</span><div><?=dv('considering')?></div></div>
<div class="row"><b>Mengingat</b><span>:</span><div><?=dv('remembering')?></div></div>
<div class="memutuskan">MEMUTUSKAN:</div>
<div class="row decision"><b>Menetapkan</b><span>:</span><div><?=dv('establishing')?></div></div>
<div class="row"><b>KESATU</b><span>:</span><div><?=dv('first')?></div></div>
<div class="row"><b>KEDUA</b><span>:</span><div><?=dv('second')?></div></div>
<div class="row"><b>KETIGA</b><span>:</span><div><?=dv('third')?></div></div>
<div class="date">Ditetapkan di : <?=dv('place')?><br>Pada Tanggal : <?=ddate()?></div>
<div class="signs"><div>MENTERI PERTAHANAN<div class="signature"><?=dv('menhan')?></div><small><?=dv('menhan')?></small></div><div>WAKIL MENTERI PERTAHANAN<div class="signature"><?=dv('wamenhan')?></div><small><?=dv('wamenhan')?></small></div></div>
</main>
</body>
<style>
.paper{padding-top:24mm;padding-bottom:20mm;border-width:16px;outline-width:4px;outline-offset:-22px;box-shadow:inset 0 0 0 3px #d0a13f,inset 0 0 0 9px #fffdf5,0 8px 30px #0008}
.paper:before,.paper:after{width:65px;height:65px;border-width:5px}
.watermark{width:330px;height:330px;opacity:.075}
.head{border-bottom:4px double #b9852c}.head img{width:132px;height:132px}.head h1{font-size:20px}.head h2{font-size:18px}.head h3{font-size:16px}
@media(max-width:800px){.paper{padding-top:21mm;padding-bottom:17mm;border-width:8px}.watermark{width:220px;height:220px}.head img{width:92px;height:92px}}
</style>
<style>
/* Border sertifikat marun-emas dengan aksen diagonal di empat sudut */
.paper{border:18px solid #741216;outline:0;box-shadow:inset 0 0 0 3px #d0a13f,inset 0 0 0 8px #fffdf5,inset 0 0 0 10px #d0a13f,inset 0 0 0 13px #fffdf5,0 8px 30px #0008}
.paper:before,.paper:after{width:74px;height:74px;border:0;z-index:2}
.paper:before{top:0;left:0;background:linear-gradient(135deg,#741216 0 42%,transparent 43%),linear-gradient(135deg,transparent 0 53%,#d0a13f 54% 58%,transparent 59%)}
.paper:after{right:0;bottom:0;background:linear-gradient(315deg,#741216 0 42%,transparent 43%),linear-gradient(315deg,transparent 0 53%,#d0a13f 54% 58%,transparent 59%)}
@media print{.paper{box-shadow:inset 0 0 0 3px #d0a13f,inset 0 0 0 8px #fffdf5,inset 0 0 0 10px #d0a13f,inset 0 0 0 13px #fffdf5;-webkit-print-color-adjust:exact;print-color-adjust:exact}}
</style>
<style>
.paper{border:0;outline:0;box-shadow:none;padding:25mm 22mm 21mm;background:#fffdf5;overflow:hidden}
.paper:before,.paper:after{display:none}
.corner{position:absolute;z-index:3;width:92px;height:92px;pointer-events:none}.corner-tl{top:0;left:0;background:linear-gradient(135deg,#741216 0 55%,transparent 56%)}.corner-tr{top:0;right:0;background:linear-gradient(225deg,#741216 0 55%,transparent 56%)}.corner-bl{bottom:0;left:0;background:linear-gradient(45deg,#741216 0 55%,transparent 56%)}.corner-br{right:0;bottom:0;background:linear-gradient(315deg,#741216 0 55%,transparent 56%)}
.corner:after{content:'';position:absolute;width:120px;height:3px;background:#c99d3e;box-shadow:0 7px 0 #c99d3e}.corner-tl:after{top:20px;left:12px;transform:rotate(-45deg);transform-origin:left}.corner-tr:after{top:20px;right:12px;transform:rotate(45deg);transform-origin:right}.corner-bl:after{bottom:20px;left:12px;transform:rotate(45deg);transform-origin:left}.corner-br:after{bottom:20px;right:12px;transform:rotate(-45deg);transform-origin:right}
.paper:after{content:'';display:block;position:absolute;z-index:2;inset:13px;border:2px solid #c99d3e;pointer-events:none}
.header-rule{display:grid;grid-template-columns:1fr auto 1fr;align-items:center;gap:16px;margin:0 -4mm 5px}.header-rule span{height:3px;background:#c99d3e;box-shadow:0 7px 0 #c99d3e}.header-rule img{width:115px;height:115px}.head img{width:115px;height:115px}.head{position:relative;z-index:4;border-bottom:0}.head h1{margin-top:2px}.watermark{z-index:1;width:330px;height:330px;opacity:.065}
@media(max-width:800px){.paper{padding:23mm 14mm 18mm}.corner{width:64px;height:64px}.corner:after{width:82px}.header-rule{gap:7px;margin-left:0;margin-right:0}.header-rule img{width:82px;height:82px}.head img{width:82px;height:82px}.paper:after{inset:8px}.watermark{width:220px;height:220px}}
</style>
<style>
/* Final certificate frame: every ornament stays inside the A4 sheet. */
.paper{overflow:hidden!important;border:0!important;background:#fffdf5!important;box-shadow:0 8px 30px #0008!important}
.paper:after{inset:12px!important;border:2px solid #c99d3e!important;box-shadow:inset 0 0 0 5px #fffdf5,inset 0 0 0 7px #c99d3e;z-index:2!important}
.corner{width:86px!important;height:86px!important;z-index:4!important;overflow:hidden}
.corner-tl{top:0!important;left:0!important;background:linear-gradient(135deg,#741216 0 58%,transparent 59%)!important}
.corner-tr{top:0!important;right:0!important;background:linear-gradient(225deg,#741216 0 58%,transparent 59%)!important}
.corner-bl{bottom:0!important;left:0!important;background:linear-gradient(45deg,#741216 0 58%,transparent 59%)!important}
.corner-br{right:0!important;bottom:0!important;background:linear-gradient(315deg,#741216 0 58%,transparent 59%)!important}
.corner:after{width:82px!important;height:2px!important;background:#c99d3e!important;box-shadow:0 6px 0 #c99d3e!important}
.corner-tl:after{top:17px!important;left:7px!important;transform:rotate(-45deg)!important}
.corner-tr:after{top:17px!important;right:7px!important;transform:rotate(45deg)!important}
.corner-bl:after{bottom:17px!important;left:7px!important;transform:rotate(45deg)!important}
.corner-br:after{bottom:17px!important;right:7px!important;transform:rotate(-45deg)!important}
.header-rule{margin:0 0 7px!important;gap:12px!important}.header-rule span{height:2px!important;box-shadow:0 6px 0 #c99d3e!important}.header-rule img{width:112px!important;height:112px!important}
@media(max-width:800px){.corner{width:62px!important;height:62px!important}.corner:after{width:58px!important}.paper:after{inset:8px!important}.header-rule{gap:6px!important}.header-rule img{width:82px!important;height:82px!important}}
</style>
<style>
/* Refined certificate frame: slim maroon edge, clipped corners, restrained watermark. */
.paper{border:10px solid #741216!important;outline:0!important;padding:25mm 22mm 21mm!important;background:#fffdf5!important;overflow:hidden!important;box-shadow:0 8px 30px #0008,inset 0 0 0 2px #d0a13f,inset 0 0 0 6px #fffdf5!important}
.paper:after{inset:13px!important;border:2px solid #c99d3e!important;box-shadow:inset 0 0 0 5px #fffdf5!important}
.corner{width:82px!important;height:82px!important;background:#741216!important;clip-path:polygon(0 0,100% 0,0 100%)!important}
.corner-tl{top:0!important;left:0!important}.corner-tr{top:0!important;right:0!important;transform:scaleX(-1)!important}.corner-bl{bottom:0!important;left:0!important;transform:scaleY(-1)!important}.corner-br{right:0!important;bottom:0!important;transform:scale(-1)!important}
.corner:after{width:68px!important;height:2px!important;background:#d0a13f!important;box-shadow:0 6px 0 #d0a13f!important}
.corner-tl:after{top:16px!important;left:8px!important;transform:rotate(-45deg)!important}.corner-tr:after{top:16px!important;left:8px!important;transform:rotate(-45deg)!important}.corner-bl:after{top:16px!important;left:8px!important;transform:rotate(-45deg)!important}.corner-br:after{top:16px!important;left:8px!important;transform:rotate(-45deg)!important}
.watermark{width:300px!important;height:300px!important;opacity:.035!important;filter:grayscale(1)!important}
.header-rule{margin:0 2mm 7px!important;gap:14px!important}.header-rule span{height:2px!important;background:#c99d3e!important;box-shadow:0 6px 0 #c99d3e!important}.header-rule img{width:108px!important;height:108px!important}
@media(max-width:800px){.paper{border-width:7px!important;padding:23mm 14mm 18mm!important}.paper:after{inset:8px!important}.corner{width:58px!important;height:58px!important}.corner:after{width:48px!important}.watermark{width:210px!important;height:210px!important}.header-rule{gap:6px!important;margin-left:0!important;margin-right:0!important}.header-rule img{width:80px!important;height:80px!important}}
</style>
<style>
/* Extra layered corner accents to match the reference certificate. */
.corner:before{content:'';position:absolute;top:26px;left:5px;width:78px;height:2px;background:#d0a13f;box-shadow:0 6px 0 #d0a13f;transform:rotate(-45deg);transform-origin:left center;z-index:5}
.corner:after{width:78px!important;height:2px!important;box-shadow:0 6px 0 #d0a13f,0 12px 0 #d0a13f!important}
.paper:after{inset:13px!important;border:2px solid #c99d3e!important;box-shadow:inset 0 0 0 5px #fffdf5,inset 0 0 0 7px #c99d3e!important}
@media(max-width:800px){.corner:before{width:52px;top:19px}.corner:after{width:52px!important;box-shadow:0 5px 0 #d0a13f,0 10px 0 #d0a13f!important}.paper:after{inset:8px!important}}
</style>
<style>
/* Remove the doubled inset square at the top-left corner. */
.paper:after{border:0!important;box-shadow:none!important;inset:0!important;display:none!important}
</style>
<style>
/* Reference-style ceremonial frame: broad diagonal maroon corners and layered gold rules. */
.paper{border:0!important;box-shadow:inset 0 0 0 2px #c99d3e,inset 0 0 0 8px #fffdf5,inset 0 0 0 10px #c99d3e,inset 0 0 0 13px #fffdf5,0 8px 30px #0008!important}
.corner{width:118px!important;height:118px!important;background:#741216!important;clip-path:polygon(0 0,100% 0,0 100%)!important;overflow:visible!important}
.corner-tl{top:0!important;left:0!important}.corner-tr{top:0!important;right:0!important;transform:scaleX(-1)!important}.corner-bl{bottom:0!important;left:0!important;transform:scaleY(-1)!important}.corner-br{right:0!important;bottom:0!important;transform:scale(-1)!important}
.corner:before{content:''!important;position:absolute!important;top:19px!important;left:7px!important;width:108px!important;height:3px!important;background:#d0a13f!important;box-shadow:0 8px 0 #d0a13f,0 16px 0 #d0a13f!important;transform:rotate(-45deg)!important;transform-origin:left center!important}
.corner:after{content:''!important;position:absolute!important;top:47px!important;left:7px!important;width:91px!important;height:3px!important;background:#d0a13f!important;box-shadow:0 8px 0 #d0a13f!important;transform:rotate(-45deg)!important;transform-origin:left center!important}
.paper:after{display:none!important}
@media(max-width:800px){.paper{box-shadow:inset 0 0 0 2px #c99d3e,inset 0 0 0 6px #fffdf5,inset 0 0 0 8px #c99d3e,0 5px 18px #0008!important}.corner{width:72px!important;height:72px!important}.corner:before{top:12px!important;width:66px!important;height:2px!important;box-shadow:0 5px 0 #d0a13f,0 10px 0 #d0a13f!important}.corner:after{top:28px!important;width:54px!important;height:2px!important;box-shadow:0 5px 0 #d0a13f!important}}
</style>
<style>
/* Inner content frame shown in the supplied reference. */
.paper:after{content:''!important;display:block!important;position:absolute!important;inset:29px!important;border:2px solid #c99d3e!important;box-shadow:inset 0 0 0 5px #fffdf5!important;pointer-events:none!important;z-index:2!important}
.head,.row,.title,.number,.date,.signs{position:relative;z-index:4}
@media(max-width:800px){.paper:after{inset:18px!important;border-width:1.5px!important}.head,.row,.title,.number,.date,.signs{z-index:4}}
</style>
<style>
/* Clean reference layout: long continuous frames, no small square in the corner. */
.paper{box-shadow:inset 0 0 0 2px #c99d3e,inset 0 0 0 7px #fffdf5,inset 0 0 0 9px #c99d3e,inset 0 0 0 13px #fffdf5,inset 0 0 0 15px #c99d3e,0 8px 30px #0008!important}
.corner:before,.corner:after{display:none!important}
.paper:after{content:''!important;display:block!important;position:absolute!important;inset:30px!important;border:2px solid #c99d3e!important;box-shadow:inset 0 0 0 5px #fffdf5!important;pointer-events:none!important;z-index:2!important}
@media(max-width:800px){.paper{box-shadow:inset 0 0 0 2px #c99d3e,inset 0 0 0 6px #fffdf5,inset 0 0 0 8px #c99d3e,inset 0 0 0 11px #fffdf5,0 5px 18px #0008!important}.paper:after{inset:18px!important}}
</style>
<style>
/* Final corner correction: diagonal gold stripes are clipped inside the maroon wedges. */
.paper:after{display:none!important}
.corner{width:118px!important;height:118px!important;clip-path:polygon(0 0,100% 0,0 100%)!important;background-color:#741216!important;background-image:linear-gradient(135deg,transparent 0 47%,#d0a13f 48% 50%,transparent 51% 55%,#d0a13f 56% 58%,transparent 59% 63%,#d0a13f 64% 66%,transparent 67%)!important}
.corner:before,.corner:after{display:none!important}
.corner-tl{top:0!important;left:0!important;transform:none!important}.corner-tr{top:0!important;right:0!important;transform:scaleX(-1)!important}.corner-bl{bottom:0!important;left:0!important;transform:scaleY(-1)!important}.corner-br{right:0!important;bottom:0!important;transform:scale(-1)!important}
@media(max-width:800px){.corner{width:72px!important;height:72px!important}}
</style>
<style>
/* Two precise diagonal gold lines inside every maroon corner. */
.corner{background:#741216!important;background-image:none!important;overflow:hidden!important}
.corner:before,.corner:after{content:''!important;display:block!important;position:absolute!important;left:-12px!important;width:142px!important;height:3px!important;background:#d0a13f!important;box-shadow:none!important;transform:rotate(-45deg)!important;transform-origin:left center!important;z-index:5!important}
.corner:before{top:83px!important}.corner:after{top:98px!important}
@media(max-width:800px){.corner:before,.corner:after{left:-9px!important;width:88px!important;height:2px!important}.corner:before{top:51px!important}.corner:after{top:61px!important}}
</style>
<style>
/* Long inner rules requested in the marked reference areas. */
.frame-lines{position:absolute;z-index:3;inset:26px;pointer-events:none;border:2px solid #c99d3e;box-shadow:inset 0 0 0 6px #fffdf5,inset 0 0 0 8px #c99d3e,inset 0 0 0 13px #fffdf5,inset 0 0 0 15px #c99d3e}
.paper:after{display:none!important}
@media(max-width:800px){.frame-lines{inset:16px;border-width:1.5px;box-shadow:inset 0 0 0 4px #fffdf5,inset 0 0 0 6px #c99d3e,inset 0 0 0 10px #fffdf5}}
</style>
<style>
/* Official seal between the two signature blocks. */
.signs{position:relative!important}
.signs:before{content:'';position:absolute;z-index:5;left:50%;top:18px;width:82px;height:82px;transform:translateX(-50%);background:url('KEMENHAN-SK.png') center/contain no-repeat;opacity:.9}
@media(max-width:800px){.signs:before{width:58px;height:58px;top:18px}}
</style>
<style>
.watermark{opacity:.10!important;filter:grayscale(.35)!important}
@media(max-width:800px){.watermark{opacity:.085!important}}
</style>
<style>
.header-rule img,.head img{width:132px!important;height:132px!important}
@media(max-width:800px){.header-rule img,.head img{width:96px!important;height:96px!important}}
</style>
<style>
.header-rule{margin-left:-7mm!important;margin-right:-7mm!important;gap:16px!important}
@media(max-width:800px){.header-rule{margin-left:-3mm!important;margin-right:-3mm!important;gap:7px!important}}
</style>
<style>
/* Styled official stamp between signatures. */
.signs:before{content:'';position:absolute;z-index:5;left:50%;top:7px;width:104px;height:104px;transform:translateX(-50%);border:3px double #9b7628;border-radius:50%;background:#fffdf5 url('KEMENHAN-SK.png') center/78% no-repeat;box-shadow:0 0 0 5px #fffdf5,0 0 0 7px #b38b32,0 2px 6px #0003;opacity:.96}
.signs:after{content:'COP RESMI • KEMENHAN ANS';position:absolute;z-index:6;left:50%;top:116px;transform:translateX(-50%);white-space:nowrap;font-family:Georgia,'Times New Roman',serif;font-size:7px;letter-spacing:.7px;color:#8f6d29;font-weight:700}
@media(max-width:800px){.signs:before{width:70px;height:70px;top:12px}.signs:after{top:87px;font-size:5px;letter-spacing:.4px}}
</style>
<style>
.signs:before{background-image:url('KEMENHAN-transparent.png')!important;background-size:78% auto!important;background-position:center!important;background-repeat:no-repeat!important}
</style>
<style>
/* Soft-fade gold rules above and beside the header seal. */
.header-rule{position:relative!important}
.header-rule:before{content:'';position:absolute;left:0;right:0;top:-18px;height:2px;background:linear-gradient(90deg,transparent 0%,#c99d3e 12%,#c99d3e 88%,transparent 100%);box-shadow:0 7px 0 rgba(201,157,62,.9);pointer-events:none}
.header-rule span{background:linear-gradient(90deg,transparent 0%,#c99d3e 12%,#c99d3e 88%,transparent 100%)!important;box-shadow:0 6px 0 rgba(201,157,62,.9)!important}
@media(max-width:800px){.header-rule:before{top:-12px}.header-rule span{box-shadow:0 5px 0 rgba(201,157,62,.9)!important}}
</style>
<style>
/* Plain centered KEMENHAN mark — no circular stamp frame or caption. */
.signs:before{width:96px!important;height:96px!important;top:12px!important;border:0!important;border-radius:0!important;background-color:transparent!important;background-image:url('KEMENHAN-transparent.png')!important;background-size:contain!important;background-position:center!important;background-repeat:no-repeat!important;box-shadow:none!important;opacity:.92!important}
.signs:after{display:none!important;content:none!important}
@media(max-width:800px){.signs:before{width:64px!important;height:64px!important;top:15px!important}}
</style>
<style>
/* Remove the upper rule; make both side rules fade at both ends. */
.header-rule:before{display:none!important;content:none!important}
.header-rule span{height:9px!important;background:linear-gradient(90deg,transparent 0%,#c99d3e 12%,#c99d3e 88%,transparent 100%) 0 0/100% 2px no-repeat,linear-gradient(90deg,transparent 0%,rgba(201,157,62,.9) 12%,rgba(201,157,62,.9) 88%,transparent 100%) 0 7px/100% 2px no-repeat!important;box-shadow:none!important}
@media(max-width:800px){.header-rule span{height:7px!important;background:linear-gradient(90deg,transparent 0%,#c99d3e 12%,#c99d3e 88%,transparent 100%) 0 0/100% 1.5px no-repeat,linear-gradient(90deg,transparent 0%,rgba(201,157,62,.9) 12%,rgba(201,157,62,.9) 88%,transparent 100%) 0 5px/100% 1.5px no-repeat!important}}
</style>
<style>
.header-rule span{background:linear-gradient(90deg,transparent 0%,transparent 22%,#c99d3e 40%,#c99d3e 60%,transparent 78%,transparent 100%) 0 0/100% 2px no-repeat,linear-gradient(90deg,transparent 0%,transparent 22%,rgba(201,157,62,.9) 40%,rgba(201,157,62,.9) 60%,transparent 78%,transparent 100%) 0 7px/100% 2px no-repeat!important}
@media(max-width:800px){.header-rule span{background:linear-gradient(90deg,transparent 0%,transparent 22%,#c99d3e 40%,#c99d3e 60%,transparent 78%,transparent 100%) 0 0/100% 1.5px no-repeat,linear-gradient(90deg,transparent 0%,transparent 22%,rgba(201,157,62,.9) 40%,rgba(201,157,62,.9) 60%,transparent 78%,transparent 100%) 0 5px/100% 1.5px no-repeat!important}}
</style>
<style>
.header-rule{margin-left:-18mm!important;margin-right:-18mm!important;gap:16px!important}
.header-rule span{background:linear-gradient(90deg,transparent 0%,transparent 8%,#c99d3e 18%,#c99d3e 82%,transparent 92%,transparent 100%) 0 0/100% 2px no-repeat,linear-gradient(90deg,transparent 0%,transparent 8%,rgba(201,157,62,.9) 18%,rgba(201,157,62,.9) 82%,transparent 92%,transparent 100%) 0 7px/100% 2px no-repeat!important}
@media(max-width:800px){.header-rule{margin-left:-5mm!important;margin-right:-5mm!important;gap:7px!important}.header-rule span{background:linear-gradient(90deg,transparent 0%,transparent 8%,#c99d3e 18%,#c99d3e 82%,transparent 92%,transparent 100%) 0 0/100% 1.5px no-repeat,linear-gradient(90deg,transparent 0%,transparent 8%,rgba(201,157,62,.9) 18%,rgba(201,157,62,.9) 82%,transparent 92%,transparent 100%) 0 5px/100% 1.5px no-repeat!important}}
</style>
<style>
.paper{padding-top:14mm!important}
@media(max-width:800px){.paper{padding-top:17mm!important}}
</style>
<style>
/* Formal decision text layout: aligned labels, clean wrapping, and readable paragraphs. */
.row{align-items:start!important;grid-template-columns:105px 18px minmax(0,1fr)!important;gap:4px!important;margin:8px 0!important;line-height:1.28!important}
.row>b,.row>span{line-height:1.28!important}
.row>div{min-width:0!important;line-height:1.28!important;text-align:justify!important;overflow-wrap:anywhere!important}
.row>div br{line-height:1.12!important}
.decision>div{text-align:justify!important}
.date{margin-top:20px!important}
@media(max-width:800px){.row{grid-template-columns:88px 14px minmax(0,1fr)!important;gap:3px!important;margin:7px 0!important;line-height:1.25!important}.row>div{line-height:1.25!important}.date{margin-top:16px!important}}
</style>
<style>
.memutuskan{text-align:center;font-weight:700;font-size:14px;margin:10px 0 6px;letter-spacing:.25px;position:relative;z-index:4}
@media(max-width:800px){.memutuskan{font-size:12px;margin:8px 0 5px}}
</style>
<style>
/* Formal side labels around the header emblem. */
.header-rule span{position:relative!important}
.header-rule span:first-child:after,.header-rule span:last-child:after{position:absolute;top:-21px;left:50%;transform:translateX(-50%);background:#fffdf5;padding:0 10px;color:#a77e27;font-family:Georgia,'Times New Roman',serif;font-size:11px;font-weight:700;letter-spacing:3px;white-space:nowrap}
.header-rule span:first-child:after{content:'ANS'}.header-rule span:last-child:after{content:'KEMENHAN'}
@media(max-width:800px){.header-rule span:first-child:after,.header-rule span:last-child:after{top:-16px;font-size:8px;letter-spacing:2px;padding:0 5px}}
</style>
<style>
.header-rule span:first-child:after,.header-rule span:last-child:after{top:-18px;font-size:8px;letter-spacing:2px;padding:0 7px;font-weight:700}
@media(max-width:800px){.header-rule span:first-child:after,.header-rule span:last-child:after{top:-14px;font-size:6px;letter-spacing:1px;padding:0 4px}}
</style>
<style>
.header-rule span{height:15px!important;background:linear-gradient(90deg,transparent 0%,#c99d3e 7%,#c99d3e 93%,transparent 100%) 0 4px/100% 2px no-repeat,linear-gradient(90deg,transparent 0%,rgba(201,157,62,.9) 7%,rgba(201,157,62,.9) 93%,transparent 100%) 0 11px/100% 2px no-repeat!important}
.header-rule span:first-child:after,.header-rule span:last-child:after{top:-17px!important;background:#fffdf5!important}
@media(max-width:800px){.header-rule span{height:11px!important;background:linear-gradient(90deg,transparent 0%,#c99d3e 7%,#c99d3e 93%,transparent 100%) 0 3px/100% 1.5px no-repeat,linear-gradient(90deg,transparent 0%,rgba(201,157,62,.9) 7%,rgba(201,157,62,.9) 93%,transparent 100%) 0 9px/100% 1.5px no-repeat!important}.header-rule span:first-child:after,.header-rule span:last-child:after{top:-14px!important}}
</style>
<style>
.header-rule span{height:20px!important;background:linear-gradient(90deg,transparent 0%,#c99d3e 7%,#c99d3e 93%,transparent 100%) 0 1px/100% 2px no-repeat,linear-gradient(90deg,transparent 0%,rgba(201,157,62,.9) 7%,rgba(201,157,62,.9) 93%,transparent 100%) 0 17px/100% 2px no-repeat!important}
.header-rule span:first-child:after,.header-rule span:last-child:after{top:5px!important;background:#fffdf5!important;line-height:9px!important}
@media(max-width:800px){.header-rule span{height:16px!important;background:linear-gradient(90deg,transparent 0%,#c99d3e 7%,#c99d3e 93%,transparent 100%) 0 1px/100% 1.5px no-repeat,linear-gradient(90deg,transparent 0%,rgba(201,157,62,.9) 7%,rgba(201,157,62,.9) 93%,transparent 100%) 0 14px/100% 1.5px no-repeat!important}.header-rule span:first-child:after,.header-rule span:last-child:after{top:4px!important;line-height:7px!important}}
</style>
<style>
.header-rule{margin-left:0!important;margin-right:0!important;gap:16px!important}
@media(max-width:800px){.header-rule{margin-left:0!important;margin-right:0!important;gap:7px!important}}
</style>
<style>
.title{max-width:150mm!important;margin-left:auto!important;margin-right:auto!important;overflow-wrap:anywhere!important;line-height:1.35!important}
@media(max-width:800px){.title{max-width:100%!important}}
</style>
<style>
.preamble{text-align:center;font-weight:700;font-size:14px;margin:18px 0 12px;position:relative;z-index:4}
@media(max-width:800px){.preamble{font-size:12px;margin:13px 0 9px}}
</style>
</html>
