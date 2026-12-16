<?php
// ===== OBJEK AKUN (Anggota 2) =====

// ---- Abstract class Akun (induk dari User dan Admin) ----
abstract class Akun {
    protected $id;        // protected = bisa dipakai class turunan
    protected $nama;
    protected $username;

    public function __construct($id, $nama, $username) {
        $this->id = $id;
        $this->nama = $nama;
        $this->username = $username;
    }

    public function getId() { return $this->id; }
    public function getNama() { return $this->nama; }
    public function getUsername() { return $this->username; }

    public function getInfo() {
        return $this->nama . " (@" . $this->username . ")";
    }

    // Method abstract: WAJIB diisi oleh class turunan
    abstract public function getRole();
    abstract public function getHalamanUtama();
}

// ---- Class User (turunan Akun) ----
class User extends Akun {
    // Override: mengganti isi method milik induk
    public function getInfo() {
        return "Mahasiswa: " . parent::getInfo();   // parent:: = memanggil method induk
    }
    public function getRole() { return 'user'; }
    public function getHalamanUtama() { return 'user/dashboard.php'; }
}

// ---- Class Admin (turunan Akun) ----
class Admin extends Akun {
    public function getInfo() {
        return "Admin: " . parent::getInfo();
    }
    public function getRole() { return 'admin'; }
    public function getHalamanUtama() { return 'admin/dashboard.php'; }
}

// ---- Interface repository akun ----
interface AkunRepositoryInterface {
    public function cari($username);
    public function simpan($nama, $username, $password, $role);
}

// ---- Repository akun: urusan tabel akun di database ----
class AkunRepository implements AkunRepositoryInterface {
    public function cari($username) {
        $sql = Database::conn()->prepare("SELECT * FROM akun WHERE username = ?");
        $sql->execute(array($username));
        $baris = $sql->fetch();
        if ($baris) {
            return $baris;
        }
        return null;
    }

    public function simpan($nama, $username, $password, $role) {
        $passwordAcak = password_hash($password, PASSWORD_DEFAULT);  // password disimpan dalam bentuk acak
        $sql = Database::conn()->prepare("INSERT INTO akun(nama, username, password, role) VALUES(?,?,?,?)");
        $sql->execute(array($nama, $username, $passwordAcak, $role));
    }
}

// ---- AuthService: login, daftar, logout ----
class AuthService {
    private $repo;

    // Repository dikirim saat membuat objek (Dependency Injection)
    public function __construct(AkunRepositoryInterface $repo) {
        $this->repo = $repo;
    }

    public function login($username, $password, $role) {
        $data = $this->repo->cari($username);
        if ($data == null) { return null; }                          // username tidak ada
        if ($data['role'] != $role) { return null; }                 // salah jenis akun
        if (!password_verify($password, $data['password'])) { return null; }  // password salah

        // Simpan data login di session
        $_SESSION['akun'] = array(
            'id' => $data['id'], 'nama' => $data['nama'],
            'username' => $data['username'], 'role' => $data['role']
        );
        return self::buat($data['id'], $data['nama'], $data['username'], $data['role']);
    }

    public function daftar($nama, $username, $password) {
        if ($this->repo->cari($username) != null) {
            return false;   // username sudah dipakai
        }
        $this->repo->simpan($nama, $username, $password, 'user');
        return true;
    }

    // Membuat objek Admin atau User sesuai role
    public static function buat($id, $nama, $username, $role) {
        if ($role == 'admin') {
            return new Admin($id, $nama, $username);
        } else {
            return new User($id, $nama, $username);
        }
    }

    // Mengambil akun yang sedang login
    public static function akun() {
        if (!isset($_SESSION['akun'])) { return null; }
        $a = $_SESSION['akun'];
        return self::buat($a['id'], $a['nama'], $a['username'], $a['role']);
    }

    // Dipakai di halaman yang wajib login
    public static function wajib($role) {
        $akun = self::akun();
        if ($akun == null || $akun->getRole() != $role) {
            header("Location: ../login.php?as=" . $role);
            exit;
        }
        return $akun;
    }

    public static function logout() {
        session_destroy();
    }
}
