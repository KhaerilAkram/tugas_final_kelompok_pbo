<?php require 'config/config.php';require 'layout.php';
$as='user';
if(isset($_GET['as']) && $_GET['as']=='admin'){ $as='admin'; }
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $auth=new AuthService(new AkunRepository());
    $a=$auth->login(trim($_POST['username']),$_POST['password'],$as);
    if($a){header("Location: ".$a->getHalamanUtama());exit;}
    $err='Username atau password salah, atau akun ini bukan akun '.$as.'.';
}
head("Login $as");?>
<div class="card narrow"><h2>Masuk sebagai <?=$as=='admin'?'admin':'mahasiswa'?></h2>
<?php if($err)echo "<p class='e'>$err</p>";?>
<form method="post"><label>Username<input name="username" required autofocus></label>
<label>Password<input type="password" name="password" required></label><p><button>Masuk</button></p></form>
<?php if($as==='user')echo "<p class='mut'>Belum punya akun? <a href='register.php'>Daftar sekarang</a></p>";?>
<a href="index.php">Kembali ke beranda</a></div><?php foot();
