# Sistem Informasi Akademik (SIAKAD) Sederhana

## 👤 Author
- **Nama:** Anisa Luthfiah
- **NPM:** 5520124100
- **Kelas:** IF D 24
- **Dosen Pengampu:** Lalan Jaelani, ST., M.Kom

## 📝 Deskripsi Aplikasi
Aplikasi ini adalah Sistem Informasi Akademik (SIAKAD) sederhana berbasis web yang dibangun menggunakan framework Laravel. Aplikasi ini mensimulasikan pengelolaan data akademik kampus, meliputi manajemen data Dosen, Mahasiswa, Mata Kuliah, Jadwal Perkuliahan, serta Kartu Rencana Studi (KRS). Aplikasi ini dilengkapi dengan sistem autentikasi berbasis role (Admin dan Mahasiswa) serta fitur-fitur bonus seperti pencarian data, dashboard statistik, dan export KRS ke PDF.

##  Link Hosting 
- **URL Aplikasi:** http://anisasiakad.infinityfreeapp.com/login

## 📖 Penjelasan Fungsi Halaman

✨ Fitur Utama
🔐 Authentication
    -Login
    -Logout
    -Role Admin
    -Role Mahasiswa
    -Middleware Authorization

### 1. Halaman Login 
Halaman autentikasi untuk masuk ke dalam sistem. Terdapat 2 role pengguna: Admin dan Mahasiswa.
-👨‍💼 Admin
    Mengelola data dosen
    Mengelola data mahasiswa
    Mengelola data mata kuliah
    Mengelola jadwal perkuliahan
    Melihat dashboard statistik

-👨‍🎓 Mahasiswa
    Login ke sistem
    Mengambil mata kuliah (KRS)
    Membatalkan KRS
    Melihat total SKS
    Melihat jadwal kuliah
    Mengunduh KRS dalam format PDF

### 2. Dashboard Admin
Halaman utama untuk Admin yang menampilkan statistik ringkasan data (Total Dosen, Mahasiswa, Mata Kuliah, Jadwal, dan KRS) serta menu navigasi untuk mengelola data.
    -Statistik jumlah Dosen
    -Statistik jumlah Mahasiswa
    -Statistik jumlah Mata Kuliah
    -Statistik jumlah Jadwal
    -Statistik jumlah KRS

### 3. Manajemen Data (Admin)
- **Data Dosen:** Halaman untuk melihat, menambah, mengedit, menghapus, dan mencari data dosen.
- **Data Mahasiswa:** Halaman untuk mengelola data mahasiswa beserta dosen pembimbingnya.
- **Data Mata Kuliah:** Halaman untuk mengelola daftar mata kuliah dan bobot SKS.
- **Data Jadwal:** Halaman untuk mengatur jadwal perkuliahan (dosen pengajar, hari, jam, dan kelas).

### 4. Dashboard Mahasiswa
Halaman utama untuk mahasiswa yang berisi menu untuk mengelola KRS dan melihat jadwal perkuliahan.

### 5. Kartu Rencana Studi (KRS)
Halaman khusus mahasiswa untuk mengambil mata kuliah (input KRS), membatalkan mata kuliah (drop), melihat total SKS yang diambil, dan mendownload KRS dalam format PDF.

### 6. Jadwal Perkuliahan (Mahasiswa)
Halaman untuk mahasiswa melihat jadwal kuliah yang telah diatur oleh admin.

### 7. Export KRS ke PDF
Mahasiswa dapat mendownload Kartu Rencana Studi dalam format PDF yang rapi dan siap cetak. PDF berisi informasi lengkap: data mahasiswa, daftar mata kuliah yang diambil, total SKS, dan tanda tangan dosen pembimbing.

### 8. Pencarian & Filter Data
Setiap halaman manajemen data (Dosen, Mahasiswa, Mata Kuliah, Jadwal) dilengkapi dengan fitur pencarian real-time. Admin dapat mencari berdasarkan:
- **Dosen:** Nama atau NIDN
- **Mahasiswa:** Nama atau NPM
- **Mata Kuliah:** Nama atau Kode MK
- **Jadwal:** Nama matkul, nama dosen, hari, atau kelas

### 9. Dashboard Statistik
Dashboard Admin menampilkan 5 kartu statistik real-time:
- Total Dosen
- Total Mahasiswa
- Total Mata Kuliah
- Total Jadwal
- Total Transaksi KRS

## 🛠️ Teknologi yang Digunakan
- **Framework:** Laravel 11
- **Database:** MySQL
- **Frontend:** Blade Template, Tailwind CSS
- **Library:** DomPDF (untuk export PDF)
- laravel breeze

## 🔐 👤 Default Accounts

**Admin:** 👨‍💼
- Email: `admin@siakad.com`
- Password: `123456`

**Mahasiswa:** 👨‍🎓
- Email: `anisa@student.com`
- Password: `654321`

## 📸 Screenshots Aplikasi

### 1. Halaman Login
![Halaman Login](screenshots/login.png)

### 2. Dashboard Admin & Statistik
![Dashboard Admin](screenshots/dashboard-admin.png)

### 3. Data Dosen dengan Fitur Pencarian
![Data Dosen](screenshots/data-dosen.png)

### 4. Data Mahasiswa
![Data Mahasiswa](screenshots/data-mahasiswa.png)

### 5. Data Mata Kuliah
![Data Mata Kuliah](screenshots/data-matkul.png)

### 6. Data Jadwal
![Data Jadwal](screenshots/data-jadwal.png)

### 7. Dashboard Mahasiswa
![Dashboard Mahasiswa](screenshots/dashboard-mahasiswa.png)

### 8. Halaman KRS Mahasiswa
![KRS Mahasiswa](screenshots/krs-mahasiswa.png)

### 9. Export KRS ke PDF
![Export PDF](screenshots/export-pdf.png)

---
**Dibuat untuk Tugas Besar Mata Kuliah Pemrograman Web II**