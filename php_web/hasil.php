<?php
// hasil.php
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proses SPK SAW - SMKN 13 Malang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; padding: 30px 0; }
        .card-custom { border: none; border-radius: 15px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); margin-bottom: 25px; }
        .table th { background-color: #0d6efd !important; color: white; text-align: center; }
        .table td { text-align: center; vertical-align: middle; }
    </style>
</head>
<body>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
        <div>
            <h2 class="fw-bold text-primary">Halaman Proses Sistem Pendukung Keputusan</h2>
            <p class="text-muted mb-0">Sistem Penentuan Siswa Berprestasi &bull; SMKN 13 Malang</p>
        </div>
        <a href="index.php" class="btn btn-outline-secondary fw-bold">
            <i class="fa-solid fa-arrow-left me-2"></i> Kembali ke Beranda
        </a>
    </div>

    <div class="row">
        <div class="col-lg-5">
            
            <div class="card card-custom">
                <div class="card-header bg-dark text-white fw-bold">
                    <i class="fa-solid fa-file-excel me-2 text-success"></i> Upload Data via Excel (.csv)
                </div>
                <div class="card-body">
                    <?php if(isset($_GET['status']) && $_GET['status'] == 'success'): ?>
                        <div class="alert alert-success py-2 small fw-bold text-center mb-2">✓ Data CSV Berhasil Diimport Masuk!</div>
                    <?php endif; ?>
                    
                    <p class="text-muted small">Simpan file Excel kelompokmu ke format <strong>CSV (Comma Delimited)</strong>, lalu unggah di sini untuk memasukkan data siswa sekaligus.</p>
                    
                    <form action="upload_excel.php" method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <input class="form-control" type="file" name="file_excel" accept=".csv" required>
                        </div>
                        <button type="submit" class="btn btn-success btn-sm w-100 fw-bold">
                            <i class="fa-solid fa-upload me-2"></i> Unggah & Ekstrak Data
                        </button>
                    </form>
                </div>
            </div>

            <div class="card card-custom">
                <div class="card-header bg-primary text-white fw-bold">
                    <i class="fa-solid fa-user-plus me-2"></i> Form Input Manual Data Siswa
                </div>
                <div class="card-body">
                    <form id="formSiswa">
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Nama Lengkap Siswa</label>
                            <input type="text" class="form-control form-control-sm" id="nama" placeholder="Contoh: Arthur Rayen" required>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label small fw-bold">C1: Pengetahuan</label>
                                <input type="number" step="any" class="form-control form-control-sm" id="c1" placeholder="0-100" required>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label small fw-bold">C2: Keterampilan</label>
                                <input type="number" step="any" class="form-control form-control-sm" id="c2" placeholder="0-100" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label small fw-bold">C3: Nilai Sikap</label>
                                <input type="number" step="any" class="form-control form-control-sm" id="c3" placeholder="0-100" required>
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label small fw-bold">C4: Ekstrakurikuler</label>
                                <input type="number" step="any" class="form-control form-control-sm" id="c4" placeholder="0-100" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-danger">C5: Poin Pelanggaran (Cost)</label>
                            <input type="number" step="any" class="form-control form-control-sm border-danger" id="c5" placeholder="Masukkan 0 jika tidak ada pelanggaran" required>
                        </div>

                        <div id="area-tombol-aksi">
                            <button type="submit" class="btn btn-primary w-100 fw-bold mb-2">
                                <i class="fa-solid fa-floppy-disk me-2"></i> Simpan Data Siswa
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>

        <div class="col-lg-7">
            
            <div class="card card-custom">
                <div class="card-header bg-secondary text-white fw-bold d-flex justify-content-between align-items-center">
                    <span><i class="fa-solid fa-folder-open me-2"></i> Tabel Isi Data Sementara (Belum Dihitung)</span>
                    <span class="badge bg-light text-dark" id="jumlahSiswa">0 Siswa</span>
                </div>
                <div class="card-body table-responsive" style="max-height: 435px; overflow-y: auto;">
                    <table class="table table-sm table-bordered table-striped align-middle m-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th class="text-start">Nama</th>
                                <th>C1</th>
                                <th>C2</th>
                                <th>C3</th>
                                <th>C4</th>
                                <th>C5</th>
                            </tr>
                        </thead>
                        <tbody id="tabelSementara">
                            <?php
                            $no = 1;
                            $query = mysqli_query($conn, "SELECT * FROM siswa ORDER BY id DESC");
                            while($row = mysqli_fetch_assoc($query)){
                                $nama_tabel = isset($row['nama']) ? $row['nama'] : (isset($row['nama_siswa']) ? $row['nama_siswa'] : 'Siswa');
                                echo "<tr>
                                        <td>".$no++."</td>
                                        <td class='text-start fw-semibold'>".$nama_tabel."</td>
                                        <td>".$row['nilai_pengetahuan']."</td>
                                        <td>".$row['nilai_keterampilan']."</td>
                                        <td>".$row['nilai_sikap']."</td>
                                        <td>".$row['ekstrakurikuler']."</td>
                                        <td class='text-danger fw-bold'>".$row['poin_pelanggaran']."</td>
                                      </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <div id="sectionHasil" class="mt-4" style="display: none;">
        <div class="card card-custom border-success">
            <div class="card-header bg-success text-white fw-bold fs-5">
                Hasil Perhitungan & Ranking (SAW & KNN)
            </div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover m-0">
                    <thead>
                    <tr class="table-success" style="background-color: #198754; color: white;">
                        <th style="width: 80px; background-color: #198754 !important;">Rank</th>
                        <th class="text-start" style="background-color: #198754 !important;">Nama Siswa</th>
                        <th style="width: 200px; background-color: #198754 !important;">Skor Preferensi (SAW)</th>
                        <th style="width: 240px; background-color: #198754 !important;">Rekomendasi (KNN)</th> 
                        <th style="width: 200px; background-color: #198754 !important;">Skor Probabilitas (KNN)</th> </tr>
                    </thead>
                    <tbody id="tabelRanking">
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script>
// Fungsi update counter jumlah baris data sementara
function updateCounter() {
    let baris = document.querySelectorAll('#tabelSementara tr').length;
    document.getElementById('jumlahSiswa').innerText = baris + ' Siswa';
}

// Fungsi untuk menampilkan 2 tombol pilihan
function tampilkanDuaTombolPilihan() {
    document.getElementById('area-tombol-aksi').innerHTML = `
        <div class="alert alert-success text-center py-2 mb-2 small fw-bold">✓ Data Siap Diproses!</div>
        <button type="button" onclick="resetFormManual()" class="btn btn-outline-primary w-100 fw-bold mb-2">
            <i class="fa-solid fa-plus me-2"></i> + Tambah Data Lagi
        </button>
        <button type="button" onclick="eksekusiPerankinganSAW()" class="btn btn-success w-100 fw-bold shadow">
            🚀 Hitung Perankingan Sekarang (SAW)
        </button>
    `;
}

// ALUR 1: Cek apakah halaman ini baru dimuat ulang setelah sukses upload CSV Excel
const urlParams = new URLSearchParams(window.location.search);
if (urlParams.get('status') === 'success') {
    tampilkanDuaTombolPilihan();
}

// ALUR 2: Aksi ketika form input manual disimpan
document.getElementById('formSiswa').addEventListener('submit', function(e) {
    e.preventDefault();
    
    let namaVal = document.getElementById('nama').value;
    let c1Val = document.getElementById('c1').value;
    let c2Val = document.getElementById('c2').value;
    let c3Val = document.getElementById('c3').value;
    let c4Val = document.getElementById('c4').value;
    let c5Val = document.getElementById('c5').value;

    let formData = new FormData();
    formData.append('nama', namaVal);
    formData.append('c1', c1Val);
    formData.append('c2', c2Val);
    formData.append('c3', c3Val);
    formData.append('c4', c4Val);
    formData.append('c5', c5Val);

    fetch('simpan_manual.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(res => {
        if (res.status === 'success') {
            let tbody = document.getElementById('tabelSementara');
            let noBaris = tbody.querySelectorAll('tr').length + 1;
            
            let rowBaru = `<tr>
                <td>${noBaris}</td>
                <td class="text-start fw-semibold">${namaVal}</td>
                <td>${c1Val}</td>
                <td>${c2Val}</td>
                <td>${c3Val}</td>
                <td>${c4Val}</td>
                <td class="text-danger fw-bold">${c5Val}</td>
            </tr>`;
            
            tbody.insertAdjacentHTML('beforeend', rowBaru);
            updateCounter();
            tampilkanDuaTombolPilihan();
        } else {
            alert('Gagal menyimpan ke database: ' + res.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan koneksi saat menyimpan data!');
    });
});

function resetFormManual() {
    document.getElementById('formSiswa').reset();
    document.getElementById('area-tombol-aksi').innerHTML = `
        <button type="submit" class="btn btn-primary w-100 fw-bold mb-2">
            <i class="fa-solid fa-floppy-disk me-2"></i> Simpan Data Siswa
        </button>
    `;
    if (urlParams.get('status')) {
        window.history.replaceState({}, document.title, window.location.pathname);
    }
}

// Fungsi utk memanggil hitung_saw.php
function eksekusiPerankinganSAW() {
    fetch('hitung_saw.php')
    .then(response => response.json())
    .then(result => {
        if(result.status === 'ok') {
            let htmlData = '';
            let rank = 1;
            
            result.data.forEach(siswa => {
                let barisJuara = (rank === 1) ? 'class="table-warning fw-bold"' : '';
                let mahkota = (rank === 1) ? ' 👑' : '';
                
                let warnaBadge = (siswa.label_ai === 1) ? 'bg-success' : 'bg-danger';

                // Mengubah nilai raw skor ML menjadi desimal murni 4 angka (Contoh: 1.0000)
                let nilaiRaw = (siswa.skor_ml !== undefined && siswa.skor_ml !== null) ? siswa.skor_ml : 0;
                let skorMLMurni = parseFloat(nilaiRaw).toFixed(4);

                htmlData += `<tr ${barisJuara}>
                                <td class="fw-bold">${rank++}</td>
                                <td class="text-start ps-3">${siswa.nama}${mahkota}</td>
                                <td class="text-primary fw-bold">${siswa.skor_saw}</td>
                                <td>
                                    <span class="badge ${warnaBadge} px-3 py-2 text-uppercase" style="font-size: 0.85rem; letter-spacing: 0.5px;">
                                        ${siswa.rekomendasi_ai}
                                    </span>
                                </td>
                                <td class="text-secondary fw-bold">${skorMLMurni}</td>
                             </tr>`;
            });
            
            document.getElementById('tabelRanking').innerHTML = htmlData;
            document.getElementById('sectionHasil').style.display = 'block';
            document.getElementById('sectionHasil').scrollIntoView({ behavior: 'smooth' });
        } else {
            alert('Gagal memproses perankingan. Pastikan isi tabel sementara tidak kosong!');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kendala saat menghubungkan ke core engine server!');
    });
}

updateCounter();
</script>

</body>
</html>