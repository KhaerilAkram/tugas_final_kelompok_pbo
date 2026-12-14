<?php
// Ubah sesuai database lokal Anda
const DB_HOST='localhost'; const DB_NAME='kelasku'; const DB_USER='root'; const DB_PASS='';
spl_autoload_register(fn($c)=>require __DIR__."/../src/$c.php");
session_start();