# Issue: Persiapan Project Speech-to-Text

## Tujuan

Mempersiapkan struktur dasar aplikasi dan mengintegrasikan library Whisper.cpp sebagai fondasi fitur transkripsi suara ke teks.

---

## Ruang Lingkup

Pada tahap ini hanya mencakup:

1. Membuat file `index.php` sebagai bootstrap aplikasi.
2. Menambahkan library Whisper.cpp ke dalam project.

Belum mencakup:

* Perekaman suara dari browser.
* Upload file audio.
* Proses transkripsi.
* Penyimpanan hasil transkripsi ke database.
* API atau endpoint tambahan.

---

## Task 1 - Membuat Bootstrap Aplikasi

### Tujuan

Menyediakan titik masuk utama aplikasi melalui file `index.php`.

### Tahapan Implementasi

1. Membuat file `index.php` pada root project.
2. Menentukan struktur folder dasar yang akan digunakan project.
3. Menjadikan `index.php` sebagai entry point aplikasi.
4. Menyiapkan proses pemanggilan konfigurasi dan dependency project dari `index.php`.
5. Memastikan aplikasi dapat dijalankan melalui web server tanpa error.
6. Membuat halaman sederhana untuk memastikan bootstrap berhasil berjalan.

### Hasil yang Diharapkan

* File `index.php` tersedia.
* Aplikasi dapat diakses melalui browser.
* Struktur dasar project siap dikembangkan ke tahap berikutnya.

---

## Task 2 - Integrasi Whisper.cpp

### Tujuan

Menambahkan Whisper.cpp ke dalam project agar dapat digunakan pada fitur speech-to-text di tahap selanjutnya.

### Tahapan Implementasi

1. Mempelajari kebutuhan instalasi Whisper.cpp.
2. Mengunduh atau menambahkan source code Whisper.cpp ke dalam project.
3. Menentukan lokasi penyimpanan library dan model AI.
4. Melakukan proses build atau kompilasi sesuai dokumentasi Whisper.cpp.
5. Memastikan executable atau binary berhasil dibuat.
6. Menyiapkan folder khusus untuk model AI Whisper.
7. Mengunduh minimal satu model Whisper yang akan digunakan untuk pengujian.
8. Memverifikasi Whisper.cpp dapat dijalankan dari lingkungan server.
9. Mendokumentasikan langkah instalasi agar dapat direplikasi pada server lain.

### Hasil yang Diharapkan

* Whisper.cpp berhasil terpasang pada project.
* Binary Whisper dapat dijalankan.
* Model AI tersedia dan siap digunakan.
* Dokumentasi instalasi tersedia.

---

## Definition of Done

* Tersedia file `index.php` sebagai bootstrap aplikasi.
* Struktur dasar project telah dibuat.
* Whisper.cpp berhasil ditambahkan ke project.
* Binary Whisper dapat dijalankan tanpa error.
* Minimal satu model Whisper tersedia.
* Dokumentasi instalasi dan setup telah dibuat.

---

## Catatan

Tahap berikutnya akan berfokus pada implementasi proses transkripsi audio menggunakan Whisper.cpp.
