<?php
// simpan_manual.php
include 'koneksi.php';

// Ambil data yang dikirim oleh JavaScript AJAX
$nama = mysqli_real_escape_string($conn, $_POST['nama']);
$c1   = floatval($_POST['c1']);
$c2   = floatval($_POST['c2']);
$c3   = floatval($_POST['c3']);
$c4   = floatval($_POST['c4']);
$c5   = floatval($_POST['c5']);

if (!empty($nama)) {
    // Masukkan data siswa baru ke database MySQL
    $query = "INSERT INTO siswa (nama, nilai_pengetahuan, nilai_keterampilan, nilai_sikap, ekstrakurikuler, poin_pelanggaran) 
              VALUES ('$nama', $c1, $c2, $c3, $c4, $c5)";
              
    if (mysqli_query($conn, $query)) {
        echo json_encode(['status' => 'success', 'message' => 'Data berhasil disimpan ke database']);
    } else {
        echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Nama tidak boleh kosong']);
}
?>