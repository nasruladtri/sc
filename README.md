# Sistem Cerdas Analisis Sentimen Komentar

## 📋 Deskripsi Proyek
Sistem analisis sentimen berbasis web yang menggunakan algoritma **Naive Bayes Classifier** untuk mengklasifikasikan komentar menjadi tiga kategori: **Positif**, **Negatif**, dan **Netral**. Proyek ini dibangun menggunakan PHP native dan MySQL, di-containerize dengan Docker untuk kemudahan deployment.

## 🚀 Tech Stack
- **Backend**: PHP 8.0 (Native)
- **Database**: MySQL 5.7
- **Web Server**: Apache
- **Frontend**: HTML, CSS
- **Container**: Docker & Docker Compose

## 📁 Struktur Folder
```
Sistem Cerdas/
├── docker-compose.yml      # Konfigurasi Docker Compose
├── Dockerfile              # Docker image untuk PHP + Apache
├── db/
│   └── init.sql           # Script inisialisasi database
└── src/
    ├── index.php          # Aplikasi utama + Naive Bayes
    ├── koneksi.php        # Koneksi database
    └── style.css          # Styling modern & responsif
```

## 🧠 Algoritma Naive Bayes

### Formula Dasar
```
P(Class|Document) = P(Class) × ∏ P(Word_i|Class)
```

### Komponen Utama:

1. **Prior Probability**
   ```
   P(Class) = Count(Class) / Total Documents
   ```

2. **Likelihood with Laplace Smoothing**
   ```
   P(Word|Class) = (Count(Word in Class) + 1) / (Total Words in Class + Vocabulary Size)
   ```
   - Smoothing factor α = 1 untuk menghindari probabilitas nol

3. **Posterior Probability** (menggunakan log untuk menghindari underflow)
   ```
   log P(Class|Document) = log P(Class) + Σ log P(Word_i|Class)
   ```

## 🛠️ Cara Menjalankan

### Prasyarat
- Docker Desktop terinstall
- Port 8080 dan 3306 tersedia

### Langkah-langkah:

1. **Clone atau download proyek ini**
   ```bash
   cd "c:\Users\rendy\Desktop\Sistem Cerdas"
   ```

2. **Build dan jalankan container**
   ```bash
   docker-compose up -d
   ```

3. **Tunggu beberapa saat** hingga container siap (database initialization)

4. **Akses aplikasi**
   ```
   http://localhost:8080
   ```

5. **Untuk melihat logs** (optional)
   ```bash
   docker-compose logs -f
   ```

6. **Untuk menghentikan aplikasi**
   ```bash
   docker-compose down
   ```

## 📊 Dataset Training

Sistem ini menggunakan 20 data latih yang tersimpan di tabel `dataset_komentar`:
- **7 komentar Positif** (barang bagus, pelayanan memuaskan, dsb.)
- **7 komentar Negatif** (pengiriman lambat, kecewa, dsb.)
- **6 komentar Netral** (standar saja, biasa, dsb.)

Dataset akan otomatis di-load saat container pertama kali dijalankan melalui `init.sql`.

## 🎨 Fitur UI

- ✅ **Modern & Clean Design** dengan gradient background
- ✅ **Color-coded results**:
  - 🟢 Positif: Hijau
  - 🔴 Negatif: Merah
  - ⚪ Netral: Abu-abu
- ✅ **Responsive** untuk desktop dan mobile
- ✅ **Animasi smooth** untuk interaksi yang menarik
- ✅ **Probability visualization** dengan bar chart
- ✅ **Token display** menampilkan kata-kata yang dianalisis

## 🧪 Contoh Penggunaan

### Input 1:
```
"Produk sangat bagus dan berkualitas tinggi"
```
**Output**: **Positif** 😊

### Input 2:
```
"Kecewa dengan pelayanan yang sangat buruk"
```
**Output**: **Negatif** 😞

### Input 3:
```
"Biasa saja tidak terlalu istimewa"
```
**Output**: **Netral** 😐

## 🔧 Konfigurasi Docker

### Web Service (PHP + Apache)
- **Port**: 8080:80
- **Volume**: `./src` mounted ke `/var/www/html`
- **Dependencies**: mysqli extension

### Database Service (MySQL)
- **Port**: 3306:3306
- **Database**: `db_sentimen`
- **User**: root
- **Password**: root123
- **Auto-init**: Via `/docker-entrypoint-initdb.d/init.sql`

## 📝 Troubleshooting

### Container tidak bisa start?
```bash
# Cek status container
docker-compose ps

# Lihat logs untuk error
docker-compose logs
```

### Port sudah terpakai?
Edit `docker-compose.yml` dan ubah port mapping:
```yaml
ports:
  - "8081:80"  # Ubah 8080 ke port lain
```

### Database tidak terkoneksi?
Pastikan service `db` sudah running dan tunggu beberapa detik untuk inisialisasi.

## 📚 Referensi

- **Naive Bayes Algorithm**: [Wikipedia](https://en.wikipedia.org/wiki/Naive_Bayes_classifier)
- **Laplace Smoothing**: [Stanford NLP](https://nlp.stanford.edu/IR-book/html/htmledition/naive-bayes-text-classification-1.html)
- **Docker Documentation**: [docker.com](https://docs.docker.com/)

## 👨‍💻 Author

Sistem Cerdas - 2026
Sentiment Analysis using Naive Bayes Classifier

---

**Selamat Mencoba! 🚀**
