<div align="center">

<img src="assets/banner.png" alt="E-Ekskul" width="100%">

# E-Ekskul

**Aplikasi web pendaftaran ekstrakurikuler sekolah** — siswa mendaftar ekskul secara online, admin mengelola data dan memantau statistik dalam satu dashboard.

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479A1?logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?logo=bootstrap&logoColor=white)
![Chart.js](https://img.shields.io/badge/Chart.js-FF6384?logo=chartdotjs&logoColor=white)
![Status](https://img.shields.io/badge/status-tugas%20sekolah-blue)

</div>

---

## 📖 Tentang Proyek

Pendaftaran ekskul di banyak sekolah masih memakai kertas atau formulir manual, sehingga data sulit direkap. **E-Ekskul** memindahkan prosesnya ke web: siswa login dengan NIS, memilih ekskul, menuliskan alasan bergabung, lalu admin dapat melihat seluruh pendaftaran lengkap dengan grafik per ekskul.

Dibangun menggunakan PHP native (tanpa framework) dan MySQL.

## 🖼️ Tampilan

<table>
  <tr>
    <td align="center" width="50%">
      <img src="assets/login-siswa.png" alt="Login Siswa"><br>
      <b>Login Siswa</b><br>
      <sub>Masuk dengan NIS dan tanggal lahir</sub>
    </td>
    <td align="center" width="50%">
      <img src="assets/login-admin.png" alt="Login Admin"><br>
      <b>Login Admin</b><br>
      <sub>Masuk dengan username dan password</sub>
    </td>
  </tr>
  <tr>
    <td align="center" width="50%">
      <img src="assets/dashboard-siswa.png" alt="Dashboard Siswa"><br>
      <b>Dashboard Siswa</b><br>
      <sub>Ringkasan ekskul dan pendaftaran saya</sub>
    </td>
    <td align="center" width="50%">
      <img src="assets/dashboard-admin.png" alt="Dashboard Admin"><br>
      <b>Dashboard Admin</b><br>
      <sub>Statistik dan grafik pendaftaran per ekskul</sub>
    </td>
  </tr>
</table>

## ✨ Fitur

### 👨‍🎓 Siswa
- Login memakai **NIS + tanggal lahir** (tanpa perlu mengingat password)
- Dashboard ringkas: total ekskul, pendaftaran saya, dan total pendaftaran
- Melihat daftar ekskul beserta deskripsinya
- Mendaftar ekskul dengan alasan bergabung (minimal 10 karakter)
- Mencegah pendaftaran ganda ke ekskul yang sama
- Riwayat pendaftaran dan pembatalan pendaftaran

### 🛠️ Admin
- Dashboard statistik dengan **grafik batang dan pie** (Chart.js)
- CRUD **Data Siswa**, **Data Ekskul**, dan **Pendaftaran**
- Pencarian data (NIS, nama, kelas, nama ekskul)
- Kelola akun admin (tambah, edit, hapus) dengan pagination
- Ekskul yang sudah punya pendaftar tidak bisa dihapus (data tetap aman)

## 🧰 Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | PHP (mysqli + prepared statements) |
| Database | MySQL / MariaDB |
| Frontend | HTML, Bootstrap 5.3, Font Awesome, Google Fonts (Poppins) |
| Grafik | Chart.js |

## 🗂️ Struktur Folder

```
├── admin/          # Halaman admin (dashboard, siswa, ekskul, pendaftaran, kelola admin)
├── siswa/          # Halaman siswa (dashboard, daftar ekskul, form, riwayat)
├── verif/          # Login siswa, login admin, logout
├── muat/           # Layout bersama (header, footer, sidebar)
├── pengaturan/     # Koneksi database (db.php)
├── assets/         # Gambar untuk README
├── db_team5_ekskul.sql   # Skema database + data awal
└── index.php       # Pintu masuk (redirect ke login siswa)
```

## 🚀 Cara Menjalankan

### Prasyarat
- PHP 8.0+ dan MySQL/MariaDB (atau XAMPP / Laragon)

### Langkah

1. **Clone repo**
   ```bash
   git clone https://github.com/Faris-IT/e-ekskul.git
   cd e-ekskul
   ```

2. **Import database** — lewat phpMyAdmin (import `db_team5_ekskul.sql`) atau terminal:
   ```bash
   mysql -u root < db_team5_ekskul.sql
   ```

3. **Atur koneksi** di `pengaturan/db.php` bila user/password MySQL Anda berbeda (bawaan: `root` tanpa password).

4. **Jalankan** dari folder proyek:
   ```bash
   php -S localhost:8000
   ```
   Buka <http://localhost:8000>.

> ⚠️ **Penting:** menu sidebar memakai alamat absolut (`/admin/...`, `/siswa/...`), jadi proyek harus berjalan di **root** server. Dengan XAMPP, pakai virtual host atau letakkan isi proyek langsung di `htdocs/`, bukan di subfolder.

## 🔑 Akun Demo

| Peran | Halaman login | Kredensial |
|---|---|---|
| Admin | `/verif/login_admin.php` | username `admin` · password `admin123` |
| Siswa | `/verif/login_siswa.php` | NIS `12345` · tanggal lahir `2007-08-27` |

Akun ini hanya data contoh dari file SQL. **Ganti password admin** sebelum dipakai di luar uji coba.

## 🗄️ Database

Empat tabel dengan relasi `pendaftaran → siswa` dan `pendaftaran → ekstrakurikuler` (`ON DELETE CASCADE`), serta batasan unik agar satu siswa tidak mendaftar dua kali ke ekskul yang sama.

```
siswa ──< pendaftaran >── ekstrakurikuler        admin_users
```

## 🛣️ Rencana Pengembangan

- [ ] Hash password dengan `password_hash()` / `password_verify()`
- [ ] Proteksi CSRF dan hapus data lewat `POST` (bukan link `GET`)
- [ ] Status pendaftaran (menunggu / diterima / ditolak)
- [ ] Ekspor data pendaftaran ke Excel/PDF
- [ ] Pembimbing dan jadwal tiap ekskul

## 👥 Pembuat

| Nama | Peran |
|---|---|
| Muhammad Daffa | Frontend |
| Aldiansyah Muda Waskita | Frontend |
| Muhammad Zamar Hibatullah | Backend |
| Muhammad Faris | Backend |

## 📄 Lisensi

Proyek ini dibuat untuk keperluan pembelajaran.
