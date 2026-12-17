# Dokumentasi Belajar — Catatan Uang Harian

Proyek ini menggunakan Laravel 12, Blade, dan MySQL di Laragon.

## Menjalankan proyek

1. Jalankan MySQL di Laragon.
2. Buka terminal di folder `catatan-uang-harian`.
3. Jalankan `php artisan serve`.
4. Buka `http://127.0.0.1:8000/transaksi`.

## Fitur 1 — Menampilkan daftar transaksi

**Tujuan:** Memahami cara route mengirim data ke Blade dan bagaimana satu
daftar menghasilkan beberapa kartu.

### File yang terlibat

| File                                  | Peran                                                                 |
| ------------------------------------- | --------------------------------------------------------------------- |
| `routes/web.php`                      | Route `GET /transaksi` menyiapkan daftar dan mengirimkannya ke Blade. |
| `resources/views/transaksi.blade.php` | `@foreach` membuat satu kartu untuk setiap transaksi.                 |

Pada latihan awal, daftar berisi tiga transaksi contoh yang ditulis langsung
di route. Setelah Fitur 2 selesai, route membaca daftar dari MySQL.

### Konsep yang perlu diingat

- Pada `view('transaksi', ['daftarTransaksi' => $daftarTransaksi])`,
  `'transaksi'` menunjuk ke `transaksi.blade.php`.
- Di kiri `=>`, `'daftarTransaksi'` menentukan nama yang dipakai di Blade.
  Di kanan, `$daftarTransaksi` adalah variabel di route yang menyediakan data.
  Kedua nama boleh berbeda.
- Pada `@foreach ($daftarTransaksi as $transaksi)`, `$daftarTransaksi` adalah
  seluruh daftar dan `$transaksi` adalah satu item pada putaran saat itu.

## Fitur 2 — Menambah dan menyimpan transaksi

**Tujuan:** Memahami alur dari pengisian form sampai transaksi tersimpan di
MySQL dan muncul kembali di daftar.

### File yang terlibat

| File                                               | Peran                                                                                                      |
| -------------------------------------------------- | ---------------------------------------------------------------------------------------------------------- |
| `resources/views/transaksi.blade.php`              | Menampilkan form, pesan validasi, dan kartu transaksi.                                                     |
| `routes/web.php`                                   | Route `POST /transaksi` memvalidasi dan menyimpan isian. Route `GET /transaksi` membaca daftar dari MySQL. |
| `database/migrations/*_create_transaksi_table.php` | Membuat tabel `transaksi`. Bagian `*` mewakili awalan tanggal dan waktu yang dibuat Laravel.               |
| `.env`                                             | Mengatur koneksi lokal ke database `catatan_uang_harian`. File ini diabaikan oleh Git.                     |

### Alur saat tombol Simpan diklik

1. Form mengirim `POST /transaksi`. Atribut `name` menentukan nama tiap isian,
   misalnya `name="keterangan"` mengirim nilai dengan nama `keterangan`.
2. `@csrf` menyisipkan token yang diperiksa Laravel sebelum route dijalankan.
3. Laravel mengisi `Request $request` dengan data permintaan saat itu.
4. `$request->validate(...)` memeriksa isian. Jika ada yang gagal, browser
   kembali ke form dan Blade menampilkan pesan. Misalnya, nominal `0` gagal
   pada aturan `min:1`.
5. Jika semua isian lolos, `insert($data)` menambahkan satu baris ke tabel
   `transaksi`. Nama pada array `$data`, seperti `nominal`, cocok dengan
   nama kolom tujuan.
6. `redirect('/transaksi')` membawa browser kembali ke route `GET`. Route
   membaca data dari MySQL, dengan transaksi terakhir disimpan di atas.
   Setiap baris hasil query berupa objek, sehingga Blade menggunakan
   `$transaksi->keterangan` untuk membaca keterangannya.

### Cara menguji ulang

Masukkan satu transaksi contoh dan klik **Simpan**. Pastikan kartu baru
muncul, lalu refresh halaman. Kartu tetap tampil karena route `GET` membaca
kembali transaksi yang sudah tersimpan di MySQL.

## Fitur 3 — Edit transaksi

**Tujuan:** Mengubah transaksi yang sudah tersimpan dengan memperbarui
baris yang sama di MySQL berdasarkan ID.

### File yang terlibat

| File                                       | Peran                                                                                                    |
| ------------------------------------------ | -------------------------------------------------------------------------------------------------------- |
| `resources/views/transaksi.blade.php`      | Menampilkan link **Edit** pada setiap kartu dengan ID transaksi di URL.                                  |
| `routes/web.php`                           | `GET /transaksi/{id}/edit` membuka form edit. `PUT /transaksi/{id}` memvalidasi dan menyimpan perubahan. |
| `resources/views/transaksi-edit.blade.php` | Menampilkan form yang sudah terisi, pesan validasi, dan tombol **Simpan perubahan**.                     |

### Alur edit

1. Klik **Edit** pada sebuah kartu. Untuk transaksi ID `3`, browser membuka
   `/transaksi/3/edit`. Laravel mengambil `3` dari posisi `{id}` di URL dan
   memberikannya ke fungsi route sebagai `$id`.
2. Route `GET` mencari transaksi berdasarkan ID. Jika ditemukan, datanya
   mengisi form edit. Jika ID tidak ditemukan, Laravel menampilkan halaman 404.
3. Saat form dikirim, browser memakai `POST`. Blade menambahkan input
   tersembunyi `_method=PUT` melalui `@method('PUT')`, sehingga Laravel
   memilih route `PUT`.
4. Route memeriksa isian dengan `validate()`. Jika gagal, form menampilkan
   pesan dan `old()` menampilkan kembali isian terakhir.
5. Jika valid, `where('id', $id)->update($data)` memperbarui baris yang dipilih.
   Setelah itu, browser diarahkan kembali ke daftar transaksi.

### Cara menguji ulang

Ubah nominal satu transaksi, simpan, lalu refresh halaman. Pastikan nominal
baru tetap tampil pada kartu yang sama dan jumlah kartu tidak bertambah.
