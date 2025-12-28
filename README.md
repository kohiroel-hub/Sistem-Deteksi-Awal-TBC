🧩 1. Pendahuluan

Sistem ini dibuat untuk membantu deteksi awal TBC melalui antarmuka web. Aplikasi ini kemungkinan memuat form input data, pemrosesan hasil deteksi, dan penyimpanan ke database. Struktur bahasa menunjukkan penggunaan PHP, JavaScript, CSS, dan koneksi database MySQL. 
GitHub

🧠 2. Requirement / Kebutuhan Sistem

Pastikan komputer/server memenuhi hal berikut:

📌 Perangkat Lunak

Web server
– Apache (disarankan XAMPP/LAMPP/WAMP)

PHP (≥ versi 7)
– Sebagian patch disebutkan “PATCH PHP 7” di repositori. 
GitHub

MySQL / MariaDB

Browser Web Modern

Editor (opsional) – VSCode, Sublime

🗂️ 3. Struktur Direktori Utama

Berikut beberapa folder/file penting yang terlihat:

admin/              – Panel admin (kemungkinan)
assets/             – Gambar / CSS / JS pendukung
main/               – Bagian front user
plugins/            – Plugin tambahan
MOHON DIBACA.txt    – Catatan/README awal
index.php           – Halaman utama
koneksi.php         – File koneksi database
db-spcovid.sql      – Data SQL (bisa basis data atau contoh struktur)


📌 Catatan: Nama folder/ file menunjukkan struktur klasik web PHP. 
GitHub

🛠️ 4. Instalasi
4.1 Download Kode

Unduh atau clone repositorinya:

git clone https://github.com/kohiroel-hub/Sistem-Deteksi-Awal-TBC.git

4.2 Setup Web Server

Letakkan repo di folder server, mis:
htdocs/Sistem-Deteksi-Awal-TBC

Pastikan Apache dan MySQL berjalan.

4.3 Database Setup

Buka phpMyAdmin (biasanya http://localhost/phpmyadmin
)

Buat database baru, misal:
tb_deteksi

Import file SQL:
– db-spcovid.sql (jika ini berisi struktur tabel & data primer)

Catatan: Saya tidak bisa membuka isi SQL, tapi biasanya file ini berisi struktur tabel & mungkin data sampel.

🔌 5. Konfigurasi Koneksi Database

Buka file koneksi.php dan edit bagian:

<?php
$host = "localhost";
$user = "root";
$pass = "";        // jika pakai XAMPP, password biasanya kosong
$db   = "tb_deteksi";
$conn = mysqli_connect($host,$user,$pass,$db);
?>


Ganti variabel agar sesuai dengan setup MySQL kamu.

🚀 6. Menjalankan Aplikasi

Setelah setup, buka browser:

http://localhost/Sistem-Deteksi-Awal-TBC/


Halaman utama (index.php) akan muncul.

Navigasikan ke form deteksi atau login admin (jika ada).

👩‍💻 7. Penggunaan
7.1 Halaman Utama

Bisa jadi berisi form pengisian data (mis: nama, usia, gejala, dll.).

Pengguna memasukkan input.

7.2 Proses Deteksi

Data yang diinput akan disimpan/ dianalisa.

Hasil bisa tampil sebagai:
– Status potensi TBC
– Rekomendasi tindak lanjut

Catatan: Pola implementasi model deteksi tidak jelas tanpa kode sumber model/algoritma NLP/AI.

7.3 Panel Admin

Akses folder admin/ untuk fitur manajemen (tabel data hasil, pengguna, laporan, dll.).

Login biasanya diperlukan.

🧪 8. Troubleshooting / Error Umum
❗ Fatal error seperti:
fatal: unable to auto-detect email address ...


Artinya pada mesin lokal git belum ter-konfigurasi:

git config --global user.email "you@example.com"
git config --global user.name "Your Name"


Ini bukan error dari aplikasi web — hanya pesan Git saat kamu commit.

🗃️ 9. Tips Pemeliharaan

✔ Backup database secara berkala
✔ Perbarui PHP jika muncul notifikasi keamanan
✔ Gunakan password database yang aman

📄 10. Penutup

Manual ini memberikan panduan dasar instalasi, konfigurasi, dan penggunaan awal aplikasi. Untuk dokumentasi lebih mendalam (mis. flow aplikasi, detail database, atau deteksi model), sebaiknya periksa isi file dalam repository, dokumentasi internal, atau tanya langsung pengembang utama.
