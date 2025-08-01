<?php
// documentation.php
require_once 'config.php';
require_once 'db.php';

include 'header.php';
?>

<!-- Hero Section -->
<div class="hero-section position-relative">
    <div class="hero-overlay"></div>
    <div class="container position-relative">
        <div class="row justify-content-center text-center text-white py-5">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-3">Dokumentasi</h1>
                <p class="lead">Panduan lengkap sistem monitoring anomali kapal BAKAMLA RI</p>
            </div>
        </div>
    </div>
</div>

<!-- Documentation Content -->
<div class="container my-5">
    <div class="row">
        <!-- Sidebar Navigation -->
        <div class="col-lg-3">
            <div class="card shadow-sm position-sticky" style="top: 100px;">
                <div class="card-header">
                    <h6 class="mb-0">Daftar Isi</h6>
                </div>
                <div class="card-body p-0">
                    <nav class="nav flex-column">
                        <a class="nav-link" href="#overview">Gambaran Umum</a>
                        <a class="nav-link" href="#features">Fitur Sistem</a>
                        <a class="nav-link" href="#usage">Cara Penggunaan</a>
                        <a class="nav-link" href="#data-sources">Sumber Data</a>
                        <a class="nav-link" href="#technical">Spesifikasi Teknis</a>
                        <a class="nav-link" href="#contact">Kontak</a>
                    </nav>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-9">
            <!-- Overview Section -->
            <section id="overview" class="mb-5">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="fw-bold mb-4">Gambaran Umum</h2>
                        <p class="lead">
                            Sistem Monitoring Anomali Kapal BAKAMLA RI adalah platform digital yang dirancang 
                            untuk memantau dan menganalisis aktivitas kapal yang mencurigakan di perairan Indonesia.
                        </p>
                        
                        <h4 class="mt-4 mb-3">Tujuan Sistem</h4>
                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <span class="text-primary me-2">•</span>
                                Meningkatkan efektivitas pengawasan maritim di wilayah NKRI
                            </li>
                            <li class="mb-2">
                                <span class="text-primary me-2">•</span>
                                Memberikan informasi real-time tentang anomali kapal
                            </li>
                            <li class="mb-2">
                                <span class="text-primary me-2">•</span>
                                Mendukung pengambilan keputusan operasional BAKAMLA
                            </li>
                            <li class="mb-2">
                                <span class="text-primary me-2">•</span>
                                Meningkatkan keamanan dan keselamatan pelayaran
                            </li>
                        </ul>

                        <h4 class="mt-4 mb-3">Cakupan Wilayah</h4>
                        <p>
                            Sistem ini mencakup seluruh perairan Indonesia termasuk:
                        </p>
                        <div class="row">
                            <div class="col-md-6">
                                <ul>
                                    <li>Alur Laut Kepulauan Indonesia (ALKI) I, II, dan III</li>
                                    <li>Zona Ekonomi Eksklusif Indonesia (ZEEI)</li>
                                    <li>Laut Teritorial Indonesia</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul>
                                    <li>Selat-selat strategis nasional</li>
                                    <li>Pelabuhan utama Indonesia</li>
                                    <li>Area konservasi maritim</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Features Section -->
            <section id="features" class="mb-5">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="fw-bold mb-4">Fitur Sistem</h2>
                        
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="border rounded p-3 h-100">
                                    <h5 class="text-primary">🗺️ Peta Interaktif</h5>
                                    <p class="mb-0">
                                        Visualisasi lokasi anomali menggunakan OpenStreetMap dengan marker 
                                        berwarna berdasarkan tingkat risiko.
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="border rounded p-3 h-100">
                                    <h5 class="text-primary">📊 Dashboard Statistik</h5>
                                    <p class="mb-0">
                                        Grafik dan chart real-time untuk analisis tren anomali 
                                        berdasarkan waktu, lokasi, dan jenis pelanggaran.
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="border rounded p-3 h-100">
                                    <h5 class="text-primary">🔍 Pencarian & Filter</h5>
                                    <p class="mb-0">
                                        Sistem pencarian canggih dengan filter berdasarkan ALKI, 
                                        bulan, dan kategori risiko.
                                    </p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="border rounded p-3 h-100">
                                    <h5 class="text-primary">📸 Galeri Dokumentasi</h5>
                                    <p class="mb-0">
                                        Koleksi foto dan dokumentasi visual dari setiap 
                                        anomali yang terdeteksi.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Usage Section -->
            <section id="usage" class="mb-5">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="fw-bold mb-4">Cara Penggunaan</h2>
                        
                        <h4 class="mb-3">1. Mengakses Peta Anomali</h4>
                        <ol>
                            <li>Klik menu "Sebaran Lokasi Anomali" di navigasi utama</li>
                            <li>Peta akan menampilkan seluruh anomali dengan marker berwarna</li>
                            <li>Klik marker untuk melihat detail anomali</li>
                        </ol>

                        <h4 class="mb-3 mt-4">2. Menggunakan Filter</h4>
                        <ol>
                            <li>Pilih wilayah ALKI dari dropdown "Wilayah ALKI"</li>
                            <li>Pilih bulan dari dropdown "Bulan"</li>
                            <li>Pilih kategori risiko dari dropdown "Kategori Risiko"</li>
                            <li>Klik "Reset Filter" untuk menghapus semua filter</li>
                        </ol>

                        <h4 class="mb-3 mt-4">3. Melihat Galeri</h4>
                        <ol>
                            <li>Scroll ke bagian "Gallery Anomali Kapal"</li>
                            <li>Klik pada gambar untuk melihat detail lengkap</li>
                            <li>Modal akan menampilkan gambar besar dan informasi detail</li>
                        </ol>

                        <h4 class="mb-3 mt-4">4. Menganalisis Statistik</h4>
                        <ol>
                            <li>Lihat grafik "Jumlah Anomali per Bulan" untuk tren bulanan</li>
                            <li>Analisis chart berdasarkan bendera kapal</li>
                            <li>Gunakan data untuk perencanaan operasional</li>
                        </ol>
                    </div>
                </div>
            </section>

            <!-- Data Sources Section -->
            <section id="data-sources" class="mb-5">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="fw-bold mb-4">Sumber Data</h2>
                        
                        <h4 class="mb-3">Sistem Deteksi</h4>
                        <ul>
                            <li><strong>AIS (Automatic Identification System):</strong> Data posisi dan identitas kapal</li>
                            <li><strong>Radar Pantai:</strong> Deteksi kapal tanpa AIS atau AIS yang dimatikan</li>
                            <li><strong>Satelit:</strong> Citra satelit untuk monitoring area luas</li>
                            <li><strong>Patroli Laut:</strong> Laporan langsung dari kapal patroli BAKAMLA</li>
                        </ul>

                        <h4 class="mb-3 mt-4">Kategori Anomali</h4>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="text-center p-3 border rounded">
                                    <div class="badge bg-danger mb-2">Risiko Tinggi</div>
                                    <ul class="list-unstyled small">
                                        <li>Pelanggaran batas maritim</li>
                                        <li>Penangkapan ikan ilegal</li>
                                        <li>Aktivitas penyelundupan</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center p-3 border rounded">
                                    <div class="badge bg-warning mb-2">Risiko Sedang</div>
                                    <ul class="list-unstyled small">
                                        <li>Kapal tanpa identitas</li>
                                        <li>Pelanggaran jalur pelayaran</li>
                                        <li>Aktivitas mencurigakan</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="text-center p-3 border rounded">
                                    <div class="badge bg-success mb-2">Risiko Rendah</div>
                                    <ul class="list-unstyled small">
                                        <li>Kapal dalam kesulitan</li>
                                        <li>Pelanggaran administratif</li>
                                        <li>Monitoring rutin</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Technical Section -->
            <section id="technical" class="mb-5">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="fw-bold mb-4">Spesifikasi Teknis</h2>
                        
                        <h4 class="mb-3">Teknologi yang Digunakan</h4>
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Frontend:</h6>
                                <ul>
                                    <li>HTML5 & CSS3</li>
                                    <li>Bootstrap 5</li>
                                    <li>JavaScript & jQuery</li>
                                    <li>Leaflet.js untuk peta</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h6>Backend:</h6>
                                <ul>
                                    <li>PHP 8.0+</li>
                                    <li>MySQL Database</li>
                                    <li>PDO untuk database</li>
                                    <li>RESTful API</li>
                                </ul>
                            </div>
                        </div>

                        <h4 class="mb-3 mt-4">Keamanan Sistem</h4>
                        <ul>
                            <li>Enkripsi data sensitif</li>
                            <li>Autentikasi multi-level</li>
                            <li>Audit trail untuk semua aktivitas</li>
                            <li>Backup data otomatis</li>
                        </ul>

                        <h4 class="mb-3 mt-4">Performa</h4>
                        <ul>
                            <li>Update data real-time setiap 5 menit</li>
                            <li>Kapasitas hingga 10,000 anomali aktif</li>
                            <li>Response time < 2 detik</li>
                            <li>Uptime 99.9%</li>
                        </ul>
                    </div>
                </div>
            </section>

            <!-- Contact Section -->
            <section id="contact" class="mb-5">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h2 class="fw-bold mb-4">Kontak</h2>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <h5>BAKAMLA RI</h5>
                                <p>
                                    Badan Keamanan Laut Republik Indonesia<br>
                                    Jl. Medan Merdeka Timur No. 1<br>
                                    Jakarta Pusat 10110
                                </p>
                                
                                <h6 class="mt-4">Kontak Darurat:</h6>
                                <ul class="list-unstyled">
                                    <li><strong>Telepon:</strong> +62-21-3441508</li>
                                    <li><strong>Email:</strong> info@bakamla.go.id</li>
                                    <li><strong>Hotline 24/7:</strong> 115</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <h5>Tim Teknis</h5>
                                <p>
                                    Untuk pertanyaan teknis sistem monitoring:
                                </p>
                                <ul class="list-unstyled">
                                    <li><strong>Email:</strong> tech@bakamla.go.id</li>
                                    <li><strong>Support:</strong> +62-21-3441509</li>
                                </ul>
                                
                                <h6 class="mt-4">Jam Operasional:</h6>
                                <ul class="list-unstyled">
                                    <li>Senin - Jumat: 08:00 - 17:00 WIB</li>
                                    <li>Monitoring: 24/7</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
