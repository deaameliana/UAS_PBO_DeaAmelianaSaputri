<?php
// Wajib memanggil file class induknya terlebih dahulu
require_once 'Mahasiswa.php';

class MahasiswaPrestasi extends Mahasiswa {
    // Properti tambahan (terenkapsulasi)
    protected $namaInstansiBeasiswa;
    protected $minimalIpkSyarat;

    public function __construct($data_db) {
        parent::__construct($data_db);
        $this->namaInstansiBeasiswa = $data_db['nama_instansi_beasiswa'];
        $this->minimalIpkSyarat     = $data_db['minimal_ipk_syarat'];
    }

    // Implementasi Method Abstract (Overriding)
    public function hitungTagihanSemester() {
        // Total Tagihan = 25% dari tarif UKT (Mendapat potongan 75%)
        return $this->tarifUktNominal * 0.25;
    }

    public function tampilkanSpesifikasiAkademik() {
        return "Jalur Prestasi - Instansi: " . $this->namaInstansiBeasiswa . " (Syarat Minimal IPK: " . $this->minimalIpkSyarat . ")";
    }

    // Method query khusus data Prestasi
    public static function ambilDataPrestasi($koneksi) {
        $query = "SELECT * FROM tabel_mahasiswa WHERE jenis_pembayaran = 'Prestasi'";
        $result = $koneksi->query($query);
        
        $list_mahasiswa = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $list_mahasiswa[] = new MahasiswaPrestasi($row);
            }
        }
        return $list_mahasiswa;
    }
}
?>