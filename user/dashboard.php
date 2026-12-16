<?php require '../config/config.php';require '../layout.php';
$u=AuthService::wajib('user');
$ruang=new RuanganRepository();$lap=new LaporanRepository();
if($_SERVER['REQUEST_METHOD']==='POST'){$lap->buat((int)$_POST['ruangan_id'],$u->getId(),trim($_POST['catatan']));header('Location: dashboard.php');exit;}
$data=$ruang->semua();$jml=0;
foreach($data as $r){
    if($r->isKosong()){ $jml++; }
}
head('Dashboard','../',$u);?>
<div class="card"><h2><?=$jml?> dari <?=count($data)?> ruangan kosong</h2>
<div class="grid"><?php foreach($data as $r)echo kartuRuangan($r);?></div></div>
<div class="card"><h3>Lihat ruangan kosong? Laporkan ke admin</h3>
<form method="post" class="inline"><select name="ruangan_id"><?php foreach($data as $r)echo "<option value='{$r->getId()}'>Ruang {$r->getNomor()}</option>";?></select>
<input name="catatan" placeholder="Catatan (opsional)"><button>Kirim laporan</button></form></div>
<div class="card"><h3>Laporan saya</h3><table><tr><th>Ruang</th><th>Status</th><th>Waktu</th></tr>
<?php $m=$lap->milikUser($u->getId());foreach($m as $l)echo barisLaporan($l);
if(!$m)echo "<tr><td colspan='3' class='mut'>Belum ada laporan. Kirim laporan pertama dari form di atas.</td></tr>";?></table></div>
<?php foot();
