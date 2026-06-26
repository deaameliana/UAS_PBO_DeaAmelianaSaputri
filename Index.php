<?php
// 1. Memanggil semua file yang dibutuhkan
require_once 'koneksi.php';
require_once 'Mahasiswa.php';
require_once 'MahasiswaMandiri.php';
require_once 'MahasiswaBidikmisi.php';
require_once 'MahasiswaPrestasi.php';

// 2. Membuat koneksi ke database
$db = new Database();
$koneksi = $db->getConnection();

// 3. Mengambil data mahasiswa
$daftarMandiri   = MahasiswaMandiri::ambilDataMandiri($koneksi);
$daftarBidikmisi = MahasiswaBidikmisi::ambilDataBidikmisi($koneksi);
$daftarPrestasi  = MahasiswaPrestasi::ambilDataPrestasi($koneksi);

// Fungsi pembantu
function dapatkanDataInduk($objek) {
    $reflector = new ReflectionClass($objek);
    $id = $reflector->getProperty('id_mahasiswa'); $id->setAccessible(true);
    $nama = $reflector->getProperty('nama_mahasiswa'); $nama->setAccessible(true);
    $nim = $reflector->getProperty('nim'); $nim->setAccessible(true);
    $semester = $reflector->getProperty('semester'); $semester->setAccessible(true);
    $ukt = $reflector->getProperty('tarifUktNominal'); $ukt->setAccessible(true);

    return [
        'id' => $id->getValue($objek),
        'nama' => $nama->getValue($objek),
        'nim' => $nim->getValue($objek),
        'semester' => $semester->getValue($objek),
        'ukt' => $ukt->getValue($objek),
    ];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal TRPL - Sistem UKT</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
            overflow-x: hidden;
        }

        /* --- SIDEBAR STYLING (Menyesuaikan Gambar) --- */
        #sidebar {
            min-width: 260px;
            max-width: 260px;
            min-height: 100vh;
            background-color: #1e293b; /* Warna gelap sidebar */
            color: #fff;
            transition: all 0.3s;
            position: fixed;
            z-index: 1000;
        }
        .sidebar-brand {
            padding: 25px 20px;
            font-size: 1.4rem;
            font-weight: 700;
            display: flex;
            align-items: center;
        }
        .sidebar-brand i {
            color: #3b82f6; /* Warna biru icon cpu */
            font-size: 1.8rem;
            margin-right: 12px;
        }
        .menu-title {
            padding: 10px 25px;
            font-size: 0.75rem;
            font-weight: 600;
            color: #475569;
            letter-spacing: 1px;
            margin-top: 15px;
        }
        .sidebar-menu {
            padding: 0 15px;
        }
        .menu-item {
            padding: 12px 20px;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            color: #94a3b8; /* Warna teks tidak aktif */
            text-decoration: none;
            transition: 0.3s;
            border-radius: 10px; /* Lengkungan tombol */
            font-weight: 500;
            cursor: pointer;
        }
        .menu-item:hover {
            color: #fff;
            background-color: rgba(255,255,255,0.05);
        }
        .menu-item.active {
            background-color: #3b82f6; /* Biru terang untuk menu aktif */
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }
        .menu-item i {
            margin-right: 15px;
            font-size: 1.2rem;
        }

        /* --- CONTENT STYLING --- */
        #content {
            width: calc(100% - 260px);
            margin-left: 260px;
            min-height: 100vh;
        }
        .top-navbar {
            background: #fff;
            padding: 15px 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
            position: sticky;
            top: 0;
            z-index: 999;
        }
        .summary-card {
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
            transition: transform 0.2s;
        }
        .summary-card:hover { transform: translateY(-5px); }
        .data-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            margin-bottom: 30px;
        }
        .data-card .card-header {
            background: #fff;
            border-bottom: 1px solid #f1f5f9;
            padding: 20px 25px;
        }
        
        /* Animasi Transisi Tab */
        .tab-content {
            display: none;
            animation: fadeIn 0.4s;
        }
        .tab-content.active {
            display: block;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <nav id="sidebar">
        <div class="sidebar-brand">
            <i class="bi bi-cpu-fill"></i>
            <span>Portal TRPL</span>
        </div>
        
        <div class="menu-title">MAIN MENU</div>
        
        <div class="sidebar-menu">
            <a onclick="ubahTab('dashboard', this)" class="menu-item active">
                <i class="bi bi-grid-1x2-fill"></i> Dashboard UKT
            </a>
            <a onclick="ubahTab('view-mandiri', this)" class="menu-item">
                <i class="bi bi-person-badge"></i> Jalur Mandiri
            </a>
            <a onclick="ubahTab('view-bidikmisi', this)" class="menu-item">
                <i class="bi bi-mortarboard"></i> Jalur Bidikmisi
            </a>
            <a onclick="ubahTab('view-prestasi', this)" class="menu-item">
                <i class="bi bi-star"></i> Jalur Prestasi
            </a>
        </div>
    </nav>

    <div id="content">
        
        <nav class="top-navbar d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold text-dark" id="page-title">Dashboard Utama</h5>
            <div class="d-flex align-items-center">
                <div class="d-flex align-items-center">
                    <img src="https://ui-avatars.com/api/?name=Dea+Ameliana&background=3b82f6&color=fff&bold=true" alt="Profile" class="rounded-circle me-3 shadow-sm" width="40" height="40">
                    <div class="d-none d-md-block">
                        <div class="fw-semibold text-dark" style="font-size: 0.9rem;">Dea Ameliana</div>
                        <div class="text-muted" style="font-size: 0.75rem;">Mahasiswa TRPL</div>
                    </div>
                </div>
            </div>
        </nav>

        <div class="container-fluid p-4 p-md-5">
            
            <div class="row mb-4">
                <div class="col-md-4 mb-3">
                    <div class="card summary-card bg-white h-100 p-4 border-bottom border-4 border-primary">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted fw-normal mb-1">Total Mandiri</h6>
                                <h3 class="fw-bold text-dark mb-0"><?= count($daftarMandiri) ?> <span class="fs-6 fw-normal text-muted">Data</span></h3>
                            </div>
                            <div class="bg-primary bg-opacity-10 p-3 rounded-circle text-primary">
                                <i class="bi bi-wallet2 fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card summary-card bg-white h-100 p-4 border-bottom border-4 border-success">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted fw-normal mb-1">Total Bidikmisi</h6>
                                <h3 class="fw-bold text-dark mb-0"><?= count($daftarBidikmisi) ?> <span class="fs-6 fw-normal text-muted">Data</span></h3>
                            </div>
                            <div class="bg-success bg-opacity-10 p-3 rounded-circle text-success">
                                <i class="bi bi-mortarboard fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card summary-card bg-white h-100 p-4 border-bottom border-4 border-warning">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted fw-normal mb-1">Total Prestasi</h6>
                                <h3 class="fw-bold text-dark mb-0"><?= count($daftarPrestasi) ?> <span class="fs-6 fw-normal text-muted">Data</span></h3>
                            </div>
                            <div class="bg-warning bg-opacity-10 p-3 rounded-circle text-warning">
                                <i class="bi bi-star fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="view-mandiri" class="tab-content active">
                <div class="card data-card border-top border-4 border-primary">
                    <div class="card-header">
                        <h5 class="mb-0 fw-bold text-primary"><i class="bi bi-person-badge me-2"></i>Data Pembayaran Mandiri</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light text-muted" style="font-size: 0.85rem;">
                                    <tr>
                                        <th class="ps-4">NIM / Nama</th>
                                        <th>Semester</th>
                                        <th>Spesifikasi & Golongan</th>
                                        <th class="text-end pe-4">Total Tagihan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($daftarMandiri as $mhs): $induk = dapatkanDataInduk($mhs); ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold text-dark"><?= $induk['nama']; ?></div>
                                            <div class="text-muted small"><?= $induk['nim']; ?></div>
                                        </td>
                                        <td><span class="badge bg-light text-dark border">Sem <?= $induk['semester']; ?></span></td>
                                        <td><span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle"><?= $mhs->tampilkanSpesifikasiAkademik(); ?></span></td>
                                        <td class="text-end pe-4">
                                            <div class="fw-bold text-danger fs-6">Rp <?= number_format($mhs->hitungTagihanSemester(), 0, ',', '.'); ?></div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div id="view-bidikmisi" class="tab-content active">
                <div class="card data-card border-top border-4 border-success mt-4">
                    <div class="card-header">
                        <h5 class="mb-0 fw-bold text-success"><i class="bi bi-mortarboard me-2"></i>Data Mahasiswa Bidikmisi / KIP-K</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light text-muted" style="font-size: 0.85rem;">
                                    <tr>
                                        <th class="ps-4">NIM / Nama</th>
                                        <th>Semester</th>
                                        <th>Spesifikasi KIP</th>
                                        <th class="text-end pe-4">Status Tagihan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($daftarBidikmisi as $mhs): $induk = dapatkanDataInduk($mhs); ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold text-dark"><?= $induk['nama']; ?></div>
                                            <div class="text-muted small"><?= $induk['nim']; ?></div>
                                        </td>
                                        <td><span class="badge bg-light text-dark border">Sem <?= $induk['semester']; ?></span></td>
                                        <td><span class="badge bg-success bg-opacity-10 text-success border border-success-subtle"><?= $mhs->tampilkanSpesifikasiAkademik(); ?></span></td>
                                        <td class="text-end pe-4">
                                            <div class="fw-bold text-success"><i class="bi bi-check-circle-fill me-1"></i> Lunas (Rp 0)</div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div id="view-prestasi" class="tab-content active mb-5">
                <div class="card data-card border-top border-4 border-warning mt-4">
                    <div class="card-header">
                        <h5 class="mb-0 fw-bold text-warning"><i class="bi bi-star me-2"></i>Data Mahasiswa Prestasi</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light text-muted" style="font-size: 0.85rem;">
                                    <tr>
                                        <th class="ps-4">NIM / Nama</th>
                                        <th>Semester</th>
                                        <th>Instansi Beasiswa & Syarat IPK</th>
                                        <th class="text-end pe-4">Sisa Tagihan (25%)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($daftarPrestasi as $mhs): $induk = dapatkanDataInduk($mhs); ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold text-dark"><?= $induk['nama']; ?></div>
                                            <div class="text-muted small"><?= $induk['nim']; ?></div>
                                        </td>
                                        <td><span class="badge bg-light text-dark border">Sem <?= $induk['semester']; ?></span></td>
                                        <td><span class="badge bg-warning bg-opacity-10 text-dark border border-warning-subtle"><?= $mhs->tampilkanSpesifikasiAkademik(); ?></span></td>
                                        <td class="text-end pe-4">
                                            <div class="fw-bold text-dark fs-6">Rp <?= number_format($mhs->hitungTagihanSemester(), 0, ',', '.'); ?></div>
                                            <div class="text-muted" style="font-size: 11px;">Diskon 75%</div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div> 
    </div>

<script>
    function ubahTab(targetId, elemenMenu) {
        // 1. Hapus class 'active' dari semua menu sidebar
        let menus = document.querySelectorAll('.menu-item');
        menus.forEach(menu => menu.classList.remove('active'));
        
        // 2. Tambahkan class 'active' ke menu yang diklik
        elemenMenu.classList.add('active');

        // 3. Ubah Judul Halaman di Navbar sesuai menu yang diklik
        let pageTitle = document.getElementById('page-title');
        pageTitle.innerText = elemenMenu.innerText.trim();

        // 4. Atur tampilan tabel
        let mandiri = document.getElementById('view-mandiri');
        let bidikmisi = document.getElementById('view-bidikmisi');
        let prestasi = document.getElementById('view-prestasi');

        // Sembunyikan semua terlebih dahulu
        mandiri.classList.remove('active');
        bidikmisi.classList.remove('active');
        prestasi.classList.remove('active');

        // Tampilkan sesuai target
        if(targetId === 'dashboard') {
            // Jika klik Dashboard, tampilkan semuanya
            mandiri.classList.add('active');
            bidikmisi.classList.add('active');
            prestasi.classList.add('active');
            pageTitle.innerText = "Dashboard Utama";
        } else {
            // Jika klik spesifik (Mandiri / Bidikmisi / Prestasi), tampilkan yang dipilih saja
            document.getElementById(targetId).classList.add('active');
        }
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $db->closeConnection(); ?>