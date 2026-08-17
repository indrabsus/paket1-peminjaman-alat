# Dokumentasi Pengujian

Aplikasi Peminjaman Alat — UKK RPL 2025/2026 Paket 1

---

## 1. Lingkungan Pengujian

| Komponen | Versi / Nilai |
|----------|---------------|
| Sistem Operasi | Windows 11 |
| PHP | 8.3.x (server bawaan `php -S`) |
| MySQL | 8.0 (service `MySQL80`) |
| Basis data | `peminjaman_alat` (diimpor ulang bersih sebelum pengujian) |
| Alamat uji | `http://127.0.0.1:8765` |
| Zona waktu | Asia/Jakarta (PHP dan MySQL diselaraskan) |
| Tarif denda | Rp 5.000 / hari |

### Metode

Pengujian dijalankan **otomatis lewat HTTP nyata**, bukan pemanggilan fungsi
langsung. Harness uji bertindak seperti peramban: mengambil token CSRF dari
halaman, menyimpan cookie sesi, mengirim form, dan mengikuti redirect.
Setiap hasil kemudian diverifikasi langsung ke basis data.

Dengan cara ini, jalur yang diuji sama persis dengan yang dilalui pengguna:
routing → autentikasi → validasi → controller → model → trigger/procedure.

---

## 2. Ringkasan Hasil

**15 dari 15 skenario LULUS.**

| No | Skenario | Hasil |
|----|----------|:-----:|
| TC-01 | Login dengan password salah | ✅ Lulus |
| TC-02 | Login user valid | ✅ Lulus |
| TC-03 | Log aktifitas mencatat autentikasi | ✅ Lulus |
| TC-04 | Tambah alat | ✅ Lulus |
| TC-05 | Cek privilege user | ✅ Lulus |
| TC-06 | Pinjam alat | ✅ Lulus |
| TC-07 | Pinjam melebihi stok (ROLLBACK) | ✅ Lulus |
| TC-08 | Petugas menyetujui peminjaman | ✅ Lulus |
| TC-09 | Kembalikan alat tepat waktu | ✅ Lulus |
| TC-10 | Kembalikan alat terlambat (dengan denda) | ✅ Lulus |
| TC-11 | Trigger menolak stok negatif | ✅ Lulus |
| TC-12 | Proteksi CSRF | ✅ Lulus |
| TC-13 | Isolasi data antar peminjam | ✅ Lulus |
| TC-14 | Cetak laporan (stored procedure) | ✅ Lulus |
| TC-15 | Logout | ✅ Lulus |

Skenario wajib pada dokumen soal (login user, tambah alat, pinjam alat,
kembalikan alat dengan denda, cek privilege user) tercakup pada
**TC-02, TC-04, TC-06, TC-10, dan TC-05**.

Selain itu, **45 kombinasi halaman × role** disapu untuk memeriksa galat PHP
(fatal error, warning, notice, variabel tak terdefinisi). Hasil akhir:
**0 halaman bermasalah**.

---

## 3. Rincian Skenario

### TC-01 — Login dengan password salah

| | |
|---|---|
| **Kasus** | Login username `admin` dengan password `salah999` |
| **Hasil diharapkan** | Gagal login, muncul notifikasi, tetap di halaman login |
| **Hasil aktual** | Ditolak dengan pesan "Username atau password salah", tetap di halaman login |
| **Status** | ✅ **Lulus** |

Pesan sengaja dibuat seragam untuk kasus "username tidak ada" dan "password
salah" agar tidak membocorkan username mana yang terdaftar.

---

### TC-02 — Login user valid

| | |
|---|---|
| **Kasus** | Login username `admin` dengan password `admin123` |
| **Hasil diharapkan** | Berhasil masuk dan diarahkan ke dashboard admin |
| **Hasil aktual** | Berhasil masuk, dashboard admin tampil |
| **Status** | ✅ **Lulus** |

---

### TC-03 — Log aktifitas mencatat autentikasi

| | |
|---|---|
| **Kasus** | Periksa tabel `log_aktifitas` setelah login sukses dan gagal |
| **Hasil diharapkan** | Tercatat baris aksi `login` dan `login_gagal` |
| **Hasil aktual** | Tercatat 1 baris `login` dan 1 baris `login_gagal` |
| **Status** | ✅ **Lulus** |

---

### TC-04 — Tambah alat

| | |
|---|---|
| **Kasus** | Admin menambah alat "Bor Listrik Uji" dengan stok 5 |
| **Hasil diharapkan** | Alat tersimpan, `stok_tersedia` otomatis = 5 (diisi trigger) |
| **Hasil aktual** | Alat tersimpan, `stok` = 5 dan `stok_tersedia` = 5 |
| **Status** | ✅ **Lulus** |

Membuktikan `trg_alat_before_insert` bekerja: `stok_tersedia` tidak perlu
diisi dari form.

---

### TC-05 — Cek privilege user

| | |
|---|---|
| **Kasus** | Peminjam mengakses langsung URL `index.php?page=user` (menu khusus admin) |
| **Hasil diharapkan** | Akses ditolak dengan halaman 403 |
| **Hasil aktual** | Ditolak dengan HTTP 403 dan halaman "Akses Ditolak" |
| **Status** | ✅ **Lulus** |

Menu memang disembunyikan untuk peminjam, tetapi pengujian ini menembak URL
secara langsung — membuktikan pembatasan berada di **controller**, bukan
sekadar di tampilan.

---

### TC-06 — Pinjam alat

| | |
|---|---|
| **Kasus** | Peminjam mengajukan 2 unit "Bor Listrik Uji" selama 7 hari |
| **Hasil diharapkan** | Peminjaman tersimpan status `diajukan`, stok tersedia berkurang 2 |
| **Hasil aktual** | Tersimpan status `diajukan`, stok tersedia 5 → 3 |
| **Status** | ✅ **Lulus** |

Pengurangan stok dilakukan oleh `trg_detail_after_insert`, bukan oleh kode PHP.

---

### TC-07 — Pinjam melebihi stok (uji ROLLBACK)

| | |
|---|---|
| **Kasus** | Peminjam mengajukan 99 unit padahal stok tersedia hanya 3 |
| **Hasil diharapkan** | Ditolak, transaksi rollback, stok dan jumlah peminjaman tidak berubah |
| **Hasil aktual** | Ditolak dengan pesan stok tidak mencukupi; stok tetap 3, jumlah header peminjaman tidak bertambah |
| **Status** | ✅ **Lulus** |

Skenario ini penting karena header peminjaman **sudah ter-INSERT** sebelum
validasi stok dijalankan. Terbuktinya jumlah header tidak bertambah
menunjukkan `ROLLBACK` benar-benar membatalkan seluruh transaksi, bukan hanya
melewatkan baris detail.

---

### TC-08 — Petugas menyetujui peminjaman

| | |
|---|---|
| **Kasus** | Petugas menyetujui peminjaman yang berstatus `diajukan` |
| **Hasil diharapkan** | Status menjadi `disetujui`, `id_petugas` terisi |
| **Hasil aktual** | Status `disetujui`, `id_petugas` = 2, tercatat di log |
| **Status** | ✅ **Lulus** |

Dijalankan lewat `sp_setujui_peminjaman`.

---

### TC-09 — Kembalikan alat tepat waktu

| | |
|---|---|
| **Kasus** | Petugas memproses pengembalian sebelum jatuh tempo |
| **Hasil diharapkan** | Denda Rp 0, status `selesai`, stok dikembalikan |
| **Hasil aktual** | Terlambat 0 hari, denda Rp 0, status `selesai`, stok 3 → 5 |
| **Status** | ✅ **Lulus** |

---

### TC-10 — Kembalikan alat terlambat (dengan denda)

| | |
|---|---|
| **Kasus** | Peminjaman jatuh tempo 3 hari lalu, dikembalikan hari ini |
| **Hasil diharapkan** | Terlambat 3 hari, denda 3 × Rp 5.000 = Rp 15.000 |
| **Hasil aktual** | Terlambat 3 hari, denda Rp 15.000 |
| **Status** | ✅ **Lulus** |

Perhitungan dilakukan oleh `fn_hitung_denda()` di basis data, bukan di PHP.

**Tabel pembanding perhitungan denda**

| Jatuh tempo | Tgl kembali | Selisih | Denda diharapkan |
|-------------|-------------|--------:|-----------------:|
| H | H − 2 | −2 hari | Rp 0 |
| H | H | 0 hari | Rp 0 |
| H | H + 3 | 3 hari | Rp 15.000 |
| H | H + 12 | 12 hari | Rp 60.000 |

---

### TC-11 — Trigger menolak stok negatif

| | |
|---|---|
| **Kasus** | Menjalankan `UPDATE alat SET stok_tersedia = -5` langsung di basis data |
| **Hasil diharapkan** | Ditolak trigger dengan `SIGNAL SQLSTATE '45000'` |
| **Hasil aktual** | Ditolak dengan pesan "Stok tersedia tidak boleh kurang dari 0" |
| **Status** | ✅ **Lulus** |

Pengujian ini **melewati aplikasi sepenuhnya** dan menembak basis data
langsung — membuktikan integritas stok terjaga bahkan bila data diubah lewat
phpMyAdmin atau query manual.

---

### TC-12 — Proteksi CSRF

| | |
|---|---|
| **Kasus** | Mengirim form tambah alat dengan token CSRF palsu |
| **Hasil diharapkan** | Ditolak, data tidak tersimpan |
| **Hasil aktual** | Ditolak dengan pesan "Token keamanan tidak valid", jumlah alat tidak bertambah |
| **Status** | ✅ **Lulus** |

---

### TC-13 — Isolasi data antar peminjam

| | |
|---|---|
| **Kasus** | Peminjam `rudi` membuka detail peminjaman milik peminjam lain |
| **Hasil diharapkan** | Akses ditolak dengan halaman 403 |
| **Hasil aktual** | Ditolak dengan HTTP 403 dan halaman "Akses Ditolak" |
| **Status** | ✅ **Lulus** |

Membatasi role saja tidak cukup — dua pengguna dengan role sama tetap tidak
boleh saling melihat data. Diperiksa lewat pembandingan `id_user`.

---

### TC-14 — Cetak laporan (stored procedure)

| | |
|---|---|
| **Kasus** | Petugas membuka laporan periode bulan berjalan |
| **Hasil diharapkan** | Laporan tampil lengkap dengan rekap denda |
| **Hasil aktual** | Laporan tampil, data diambil lewat `sp_laporan_peminjaman` |
| **Status** | ✅ **Lulus** |

---

### TC-15 — Logout

| | |
|---|---|
| **Kasus** | Admin logout lalu mencoba membuka dashboard |
| **Hasil diharapkan** | Sesi berakhir, diarahkan kembali ke halaman login |
| **Hasil aktual** | Sesi berakhir, akses dashboard dialihkan ke halaman login |
| **Status** | ✅ **Lulus** |

---

## 4. Debugging — Bug yang Ditemukan dan Diperbaiki

Bagian ini mendokumentasikan proses *debugging* sesuai butir 3.d dokumen
pengumpulan. Ketiga temuan di bawah muncul saat pengujian dijalankan dan
sudah diperbaiki.

---

### BUG-01 — `Illegal mix of collations` saat membuka laporan

| | |
|---|---|
| **Gejala** | TC-14 gagal. Halaman laporan tidak menampilkan tabel. |
| **Galat** | `mysqli_sql_exception: Illegal mix of collations (utf8mb4_0900_ai_ci,IMPLICIT) and (utf8mb4_general_ci,IMPLICIT) for operation '='` |

**Proses pelacakan**

1. Halaman laporan gagal, tetapi halaman lain normal — dugaan awal mengarah
   ke `callProcedure()` yang meninggalkan *result set* menggantung
   ("commands out of sync").
2. Dugaan itu diuji terpisah tanpa lapisan HTTP: memanggil procedure lalu
   menjalankan dua query biasa sesudahnya. Ternyata galatnya muncul **pada
   pemanggilan procedure itu sendiri**, bukan pada query berikutnya —
   dugaan awal keliru.
3. Dugaan kedua: parameter procedure mewarisi collation bawaan server.
   Parameter `p_status` diberi `COLLATE utf8mb4_general_ci` eksplisit dan
   diverifikasi lewat `information_schema.PARAMETERS`. **Galat tetap muncul.**
4. Barulah pemeriksaan diarahkan ke kolom tabelnya sendiri:

   ```sql
   SELECT TABLE_NAME, COLUMN_NAME, COLLATION_NAME
     FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = 'peminjaman_alat';
   ```

   Hasilnya membuka akar masalah: seluruh kolom bertipe teks ternyata
   `utf8mb4_0900_ai_ci`, **bukan** `utf8mb4_general_ci` seperti yang
   dideklarasikan pada `CREATE DATABASE`.

**Akar penyebab**

Definisi tabel hanya menyebut charset tanpa collation:

```sql
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;      -- sebelum perbaikan
```

Bila hanya `CHARSET` yang ditulis, MySQL 8 memakai collation **default
server** untuk charset tersebut (`utf8mb4_0900_ai_ci`) — bukan collation
milik database. Akibatnya tabel dan database memiliki collation berbeda.

Perbandingan `status = p_status` lalu mempertemukan dua collation dengan
*coercibility* sama kuat sehingga MySQL menolaknya. Literal string seperti
`WHERE kunci = 'denda_per_hari'` tidak terpengaruh karena coercibility
literal lebih lemah dan otomatis menyesuaikan diri — itulah sebabnya hanya
query yang membandingkan **parameter** dengan kolom yang gagal.

**Perbaikan**

Collation ditulis eksplisit pada seluruh tabel:

```sql
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
```

`utf8mb4_general_ci` dipilih (bukan `utf8mb4_0900_ai_ci`) karena collation
`0900` tidak tersedia di MySQL 5.7 maupun MariaDB, sedangkan aplikasi ini
menargetkan keduanya.

**Verifikasi** — seluruh kolom kini `utf8mb4_general_ci`, procedure berjalan,
dan TC-14 lulus.

---

### BUG-02 — `Call to undefined function mb_strlen()`

| | |
|---|---|
| **Gejala** | Dashboard admin dan halaman kategori menampilkan *fatal error*. |
| **Galat** | `Uncaught Error: Call to undefined function mb_strlen() in Core/Helper.php:141` |

**Akar penyebab**

Fungsi `potong()` memakai `mb_strlen()` dan `mb_substr()`, padahal ekstensi
`mbstring` tidak aktif pada instalasi PHP yang dipakai. Bug ini hanya muncul
di dua halaman karena hanya keduanya yang memotong teks panjang
(keterangan kategori dan keterangan log).

**Perbaikan**

`potong()` diberi jalur cadangan berbasis regex bermodifier `/u`, yang juga
UTF-8 aware tanpa memerlukan `mbstring`:

```php
if (function_exists('mb_strlen')) {
    return mb_strlen($teks) > $panjang
        ? mb_substr($teks, 0, $panjang) . '…'
        : $teks;
}

if (preg_match_all('/./us', $teks) <= $panjang) {
    return $teks;
}

preg_match('/^.{0,' . $panjang . '}/us', $teks, $cocok);
return ($cocok[0] ?? substr($teks, 0, $panjang)) . '…';
```

Dokumen `README.md` juga diperbarui: `mbstring` kini berstatus opsional.

**Verifikasi** — sapuan 45 halaman × role kembali bersih (0 bermasalah).

---

### BUG-03 — Beda zona waktu antara harness uji dan aplikasi

| | |
|---|---|
| **Gejala** | TC-06 sampai TC-09 gagal; pengajuan ditolak dengan pesan "Tanggal pinjam tidak boleh di masa lalu". |

**Akar penyebab**

Ini **bukan bug aplikasi, melainkan bug pada harness pengujian**. Aplikasi
memanggil `date_default_timezone_set('Asia/Jakarta')` lewat `config.php`,
sedangkan skrip uji tidak memuat `config.php` sehingga memakai UTC.

Saat pengujian dijalankan pukul 22:15 UTC, harness mengirim tanggal
`2026-08-17` sementara aplikasi dan MySQL sudah berada di `2026-08-18`.
Aplikasi menolaknya — dan penolakan itu **benar**.

Efek yang sama membuat TC-10 menghitung 2 hari keterlambatan alih-alih 3.

**Perbaikan**

Zona waktu harness diselaraskan dengan aplikasi:

```php
date_default_timezone_set('Asia/Jakarta');
```

**Verifikasi** — TC-06 sampai TC-10 lulus tanpa perubahan apa pun pada kode
aplikasi.

**Pelajaran** — kegagalan uji tidak otomatis berarti aplikasinya salah.
Menyalahkan kode aplikasi tanpa memeriksa harness justru berisiko
"memperbaiki" perilaku yang sebenarnya sudah benar.

---

## 5. Tangkapan Layar

Tangkapan layar hasil uji perlu diambil pada komputer penguji agar sesuai
dengan lingkungan sebenarnya. Halaman yang disarankan untuk didokumentasikan:

| No | Halaman | Cara mencapai |
|----|---------|---------------|
| 1 | Halaman login | `index.php?page=login` |
| 2 | Login gagal (notifikasi merah) | Login dengan password salah |
| 3 | Dashboard admin | Login sebagai `admin` |
| 4 | Kelola user | Menu **Kelola User** |
| 5 | Form tambah alat | Menu **Data Alat → Tambah Alat** |
| 6 | Daftar alat (tampilan peminjam) | Login sebagai `peminjam` → **Daftar Alat** |
| 7 | Form pengajuan peminjaman | Menu **Ajukan Peminjaman** |
| 8 | Halaman 403 saat peminjam membuka `?page=user` | Ketik URL secara manual |
| 9 | Halaman persetujuan petugas | Login sebagai `petugas` → **Persetujuan** |
| 10 | Form pengembalian dengan denda | Proses pengembalian yang terlambat |
| 11 | Laporan peminjaman | Menu **Laporan** |
| 12 | Laporan siap cetak | Tombol **Cetak** pada halaman laporan |
| 13 | Log aktifitas | Login sebagai `admin` → **Log Aktifitas** |

Untuk memperoleh data yang terlambat (nomor 10), jalankan query berikut lalu
proses pengembaliannya lewat aplikasi:

```sql
UPDATE peminjaman
   SET tgl_harus_kembali = DATE_SUB(CURDATE(), INTERVAL 3 DAY)
 WHERE status = 'disetujui'
 LIMIT 1;
```

---

## 6. Cara Menjalankan Ulang Pengujian

1. Impor ulang basis data agar kondisinya bersih:

   ```bash
   mysql -u root -p < database/peminjaman_alat.sql
   ```

2. Jalankan aplikasi:

   ```bash
   php -S 127.0.0.1:8765
   ```

3. Lakukan pengujian manual mengikuti tabel skenario pada bagian 3, atau
   ulangi langkah-langkahnya lewat antarmuka aplikasi.

> Pengujian di atas dijalankan dengan harness otomatis berbasis HTTP.
> Harness tersebut merupakan alat bantu pengembangan dan tidak disertakan
> dalam folder proyek agar isi proyek tetap berupa kode aplikasi.
