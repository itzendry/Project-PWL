# Kuliner App - Lokasi Kuliner & Review Jajanan

Aplikasi CodeIgniter 4 dengan fitur Autentikasi & Otorisasi (Session + Filter).

---

## Instalasi

1. Clone project
2. Jalankan: composer install
3. Buat database: proyek_kuliner
4. Konfigurasi file .env
5. Ubah timezone di app/Config/App.php menjadi Asia/Jakarta
6. Jalankan: php spark migrate
7. Jalankan: php spark db:seed UserSeeder
8. Jalankan: php spark db:seed KulinerSeeder
9. Jalankan: php spark db:seed ReviewSeeder
10. Jalankan: php spark serve
11. Buka: http://localhost:8080

---

## Konfigurasi .env
database.default.hostname = localhost
database.default.database = proyek_kuliner
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi

text

---

## Akun Demo

Admin:
- Email: admin@gmail.com
- Password: 123456

User:
- Email: user@gmail.com
- Password: 123456

---

## Hak Akses

Admin:
- Lihat Kuliner
- Tambah Kuliner
- Hapus Kuliner
- Tambah Review
- Hapus Semua Review

User:
- Lihat Kuliner
- Tambah Review
- Hapus Review Sendiri

Tamu:
- Lihat Kuliner
- Register

---

## Struktur Database

3 Tabel: users -> kuliner -> review

users: id, nama, email, password, role (admin/user), created_at
kuliner: id, user_id, nama, deskripsi, alamat, kategori (Makanan/Minuman), created_at
review: id, user_id, kuliner_id, rating (1-5), komentar, created_at

---

## Route & Proteksi

/login -> Publik
/register -> Publik
/kuliner -> Publik
/admin/* -> Filter role:admin
/review/store -> Filter auth
/review/delete -> Filter auth

---

## Filter

AuthFilter: Cek apakah user sudah login
RoleFilter: Cek role user (admin/user)

---

## Session

Data yang disimpan: id_user, nama, email, role

---

## Tech Stack

- CodeIgniter 4
- MySQL
- Google Material Icons
- Session + Filter

---

## Warna

280905 | 740A03 | C3110C | E6501B

---