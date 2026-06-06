# Integrasi `whisper.cpp` ke Project

Dokumen ini menjelaskan langkah high-level untuk memasukkan `whisper.cpp` ke dalam project `text-to-voice`. Tujuan: agar seorang junior programmer atau model AI murah dapat mengikuti langkah ini untuk menambahkan library, membangunnya, dan menyiapkan wrapper pemanggil.

## Ringkasan Singkat
- Tambahkan `whisper.cpp` sebagai submodule (atau clone ke `vendor/whisper.cpp`).
- Build library/eksekutabel sesuai platform (Linux/WSL direkomendasikan untuk konsistensi).
- Sediakan wrapper/skrip yang menerima path file audio dan menghasilkan transkrip.
- Hubungkan backend PHP untuk memanggil wrapper tersebut.

## Langkah-langkah High-Level

1. Tambahkan library ke repo
   - Preferensi: gunakan Git submodule sehingga sumber tetap terpisah.
   - Contoh perintah (jalankan di root repo):

```
git submodule add https://github.com/ggerganov/whisper.cpp.git vendor/whisper.cpp
git submodule update --init --recursive
```

2. Build `whisper.cpp`
   - Pilih platform: Linux/WSL lebih mudah; Windows asli mungkin memerlukan MSYS2/Visual Studio.
   - Contoh langkah build umum:

```
cd vendor/whisper.cpp
# CMake (direkomendasikan apabila tersedia)
cmake -S . -B build -DCMAKE_BUILD_TYPE=Release
cmake --build build -j

# Atau: gunakan Make (jika tersedia)
make -j
```

3. Unduh/siapkan model
   - `whisper.cpp` membutuhkan file model (.bin). Ikuti instruksi repo untuk mengunduh model yang sesuai (gunakan model quantized jika mesin terbatas).

4. Buat wrapper pemanggil
   - Buat skrip CLI (bash/PowerShell/PHP) yang menerima path file audio, memanggil executable `whisper.cpp`/`main` dengan argumen yang tepat, lalu menulis hasil transkrip ke stdout atau ke file JSON.
   - Jangan jalankan perintah shell dengan input mentah dari pengguna; selalu sanitasi path.

5. Integrasi dengan backend
   - Setelah backend menyimpan file audio (mis. `uploads/abc.webm`), panggil wrapper secara sinkron (untuk percobaan) atau enqueue job untuk pemrosesan asinkron.
   - Kembalikan hasil ke klien atau simpan transkrip ke database/file.

6. Pengujian
   - Uji dengan beberapa file audio pendek dan periksa kualitas transkrip.
   - Uji error handling: file korup, model belum tersedia, timeout pemrosesan.

## Catatan untuk Junior Programmer
- Jika mengalami kesulitan membangun, jalankan di WSL (Windows Subsystem for Linux) atau gunakan container Docker dengan image Linux.
- Untuk pengembangan awal, gunakan model kecil/quantized agar proses build dan inferensi lebih cepat.

## Skrip Bantuan
Berikut ada skrip bantu untuk menambahkan dan menyiapkan submodule secara cepat.
