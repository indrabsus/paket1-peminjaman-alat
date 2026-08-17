# Dokumentasi Fungsi, Prosedur, dan Method

Aplikasi Peminjaman Alat — UKK RPL 2025/2026 Paket 1

Setiap entri ditulis dengan format **Input → Proses → Output** sesuai butir 4 dokumen soal.

---

## MODUL 1 — Core (Kerangka Kerja)

### 1.1 `Core/Database.php`

Pembungkus MySQLi berpola *Singleton*. Seluruh query dijalankan sebagai *prepared statement*.

| Method | Input | Proses | Output |
|--------|-------|--------|--------|
| `getInstance()` | — | Membuat instance bila belum ada, mengembalikan yang sama bila sudah | `Database` |
| `fetchAll(sql, params)` | SQL + array parameter | Prepare → bind → execute → ambil semua baris | `array<int, array>` |
| `fetchOne(sql, params)` | SQL + array parameter | Sama seperti `fetchAll`, mengambil satu baris | `array\|null` |
| `fetchColumn(sql, params)` | SQL + array parameter | Mengambil baris pertama lalu kolom pertamanya | `mixed` |
| `execute(sql, params)` | SQL + array parameter | Menjalankan INSERT/UPDATE/DELETE | `int` jumlah baris terpengaruh |
| `lastInsertId()` | — | Membaca `insert_id` koneksi | `int` |
| `callProcedure(nama, params)` | Nama procedure + parameter IN | `CALL`, ambil result set, bersihkan sisa result | `array<int, array>` |
| `callProcedureOut(nama, paramIn, namaOut)` | Nama procedure, parameter IN, daftar variabel OUT | `CALL` dengan variabel sesi, lalu `SELECT @var` | `array<string, mixed>` |
| `beginTransaction()` | — | Membuka transaksi bila belum aktif | `void` |
| `commit()` | — | Menyimpan permanen perubahan | `void` |
| `rollback()` | — | Membatalkan seluruh perubahan | `void` |

**Method privat penting**

| Method | Input | Proses | Output |
|--------|-------|--------|--------|
| `tipeParam(params)` | Array nilai | Memetakan tipe PHP ke huruf `bind_param` (`int`→`i`, `float`→`d`, lainnya→`s`) | `string` mis. `"isds"` |
| `jalankan(sql, params)` | SQL + parameter | Prepare, bind bila ada parameter, execute | `mysqli_stmt` |

---

### 1.2 `Core/Model.php` (abstrak)

Induk seluruh model, menyediakan CRUD generik.

| Method | Input | Proses | Output |
|--------|-------|--------|--------|
| `all(orderBy, limit)` | Klausa ORDER BY, batas baris | `SELECT *` dengan ORDER BY dan LIMIT opsional | `array` |
| `find(id)` | ID | `SELECT` berdasarkan primary key | `array\|null` |
| `findBy(kolom, nilai)` | Nama kolom + nilai | Validasi nama kolom, lalu `SELECT ... WHERE kolom = ?` | `array\|null` |
| `create(data)` | Array asosiatif | Saring lewat `$fillable`, susun INSERT dinamis | `int` ID baru |
| `update(id, data)` | ID + array asosiatif | Saring lewat `$fillable`, susun UPDATE dinamis | `int` baris terpengaruh |
| `delete(id)` | ID | `DELETE ... WHERE id = ?` | `int` baris terpengaruh |
| `count(where, params)` | Klausa WHERE opsional | `SELECT COUNT(*)` | `int` |
| `exists(kolom, nilai, kecualiId)` | Kolom, nilai, ID yang dikecualikan | Cek keunikan nilai (untuk validasi) | `bool` |
| `saring(data)` | Array asosiatif | Membuang key di luar `$fillable` | `array` |
| `kolomAman(kolom)` | Nama kolom | Validasi regex `^[A-Za-z0-9_]+$`; melempar exception bila tidak valid | `string` |

`kolomAman()` menutup celah injeksi lewat **nama kolom** — bagian query yang tidak bisa diikat sebagai parameter.

---

### 1.3 `Core/Auth.php`

| Method | Input | Proses | Output |
|--------|-------|--------|--------|
| `mulai()` | — | `session_start()` bila sesi belum aktif | `void` |
| `login(user)` | Baris tabel user | Regenerasi ID sesi, simpan identitas ke `$_SESSION` | `void` |
| `logout()` | — | Kosongkan `$_SESSION`, hapus cookie sesi, `session_destroy()` | `void` |
| `check()` | — | Memeriksa keberadaan `$_SESSION['user_id']` | `bool` |
| `id()` / `nama()` / `username()` / `role()` | — | Membaca data sesi | `int` / `string` |
| `hasRole(...roles)` | Daftar role | `in_array` dengan perbandingan ketat | `bool` |
| `isAdmin()` / `isPetugas()` / `isPeminjam()` | — | Pembanding role tunggal | `bool` |
| `csrfToken()` | — | Membuat token 32 byte acak bila belum ada | `string` |
| `cekCsrf(token)` | Token dari form | Perbandingan `hash_equals()` (tahan *timing attack*) | `bool` |

---

### 1.4 `Core/Controller.php` (abstrak)

| Method | Input | Proses | Output |
|--------|-------|--------|--------|
| `view(view, data)` | Path view + data | Extract data, render header + menu + konten + footer | `void` |
| `viewPolos(view, data)` | Path view + data | Render tanpa layout (login, cetak) | `void` |
| `redirect(url)` | URL tujuan | Kirim header `Location`, hentikan skrip | `never` |
| `post(kunci, bawaan)` | Nama field | Ambil `$_POST` dengan `trim()` | `mixed` |
| `get(kunci, bawaan)` | Nama parameter | Ambil `$_GET` dengan `trim()` | `mixed` |
| `isPost()` | — | Periksa `REQUEST_METHOD` | `bool` |
| `wajibLogin()` | — | Alihkan ke login bila belum terautentikasi | `void` |
| `wajibRole(...roles)` | Daftar role | `wajibLogin()` lalu cek role; tampilkan 403 bila tidak cocok | `void` |
| `wajibCsrf(kembaliKe)` | URL fallback | Verifikasi token; alihkan dengan pesan bila gagal | `void` |
| `error403()` / `error404(pesan)` | Pesan opsional | Set kode HTTP, render halaman error, hentikan skrip | `never` |

---

### 1.5 `Core/Helper.php`

| Fungsi | Input | Proses | Output |
|--------|-------|--------|--------|
| `e(nilai)` | Nilai apa pun | `htmlspecialchars` dengan `ENT_QUOTES` | `string` aman |
| `rupiah(angka)` | Angka | Format ribuan dengan pemisah titik | `string` mis. `"Rp 15.000"` |
| `tanggalIndo(tanggal, denganJam)` | Tanggal `Y-m-d` | Konversi nama bulan ke bahasa Indonesia | `string` mis. `"18 Agustus 2026"` |
| `badgeStatus(status)` | Status peminjaman | Memetakan status ke warna + ikon Bootstrap | `string` HTML |
| `badgeKondisi(kondisi)` | Kondisi alat | Idem | `string` HTML |
| `badgeRole(role)` | Role pengguna | Idem | `string` HTML |
| `sisaHari(tglHarusKembali)` | Tanggal jatuh tempo | Selisih terhadap hari ini | `int` (negatif = terlambat) |
| `potong(teks, panjang)` | Teks + batas karakter | Potong dan tambahkan elipsis | `string` |
| `csrfField()` | — | Membuat `<input type="hidden">` berisi token | `string` HTML |
| `menuAktif(halaman)` | Nama halaman | Bandingkan dengan `$_GET['page']` | `string` `" active"` atau `""` |

---

## MODUL 2 — Autentikasi

### `Controllers/AuthController.php`

| Method | Input | Proses | Output |
|--------|-------|--------|--------|
| `login()` | — | Alihkan ke dashboard bila sudah login; jika belum, tampilkan form | Halaman login |
| `prosesLogin()` | POST `username`, `password` | Verifikasi CSRF → validasi kelengkapan → `UserModel::autentikasi()` → buat sesi → catat log | Redirect dashboard / login |
| `logout()` | — | Catat log, hapus sesi | Redirect ke login |
| `profil()` | — | Ambil data user aktif | Halaman profil |
| `simpanProfil()` | POST data diri (+ password opsional) | Validasi; bila ganti password, cek password lama dan konfirmasi | Redirect profil |

### `Models/UserModel.php`

| Method | Input | Proses | Output |
|--------|-------|--------|--------|
| `autentikasi(username, password)` | Kredensial | Ambil user aktif → `password_verify()` → rehash bila perlu → buang kolom password | `array\|null` |
| `cari(cari, role, limit, offset)` | Kata kunci, role, paginasi | `SELECT` dengan `LIKE` dan filter role | `array` |
| `hitungCari(cari, role)` | Kata kunci, role | `COUNT(*)` dengan filter sama | `int` |
| `simpanBaru(data)` | Data user | Hash password lalu `create()` | `int` ID baru |
| `perbarui(id, data)` | ID + data | Hash password bila diisi; buang key password bila kosong | `int` |
| `daftarPeminjam()` | — | Ambil user role peminjam berstatus aktif | `array` |
| `hitungPerRole()` | — | `GROUP BY role` | `array<string, int>` |

---

## MODUL 3 — Master Data

### `Controllers/KategoriController.php`

| Method | Input | Proses | Output |
|--------|-------|--------|--------|
| `index()` | GET `cari`, `hal` | Ambil kategori + jumlah alat per kategori | Halaman daftar |
| `tambah()` / `ubah()` | GET `id` (untuk ubah) | Siapkan form; kode otomatis untuk data baru | Halaman form |
| `simpan()` | POST data kategori | Verifikasi CSRF → validasi → cek keunikan kode → simpan | Redirect daftar |
| `hapus()` | POST `id` | Tolak bila kategori masih memiliki alat | Redirect daftar |

### `Models/KategoriModel.php`

| Method | Input | Proses | Output |
|--------|-------|--------|--------|
| `cari(cari, limit, offset)` | Kata kunci, paginasi | `LEFT JOIN alat` + `GROUP BY` untuk menghitung jumlah alat | `array` |
| `untukPilihan()` | — | Daftar ringkas untuk dropdown | `array` |
| `dipakai(id)` | ID kategori | `COUNT(*)` alat pada kategori tersebut | `bool` |
| `kodeBerikutnya()` | — | Hitung jumlah baris + 1, ulangi hingga kode benar-benar unik | `string` mis. `"KTG-005"` |

### `Controllers/AlatController.php`

| Method | Input | Proses | Output |
|--------|-------|--------|--------|
| `index()` | GET `cari`, `kategori`, `hal`, `semua` | Peminjam otomatis hanya melihat alat tersedia | Halaman daftar |
| `detail()` | GET `id` | Ambil data dari `v_alat_lengkap` | Halaman detail |
| `tambah()` / `ubah()` | GET `id` (untuk ubah) | `wajibRole(admin)`; siapkan form + daftar kategori | Halaman form |
| `simpan()` | POST data alat | Validasi → cek keunikan kode → simpan; tangkap `RuntimeException` dari penyesuaian stok | Redirect daftar |
| `hapus()` | POST `id` | Tolak bila alat sedang dipinjam atau menunggu persetujuan | Redirect daftar |

### `Models/AlatModel.php`

| Method | Input | Proses | Output |
|--------|-------|--------|--------|
| `cari(cari, idKategori, hanyaTersedia, limit, offset)` | Filter + paginasi | Query ke `v_alat_lengkap` | `array` |
| `detail(id)` | ID | Satu baris dari view | `array\|null` |
| `simpanBaru(data)` | Data alat | Set `stok_tersedia = stok`, lalu `create()` | `int` |
| `perbarui(id, data)` | ID + data | Hitung jumlah yang sedang dipinjam; tolak bila stok baru lebih kecil; sesuaikan `stok_tersedia` | `int` |
| `sedangDipinjam(id)` | ID | Cek keterlibatan pada peminjaman `diajukan`/`disetujui` | `bool` |
| `kodeBerikutnya()` | — | Buat kode `ALT-NNN` yang unik | `string` |
| `stokMenipis(batas, limit)` | Ambang + batas baris | Alat dengan `stok_tersedia ≤ batas` | `array` |
| `terpopuler(limit)` | Batas baris | `GROUP BY` alat, urut berdasarkan total dipinjam | `array` |

**Catatan `perbarui()`** — penyesuaian stok tidak boleh mengabaikan alat yang sedang dipinjam:

```php
$dipinjam = $stokLama - (int) $lama['stok_tersedia'];

if ($stokBaru < $dipinjam) {
    throw new RuntimeException(
        "Stok tidak boleh kurang dari {$dipinjam} karena sedang dipinjam."
    );
}

$data['stok_tersedia'] = $stokBaru - $dipinjam;
```

---

## MODUL 4 — Transaksi Peminjaman

### `Controllers/PeminjamanController.php`

| Method | Input | Proses | Output |
|--------|-------|--------|--------|
| `index()` | GET filter + `hal` | Peminjam dibatasi `id_user` miliknya sendiri | Halaman daftar |
| `detail()` | GET `id` | Ambil header + detail alat; verifikasi kepemilikan bagi peminjam | Halaman detail |
| `ajukan()` | — | Siapkan form + daftar alat tersedia | Halaman form |
| `simpanAjuan()` | POST item, tanggal, keperluan | Validasi → rangkum item (jumlah alat sama digabung) → `ajukanBanyak()` | Redirect detail |
| `setujui()` | POST `id`, `keputusan`, `catatan` | `wajibRole(petugas, admin)` → `sp_setujui_peminjaman` | Redirect detail |
| `batal()` | POST `id` | Hanya pengajuan milik sendiri berstatus `diajukan` | Redirect daftar |
| `hapus()` | POST `id` | `wajibRole(admin)`; hapus dalam transaksi | Redirect daftar |
| `persetujuan()` | — | Daftar pengajuan yang menunggu keputusan | Halaman persetujuan |

### `Models/PeminjamanModel.php`

| Method | Input | Proses | Output |
|--------|-------|--------|--------|
| `cari(filter, limit, offset)` | Filter + paginasi | Query ke `v_peminjaman_lengkap` | `array` |
| `bangunFilter(filter)` | Array filter | Menyusun klausa WHERE beserta parameternya | `array{string, array}` |
| `detail(id)` | ID | Satu baris dari view | `array\|null` |
| `detailAlat(idPeminjaman)` | ID peminjaman | JOIN detail + alat + kategori | `array` |
| `ajukan(...)` | Satu jenis alat | Memanggil `sp_ajukan_peminjaman` | `array{id, pesan}` |
| `ajukanBanyak(...)` | Banyak jenis alat | Transaksi PHP: header → loop `FOR UPDATE` → detail → COMMIT/ROLLBACK | `array{id, pesan}` |
| `setujui(...)` | ID, petugas, keputusan | Memanggil `sp_setujui_peminjaman` | `string` pesan |
| `hapus(id)` | ID | Hapus pengembalian → detail → header dalam satu transaksi | `bool` |
| `menungguPersetujuan(limit)` | Batas baris | Filter `status = 'diajukan'` | `array` |
| `terlambat(limit)` | Batas baris | `status = 'disetujui'` dan lewat jatuh tempo | `array` |
| `kodeBerikutnya()` | — | Kode `PJM-YYYYMMDD-NNNN` yang unik | `string` |
| `statistik()` | — | Memanggil `sp_statistik_dashboard` | `array` |
| `statistikPeminjam(idUser)` | ID user | Agregasi status milik satu peminjam | `array` |
| `rekapBulanan(tahun)` | Tahun | Satu query `GROUP BY MONTH(...)` | `array<int, int>` |

---

## MODUL 5 — Transaksi Pengembalian

### `Controllers/PengembalianController.php`

| Method | Input | Proses | Output |
|--------|-------|--------|--------|
| `index()` | GET filter + `hal` | Peminjam dibatasi datanya sendiri | Halaman daftar |
| `proses()` | — | Daftar peminjaman berstatus `disetujui` | Halaman proses |
| `form()` | GET `id` | Validasi status; hitung simulasi denda lewat FUNCTION | Halaman form |
| `simpan()` | POST tanggal, kondisi, catatan | Validasi → `sp_proses_pengembalian` | Redirect daftar |
| `detail()` | GET `id` | Rincian pengembalian + daftar alat | Halaman detail |
| `ubah()` | POST kondisi, catatan | `wajibRole(admin)`; koreksi data | Redirect detail |
| `hapus()` | POST `id` | `wajibRole(admin)` | Redirect daftar |

### `Models/PengembalianModel.php`

| Method | Input | Proses | Output |
|--------|-------|--------|--------|
| `cari(filter, limit, offset)` | Filter + paginasi | JOIN pengembalian + peminjaman + user | `array` |
| `detail(id)` | ID | Satu baris lengkap | `array\|null` |
| `proses(...)` | ID, petugas, tanggal, kondisi, catatan | Memanggil `sp_proses_pengembalian` | `array{denda, pesan}` |
| `simulasiDenda(jatuhTempo, tglKembali)` | Dua tanggal | `SELECT fn_hitung_terlambat(...), fn_hitung_denda(...)` | `array{terlambat, denda}` |
| `siapDikembalikan(idUser)` | ID user (0 = semua) | Peminjaman berstatus `disetujui` | `array` |
| `rekapDenda(dari, sampai)` | Rentang tanggal | Agregasi jumlah transaksi, hari telat, total denda | `array` |

---

## MODUL 6 — Laporan

### `Controllers/LaporanController.php`

| Method | Input | Proses | Output |
|--------|-------|--------|--------|
| `index()` | GET `dari`, `sampai`, `status` | Ambil data laporan + rekap denda + alat terpopuler | Halaman laporan |
| `cetak()` | GET filter sama | Render tanpa layout, memicu dialog cetak | Halaman cetak |
| `csv()` | GET filter sama | Kirim header `Content-Disposition`, tulis CSV ber-BOM UTF-8 | Unduhan `.csv` |
| `ambilFilter()` | — | Baca dan bereskan filter (tukar bila `sampai < dari`, validasi status) | `array{dari, sampai, status}` |
| `dataLaporan(dari, sampai, status)` | Filter | Memanggil `sp_laporan_peminjaman` | `array` |

BOM UTF-8 (`\xEF\xBB\xBF`) ditulis di awal CSV agar Microsoft Excel membaca karakter Indonesia dengan benar.

---

## MODUL 7 — Log Aktifitas

### `Controllers/LogController.php`

| Method | Input | Proses | Output |
|--------|-------|--------|--------|
| `index()` | GET filter + `hal` | `wajibRole(admin)`; ambil log terfilter (20 baris/halaman) | Halaman log |
| `bersihkan()` | POST `hari` | Hapus log lebih tua dari N hari, lalu catat aksi tersebut | Redirect daftar |

### `Models/LogModel.php`

| Method | Input | Proses | Output |
|--------|-------|--------|--------|
| `catat(modul, aksi, keterangan, idUser)` | Detail aktifitas | Simpan baris log beserta alamat IP | `int` ID log |
| `cari(filter, limit, offset)` | Filter + paginasi | `LEFT JOIN user` agar log sistem tetap tampil | `array` |
| `terbaru(limit)` | Batas baris | Log terakhir untuk dashboard | `array` |
| `daftarModul()` | — | `SELECT DISTINCT modul` untuk dropdown filter | `array<int, string>` |
| `bersihkan(hari)` | Umur maksimal | `DELETE` log lama | `int` baris terhapus |

`LEFT JOIN` (bukan `INNER JOIN`) dipakai agar log yang penggunanya sudah dihapus tetap muncul sebagai "Sistem".

---

## MODUL 8 — Objek Basis Data

### 8.1 Function

#### `fn_tarif_denda()`

| | |
|---|---|
| **Input** | — |
| **Proses** | `SELECT nilai FROM pengaturan WHERE kunci = 'denda_per_hari'` |
| **Output** | `DECIMAL(12,2)` — 0 bila baris tidak ditemukan |

#### `fn_hitung_denda(p_harus_kembali, p_kembali)`

| | |
|---|---|
| **Input** | Tanggal jatuh tempo, tanggal pengembalian |
| **Proses** | `DATEDIFF`; bila ≤ 0 kembalikan 0, selain itu kalikan dengan `fn_tarif_denda()` |
| **Output** | `DECIMAL(12,2)` nominal denda |

#### `fn_hitung_terlambat(p_harus_kembali, p_kembali)`

| | |
|---|---|
| **Input** | Dua tanggal |
| **Proses** | `DATEDIFF`; nilai negatif dinormalkan menjadi 0 |
| **Output** | `INT` jumlah hari |

#### `fn_generate_kode_peminjaman()`

| | |
|---|---|
| **Input** | — |
| **Proses** | Hitung transaksi hari ini + 1, format `PJM-YYYYMMDD-NNNN` |
| **Output** | `VARCHAR(25)` |

---

### 8.2 Stored Procedure

#### `sp_ajukan_peminjaman`

| | |
|---|---|
| **Input** | `p_id_user`, `p_id_alat`, `p_jumlah`, `p_tgl_pinjam`, `p_tgl_kembali`, `p_keperluan` |
| **Proses** | Validasi jumlah & tanggal → `START TRANSACTION` → `SELECT … FOR UPDATE` → cek stok → INSERT header + detail → `COMMIT`. `EXIT HANDLER FOR SQLEXCEPTION` melakukan `ROLLBACK` pada kegagalan apa pun. |
| **Output** | `p_id_peminjaman` (0 bila gagal), `p_pesan` |

#### `sp_setujui_peminjaman`

| | |
|---|---|
| **Input** | `p_id_peminjaman`, `p_id_petugas`, `p_setuju` (1/0), `p_catatan` |
| **Proses** | Kunci baris → pastikan status masih `diajukan` → UPDATE status → INSERT log → `COMMIT` |
| **Output** | `p_pesan` |

#### `sp_proses_pengembalian`

| | |
|---|---|
| **Input** | `p_id_peminjaman`, `p_id_petugas`, `p_tgl_kembali`, `p_kondisi`, `p_catatan` |
| **Proses** | Kunci baris → pastikan status `disetujui` → hitung keterlambatan & denda → INSERT `pengembalian` → UPDATE `jumlah_kembali` → UPDATE status `selesai` (memicu TRIGGER pengembalian stok) → INSERT log → `COMMIT` |
| **Output** | `p_denda`, `p_pesan` |

#### `sp_laporan_peminjaman`

| | |
|---|---|
| **Input** | `p_dari`, `p_sampai`, `p_status` (`''` = semua) |
| **Proses** | `SELECT` dari `v_peminjaman_lengkap` dengan filter periode dan status |
| **Output** | Result set laporan |

#### `sp_statistik_dashboard`

| | |
|---|---|
| **Input** | — |
| **Proses** | Sekumpulan subquery agregat dalam satu SELECT |
| **Output** | Satu baris berisi total alat, user, kategori, menunggu, dipinjam, selesai, total denda |

---

### 8.3 Trigger

| Trigger | Waktu | Input | Proses | Output |
|---------|-------|-------|--------|--------|
| `trg_alat_before_insert` | BEFORE INSERT `alat` | Baris baru | Bila `stok_tersedia = 0` dan `stok > 0`, samakan keduanya | `NEW.stok_tersedia` disesuaikan |
| `trg_alat_before_update` | BEFORE UPDATE `alat` | Baris lama & baru | `SIGNAL SQLSTATE '45000'` bila stok tersedia negatif atau melebihi stok fisik | Update dibatalkan bila melanggar |
| `trg_detail_after_insert` | AFTER INSERT `detail_peminjaman` | Baris detail baru | `stok_tersedia -= NEW.jumlah` | Stok alat berkurang |
| `trg_detail_after_delete` | AFTER DELETE `detail_peminjaman` | Baris detail lama | `stok_tersedia += OLD.jumlah` (dibatasi `LEAST` terhadap stok fisik) | Stok alat bertambah |
| `trg_peminjaman_after_update` | AFTER UPDATE `peminjaman` | Status lama & baru | Bila berpindah dari `diajukan`/`disetujui` ke `ditolak`/`selesai`, kembalikan stok seluruh detail | Stok dipulihkan |
| `trg_user_after_insert` | AFTER INSERT `user` | Baris user baru | INSERT ke `log_aktifitas` | Audit trail otomatis |

---

### 8.4 View

| View | Input | Proses | Output |
|------|-------|--------|--------|
| `v_alat_lengkap` | — | `alat INNER JOIN kategori` | Alat beserta nama kategorinya |
| `v_peminjaman_lengkap` | — | `peminjaman` + `user` (peminjam & petugas) + `pengembalian`, plus subquery total alat | Data peminjaman siap tampil |

---

## MODUL 9 — JavaScript Antarmuka

### `assets/js/app.js`

| Fungsi | Input | Proses | Output |
|--------|-------|--------|--------|
| `pasangKonfirmasi()` | — | Pasang `confirm()` pada form beratribut `data-konfirmasi` | Aksi destruktif butuh konfirmasi |
| `pasangBarisAlat()` | — | Kloning/hapus baris alat pada form pengajuan; nonaktifkan tombol hapus bila tersisa satu baris | Form multi-alat dinamis |
| `pasangSimulasiDenda()` | — | Hitung ulang denda saat tanggal kembali diubah | Papan denda diperbarui langsung |

Simulasi denda di sisi klien hanya bersifat informatif. Nilai final selalu dihitung ulang oleh `fn_hitung_denda()` di basis data saat pengembalian disimpan.
