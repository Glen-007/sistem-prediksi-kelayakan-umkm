# Sistem Prediksi Kelayakan Bantuan UMKM — Kota Pematangsiantar

Aplikasi prototype PHP Native + MySQL dengan algoritma K-Nearest Neighbor (KNN).

## 1. Kebutuhan
- XAMPP (Apache + MySQL/MariaDB)
- PHP 8.0 atau lebih baru (disarankan PHP 8.1+)
- Ekstensi PDO MySQL aktif
- Browser modern

## 2. Instalasi
1. Ekstrak folder `sistem_bantuan_umkm` ke `C:\xampp\htdocs\`.
2. Buka XAMPP Control Panel, jalankan **Apache** dan **MySQL**.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih menu **Import**, pilih file `database.sql`, lalu klik **Import/Go**.
   - File SQL membuat database `db_bantuan_umkm`, tabel, dan data contoh.
5. Jika username/password MySQL XAMPP berbeda, sesuaikan `config/database.php`.
6. Buka `http://localhost/sistem_bantuan_umkm/setup_admin.php`.
7. Buat akun administrator. Gunakan password minimal 8 karakter.
8. Setelah akun berhasil dibuat, **hapus file `setup_admin.php`** dari folder aplikasi.
9. Buka `http://localhost/sistem_bantuan_umkm/login.php`, lalu login dengan akun yang dibuat.

## 3. Cara menggunakan
1. Login ke aplikasi.
2. Buka **Data UMKM** untuk menambah atau mengubah data calon.
3. Buka **Dataset KNN** untuk memeriksa data latih dan label kelas.
4. Ganti dataset sintetis dengan data historis yang sah dan telah diverifikasi.
5. Buka **Prediksi Kelayakan**, pilih calon UMKM dan nilai K (3, 5, atau 7).
6. Lihat hasil prediksi, suara tetangga, dan jarak Euclidean.
7. Buka **Laporan** untuk melihat riwayat dan mencetak laporan melalui browser.

## 4. Atribut KNN
- Omzet bulanan (numerik)
- Pendapatan bersih bulanan (numerik)
- Lama usaha dalam bulan (numerik)
- Jumlah karyawan (numerik)
- Modal usaha (numerik)
- Kepemilikan tempat (kategori: milik sendiri/sewa)
- Pernah menerima bantuan (kategori: ya/tidak)

Fitur numerik dinormalisasi menggunakan Min-Max berdasarkan nilai minimum dan maksimum dataset latih. Kategori dikodekan biner. Jarak dihitung dengan Euclidean. K kelas ditentukan melalui voting mayoritas; jika seri, label tetangga terdekat dipakai.

## 5. Catatan metodologi dan penggunaan yang bertanggung jawab
- Baris dataset bawaan adalah **data sintetis/dummy** untuk menguji aplikasi, bukan data lapangan Pematangsiantar dan bukan aturan resmi bantuan.
- Label “Layak/Tidak Layak” pada dataset demo dibuat hanya untuk contoh teknis. Jangan gunakan untuk memutuskan hak bantuan nyata.
- Sebelum penelitian/operasional, tentukan kriteria dan label berdasarkan regulasi program yang berlaku, konsultasikan dengan dinas/petugas terkait, dan gunakan data yang sah, akurat, cukup, representatif, serta dianonimkan.
- Jangan masukkan atribut sensitif atau atribut yang tidak relevan. Periksa ketimpangan kesalahan antar kelompok yang relevan secara hukum dan etis.
- Evaluasi model pada data uji terpisah (misalnya confusion matrix, accuracy, precision, recall, F1-score), lakukan validasi silang dan pemilihan K. Aplikasi demo ini belum menyediakan modul evaluasi tersebut.
- Prediksi KNN hanya rekomendasi pendukung. Petugas wajib memverifikasi dokumen, melakukan penilaian sesuai ketentuan, menyediakan koreksi data/banding, dan menetapkan keputusan akhir melalui proses manusia yang transparan.
- Nilai “proporsi voting” bukan probabilitas model bahwa prediksi benar.
- NIK adalah data pribadi. Batasi akses, jangan gunakan data nyata tanpa dasar yang sah, dan terapkan pengamanan serta kebijakan retensi yang sesuai.

## 6. Struktur folder
```text
sistem_bantuan_umkm/
├── assets/css/style.css
├── config/database.php
├── includes/functions.php
├── includes/header.php
├── includes/footer.php
├── umkm/
├── dataset/
├── prediksi/
├── laporan/
├── database.sql
├── login.php
├── setup_admin.php
├── logout.php
├── dashboard.php
└── README.md
```

## 7. Troubleshooting
- **Koneksi database gagal:** pastikan MySQL hidup, nama database benar, dan kredensial pada `config/database.php` sesuai.
- **404 Not Found:** pastikan folder berada di `htdocs/sistem_bantuan_umkm`.
- **Tidak bisa login:** buat akun melalui `setup_admin.php` sebelum menghapus file setup.
- **Jumlah dataset kurang:** K harus sama dengan atau lebih kecil dari jumlah baris dataset.
- **Tampilan tanpa font eksternal:** aplikasi tetap berjalan; font Google hanya penyempurna tampilan.
