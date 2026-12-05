# Praktikum 7: Pemrograman Server-Side dengan PHP (`Lab7Web_PHP`)

**Nama:** Muhammad Arka Pratama Nuryanto  
**NIM:** 312510212  
**Kelas:** I253B  
**Mata Kuliah:** Pemrograman Web  

---

## 1. Tujuan Praktikum
1. Memahami konsep dasar pemrograman *server-side* menggunakan PHP dan cara menjalankannya melalui server lokal (`localhost`).
2. Menerapkan sintaks dasar PHP meliputi variabel, tipe data, operator, percabangan (`if/elseif/else`), perulangan (`foreach`), array, dan fungsi (`function`).
3. Mengolah data masukan pengguna dari formulir HTML menggunakan metode `GET` (`$_GET`) dan `POST` (`$_POST`).
4. Menerapkan validasi data di sisi server (*server-side validation*) serta sanitasi output menggunakan `htmlspecialchars()` untuk mencegah celah keamanan XSS.

---

## 2. Perangkat & Lingkungan Pengembangan
* **Sistem Operasi:** Windows 11
* **Web Server:** XAMPP (Apache)
* **Versi PHP:** PHP 8.x
* **Code Editor:** Visual Studio Code
* **Browser:** Google Chrome

---

## 3. Cara Menjalankan Server Lokal
1. Buka **XAMPP Control Panel**, lalu klik **Start** pada modul **Apache**.
2. Pastikan folder proyek `Lab7Web_PHP` berada di dalam direktori `C:\xampp\htdocs\Lab7Web_PHP`.
3. Buka browser dan akses URL berikut untuk menjalankan masing-masing file:
   * Latihan 1: `http://localhost/Lab7Web_PHP/index.php`
   * Latihan 2: `http://localhost/Lab7Web_PHP/nilai.php`
   * Latihan 3: `http://localhost/Lab7Web_PHP/mahasiswa_list.php`
   * Latihan 4: `http://localhost/Lab7Web_PHP/fungsi.php`
   * Latihan 5: `http://localhost/Lab7Web_PHP/cari.php`
   * Latihan 6: `http://localhost/Lab7Web_PHP/form_post.php`
   * Latihan 7: `http://localhost/Lab7Web_PHP/transaksi.php`
   * Mini Project: `http://localhost/Lab7Web_PHP/mini_project.php`

---

## 4. Struktur File Proyek
```text
Lab7Web_PHP/
├── index.php            # Latihan 1: Menjalankan skrip PHP dasar & informasi server
├── nilai.php            # Latihan 2: Variabel, operator aritmatika, & percabangan nilai
├── mahasiswa_list.php   # Latihan 3: Array asosiatif & perulangan foreach dalam tabel
├── fungsi.php           # Latihan 4: Pembuatan dan pemanggilan function
├── cari.php             # Latihan 5: Pengolahan form dengan metode GET ($_GET)
├── form_post.php        # Latihan 6: Pengolahan form dengan metode POST ($_POST)
├── transaksi.php        # Latihan 7: Pengolahan data transaksi & perhitungan total bayar
├── mini_project.php     # Mini Project: Formulir data mahasiswa dengan validasi server-side
└── README.md            # Dokumentasi hasil praktikum
