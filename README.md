# CRUD Komik dengan CodeIgniter 4

Aplikasi web untuk mengelola data komik. Proyek ini merupakan latihan pola MVC dan operasi CRUD dengan CodeIgniter 4.

## Fitur

- Tambah, ubah, hapus, dan lihat detail komik
- Unggah gambar sampul dengan validasi ukuran dan jenis berkas
- Daftar orang dengan pencarian dan paginasi
- Migrasi dan seeder untuk data orang

## Teknologi

- CodeIgniter 4
- PHP 7.2 atau lebih baru
- MySQL
- Faker

## Cara Menjalankan

Prasyarat: PHP, Composer, dan MySQL.

```bash
git clone https://github.com/rifkihariyanto25/Belajar_CRUD_PhpCodeigniter4.git
cd Belajar_CRUD_PhpCodeigniter4
composer install
cp env .env
```

Atur koneksi basis data pada `.env`, lalu impor `databasenya/komik.sql` yang memuat tabel komik dan orang. Setelah itu, jalankan server.

```bash
php spark serve
```

## Catatan

- Aplikasi tersedia di `http://localhost:8080`.
