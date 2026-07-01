# KarirIn - Portal Lowongan Kerja Berbasis Web

Proyek ini adalah sebuah platform portal lowongan kerja interaktif (Job Vacancy Portal) yang mengimplementasikan sistem Create, Read, Update, dan Delete (CRUD). Sistem ini memfasilitasi dua peran utama: **Pencari Kerja (Pengunjung)** dan **Admin (Perusahaan/Pengelola)**.

## 👤 Informasi Mahasiswa
* **Nama** : Dede Ahmad Fauzan
* **NIM** : 24260014
* **Jurusan** : Teknik Informatika (Semester 4)
* **Mata Kuliah** : Pemrograman Web

---

## 📝 Deskripsi Proyek
KarirIn dibangun menggunakan Native PHP, database MySQL, dan antarmuka responsif menggunakan Bootstrap 5. Terdapat animasi interaktif (menggunakan library Animate On Scroll/AOS dan CSS custom) untuk memberikan pengalaman UI/UX yang modern, bersih (clean), dan terasa premium layaknya website startup profesional.

### Fitur Utama:
1. **Pencari Kerja (Pengunjung):**
   - Melihat daftar lowongan kerja terbaru.
   - Melakukan filter pencarian lowongan kerja berdasarkan posisi, lokasi, dan jenis pekerjaan.
   - Mendaftar dan login akun.
   - Melamar pekerjaan dengan mengunggah Surat Lamaran (Cover Letter) dan CV berbasis PDF.
   - Memantau status lamaran kerja di "Dashboard Pengunjung" (Pending, Reviewed, Accepted, Rejected).
2. **Admin (Pengelola):**
   - Login menggunakan akun khusus Admin.
   - Dashboard Statistik (Total lowongan, lamaran masuk, dan lamaran menunggu review).
   - CRUD Lowongan Kerja (Menambah, mengedit, melihat detail, dan menghapus lowongan beserta logo perusahaannya).
   - Memantau dan mengelola lamaran yang masuk dari pengunjung (melihat Cover Letter, mengunduh CV, dan mengubah status lamaran).

---

## 🔐 Akses Login Penilaian
Untuk mencoba dan menilai fitur dalam aplikasi web ini, Anda dapat menggunakan akun yang sudah disediakan secara *default* di bawah ini:

### Akun Administrator (Kelola Data Lowongan & Lamaran)
* **Username** : `admin`
* **Password** : `admin123`

### Akun Pengunjung (Pencari Kerja)
* **Username** : `user`
* **Password** : `user123`

*(Catatan: Anda juga dapat membuat akun pengunjung/pencari kerja baru melalui fitur "Daftar Gratis" pada website).*

---

## 🚀 Cara Menjalankan Proyek (Setup)
1. Aktifkan **Apache** dan **MySQL** pada XAMPP/Laragon.
2. Buat database baru di phpMyAdmin dengan nama `jobdb`.
3. Import file `database.sql` (berada di dalam folder `job-vacancy`) ke dalam database `jobdb` untuk membuat tabel-tabel dan mengisi data *default* di atas.
4. Akses aplikasi melalui browser web (sesuaikan dengan nama folder proyek pada server lokal), contoh: `http://localhost/crud/job-vacancy/index.php`.

Terima kasih telah melakukan evaluasi terhadap hasil proyek mata kuliah Pemrograman Web ini!
