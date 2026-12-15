<?php
// ===== OBJEK LAPORAN (Anggota 3) =====

// ---- Interface repository laporan ----
interface LaporanRepositoryInterface {
    public function buat($ruanganId, $userId, $catatan);
    public function menunggu();
    public function milikUser($userId);
    public function ubahStatus($id, $status);
}

// ---- Class Laporan ----
// ASOSIASI: satu Laporan punya satu objek Ruangan dan satu objek Akun (pelapor)
class Laporan implements StatusInterface {
    private $id;
    private $ruangan;    // berisi objek Ruangan
    private $pelapor;    // berisi objek Akun
    private $catatan;
    private $status;
    private $dibuat;

    public function __construct($id, Ruangan $ruangan, Akun $pelapor, $catatan, $status, $dibuat) {
        $this->id = $id;
        $this->ruangan = $ruangan;
        $this->pelapor = $pelapor;
        $this->catatan = $catatan;
        $this->status = $status;
        $this->dibuat = $dibuat;
    }

    public function getId() { return $this->id; }
    public function getRuangan() { return $this->ruangan; }
    public function getPelapor() { return $this->pelapor; }
    public function getCatatan() { return $this->catatan; }
    public function getStatus() { return $this->status; }
    public function getDibuat() { return $this->dibuat; }

    public function setStatus($status) {
        if ($status != 'menunggu' && $status != 'disetujui' && $status != 'ditolak') {
            throw new Exception("Status laporan tidak valid");
        }
        $this->status = $status;
    }
}

// ---- Repository laporan ----
class LaporanRepository implements LaporanRepositoryInterface {
    // Query dasar: menggabungkan tabel laporan, ruangan, dan akun
    private $sqlDasar = "SELECT l.id AS lid, l.catatan, l.status AS lstatus, l.dibuat,
        r.id AS rid, r.nomor, r.status AS rstatus, r.diperbarui,
        a.id AS aid, a.nama, a.username, a.role
        FROM laporan l
        JOIN ruangan r ON r.id = l.ruangan_id
        JOIN akun a ON a.id = l.user_id";

    public function buat($ruanganId, $userId, $catatan) {
        $sql = Database::conn()->prepare("INSERT INTO laporan(ruangan_id, user_id, catatan) VALUES(?,?,?)");
        $sql->execute(array($ruanganId, $userId, $catatan));
    }

    // Mengubah satu baris data database menjadi objek Laporan
    private function jadikanObjek($baris) {
        $ruangan = new Ruangan($baris['rid'], $baris['nomor'], $baris['rstatus'], $baris['diperbarui']);
        $pelapor = AuthService::buat($baris['aid'], $baris['nama'], $baris['username'], $baris['role']);
        return new Laporan($baris['lid'], $ruangan, $pelapor, (string)$baris['catatan'], $baris['lstatus'], $baris['dibuat']);
    }

    // Laporan yang menunggu konfirmasi admin
    public function menunggu() {
        $hasil = Database::conn()->query($this->sqlDasar . " WHERE l.status = 'menunggu' ORDER BY l.dibuat");
        $daftar = array();
        foreach ($hasil->fetchAll() as $baris) {
            $daftar[] = $this->jadikanObjek($baris);
        }
        return $daftar;
    }

    // Laporan milik satu mahasiswa
    public function milikUser($userId) {
        $sql = Database::conn()->prepare($this->sqlDasar . " WHERE l.user_id = ? ORDER BY l.dibuat DESC");
        $sql->execute(array($userId));
        $daftar = array();
        foreach ($sql->fetchAll() as $baris) {
            $daftar[] = $this->jadikanObjek($baris);
        }
        return $daftar;
    }

    // Mengubah status laporan, lalu mengembalikan id ruangannya
    public function ubahStatus($id, $status) {
        $db = Database::conn();
        $sql = $db->prepare("UPDATE laporan SET status = ? WHERE id = ?");
        $sql->execute(array($status, $id));

        $cari = $db->prepare("SELECT ruangan_id FROM laporan WHERE id = ?");
        $cari->execute(array($id));
        return $cari->fetchColumn();
    }
}