# Linguazuban

Kamus Kata Kerja Arab (*Fi'il*) Berpreposisi dan Tidak Berpreposisi dalam Al-Qur'an — [linguazuban.com](https://linguazuban.com).

## Fitur Utama

- Pencarian kata kerja berdasarkan **Surah**, **Huruf Awal**, **Preposisi**, dan **Kata Kunci** (mendukung teks Arab dengan/tanpa harakat serta arti Indonesia).
- Detail kata kerja lengkap dengan informasi linguistik (*akar kata*, *wazan*, *madhi*, *mudhari'*, *mashdar*), perbandingan makna antar-preposisi, contoh ayat, terjemahan, dan audio murottal.
- Ekspor hasil pencarian ke **CSV**.
- Panel admin untuk mengelola kata kerja, ayat/preposisi, dan masukan pengguna.

## Cara Menjalankan (Lokal)

1. Simpan proyek ini di folder web server (misalnya `xampp/htdocs/quranverbprep`).
2. Buat database MySQL bernama `quranverbprep`, lalu sesuaikan konfigurasi koneksi di `config/koneksi.php` jika diperlukan.
3. Buka di browser: `http://localhost/quranverbprep/`

## Deploy di Coolify

1. Pilih **Add Resource → Public/Private Repository** lalu hubungkan ke repo GitHub ini.
2. Pilih **Build Pack: Dockerfile** (Port: `80`).
3. Atur **Domain** ke `https://linguazuban.com`.
4. Tambahkan **Environment Variables** sesuai `.env.example`:
   - `APP_URL=https://linguazuban.com/`
   - `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS` (sesuai database MySQL/MariaDB di Coolify).
5. Klik **Deploy**.

## Kredit

Dikembangkan oleh **Hasanuddin Tosimpak** — Jurusan Pendidikan Bahasa Arab, UIN Maulana Malik Ibrahim Malang.
