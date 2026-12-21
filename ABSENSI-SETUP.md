# Setup Backend Absensi

Backend absensi berada di `config.php`, `login.php`, `attendance.php`, `logout.php`, dan `export.php`.

## Kebutuhan hosting

- PHP 8.1 atau lebih baru
- PDO MySQL (`pdo_mysql`) aktif
- Folder privat satu tingkat di atas folder website boleh dibuat untuk menyimpan upload

Saat pertama kali dibuka, sistem otomatis membuat tabel MariaDB dan folder `attendance-uploads`.
Folder upload dibuat satu tingkat di atas folder website, bukan di dalam `public_html`.

Edit `config.php` di hosting dan ganti `GANTI_DENGAN_PASSWORD_DATABASE` dengan password user database.

## Login awal

- Username: `admin`
- Password: `admin123!`

Ganti kredensial awal sebelum website dipakai publik.

## Pencegahan data double

Admin mendaftarkan satu `Nomor Anggota` untuk setiap personel. Database memakai aturan unik gabungan `Nomor Anggota + Tanggal WIB`. Jika orang yang sama mengirim absensi lagi pada tanggal yang sama, data lama diperbarui. Tidak dibuat baris baru.

Satu personel tetap ditampilkan sebagai satu baris pada rekap. Kolom tanggal berisi `H` jika hadir dan `A` jika belum ada absensi pada tanggal tersebut.

## Screenshot

File gambar disimpan di folder `attendance-uploads`, sedangkan nama/path file dicatat di database. Hanya JPG, PNG, dan WEBP maksimal 5 MB yang diterima.

File `.htaccess` juga menonaktifkan directory listing dan memblokir akses langsung ke file database, konfigurasi, log, serta folder upload.

## Alur penggunaan

1. Admin login dari tombol `Login` di navbar.
2. Admin membuka `members.php` dan mendaftarkan Nomor Anggota beserta identitas personel.
3. Anggota membuka section `Absensi` di halaman awal, memasukkan Nomor Anggota, memilih jenis absensi, lalu mengirim screenshot.
4. Sistem mencari identitas dari Nomor Anggota dan mengisi rekap tanggal berjalan secara otomatis.

## Excel

Tombol `Excel CSV` mengunduh rekap bulan yang sedang dipilih. File CSV UTF-8 dapat dibuka langsung menggunakan Microsoft Excel dan berisi satu kolom untuk setiap tanggal bulan tersebut.
