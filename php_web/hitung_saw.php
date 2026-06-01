<?php
include 'koneksi.php';

// Ambil semua data siswa dari database
$query = mysqli_query($conn, "SELECT * FROM siswa");
$data = [];
while ($row = mysqli_fetch_assoc($query)) {
    $data[] = $row;
}

if (empty($data)) {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'empty', 'data' => []]);
    exit;
}

// Cari nilai Max dan Min untuk Normalisasi SAW
$max_pengetahuan  = max(array_column($data, 'nilai_pengetahuan'));
$max_keterampilan = max(array_column($data, 'nilai_keterampilan'));
$max_sikap        = max(array_column($data, 'nilai_sikap'));
$max_ekskul       = max(array_column($data, 'ekstrakurikuler'));
$max_pelanggaran  = max(array_column($data, 'poin_pelanggaran'));
$min_pelanggaran  = min(array_column($data, 'poin_pelanggaran'));

// Tentukan Bobot SAW
$w_pengetahuan  = 0.30;
$w_keterampilan = 0.25;
$w_sikap        = 0.20;
$w_ekskul       = 0.15;
$w_pelanggaran  = 0.10;

$hasil = [];

// Perulangan Perhitungan SAW + API KNN Python
    // SAW
foreach ($data as $row) {
    $r_pengetahuan  = floatval($row['nilai_pengetahuan']) / $max_pengetahuan;
    $r_keterampilan = floatval($row['nilai_keterampilan']) / $max_keterampilan;
    $r_sikap        = floatval($row['nilai_sikap']) / $max_sikap;
    $r_ekskul       = floatval($row['ekstrakurikuler']) / $max_ekskul;

    if ($max_pelanggaran == $min_pelanggaran) {
        $r_pelanggaran = 1.0;
    } else {
        $r_pelanggaran = (floatval($max_pelanggaran) - floatval($row['poin_pelanggaran'])) / (floatval($max_pelanggaran) - floatval($min_pelanggaran));
    }

    $skor = ($w_pengetahuan * $r_pengetahuan) + 
            ($w_keterampilan * $r_keterampilan) + 
            ($w_sikap * $r_sikap) + 
            ($w_ekskul * $r_ekskul) + 
            ($w_pelanggaran * $r_pelanggaran);

    // KNN
    $data_kirim = [
        "nilai_pengetahuan"  => floatval($row['nilai_pengetahuan']),
        "nilai_keterampilan" => floatval($row['nilai_keterampilan']),
        "nilai_sikap"        => floatval($row['nilai_sikap']),
        "ekstrakurikuler"    => floatval($row['ekstrakurikuler']),
        "poin_pelanggaran"   => floatval($row['poin_pelanggaran'])
    ];

    $ch = curl_init("http://127.0.0.1:8000/prediksi");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data_kirim));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    
    $response = curl_exec($ch);
    curl_close($ch);

    $hasil_api = json_decode($response, true);
    
    $rekomendasi_ai = isset($hasil_api['keterangan']) ? $hasil_api['keterangan'] : "Gagal Terhubung AI";
    $label_ai       = isset($hasil_api['label']) ? $hasil_api['label'] : 0;
    $skor_ml        = isset($hasil_api['probabilitas']) ? floatval($hasil_api['probabilitas']) : 0.0;

    $nama_fix = isset($row['nama_siswa']) ? $row['nama_siswa'] : (isset($row['nama']) ? $row['nama'] : 'Siswa');

    $hasil[] = [
        'id'                => $row['id'],
        'nama'              => (string)$nama_fix,
        'skor_saw'          => round($skor, 4),
        'r_pengetahuan'     => round($r_pengetahuan, 4),
        'r_keterampilan'    => round($r_keterampilan, 4),
        'r_sikap'           => round($r_sikap, 4),
        'r_ekskul'          => round($r_ekskul, 4),
        'r_pelanggaran'     => round($r_pelanggaran, 4),
        'rekomendasi_ai'    => $rekomendasi_ai,
        'label_ai'          => $label_ai,
        'skor_ml'           => $skor_ml
    ];
}

// Urutkan Ranking SAW
usort($hasil, fn($a, $b) => $b['skor_saw'] <=> $a['skor_saw']);

// Update hasil ranking ke database
foreach ($hasil as $rank => $item) { 
    $ranking = $rank + 1;
    $skor_akhir = $item['skor_saw'];
    $siswa_id = $item['id'];

    $query_simpan = "INSERT INTO hasil_saw (siswa_id, skor_saw, ranking) 
                     VALUES ($siswa_id, $skor_akhir, $ranking)
                     ON DUPLICATE KEY UPDATE skor_saw=$skor_akhir, ranking=$ranking";
    mysqli_query($conn, $query_simpan);
}

// Kirim data JSON
header('Content-Type: application/json');
echo json_encode(['status' => 'ok', 'data' => $hasil]);
?>