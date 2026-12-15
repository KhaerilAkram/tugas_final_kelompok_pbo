<?php
// ===== OBJEK RUANGAN (Anggota 1) =====

// ---- Interface 1: status ----
interface StatusInterface {
    public function getStatus();
    public function setStatus($status);
}

// ---- Interface 2: ketersediaan ----
interface KetersediaanInterface {
    public function isKosong();
}

// ---- Interface untuk repository ----
interface RuanganRepositoryInterface {
    public function semua();
    public function ubahStatus($id, $status);
}

// ---- Class Ruangan (enkapsulasi + 2 interface sekaligus) ----
class Ruangan implements StatusInterface, KetersediaanInterface {
    // private = tidak bisa diubah langsung dari luar class
    private $id;
    private $nomor;
    private $status;
    private $diperbarui;

    // Constructor: dijalankan saat membuat objek dengan "new Ruangan(...)"
    public function __construct($id, $nomor, $status, $diperbarui) {
        $this->id = $id;
        $this->nomor = $nomor;
        $this->status = $status;
        $this->diperbarui = $diperbarui;
    }

    // Getter: untuk membaca data
    public function getId() { return $this->id; }
    public function getNomor() { return $this->nomor; }
    public function getStatus() { return $this->status; }
    public function getDiperbarui() { return $this->diperbarui; }

    // Setter: untuk mengubah data, dengan pengecekan
    public function setStatus($status) {
        if ($status != 'kosong' && $status != 'terisi') {
            throw new Exception("Status harus kosong atau terisi");
        }
        $this->status = $status;
    }

    public function isKosong() {
        return $this->status == 'kosong';
    }
}

// ---- Repository: mengambil dan mengubah data ruangan di database ----
class RuanganRepository implements RuanganRepositoryInterface {
    public function semua() {
        $hasil = Database::conn()->query("SELECT * FROM ruangan ORDER BY nomor");
        $daftar = array();
        foreach ($hasil->fetchAll() as $baris) {
            $daftar[] = new Ruangan($baris['id'], $baris['nomor'], $baris['status'], $baris['diperbarui']);
        }
        return $daftar;
    }

    public function ubahStatus($id, $status) {
        $sql = Database::conn()->prepare("UPDATE ruangan SET status = ? WHERE id = ?");
        $sql->execute(array($status, $id));
    }
}