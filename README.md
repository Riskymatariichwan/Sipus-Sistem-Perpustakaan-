# SiPUS

Aplikasi web manajemen perpustakaan sekolah untuk project PustakaSiswa (opsi B).

## Fitur

- Autentikasi multi-role admin, petugas, dan anggota; password disimpan menggunakan `password_hash()`.
- Pendaftaran publik hanya untuk anggota; admin dapat membuat akun dengan role apa pun dan menonaktifkan akun.
- Katalog anggota dengan pencarian judul/pengarang dan filter kategori.
- Kelola buku, kategori, rak, anggota, serta status aktif/nonaktif.
- Peminjaman oleh anggota lewat katalog atau dicatat petugas/admin; sistem membatasi maksimal 3 buku aktif per anggota dan jatuh tempo 7 hari.
- Pengembalian oleh petugas/admin mengembalikan stok dan menghitung denda Rp1.000 per hari terlambat.
- Riwayat pinjaman anggota dan laporan admin dengan rentang tanggal serta tombol cetak browser.
- Validasi role, session, token CSRF, prepared statements, dan transaksi database untuk sirkulasi.

## Menjalankan dengan Laragon

1. Letakkan folder `PustakaSiswa` di `C:\laragon\www\PustakaSiswa`.
2. Jalankan Apache dan MySQL dari Laragon.
3. Impor `database.sql` ke MySQL melalui phpMyAdmin. Jika database sudah ada, jangan impor ulang karena skrip membuat tabel baru; gunakan database yang telah tersedia.
4. Atur koneksi di `config/database.php` atau environment variable `DB_HOST`, `DB_NAME`, `DB_USER`, dan `DB_PASS`.
5. Buka `http://localhost/PustakaSiswa/public/` (atau virtual host Laragon yang document root-nya diarahkan ke folder `public`).
6. Masuk dengan akun demo di bawah, lalu admin/petugas dapat mengisi kategori, rak, buku, serta anggota. Anggota juga dapat mendaftar dari halaman masuk.

Bawaan konfigurasi lokal: host `127.0.0.1`, database `pustaka_siswa`, user `root`, password kosong.

## Akun demo

| Role | Username | Kata sandi |
|---|---|---|
| Admin | `admin` | `admin123` |
| Petugas | `petugas` | `petugas123` |
| Anggota | `anggota` | `anggota123` |

Akun demo dibuat menggunakan script `php scripts/create_demo_accounts.php`. Untuk database yang sudah menggunakan migrasi role admin, script `php scripts/create_admin_demo.php` menambahkan admin demo. Ganti sandi demo jika sistem dipakai bersama.

## Alur pemakaian singkat

Admin/petugas menambahkan kategori dan rak, lalu memasukkan buku. Anggota daftar atau login, cari buku di katalog, kemudian menekan **Pinjam buku**. Sistem mencatat peminjaman dan mengurangi stok. Saat buku diterima kembali, petugas membuka menu **Sirkulasi** dan memilih **Proses kembali**; stok bertambah dan denda dihitung otomatis bila terlambat.

Untuk akses publik, arahkan document root web server ke direktori `public`. Jika menggunakan URL `/PustakaSiswa/public/` pada konfigurasi lokal, file sensitif di direktori proyek dilindungi oleh aturan Apache.
