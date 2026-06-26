<?php
// Wajib memanggil file class induknya terlebih dahulu
require_once 'Mahasiswa.php';

class MahasiswaMandiri extends Mahasiswa {
    // Properti tambahan (terenkapsulasi)
    protected $golonganUkt;
    protected $namaWali;

    public function __construct($data_db) {
        parent::__construct($data_db); 
        $this->golonganUkt = $data_db['golongan_ukt'];
        $this->namaWali    = $data_db['nama_wali'];
    }

    // Implementasi Method Abstract (Overriding)
    public function hitungTagihanSemester() {
        // Total Tagihan = tarifUktNominal + biaya operasional (Rp 100.000)
        return $this->tarifUktNominal + 100000;
    }

    public function tampilkanSpesifikasiAkademik() {
        return "Jalur Mandiri - Golongan UKT: " . $this->golonganUkt . " (Wali: " . $this->namaWali . ")";
    }

    // Method query khusus data Mandiri
    public static function ambilDataMandiri($koneksi) {
        $query = "SELECT * FROM tabel_mahasiswa WHERE jenis_pembayaran = 'Mandiri'";
        $result = $koneksi->query($query);
        
        $list_mahasiswa = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $list_mahasiswa[] = new MahasiswaMandiri($row);
            }
        }
        return $list_mahasiswa;
    }
}
?>