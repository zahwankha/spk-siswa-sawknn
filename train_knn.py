import pandas as pd
import numpy as np
from sklearn.model_selection import train_test_split
from sklearn.neighbors import KNeighborsClassifier
from sklearn.preprocessing import StandardScaler
from sklearn.metrics import accuracy_score, classification_report
import joblib

print("=========================================")
print("Memulai Proses Pelatihan Model KNN Siswa")
print("=========================================")

try:
    # Membaca data dari file Dataset.csv
    df = pd.read_csv("Dataset.csv", decimal=",")
    print("✓ File Dataset.csv berhasil dibaca!")
    
    # Memisahkan Kriteria (X) dan Label Kelayakan (y)
    X = df[['nilai_pengetahuan', 'nilai_keterampilan', 'nilai_sikap', 'ekstrakurikuler', 'poin_pelanggaran']]
    y = df['label']

    X = X.astype(float)

    # Melakukan Standardisasi Skala Data (Scaling)
    scaler = StandardScaler()
    X_scaled = scaler.fit_transform(X)
    print("✓ Proses standardisasi data (scaling) sukses!")

    # Membagi data: 80% training, 20% testing
    X_train, X_test, y_train, y_test = train_test_split(X_scaled, y, test_size=0.2, random_state=42)

    # Membuat dan melatih model KNN (K=3)
    model_knn = KNeighborsClassifier(n_neighbors=3)
    model_knn.fit(X_train, y_train)
    print("✓ Model KNN berhasil dilatih menggunakan data training!")

    # Menguji tingkat akurasi
    y_pred = model_knn.predict(X_test)
    akurasi = accuracy_score(y_test, y_pred)

    print("\n--- HASIL EVALUASI KECERDASAN AI ---")
    print(f"Tingkat Akurasi Model KNN: {akurasi * 100:.1f}%")
    print("\nLaporan Klasifikasi Detail:")
    print(classification_report(y_test, y_pred, zero_division=0))

    # 7. Menyimpan model dan scaler ke dalam file fisik .pkl
    joblib.dump(model_knn, 'model_siswa_knn.pkl')
    joblib.dump(scaler, 'scaler_siswa.pkl')
    print("\n[SUKSES] File 'model_siswa_knn.pkl' & 'scaler_siswa.pkl' telah lahir di folder Anda!")

except Exception as e:
    print("\n[ERROR] Terjadi kendala saat memproses data:")
    print(str(e))

print("=========================================")