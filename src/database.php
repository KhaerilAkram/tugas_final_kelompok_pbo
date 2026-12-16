<?php
// Class untuk koneksi ke database MySQL
class Database {
    private static $koneksi = null;

    public static function conn() {
        // Kalau koneksi belum dibuat, buat dulu. Kalau sudah, pakai yang lama.
        if (self::$koneksi == null) {
            self::$koneksi = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
            self::$koneksi->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            self::$koneksi->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        }
        return self::$koneksi;
    }
}
