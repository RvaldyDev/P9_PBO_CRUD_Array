# Integrasi OOP pada CRUD Mahasiswa (PBO Pertemuan 09)

**Universitas Muhammadiyah Sukabumi**

## 🎯 Tujuan
Mengintegrasikan konsep OOP PHP 8+ (`class`, `object`, `encapsulation`, `inheritance`, `__call` overloading, `overriding`, dan `polymorphism`) pada aplikasi CRUD berbasis array dan session tanpa database.

## ⚙️ Kebutuhan
- **PHP 8+** (XAMPP — hanya **Apache** yang dijalankan; MySQL tidak diperlukan)

## 🚀 Cara Menjalankan
1. Nyalakan **Apache** di XAMPP Control Panel.
2. Pastikan folder proyek berada di `htdocs` (contoh: `D:\xampp\htdocs\P9_PBO`).
3. Buka `http://localhost/P9_PBO/` di browser untuk aplikasi CRUD.
4. Buka `http://localhost/P9_PBO/uji_oop.php` untuk eksperimen OOP.

## 📁 Struktur Folder

```text
P9_PBO/
├── Mahasiswa.php       # Model Mahasiswa, turunan (Reguler, Beasiswa, Prestasi), factory, dan polimorfisme UKT
├── DataMahasiswa.php   # Pengelola array dan operasi CRUD (tambah, ubah, hapus, validasi NIM)
├── index.php           # Pengendali session, form, dan tampilan tabel HTML
├── style.css           # Stylesheet eksternal (tema gelap, BackgroundBeams, Custom Select, BorderBeam)
├── uji_oop.php         # Skrip eksperimen tambahan OOP dan destructor
└── README.md           # Petunjuk penggunaan proyek
```

## 📄 Daftar File

| File | Fungsi |
| :--- | :--- |
| `Mahasiswa.php` | Model, turunan (`MahasiswaReguler`, `MahasiswaBeasiswa`, `MahasiswaPrestasi`), factory `buatMahasiswa()`, dan polimorfisme `tampilUKT()` |
| `DataMahasiswa.php` | Pengelola array dan operasi CRUD (`semua`, `cari`, `tambah`, `ubah`, `hapus`) |
| `index.php` | Pengendali `$_SESSION`, validasi CSRF token, form, dan tampilan tabel HTML |
| `style.css` | Stylesheet eksternal untuk tampilan aplikasi |
| `uji_oop.php` | Eksperimen tambahan OOP (`__call`, getter/setter, polimorfisme, dan `__destruct`) |
| `README.md` | Petunjuk singkat penggunaan |

## 📝 Catatan
- Gunakan **data fiktif** saja; perhitungan UKT hanya simulasi.
- Data disimpan di `$_SESSION` (bersifat sementara, akan hilang jika sesi berakhir).

<p align="left">
  <a href="https://github.com/RvaldyDev">
    <img src="https://img.shields.io/badge/GitHub-RvaldyDev-181717?style=for-the-badge&logo=github&logoColor=white" alt="GitHub" />
  </a>
  <img src="https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP" />
  <img src="https://img.shields.io/badge/Environment-Laragon%20%2F%20XAMPP-007ACC?style=for-the-badge&logo=xampp&logoColor=white" alt="Environment" />
</p>
