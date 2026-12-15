<?php // Jalankan sekali setelah import database.sql untuk membuat akun admin (admin / admin123)
require 'config/config.php';$r=new AkunRepository();
if(!$r->cari('admin')){$r->simpan('Administrator','admin','admin123','admin');echo "Admin dibuat: admin / admin123. Hapus file ini setelahnya.";}else echo "Admin sudah ada.";
