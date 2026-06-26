<?php
class Database {
    // 1. Properti (Atribut)
    // Diset 'private' agar hanya bisa diakses dari dalam class ini saja demi keamanan (Enkapsulasi)
    private $host = "localhost";
    private $username = "root";
    private $password = ""; // Biarkan kosong jika menggunakan XAMPP bawaan, sesuaikan jika ada password
    private $database = "DB_UAS_PBO_TRPL1A_DEAAMELIANASAPUTRI";
    
    protected $conn;

    // 2. Constructor
    // Method khusus yang akan otomatis dieksekusi saat object Database pertama kali dibuat (di-instansiasi)
    public function __construct() {
        $this->connect();
    }

    // 3. Method untuk Membangun Koneksi
    private function connect() {
        // Membuat instance mysqli baru (OOP Style)
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->database);

        // Menangkap dan menampilkan pesan error jika koneksi gagal
        if ($this->conn->connect_error) {
            die("Koneksi Database Gagal: " . $this->conn->connect_error);
        }
    }

    // 4. Method Getter untuk Mengambil Objek Koneksi
    // Method ini digunakan oleh file lain untuk menjalankan query SQL
    public function getConnection() {
        return $this->conn;
    }

    // 5. Method untuk Menutup Koneksi (Opsional tapi direkomendasikan)
    public function closeConnection() {
        if ($this->conn != null) {
            $this->conn->close();
        }
    }
}
?>