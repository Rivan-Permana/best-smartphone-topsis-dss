# SPK TOPSIS - Sistem Pendukung Keputusan Pemilihan Smartphone Terbaik

Sistem Pendukung Keputusan berbasis web untuk pemilihan smartphone terbaik menggunakan metode TOPSIS (Technique for Order Preference by Similarity to Ideal Solution).

## 📋 Fitur Utama

- ✅ **Dashboard Interaktif** - Statistik dan ringkasan sistem
- ✅ **Manajemen Kriteria** - CRUD lengkap dengan pagination & search
- ✅ **Manajemen Alternatif** - CRUD smartphone dengan pencarian
- ✅ **Input Penilaian** - 3 mode input (matriks, individual, list)
- ✅ **Perhitungan TOPSIS** - Otomatis dengan 5 langkah detail
- ✅ **Hasil & Ranking** - Visualisasi lengkap dengan grafik
- ✅ **Responsive Design** - Tampilan optimal di semua perangkat
- ✅ **Modern UI** - Menggunakan Tailwind CSS

## 🎯 Studi Kasus

Sistem ini dibuat berdasarkan penelitian "Sistem Pendukung Keputusan Pemilihan Smartphone Terbaik dengan Menggunakan Metode TOPSIS pada Lucky Cell Ciracas" dengan kriteria:

### Kriteria Penilaian:
1. **C1 - Harga HP** (Cost) - Bobot: 4
2. **C2 - RAM HP** (Benefit) - Bobot: 2
3. **C3 - Memori HP** (Benefit) - Bobot: 4
4. **C4 - Processor HP** (Benefit) - Bobot: 3
5. **C5 - Kamera HP** (Benefit) - Bobot: 3

### Data Smartphone:
15 alternatif smartphone dari berbagai merek (Oppo, Vivo, Xiaomi, Samsung, iPhone, dll.)

## 🛠️ Teknologi

- **Backend:** PHP 7.4+
- **Database:** SQLite 3
- **Frontend:** HTML5, Tailwind CSS 3.x
- **Design Pattern:** MVC-like architecture

## 📦 Struktur Direktori

```
spk-smartphone/
├── assets/              # Assets (css, js, images)
├── classes/             # PHP Classes
│   └── topsis.php      # TOPSIS calculation engine
├── config/              # Configuration files
│   └── database.php    # Database connection
├── database/            # Database files
│   ├── init.sql        # Database schema & initial data
│   └── smartphone.db   # SQLite database (auto-created)
├── includes/            # Shared PHP files
│   ├── header.php      # Header & navigation
│   ├── footer.php      # Footer
│   └── functions.php   # Helper functions
├── index.php            # Dashboard
├── criteria.php         # Manage criteria
├── alternatives.php     # Manage alternatives
├── ratings.php          # Manage ratings
├── calculate.php        # TOPSIS calculation
├── results.php          # Results & ranking
└── README.md           # This file
```

## 🚀 Instalasi

### 1. Requirements
- PHP 7.4 atau lebih tinggi
- Web server (Apache/Nginx/Built-in PHP server)
- PDO SQLite extension enabled

### 2. Instalasi Lokal

```bash
# Clone atau extract project
cd spk-smartphone/

# Jalankan PHP built-in server
php -S localhost:8000

# Atau dengan XAMPP/WAMP
# Copy folder ke htdocs/www dan akses via browser
```

### 3. Konfigurasi
Database akan dibuat otomatis saat pertama kali aplikasi diakses. Data default (kriteria, alternatif, dan penilaian) sudah ter-populate otomatis.

### 4. Akses Aplikasi
Buka browser dan akses: `http://localhost:8000`

## 📖 Cara Penggunaan

### 1. Dashboard
- Lihat statistik sistem
- Akses cepat ke semua fitur
- Lihat top 3 smartphone terbaik

### 2. Kelola Kriteria
- Tambah/Edit/Hapus kriteria penilaian
- Set bobot dan tipe (Benefit/Cost)
- Fitur search dan pagination

### 3. Kelola Alternatif (Smartphone)
- Tambah/Edit/Hapus data smartphone
- Lengkapi deskripsi produk
- Pencarian berdasarkan nama/kode

### 4. Input Penilaian
**Mode Matriks:** Input semua nilai sekaligus dalam bentuk tabel
**Mode Individual:** Input nilai per smartphone per kriteria
**Mode List:** Lihat daftar semua penilaian yang sudah ada

### 5. Hitung TOPSIS
- Klik tombol "Jalankan Perhitungan TOPSIS"
- Lihat detail 5 langkah perhitungan:
  1. Matriks keputusan awal
  2. Matriks ternormalisasi
  3. Matriks ternormalisasi terbobot
  4. Solusi ideal positif & negatif
  5. Hasil akhir dengan jarak dan nilai preferensi

### 6. Lihat Hasil & Ranking
- Top 3 smartphone dengan podium
- Tabel lengkap semua ranking
- Visualisasi grafik nilai preferensi
- Opsi cetak hasil

## 🧮 Metode TOPSIS

TOPSIS (Technique for Order Preference by Similarity to Ideal Solution) memilih alternatif berdasarkan:
- **Jarak terdekat** ke solusi ideal positif (Y+)
- **Jarak terjauh** dari solusi ideal negatif (Y-)

### Formula Perhitungan:

1. **Normalisasi:**
   ```
   rij = xij / √(Σ xij²)
   ```

2. **Normalisasi Terbobot:**
   ```
   yij = wj × rij
   ```

3. **Jarak ke Ideal:**
   ```
   Di+ = √(Σ (yij - yi+)²)
   Di- = √(Σ (yij - yi-)²)
   ```

4. **Nilai Preferensi:**
   ```
   Vi = Di- / (Di+ + Di-)
   ```

Nilai V yang lebih besar menunjukkan alternatif yang lebih baik.

## 🎨 Fitur UI/UX

- **Responsive Design:** Tampilan optimal di desktop, tablet, dan mobile
- **Modern Interface:** Menggunakan Tailwind CSS dengan desain yang clean
- **Interactive Elements:** Hover effects, transitions, dan animations
- **Color Coding:**
  - Top 1: Gold/Yellow theme
  - Top 2-3: Silver/Gray theme
  - Benefit: Green badges
  - Cost: Red badges
- **User Feedback:** Alert messages untuk setiap aksi
- **Data Visualization:** Bar charts untuk nilai preferensi

## 📊 Database Schema

### Tables:
1. **criteria** - Data kriteria penilaian
2. **alternatives** - Data smartphone
3. **ratings** - Nilai penilaian
4. **calculation_results** - Hasil perhitungan TOPSIS

## 🔧 Kustomisasi

### Mengubah Kriteria:
Edit file `database/init.sql` atau gunakan interface web

### Menambah Alternatif:
Gunakan menu "Alternatif" > "Tambah Alternatif"

### Mengubah Bobot:
Edit kriteria melalui menu "Kriteria"

## 📝 Lisensi

Project ini dibuat untuk keperluan edukasi dan penelitian.

## 👨‍💻 Developer

Dikembangkan menggunakan PHP, SQLite, dan Tailwind CSS.

## 📞 Support

Untuk pertanyaan dan dukungan, silakan buka issue di repository ini.

## 🙏 Acknowledgments

- Penelitian: Lucky Cell Ciracas
- Metode: TOPSIS (Yoon & Hwang, 1981)
- Framework: Tailwind CSS
- Icons: Heroicons

---

**Happy Computing! 🚀**
