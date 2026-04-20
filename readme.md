# 🧮 PHPCalc — Kalkulator Bilangan PHP

Aplikasi kalkulator bilangan berbasis **PHP** dengan tampilan modern menggunakan **Bootstrap 5**.
Mendukung empat operasi matematika dasar, validasi input, tema terang/gelap yang dapat diubah,
serta tampilan persamaan matematis yang interaktif dan responsif.

---

## 📁 Struktur Folder

```
moduldua/
│
├── index.php                       ← Halaman utama: form input, pemanggil include, & tampilan hasil
│
├── includes/
│   ├── header.php                  ← Template HTML head, meta SEO, CDN link, navbar + theme toggle
│   ├── footer.php                  ← Penutup HTML, load Bootstrap JS & script.js
│   ├── hitung.php                  ← Logika & tampilan hasil perhitungan (equation box, badge, error)
│   └── tambah.php                  ← File latihan (tidak digunakan di halaman utama)
│
├── operations/
│   └── operasi.php                 ← Fungsi inti: hitungBilangan() — tambah, kurang, kali, bagi
│
├── assets/
│   ├── css/
│   │   └── style.css               ← Styling custom: dark & light theme, navbar, card, dropdown
│   └── js/
│       └── script.js               ← Interaksi UI: theme toggle, operator selector, validasi form
│
└── README.md                       ← Dokumentasi proyek ini
```

---

## ⚙️ Fitur

### 🔢 Operasi Matematika
| Operasi       | Keterangan                                              |
|---------------|---------------------------------------------------------|
| ➕ Penjumlahan | Menjumlahkan dua bilangan                               |
| ➖ Pengurangan | Mengurangi bilangan pertama dengan bilangan kedua        |
| ✖️ Perkalian  | Mengalikan dua bilangan                                 |
| ➗ Pembagian  | Membagi bilangan, dengan **penanganan error bagi nol**  |

### 🎨 Tampilan & Tema
- **Dark Mode** — Tema gelap navy neon dengan aksen kuning emas, nyaman di mata
- **Light Mode** — Tema terang berbasis navy biru muda, serasi dengan dark mode
- **Theme Dropdown** di navbar — dilengkapi ikon bulan/matahari, placeholder deskripsi tiap tema, dan checkmark pada tema aktif
- **Tema tersimpan otomatis** di `localStorage` — tidak reset saat halaman di-reload
- **Anti-flash** — tema diterapkan sebelum halaman selesai render (inline script di `<head>`)
- Transisi halus antar tema menggunakan CSS `transition`

### 🧩 UI & Interaksi
- Operator dipilih via **tombol visual grid** (bukan dropdown biasa), dengan efek aktif/hover
- **Tampilan persamaan matematis** lengkap: `bil1 ⊕ bil2 = hasil`
- **Badge operasi** muncul di bawah hasil (contoh: "Penjumlahan ✔")
- **Validasi input** — form tidak bisa dikirim jika ada field kosong, input akan diberi efek highlight merah
- **Tombol Reset** muncul setelah hasil ditampilkan, untuk mengulang kalkulasi
- **Animasi masuk** (`slideUp`, `fadeIn`) pada card dan hasil

### 📱 Responsif
- Layout menyesuaikan layar kecil (mobile-first)
- Label tema dropdown tersembunyi di layar sempit agar navbar tetap rapi

---

## 🚀 Cara Menjalankan

### Prasyarat
- **XAMPP** (atau WAMP/Laragon) sudah terinstall
- Apache module aktif

### Langkah-langkah

1. **Salin folder** `moduldua/` ke dalam:
   - XAMPP → `C:\xampp\htdocs\`
   - WAMP  → `C:\wamp64\www\`

2. **Jalankan Apache** melalui XAMPP/WAMP Control Panel

3. **Buka browser** dan akses:
   ```
   http://localhost/moduldua/
   ```

4. **Gunakan kalkulator:**
   - Masukkan Bilangan Pertama
   - Pilih operasi (Tambah / Kurang / Kali / Bagi)
   - Masukkan Bilangan Kedua
   - Klik **HITUNG SEKARANG**

5. **Ganti tema** dengan klik tombol **"Tema"** di pojok kanan navbar, lalu pilih Mode Gelap atau Mode Terang

---

## 🛠 Teknologi

| Teknologi        | Versi / Keterangan              |
|------------------|---------------------------------|
| PHP              | 7.4+                            |
| Bootstrap        | 5.3.3                           |
| Bootstrap Icons  | 1.11.3                          |
| Google Fonts     | Nunito & Space Mono             |
| CSS Custom       | CSS Variables + dark/light theme|
| JavaScript       | Vanilla JS (ES6)                |
| Web Server       | Apache via XAMPP                |

---

## 📄 Penjelasan File Utama

### `index.php`
Halaman utama aplikasi. Bertugas:
- Merender form input (bil1, operator, bil2)
- Memanggil `includes/header.php` dan `includes/footer.php`
- Memanggil `includes/hitung.php` jika form sudah diisi
- Menampilkan tombol Reset jika sudah ada hasil

### `includes/header.php`
Template bagian atas HTML. Berisi:
- Tag `<head>` lengkap dengan meta SEO, link Bootstrap, Google Fonts, dan `style.css`
- **Inline script** untuk menerapkan tema dari `localStorage` sebelum halaman render (anti-flash)
- **Navbar** dengan brand *PHPCalc* dan dropdown tema terang/gelap

### `includes/footer.php`
Template penutup HTML. Berisi:
- Script Bootstrap JS Bundle (untuk dropdown Bootstrap bekerja)
- Link ke `assets/js/script.js`
- Tag `</body>` dan `</html>`

### `includes/hitung.php`
Menangani kalkulasi dan tampilan hasil. Berisi:
- Memanggil fungsi `hitungBilangan()` dari `operations/operasi.php`
- Format angka desimal (hapus trailing zero)
- Tampilan **equation box**: `a ⊕ b = hasil`
- Tampilan **badge nama operasi**
- Tampilan **pesan error** jika terjadi pembagian dengan nol

### `operations/operasi.php`
Berisi fungsi inti `hitungBilangan($bil1, $bil2, $op)` yang mengembalikan array:
```php
[
  'hasil'  => float|null,   // Nilai hasil operasi
  'error'  => string|null,  // Pesan error (contoh: bagi nol)
  'simbol' => string,        // Simbol operator ("+", "−", "×", "÷")
  'nama'   => string         // Nama operasi ("Penjumlahan", dst.)
]
```

### `assets/css/style.css`
Stylesheet custom. Menggunakan **CSS Custom Properties** (`--variable`) untuk:
- Dark theme (`[data-theme="dark"]`) — navy gelap + aksen kuning emas
- Light theme (`[data-theme="light"]`) — navy biru muda + aksen kuning emas identik
- Styling navbar, card kalkulator, input, operator grid, tombol, hasil, dropdown tema

### `assets/js/script.js`
JavaScript client-side. Menangani:
- **`setTheme(theme)`** — mengganti atribut `data-theme` pada `<html>` dan menyimpan ke `localStorage`
- Inisialisasi tema saat halaman dimuat
- Update class `active` pada tombol operator yang dipilih
- Validasi form (cegah submit jika input kosong) dengan efek highlight merah

---

> **Catatan:** File `includes/tambah.php` adalah file latihan dari tugas awal dan tidak digunakan dalam alur utama aplikasi.