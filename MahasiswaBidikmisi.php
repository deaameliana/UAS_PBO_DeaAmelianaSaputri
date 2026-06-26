<?php
// Wajib memanggil file class induknya terlebih dahulu
require_once 'Mahasiswa.php';

class MahasiswaBidikmisi extends Mahasiswa {
    // Properti tambahan (terenkapsulasi)
    protected $nomorKipKuliah;
    protected $danaSakuSubsidi;

    public function __construct($data_db) {
        parent::__construct($data_db);
        $this->nomorKipKuliah  = $data_db['nomor_kip_kuliah'];
        $this->danaSakuSubsidi = $data_db['dana_saku_subsidi'];
    }

    // Implementasi Method Abstract (Overriding)
    public function hitungTagihanSemester() {
        // Total Tagihan = 0 (Digratiskan penuh, ditanggung negara)
        return 0; 
    }

    public function tampilkanSpesifikasiAkademik() {
        return "Jalur Bidikmisi - No. KIP: " . $this->nomorKipKuliah . " (Subsidi: Rp " . number_format($this->danaSakuSubsidi, 0, ',', '.') . ")";
    }

    // Method query khusus data Bidikmisi
    public static function ambilDataBidikmisi($koneksi) {
        $query = "SELECT * FROM tabel_mahasiswa WHERE jenis_pembayaran = 'Bidikmisi'";
        $result = $koneksi->query($query);
        
        $list_mahasiswa = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $list_mahasiswa[] = new MahasiswaBidikmisi($row);
            }
        }
        return $list_mahasiswa;
    }
}
?>