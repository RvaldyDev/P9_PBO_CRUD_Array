### 📁 Struktur File & Folder

```text
P9_PBO/
├── Mahasiswa.php       # Model Mahasiswa, turunan (Reguler, Beasiswa, Prestasi), factory, dan polimorfisme UKT
├── DataMahasiswa.php   # Pengelola array dan operasi CRUD (tambah, ubah, hapus, validasi NIM)
├── index.php           # Pengendali session, request POST/GET, dan tampilan aplikasi
├── style.css           # Stylesheet eksternal (tema gelap, BackgroundBeams, Custom Select, BorderBeam)
└── uji_oop.php         # Skrip eksperimen OOP (__call, getter/setter, polimorfisme, destructor)
```

### Ringkasan File

| File | Fungsi |
| :--- | :--- |
| `Mahasiswa.php` | Definisi class `Mahasiswa`, `MahasiswaReguler`, `MahasiswaBeasiswa`, `MahasiswaPrestasi`, `buatMahasiswa()`, dan `tampilUKT()` |
| `DataMahasiswa.php` | Pengelolaan data mahasiswa berbasis array (`semua`, `cari`, `tambah`, `ubah`, `hapus`) |
| `index.php` | Pengendali `$_SESSION`, validasi CSRF token, escaping HTML, dan antarmuka CRUD |
| `style.css` | Styling antarmuka aplikasi |
| `uji_oop.php` | Pengujian terpisah konsep OOP dan log `__destruct()` |                                    # Kode dasar implementasi overriding (Hewan)

```

<p align="left">
  <a href="https://github.com/RvaldyDev">
    <img src="https://img.shields.io/badge/GitHub-RvaldyDev-181717?style=for-the-badge&logo=github&logoColor=white" alt="GitHub" />
  </a>
  <img src="https://img.shields.io/badge/PHP-8.x-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP" />
  <img src="https://img.shields.io/badge/Environment-Laragon%20%2F%20XAMPP-007ACC?style=for-the-badge&logo=xampp&logoColor=white" alt="Environment" />
</p>
