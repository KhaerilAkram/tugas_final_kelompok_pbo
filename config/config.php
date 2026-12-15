<?php
// Ubah sesuai database lokal Anda
const DB_HOST='localhost'; const DB_NAME='kelasku'; const DB_USER='root'; const DB_PASS='';
// Memuat semua class (urutan penting: Ruangan dulu karena dipakai Laporan)
require __DIR__.'/../src/Database.php';
require __DIR__.'/../src/Ruangan.php';
require __DIR__.'/../src/Akun.php';
require __DIR__.'/../src/Laporan.php';
session_start();