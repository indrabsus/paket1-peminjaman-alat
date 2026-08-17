# Laporan Evaluasi Singkat

Aplikasi Peminjaman Alat — UKK RPL 2025/2026 Paket 1

---

## 1. Fitur yang Sudah Berjalan dengan Baik

### 1.1 Seluruh Fitur Wajib Terpenuhi

Ketiga belas fitur pada tabel dokumen soal sudah terimplementasi dan diuji:

| Fitur | Level | Status | Bukti uji |
|-------|-------|:------:|-----------|
| Login | Semua | ✅ | TC-01, TC-02 |
| Logout | Semua | ✅ | TC-15 |
| CRUD user | Admin | ✅ | Smoke test + TC-05 |
| CRUD alat | Admin | ✅ | TC-04 |
| CRUD kategori | Admin | ✅ | Smoke test |
| CRUD data peminjaman | Admin | ✅ | TC-06, TC-07 |
| CRUD pengembalian | Admin | ✅ | TC-09, TC-10 |
| Log aktifitas | Admin | ✅ | TC-03 |
| Menyetujui peminjaman | Petugas | ✅ | TC-08 |
| Memantau pengembalian | Petugas | ✅ | Smoke test |
| Mencetak laporan | Petugas | ✅ | TC-14 |
| Melihat daftar alat | Peminjam | ✅ | Smoke test |
| Mengajukan peminjaman | Peminjam | ✅ | TC-06 |
| Mengembalikan alat | Peminjam | ✅ | TC-09 |

**Hasil pengujian akhir: 15/15 skenario lulus, 45 kombinasi halaman × role
bersih dari galat PHP.**

### 1.2 Integritas Stok Terjaga

Pengelolaan stok dipusatkan di **trigger basis data**, bukan tersebar di kode
PHP. Konsekuensinya stok tetap benar dari jalur manapun data diubah —
termasuk lewat phpMyAdmin atau query manual.

TC-11 membuktikannya: `UPDATE alat SET stok_tersedia = -5` yang dijalankan
**langsung ke basis data**, melewati aplikasi sepenuhnya, tetap ditolak oleh
`trg_alat_before_update`.

### 1.3 Transaksi Benar-Benar Membatalkan

TC-07 menguji kasus yang paling mudah lolos dari perhatian: header peminjaman
sudah ter-INSERT sebelum validasi stok berjalan. Setelah pengajuan ditolak,
jumlah baris di tabel `peminjaman` terbukti tidak bertambah — `ROLLBACK`
membatalkan seluruh transaksi, bukan sekadar melewatkan baris detail.

Penguncian baris dengan `SELECT … FOR UPDATE` juga mencegah dua pengajuan
bersamaan sama-sama mengambil unit terakhir.

### 1.4 Hak Akses Dijaga di Controller

Menyembunyikan menu saja tidak cukup — pengguna masih bisa mengetik URL.
Karena itu pemeriksaan dilakukan di konstruktor controller, dan TC-05
membuktikannya dengan menembak `?page=user` langsung sebagai peminjam
(hasil: HTTP 403).

Selain pembatasan role, ada lapisan kedua berupa pemeriksaan **kepemilikan
data**: dua peminjam dengan role sama pun tidak dapat saling membuka
transaksi (TC-13).

### 1.5 Perhitungan Denda Konsisten

Denda dihitung oleh `fn_hitung_denda()` di basis data. Nilainya karena itu
sama, dari jalur manapun data diakses — halaman pengembalian, laporan,
ekspor CSV, maupun query manual. Tarifnya pun dapat diubah tanpa menyentuh
kode:

```sql
UPDATE pengaturan SET nilai = '10000' WHERE kunci = 'denda_per_hari';
```

### 1.6 Keamanan Dasar Sudah Dipasang

Seluruh query memakai *prepared statement*; output di-escape lewat `e()`;
setiap POST diverifikasi token CSRF (TC-12); password di-hash bcrypt; dan ID
sesi diperbarui setelah login untuk mencegah *session fixation*.

---

## 2. Bug yang Ditemukan dan Sudah Diperbaiki

Ketiganya ditemukan saat pengujian dan sudah diperbaiki. Rincian lengkap
proses pelacakannya ada di [`04-PENGUJIAN.md`](04-PENGUJIAN.md) bagian 4.

| Kode | Ringkasan | Perbaikan |
|------|-----------|-----------|
| BUG-01 | `Illegal mix of collations` saat membuka laporan. `DEFAULT CHARSET=utf8mb4` tanpa `COLLATE` membuat tabel memakai collation default server, bukan collation database. | Collation ditulis eksplisit pada seluruh tabel. |
| BUG-02 | `Call to undefined function mb_strlen()` di dashboard dan halaman kategori karena `mbstring` tidak aktif. | `potong()` diberi jalur cadangan berbasis regex `/u`. |
| BUG-03 | Lima skenario uji gagal karena harness memakai UTC sedangkan aplikasi memakai Asia/Jakarta. **Bug pada harness, bukan aplikasi.** | Zona waktu harness diselaraskan. Kode aplikasi tidak diubah. |

BUG-03 layak digarisbawahi: kegagalan uji tidak otomatis berarti aplikasinya
salah. Bila saat itu kode aplikasi langsung "diperbaiki", validasi tanggal
yang sebenarnya sudah benar justru akan rusak.

### Perbaikan tambahan setelah pengujian

Satu celah ditemukan saat menulis laporan ini dan langsung ditutup:

**Batas lama peminjaman tidak ditegakkan di server.** Konstanta
`MAKS_HARI_PINJAM` semula hanya dipakai sebagai nilai awal form dan
keterangan di layar, sehingga peminjam yang mengubah tanggal lewat
*developer tools* masih bisa mengajukan peminjaman 30 hari. Validasi
kini ditambahkan di `PeminjamanController::simpanAjuan()`:

```php
} elseif (!Auth::isAdmin()) {
    $lama = (strtotime($tglKembali) - strtotime($tglPinjam)) / 86400;
    if ($lama > MAKS_HARI_PINJAM) {
        $galat[] = 'Lama peminjaman maksimal ' . MAKS_HARI_PINJAM . ' hari';
    }
}
```

Admin sengaja dikecualikan karena berwenang mencatat peminjaman khusus
di luar aturan standar.

---

## 3. Bug dan Keterbatasan yang Belum Diperbaiki

Bagian ini ditulis apa adanya — berikut hal-hal yang **belum** tertangani.

### 3.1 Kolom `gambar` pada tabel alat belum dipakai

Kolom `gambar` sudah ada di skema dan `$fillable`, tetapi belum ada mekanisme
unggah berkas. Form alat belum memiliki input file, dan daftar alat belum
menampilkan foto. Saat ini kolom tersebut selalu `NULL`.

**Dampak** — kosmetik; alat tetap dapat dikenali dari kode dan nama.

### 3.2 Pengembalian bersifat seluruhnya, belum sebagian

Kolom `jumlah_kembali` pada `detail_peminjaman` sudah disiapkan untuk
pengembalian bertahap, tetapi `sp_proses_pengembalian` selalu mengisinya
sama dengan `jumlah`. Peminjam yang meminjam 5 unit belum dapat
mengembalikan 3 unit lebih dulu.

**Dampak** — sedang, untuk peminjaman jumlah besar.
**Perkiraan perbaikan** — menerima array jumlah per detail dan menutup
peminjaman hanya bila seluruh detail sudah kembali penuh.

### 3.3 Denda belum memperhitungkan kondisi alat

Alat yang dikembalikan dalam keadaan `rusak_berat` atau `hilang` dicatat
kondisinya, tetapi tidak menambah denda. Denda saat ini murni berbasis
keterlambatan.

**Dampak** — sedang; kerugian akibat kerusakan belum terhitung.
**Perkiraan perbaikan** — menambah tabel `tarif_kerusakan` dan
memperhitungkannya di `sp_proses_pengembalian`.

### 3.4 Belum ada pembatasan percobaan login

Login gagal sudah tercatat di log aktifitas, tetapi tidak ada penguncian
sementara setelah sekian kali kegagalan. Aplikasi masih terbuka terhadap
percobaan tebak password secara otomatis.

**Dampak** — tinggi bila aplikasi dipasang di jaringan terbuka; rendah untuk
pemakaian di jaringan lokal sekolah.
**Perkiraan perbaikan** — hitung `login_gagal` dari `log_aktifitas` dalam 15
menit terakhir per username/IP, lalu tolak sementara bila melewati 5 kali.

### 3.5 Kredensial basis data tersimpan di dalam proyek

`config/config.php` memuat kredensial dalam bentuk teks biasa dan berada di
dalam *document root*. Ini lazim untuk proyek pembelajaran, tetapi tidak
layak untuk lingkungan nyata.

**Perkiraan perbaikan** — pindahkan ke variabel lingkungan atau berkas
`.env` di luar *document root*.

### 3.6 Paginasi memakai OFFSET

Paginasi memakai `LIMIT ? OFFSET ?`. Pada tabel yang sangat besar, offset
tinggi menjadi lambat karena basis data tetap memindai baris yang dilewati.

**Dampak** — belum terasa pada skala data sekolah (ribuan baris).
**Perkiraan perbaikan** — beralih ke *keyset pagination* bila data menembus
puluhan ribu baris.

### 3.7 Belum ada pengujian unit otomatis

Pengujian dilakukan lewat harness HTTP yang dibuat khusus, bukan kerangka
kerja pengujian standar. Tidak ada berkas uji yang bisa dijalankan ulang
secara otomatis di dalam proyek.

**Perkiraan perbaikan** — menambahkan PHPUnit untuk lapisan model dan
fungsi pembantu.

---

## 4. Rencana Pengembangan Berikutnya

### Prioritas Tinggi

| No | Rencana | Alasan |
|----|---------|--------|
| 1 | Pembatasan percobaan login | Menutup celah tebak password (§3.4) |
| 2 | Denda kerusakan dan kehilangan | Melengkapi perhitungan kerugian (§3.3) |
| 3 | Unggah foto alat | Mengaktifkan kolom yang sudah disiapkan (§3.1) |

### Prioritas Menengah

| No | Rencana | Manfaat |
|----|---------|---------|
| 4 | Pengembalian sebagian | Fleksibilitas untuk peminjaman jumlah besar (§3.2) |
| 5 | Notifikasi jatuh tempo (email/WhatsApp) | Mengurangi keterlambatan sejak awal |
| 6 | Ekspor laporan ke PDF | Saat ini baru tersedia cetak dan CSV |
| 7 | Perpanjangan masa pinjam | Kebutuhan yang lazim muncul di lapangan |
| 8 | Dasbor grafik yang lebih kaya | Grafik batang saat ini masih dibangun manual dengan CSS |

### Prioritas Rendah

| No | Rencana | Manfaat |
|----|---------|---------|
| 9 | Barcode / QR code per alat | Mempercepat proses pinjam dan kembali |
| 10 | Riwayat perawatan alat | Pelacakan servis berkala |
| 11 | Mode gelap | Kenyamanan pemakaian |
| 12 | PHPUnit + integrasi berkelanjutan | Mencegah regresi (§3.7) |
| 13 | REST API | Membuka jalan ke aplikasi mobile |

---

## 5. Catatan Penutup

Aplikasi memenuhi seluruh fitur yang diminta dokumen soal dan lolos 15 dari
15 skenario pengujian. Struktur kodenya berlapis — view tidak menyentuh basis
data, controller tidak menulis SQL, dan model tidak mencetak HTML — sehingga
setiap penambahan fitur punya tempat yang jelas.

Keputusan rancangan yang paling berpengaruh adalah **memindahkan aturan
integritas ke basis data**. Trigger menjaga stok, function menghitung denda,
dan stored procedure membungkus operasi multi-tabel dalam transaksi. Kode PHP
karena itu tidak dapat merusak konsistensi data meski ditulis keliru, dan
aturan yang sama tetap berlaku bila data diakses lewat jalur lain.

Keterbatasan yang tersisa sudah dicatat apa adanya pada bagian 3. Yang paling
layak ditangani lebih dulu sebelum aplikasi dipakai di lingkungan sebenarnya
adalah pembatasan percobaan login (§3.4) dan pemindahan kredensial basis data
ke luar *document root* (§3.5).
