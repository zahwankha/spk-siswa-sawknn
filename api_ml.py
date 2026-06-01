from fastapi import FastAPI
from pydantic import BaseModel
import pandas as pd
import numpy as np
from sklearn.neighbors import KNeighborsClassifier
from sklearn.preprocessing import MinMaxScaler
import os

app = FastAPI(title="Core Engine AI KNN - Penentuan Siswa Berprestasi")

# Mendefinisikan struktur data input yang dikirim dari PHP (Sesuai Kriteria)
class DataSiswa(BaseModel):
    nilai_pengetahuan: float
    nilai_keterampilan: float
    nilai_sikap: float
    ekstrakurikuler: float
    poin_pelanggaran: float

# Dataset training & training model
# Nama CSV datanya harus sesuai
csv_file = "Dataset.csv"

if os.path.exists(csv_file):
    df = pd.read_csv(csv_file)
    
    # Memisahkan Fitur Kriteria (X) dan Label Kelayakan (y)
    X_train = df[['nilai_pengetahuan', 'nilai_keterampilan', 'nilai_sikap', 'ekstrakurikuler', 'poin_pelanggaran']].values
    y_train = df['label'].values # Angka 1 layak, 0 tidak layak
    
    # Normalisasi kriterianya menggunakan rentang 0-1 agar perhitungan jarak KNN sesuai
    scaler = MinMaxScaler()
    X_train_scaled = scaler.fit_transform(X_train)
    
    # Parameter KNN: 11
    model_knn = KNeighborsClassifier(n_neighbors=11, weights='uniform')
    model_knn.fit(X_train_scaled, y_train)
    
    print("=== [SUKSES] Model AI KNN Berbobot Jarak Berhasil Dilatih ===")
else:
    print(f"=== [PERINGATAN] File {csv_file} tidak ditemukan! Model gagal dilatih ===")

# API untuk menerima dan memprediksi data dari PHP
@app.post("/prediksi")
def prediksi_kelayakan(siswa: DataSiswa):
    # Jika dataset belum siap, kembalikan respon default aman
    if not os.path.exists(csv_file):
        return {"label": 0, "probabilitas": 0.0, "keterangan": "Dataset Tidak Ditemukan"}
        
    # Mengambil data dari PHP, ubah menjadi bentuk array 2D
    data_baru = np.array([[
        siswa.nilai_pengetahuan,
        siswa.nilai_keterampilan,
        siswa.nilai_sikap,
        siswa.ekstrakurikuler,
        siswa.poin_pelanggaran
    ]])
    
    # Melakukan normalisasi
    data_baru_scaled = scaler.transform(data_baru)
    
    # Memprediksi Label Akhir (1 atau 0)
    label_prediksi = int(model_knn.predict(data_baru_scaled)[0])
    
    # Menghitung skor probabilitas KNN 
    skor_probabilitas = model_knn.predict_proba(data_baru_scaled)[0]
    skor_yakin = float(skor_probabilitas[label_prediksi])
    
    keterangan_status = "LAYAK DIREKOMENDASIKAN" if label_prediksi == 1 else "BELUM MEMENUHI (PERLU EVALUASI)"
    
    # Hasil akhirnya kembali ke PHP hitung_saw.php (formatnya JSON)
    return {
        "label": label_prediksi,
        "probabilitas": skor_yakin,
        "keterangan": keterangan_status
    }