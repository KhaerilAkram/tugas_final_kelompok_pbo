<?php require 'config/config.php';require 'layout.php';
if($a=AuthService::akun()){header("Location: ".$a->getHalamanUtama());exit;}
$ruang=array();
try{
    $repo=new RuanganRepository();
    $ruang=$repo->semua();
}catch(Exception $e){
    // database belum siap, kartu ruangan tidak ditampilkan
}
head('Beranda');?>
<div class="hero">
<h1>Temukan kelas kosong di Gedung A.</h1>
<p class="mut">Cek ruang 201 sampai 210 sebelum naik tangga. Admin memastikan setiap status.</p>
<div class="row"><a class="btn" href="login.php?as=user">Masuk sebagai mahasiswa</a><a class="btn alt" href="login.php?as=admin">Masuk sebagai admin</a></div>
</div>
<?php if($ruang):?><div class="card"><h3>Kondisi sekarang</h3><div class="grid"><?php foreach($ruang as $r)echo kartuRuangan($r);?></div></div><?php endif;
foot();
