<?php
// upload_excel.php
include 'koneksi.php';

if (isset($_FILES['file_excel']['tmp_name'])) {
    $fileName = $_FILES['file_excel']['tmp_name'];
    
    if (($handle = fopen($fileName, "r")) !== FALSE) {
        // Mengecek apakah file menggunakan koma atau titik koma
        $barisPertama = fgets($handle);
        $separator = (strpos($barisPertama, ';') !== FALSE) ? ';' : ',';
        
        // Kembalikan pointer pembaca file ke baris paling atas
        rewind($handle);
        
        // Lewati baris pertama (Header kolom: Nama, Pengetahuan, dst)
        fgetcsv($handle, 1000, $separator);
        
        // Loop membaca data siswa
        while (($data = fgetcsv($handle, 1000, $separator)) !== FALSE) {
            
            // Membersihkan karakter aneh di kolom pertama
            $namaRaw = isset($data[0]) ? trim($data[0]) : '';
            $nama = mysqli_real_escape_string($conn, preg_replace('/[\x00-\x1F\x7F-\xFF]/', '', $namaRaw));
            
            // Data yang harus ada tidak boleh kosong
            if (!empty($nama) && !is_numeric($nama)) {
                $c1 = isset($data[1]) ? floatval(str_replace(',', '.', $data[1])) : 0;
                $c2 = isset($data[2]) ? floatval(str_replace(',', '.', $data[2])) : 0;
                $c3 = isset($data[3]) ? floatval(str_replace(',', '.', $data[3])) : 0;
                $c4 = isset($data[4]) ? floatval(str_replace(',', '.', $data[4])) : 0;
                $c5 = isset($data[5]) ? floatval(str_replace(',', '.', $data[5])) : 0;
                
                mysqli_query($conn, "INSERT INTO siswa (nama, nilai_pengetahuan, nilai_keterampilan, nilai_sikap, ekstrakurikuler, poin_pelanggaran) 
                                     VALUES ('$nama', $c1, $c2, $c3, $c4, $c5)");
            }
        }
        fclose($handle);
        header("Location: hasil.php?status=success");
        exit;
    }
}
header("Location: hasil.php?status=failed");
?>