import pandas as pd

try:
    # Membaca file dataset
    df = pd.read_csv("Dataset.csv")
    
    # Menghitung skor total kriteria untuk menentukan label kelayakan
    # (Nilai ditambah, poin pelanggaran dikurangi)
    skor_total = df['nilai_pengetahuan'] + df['nilai_keterampilan'] + df['nilai_sikap'] + df['ekstrakurikuler'] - df['poin_pelanggaran']
    
    # Mengambil nilai tengah (median) utk batasan
    batasan = skor_total.median()
    df['label'] = (skor_total >= batasan).astype(int)
    
    # Menyimpan kembali ke file Dataset.csv yang sama
    df.to_csv("Dataset.csv", index=False)
    
    print("=========================================================")
    print("[SUKSES] Kolom 'label' berhasil ditambahkan ke Dataset.csv!")
    print(f"Distribusi Kelayakan: {df['label'].value_counts().to_dict()}")
    print("=========================================================")
    print("Sekarang silakan jalankan perintah: python train_knn.py")

except Exception as e:
    print(f"Terjadi kesalahan: {str(e)}")