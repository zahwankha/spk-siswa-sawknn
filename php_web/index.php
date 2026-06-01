<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPK Penentuan Siswa Berprestasi - SMKN 13 Malang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/all.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
        }
        .hero-section {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            color: white;
            padding: 60px 0;
            border-bottom-left-radius: 50px;
            border-bottom-right-radius: 50px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .school-img {
            max-width: 100%;
            height: auto;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            object-fit: cover;
        }
        .card-custom {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            transition: transform 0.2s;
        }
        .card-custom:hover {
            transform: translateY(-5px);
        }
        .step-icon {
            font-size: 2.5rem;
            color: #0d6efd;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

    <header class="hero-section text-center text-md-start">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-7 mb-4 mb-md-0">
                    <span class="badge bg-warning text-dark mb-2 fw-bold px-3 py-2 text-uppercase">Aplikasi Web SPK</span>
                    <h1 class="display-5 fw-bold mb-3">Sistem Pendukung Keputusan Penentuan Siswa Berprestasi</h1>
                    <p class="lead mb-4">SMKN 13 Malang</p>
                    <a href="hasil.php" class="btn btn-light btn-lg fw-bold text-primary px-5 py-3 shadow-sm">
                        <i class="fa-solid fa-calculator me-2"></i> Mulai Penghitungan
                    </a>
                </div>
                <div class="col-md-5 text-center">
                    <img src="gambar-sekolah.jpg" alt="Gambar SMKN 13 Malang" class="school-img img-fluid" onerror="this.src='https://images.unsplash.com/photo-1541339907198-e08756dedf3f?q=80&w=600'">
                </div>
            </div>
        </div>
    </header>

    <main class="container my-5">
        <div class="row">
            <div class="col-md-12 mb-4">
                <div class="card card-custom p-4 bg-white">
                    <h3 class="fw-bold text-dark border-bottom pb-2 mb-3">
                        <i class="fa-solid fa-circle-info text-primary me-2"></i> Tentang Aplikasi Ini
                    </h3>
                    <p class="text-muted" style="line-height: 1.8; text-align: justify;">
                        Selama ini, pemilihan siswa berprestasi di sekolah seringkali hanya didasarkan pada nilai rata-rata rapor saja. Hal ini menyebabkan siswa yang memiliki bakat non-akademik, tingkat kedisiplinan yang tinggi, atau perilaku terpuji di sekolah seringkali terabaikan. Selain itu, proses pengolahan data secara manual membutuhkan waktu yang relatif lama jika jumlah siswa mencapai ratusan.
                    </p>
                    <p class="text-muted" style="line-height: 1.8; text-align: justify;">
                        Sebagai solusinya, aplikasi ini dibangun untuk mampu mengolah berbagai aspek penilaian secara sekaligus menggunakan metode <strong>Simple Additive Weighting (SAW)</strong>. Metode ini bekerja dengan mencari penjumlahan terbobot dari rating kinerja pada setiap siswa di semua kriteria, sehingga mampu memberikan rekomendasi urutan peringkat siswa berprestasi secara lebih adil, objektif, dan efisien.
                    </p>
                </div>
            </div>
        </div>

        <h3 class="fw-bold text-dark text-center my-5">
            <i class="fa-solid fa-route text-primary me-2"></i> Alur Cara Penggunaan Sistem
        </h3>
        
        <div class="row text-center g-4 justify-content-center">
            <div class="col-md-4">
                <div class="card card-custom p-4 bg-white h-100">
                    <div class="step-icon"><i class="fa-solid fa-list-check"></i></div>
                    <h5 class="fw-bold">1. Cek Parameter Kriteria</h5>
                    <p class="text-muted small">Sistem mengevaluasi 5 parameter utama siswa: Nilai Pengetahuan, Keterampilan, Sikap, Ekstrakurikuler, dan Poin Pelanggaran.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-custom p-4 bg-white h-100">
                    <div class="step-icon"><i class="fa-solid fa-gears"></i></div>
                    <h5 class="fw-bold">2. Proses Normalisasi (SAW)</h5>
                    <p class="text-muted small">Saat tombol mulai diklik, sistem otomatis melakukan normalisasi matriks untuk kriteria benefit dan cost di balik layar.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-custom p-4 bg-white h-100">
                    <div class="step-icon"><i class="fa-solid fa-trophy"></i></div>
                    <h5 class="fw-bold">3. Lihat Hasil Ranking</h5>
                    <p class="text-muted small">Halaman kedua akan langsung menampilkan urutan rekomendasi nama siswa berprestasi berdasarkan skor preferensi tertinggi.</p>
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="hasil.php" class="btn btn-primary btn-lg fw-bold px-5 py-3 shadow">
                Mulai Penghitungan Sekarang <i class="fa-solid fa-arrow-right ms-2"></i>
            </a>
        </div>
    </main>

    <footer class="text-center py-4 bg-dark text-white-50 mt-5">
        <div class="container">
            <small>&copy; 2026 Kelompok SPK - SMKN 13 Malang. All Rights Reserved.</small>
        </div>
    </footer>

</body>
</html>