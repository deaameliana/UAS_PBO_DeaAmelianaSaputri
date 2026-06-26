<?php
abstract class Mahasiswa {
    
    // 1. Properti/Atribut Terenkapsulasi (Protected)
    // Properti ini hanya bisa diakses oleh class ini dan class turunannya (anak)
    protected $id_mahasiswa;
    protected $nama_mahasiswa;
    protected $nim;
    protected $semester;
    protected $tarifUktNominal;

    /**
     * Constructor untuk memetakan nilai dari kolom tabel database ke properti class.
     * Diasumsikan $data_db adalah array hasil fetch dari MySQL (contoh: mysqli_fetch_assoc).
     */
    public function __construct($data_db) {
        // Memetakan kolom tabel secara pas ke properti
        $this->id_mahasiswa   = $data_db['id_mahasiswa'];
        $this->nama_mahasiswa = $data_db['nama_mahasiswa'];
        $this->nim            = $data_db['nim'];
        $this->semester       = $data_db['semester'];
        
        // Perhatikan: nama kolom di database 'tarif_ukt_nominal' dipetakan 
        // ke properti dengan format penulisan camelCase 'tarifUktNominal'
        $this->tarifUktNominal = $data_db['tarif_ukt_nominal'];
    }

    // 2. Metode Abstrak (Tanpa Isi/Body)
    // Metode ini berfungsi sebagai "kontrak" yang WAJIB diisi/dibuat ulang (override) 
    // oleh setiap class anak (misal: class MahasiswaMandiri, class MahasiswaBidikmisi)
    abstract public function hitungTagihanSemester();
    
    abstract public function tampilkanSpesifikasiAkademik();
    
}
?>