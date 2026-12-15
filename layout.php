<?php
// Fungsi bantu tampilan (LP2: fungsi)
function tanggalIndo(string $t):string{return date("d-m-Y H:i",strtotime($t));}
function badge(string $s):string{return "<span class='badge $s'>".ucfirst($s)."</span>";}
function head($t,$base='',$a=null){
echo "<!DOCTYPE html><html lang='id'><head><meta charset='utf-8'><meta name='viewport' content='width=device-width,initial-scale=1'><title>$t - KelasKu</title>
<link rel='preconnect' href='https://fonts.googleapis.com'><link href='https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=DM+Sans:wght@400;500;700&display=swap' rel='stylesheet'>
<style>
:root{--ink:#10243e;--mut:#5b6b80;--bg:#edf1f6;--card:#fff;--line:#d9e1ea;--brand:#1f4fd8;--ok:#15803d;--okbg:#e8f7ee;--no:#c2410c;--nobg:#f3f4f6;--red:#b91c1c}
*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--ink);font:16px/1.6 'DM Sans',system-ui,sans-serif}
h1,h2,h3{font-family:'Bricolage Grotesque','DM Sans',sans-serif;line-height:1.15;margin:0 0 .5em}
.bar{background:var(--ink);color:#fff;padding:12px 20px;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
.bar a{color:#cfe0ff}.brand{font:800 20px 'Bricolage Grotesque',sans-serif;color:#fff!important;text-decoration:none}
.wrap{max-width:900px;margin:0 auto;padding:28px 18px 60px}
.card{background:var(--card);border:1px solid var(--line);border-radius:14px;padding:22px;margin-bottom:22px}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:14px}
.door{position:relative;border:2px solid var(--line);border-radius:10px;padding:16px 14px 12px;background:var(--nobg);text-align:center}
.door.kosong{background:var(--okbg);border-color:#86d3a3}
.door .lamp{width:12px;height:12px;border-radius:50%;background:var(--no);position:absolute;top:10px;right:10px}
.door.kosong .lamp{background:var(--ok);box-shadow:0 0 0 4px #bfe9cf}
.door .no{display:block;font:800 40px 'Bricolage Grotesque',sans-serif;letter-spacing:1px}
.door .st{font-weight:700;color:var(--no)}.door.kosong .st{color:var(--ok)}.door small{display:block;color:var(--mut);margin-top:4px}
.badge{padding:2px 10px;border-radius:99px;font-size:14px;font-weight:700}
.badge.kosong,.badge.disetujui{background:var(--okbg);color:var(--ok)}.badge.terisi,.badge.ditolak{background:#fde8e1;color:var(--no)}.badge.menunggu{background:#fff4d6;color:#8a5a00}
table{width:100%;border-collapse:collapse}th{text-align:left;color:var(--mut);font-weight:500;font-size:14px}td,th{padding:10px 8px;border-bottom:1px solid var(--line)}
label{display:block;font-weight:500;margin-top:12px}input,select{width:100%;padding:11px 12px;margin-top:4px;border:1px solid var(--line);border-radius:8px;font:inherit;background:#fff}
input:focus,select:focus,.btn:focus-visible{outline:3px solid #9db8ff;border-color:var(--brand)}
.btn,button{display:inline-block;background:var(--brand);color:#fff;border:0;border-radius:8px;padding:10px 18px;font:700 15px 'DM Sans',sans-serif;cursor:pointer;text-decoration:none}
.btn.alt{background:#fff;color:var(--brand);border:2px solid var(--brand)}button.red{background:var(--red)}button.sm{padding:6px 12px}
.inline{display:flex;gap:8px;flex-wrap:wrap}.inline input,.inline select{width:auto;flex:1;min-width:140px}
.e{background:#fde8e1;color:var(--no);padding:10px 14px;border-radius:8px}.ok{background:var(--okbg);color:var(--ok);padding:10px 14px;border-radius:8px}
.narrow{max-width:420px;margin:30px auto}.mut{color:var(--mut)}.hero h1{font-size:clamp(30px,6vw,48px);max-width:16ch}.row{display:flex;gap:12px;flex-wrap:wrap;margin:18px 0}
@media(max-width:520px){td,th{padding:8px 4px;font-size:14px}}
</style></head><body><div class='bar'><a class='brand' href='{$base}index.php'>KelasKu</a>";
if($a)echo "<span>".htmlspecialchars($a->getInfo())." &nbsp; <a href='{$base}logout.php'>Keluar</a></span>";
echo "</div><div class='wrap'>";}
// Fungsi untuk menampilkan data (HTML dipisah dari class Ruangan dan Laporan)
function kartuRuangan(Ruangan $r):string{
    $k=$r->getStatus();
    return "<div class='door $k'><span class='lamp'></span><span class='no'>".htmlspecialchars($r->getNomor())."</span><span class='st'>".ucfirst($k)."</span><small>".tanggalIndo($r->getDiperbarui())."</small></div>";
}
function barisLaporan(Laporan $l):string{
    return "<tr><td>".htmlspecialchars($l->getRuangan()->getNomor())."</td><td>".badge($l->getStatus())."</td><td>".tanggalIndo($l->getDibuat())."</td></tr>";
}
function foot(){echo "</div></body></html>";}
