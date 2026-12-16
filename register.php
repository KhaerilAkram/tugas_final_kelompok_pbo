<?php require 'config/config.php';require 'layout.php';$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $ok=(new AuthService(new AkunRepository()))->daftar(trim($_POST['nama']),trim($_POST['username']),$_POST['password']);
    $msg=$ok?"<p class='ok'>Akun dibuat. <a href='login.php?as=user'>Masuk sekarang</a></p>":"<p class='e'>Username sudah dipakai. Coba username lain.</p>";
}
head('Daftar');?>
<div class="card narrow"><h2>Buat akun mahasiswa</h2><?=$msg?>
<form method="post"><label>Nama lengkap<input name="nama" required></label><label>Username<input name="username" required></label>
<label>Password<input type="password" name="password" required></label><p><button>Buat akun</button></p></form>
<a href="index.php">Kembali ke beranda</a></div><?php foot();
