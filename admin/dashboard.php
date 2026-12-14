<?php require '../config/config.php';require '../layout.php';
$a=AuthService::wajib('admin');
$ruang=new RuanganRepository();$lap=new LaporanRepository();
if($_SERVER['REQUEST_METHOD']==='POST'){
    if(isset($_POST['laporan_id'])){ // konfirmasi laporan
        $st=$_POST['aksi']==='setuju'?'disetujui':'ditolak';
        $rid=$lap->ubahStatus((int)$_POST['laporan_id'],$st);
        if($st==='disetujui'&&$rid)$ruang->ubahStatus($rid,'kosong');
    }else $ruang->ubahStatus((int)$_POST['ruangan_id'],$_POST['status']); // ubah manual
    header('Location: dashboard.php');exit;
}
head('Dashboard Admin','../',$a);$m=$lap->menunggu();?>
<div class="card"><h2>Laporan menunggu konfirmasi</h2><table><tr><th>Ruang</th><th>Pelapor</th><th>Catatan</th><th>Aksi</th></tr>
<?php foreach($m as $l):?><tr><td><b><?=$l->getRuangan()->getNomor()?></b></td><td><?=htmlspecialchars($l->getPelapor()->getNama())?></td><td><?=htmlspecialchars($l->getCatatan())?></td>
<td><form method="post" class="inline"><input type="hidden" name="laporan_id" value="<?=$l->getId()?>"><button class="sm" name="aksi" value="setuju">Setujui</button><button class="sm red" name="aksi" value="tolak">Tolak</button></form></td></tr><?php endforeach;
if(!$m)echo "<tr><td colspan='4' class='mut'>Tidak ada laporan baru.</td></tr>";?></table></div>
<div class="card"><h2>Kelola status ruangan</h2><table><tr><th>Ruang</th><th>Status</th><th>Ubah</th></tr>
<?php foreach($ruang->semua() as $r):$n=$r->isKosong()?'terisi':'kosong';?><tr><td><b><?=$r->getNomor()?></b></td><td><?=badge($r->getStatus())?></td>
<td><form method="post"><input type="hidden" name="ruangan_id" value="<?=$r->getId()?>"><input type="hidden" name="status" value="<?=$n?>"><button class="sm">Jadikan <?=$n?></button></form></td></tr><?php endforeach;?></table></div>
<?php foot();
