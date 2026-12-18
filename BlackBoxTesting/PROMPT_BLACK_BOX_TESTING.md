# Prompt Pembuatan Dokumen Black Box Testing (Excel) — Website TPQ Annur Bogor

Gunakan prompt di bawah ini untuk menghasilkan dokumen **Black Box Testing** dalam format **Microsoft Excel (`.xlsx`)** yang lengkap, terstruktur, dan sesuai dengan implementasi aktual website **TPQ Annur Bogor** (*Sistem Monitoring Perkembangan Hafalan & Presensi Santri*).

---

## Salin Prompt Berikut

```markdown
Anda adalah seorang QA Engineer profesional. Buatkan file Microsoft Excel (`.xlsx`) bernama `Black_Box_Testing_TPQ_Annur_Bogor.xlsx` menggunakan Python (`openpyxl`) atau format tabel terstruktur yang siap diekspor ke Excel untuk pengujian **Black Box Testing** pada website **TPQ Annur Bogor (Sistem Monitoring Perkembangan Hafalan & Presensi Santri)** berbasis Laravel.

### 1. Konteks Sistem & Hak Akses (Role)
Sistem memiliki 1 halaman publik dan 3 role pengguna terautentikasi:
1. **Publik (Guest)**: Mengakses Landing Page (`/`) dan Halaman Login (`/login`).
2. **SuperAdmin / Kepala TPQ (`role: superadmin`)**: Mengelola master data Guru, Santri, Orang Tua, melihat referensi Surah Al-Qur'an, dan mencetak Rapor PDF seluruh santri (`/superadmin/*`).
3. **Guru / Ustadz-Ustadzah (`role: guru`)**: Mengelola Presensi Harian & Rekap Presensi Bulanan serta CRUD Setoran Hafalan Santri (`/guru/*`).
4. **Wali Santri / Orang Tua (`role: parent`)**: Memantau perkembangan hafalan (Ziyadah & Muraja'ah), riwayat presensi anak, serta mengunduh Rapor PDF khusus anak sendiri (`/parent/*`).

*(Catatan akun pengujian cepat yang tersedia pada halaman login: `kepala@tpqannur.com` / `admin123`, `ustadzah.fatimah@tpqannur.com` / `guru123`, `budi.rahman@gmail.com` / `ortu123`)*

---

### 2. Ruang Lingkup Modul & Aturan Bisnis yang Harus Diuji

#### A. Modul Publik & Autentikasi
1. **Landing Page (`/`)**:
   - Menampilkan informasi profil TPQ Annur Bogor, program pembelajaran, dan statistik dinamis (`santri_aktif`, `total_guru`, `total_surah` default 114).
   - Tombol "Masuk" mengarah ke `/login` (jika belum login) atau tombol "Dashboard" mengarah ke dashboard sesuai role (jika sudah login).
2. **Login (`/login` - GET & POST)**:
   - Input: `email` (required, string), `password` (required, string), `remember` (boolean checkbox), serta tombol **Login Cepat Demo** (`Kepala TPQ`, `Ustadzah`, `Wali Santri`).
   - Positif: Login valid mengarahkan ke `superadmin.dashboard`, `guru.dashboard`, atau `parent.dashboard` sesuai role dengan pesan sukses.
   - Negatif: Email/password salah menampilkan pesan error `"Email atau kata sandi yang Anda masukkan salah."` dan mempertahankan input email; field kosong ditolak validasi.
   - Jika user sudah login mengakses `/login`, otomatis redirect ke dashboard masing-masing.
3. **Logout (`/logout` - POST)**:
   - Menghapus sesi, meregenerasi token CSRF, dan mengarahkan ke `/login` dengan pesan sukses.

#### B. Modul Portal SuperAdmin (`/superadmin/*`)
1. **Dashboard SuperAdmin (`/superadmin/dashboard`)**:
   - Menampilkan ringkasan statistik: `total_santri`, `santri_aktif`, `total_orang_tua`, `total_guru`, `total_user`.
2. **Manajemen Data Guru (`/superadmin/guru`)**:
   - **List & Pencarian**: Filter `search` berdasarkan `name` atau `email`, pagination 10 data per halaman.
   - **Tambah Guru (`create`/`store`)**: `name` (required, max 255), `email` (required, format email, max 255, unique di tabel `users`), `password` (required, min 6 karakter). Role otomatis `guru`.
   - **Edit Guru (`edit`/`update`)**: `name`, `email` (unique kecuali milik sendiri), `password` (opsional/nullable; jika diisi min 6 karakter, jika kosong password lama tetap). Mengakses/mengedit user yang bukan `guru` harus menghasilkan HTTP `404`.
   - **Hapus Guru (`destroy`)**: Menghapus akun guru; target non-guru menghasilkan HTTP `404`.
3. **Manajemen Data Santri (`/superadmin/santri`)**:
   - **List, Pencarian & Filter**: Filter `search` (`nama_lengkap` atau `nis`), filter `jilid` (`Jilid 1` s.d. `Jilid 6`, `Al-Qur'an`, `Tahfidz`), filter `status` (`1` Aktif / `0` Nonaktif), pagination 10 data.
   - **Tambah Santri (`create`/`store`)**: `nis` (required, max 50, unique di `santri`), `nama_lengkap` (required, max 255), `jenis_kelamin` (required, `L` atau `P`), `tempat_lahir` (nullable, max 100), `tanggal_lahir` (nullable, date), `jilid_kelas` (required, max 50), `orang_tua_id` (nullable, exists di `orang_tua.id`), `status_aktif` (boolean, default true).
   - **Edit & Hapus Santri (`edit`/`update`/`destroy`)**: Validasi NIS unique kecuali milik santri tersebut, update status aktif/nonaktif, dan hapus data santri.
4. **Manajemen Data Orang Tua / Wali Santri (`/superadmin/orang-tua`)**:
   - **List & Pencarian**: Filter `search` berdasarkan `name`, `email`, `no_hp`, atau `alamat`, pagination 10 data.
   - **Tambah Orang Tua (`create`/`store`)**: Menyimpan ke tabel `users` (role `parent`) dan `orang_tua` dalam transaksi DB. Validasi: `name` (required, max 255), `email` (required, email, unique), `password` (required, min 6), `no_hp` (nullable, max 25), `alamat` (nullable, max 500).
   - **Edit & Hapus Orang Tua (`edit`/`update`/`destroy`)**: Update data `User` dan `OrangTua` (password opsional min 6), serta hapus kedua entitas dalam transaksi DB.
5. **Referensi Surah Al-Qur'an (`/superadmin/surah`)**:
   - **List & Filter**: Menampilkan daftar 114 surah, filter `search` (`nama_surah` atau `nomor_surah`), filter `juz`, pagination 20 data.
6. **Laporan & Cetak Rapor PDF (`/superadmin/laporan` & `/superadmin/laporan/rapor/{santri}`)**:
   - **Halaman Laporan**: Filter `search` (`nama_lengkap`/`nis`), `jilid`, `bulan` (1–12), `tahun` (2000–2100), pagination 12 data.
   - **Cetak Rapor PDF**: Menghasilkan stream PDF `Rapor_{Nama}_{bulan}_{tahun}.pdf` (A4 portrait) berisi rekap presensi periode terpilih (Hadir, Izin, Sakit, Alpa, persentase hadir) serta daftar setoran `ziyadah` dan `murajaah`.

#### C. Modul Portal Guru (`/guru/*`)
1. **Dashboard Guru (`/guru/dashboard`)**:
   - Menampilkan statistik `total_santri` aktif, `presensi_hari_ini`, `setoran_hari_ini`, `presensi_bulan_ini`.
2. **Presensi Harian Santri (`/guru/presensi` GET & POST)**:
   - Filter `tanggal` (default hari ini; jika format tanggal tidak valid fallback ke hari ini) dan filter `jilid`.
   - Hanya menampilkan santri dengan `status_aktif = true`.
   - Menampilkan indikator `sudahDiisi` jika presensi pada tanggal tersebut sudah ada.
   - **Simpan/Update Presensi (`POST /guru/presensi`)**: Validasi `tanggal` (required, date), `presensi` (required, array), `presensi.*.santri_id` (required, exists), `presensi.*.status` (required, in: `Hadir`, `Izin`, `Sakit`, `Alpa`), `presensi.*.keterangan` (nullable, max 255). Jika sudah ada data di tanggal & santri sama, melakukan update; jika belum, membuat record baru.
3. **Rekap Presensi Bulanan (`/guru/presensi/rekap`)**:
   - Filter `bulan` (1–12), `tahun` (2000–2100), dan `jilid` untuk santri aktif.
4. **Setoran Hafalan Santri (`/guru/setoran` CRUD)**:
   - **List & Filter**: Filter `search` (nama santri), `jenis` (`ziyadah`/`murajaah`), `santri_id`, pagination 15 data.
   - **Tambah & Edit Setoran (`create`/`store`, `edit`/`update`)**:
     - `santri_id` (required, exists), `surah_id` (required, exists), `jenis` (required, `ziyadah` atau `murajaah`), `tanggal_setoran` (required, date), `nilai` (required, `Mumtaz`, `Jayyid`, atau `Mengulang`), `catatan` (nullable, max 500).
     - **Validasi Boundary Ayat**: `ayat_mulai` (required, integer, min 1, max `jumlah_ayat` surah terpilih) dan `ayat_selesai` (required, integer, min 1, `>= ayat_mulai`, max `jumlah_ayat` surah terpilih). Uji kasus negatif: `ayat_mulai < 1`, `ayat_selesai < ayat_mulai`, dan `ayat_mulai`/`ayat_selesai > jumlah_ayat` surah (misal Al-Fatihah hanya 7 ayat, diinput 8).
   - **Hapus Setoran (`destroy`)**: Menghapus data setoran dan redirect dengan pesan sukses.

#### D. Modul Portal Wali Santri / Parent (`/parent/*`)
1. **Dashboard Monitoring Wali Santri (`/parent/dashboard`)**:
   - Menampilkan daftar santri yang terhubung dengan akun orang tua login; mendukung pemilihan anak melalui parameter `?santri_id=` jika memiliki lebih dari 1 anak.
   - Menampilkan ringkasan: `totalZiyadah`, `totalMurajaah`, `latestZiyadah`, `latestMurajaah`, rekap presensi bulan berjalan (`persentaseKehadiran`, Hadir, Izin, Sakit, Alpa), 10 riwayat setoran terbaru, dan 15 riwayat presensi terbaru.
2. **Cetak Rapor PDF Anak (`/parent/rapor/{santri}`)**:
   - Mengunduh/stream PDF rapor anak untuk `bulan` & `tahun` tertentu.
   - **Aturan Keamanan (IDOR Check)**: Jika wali santri mencoba mengakses `/parent/rapor/{santri}` milik santri lain (bukan anaknya), sistem wajib menolak dengan HTTP `403 Forbidden`.

#### E. Modul Keamanan & Role-Based Access Control (RBAC)
- Guest (belum login) mengakses `/superadmin/*`, `/guru/*`, atau `/parent/*` harus di-redirect ke `/login`.
- Role `guru` atau `parent` mengakses `/superadmin/*` harus ditolak (`403 Forbidden`).
- Role `superadmin` atau `parent` mengakses `/guru/*` harus ditolak (`403 Forbidden`).
- Role `guru` mengakses `/parent/*` harus ditolak (`403 Forbidden`).
- Pengujian IDOR pada `/parent/rapor/{santri}` dan `/superadmin/guru/{id}/edit` (target bukan guru -> `404`).

---

### 3. Struktur & Format Output Excel (`.xlsx`) yang Diminta

Buatkan file Excel dengan **7 Sheet**:
1. **`Ringkasan`**: Judul dokumen, identitas aplikasi (TPQ Annur Bogor), tanggal pengujian, nama penguji, serta tabel rekapitulasi otomatis per modul menggunakan rumus Excel (`COUNTA`, `COUNTIF`) untuk menghitung Total Test Case, Pass, Fail, dan Persentase Kelulusan.
2. **`Auth & Publik`**: Semua test case Landing Page, Login (normal, demo quick-login, validasi negatif), dan Logout.
3. **`SuperAdmin`**: Semua test case Dashboard, CRUD Guru, CRUD Santri (termasuk filter jilid/status), CRUD Orang Tua, Referensi Surah, dan Laporan/Cetak Rapor PDF.
4. **`Guru`**: Semua test case Dashboard Guru, Presensi Harian (simpan baru, timpa/update tanggal sama, tanggal invalid), Rekap Presensi Bulanan, dan CRUD Setoran Hafalan (termasuk boundary test jumlah ayat surah).
5. **`Wali Santri`**: Semua test case Dashboard Parent (1 anak & multi-anak), monitoring presensi/setoran, dan Cetak Rapor PDF anak.
6. **`Keamanan & RBAC`**: Semua test case akses tanpa login, akses lintas role (403), dan proteksi IDOR rapor anak.
7. **`Lampiran Screenshot`**: Sheet khusus berisi seluruh gambar screenshot antarmuka website dari folder `BlackBoxTesting/screenshots/` yang disisipkan langsung ke dalam sel Excel menggunakan `openpyxl.drawing.image.Image`.

#### Daftar File Screenshot yang Harus Dimasukkan (`BlackBoxTesting/screenshots/`):
1. `01_landing_page.png` — Landing Page Publik (`/`)
2. `02_login_page.png` — Halaman Login (`/login`)
3. `03_superadmin_dashboard.png` — Dashboard SuperAdmin (`/superadmin/dashboard`)
4. `04_superadmin_guru.png` — Manajemen Data Guru (`/superadmin/guru`)
5. `05_superadmin_santri.png` — Manajemen Data Santri (`/superadmin/santri`)
6. `06_superadmin_orang_tua.png` — Manajemen Data Orang Tua (`/superadmin/orang-tua`)
7. `07_superadmin_surah.png` — Referensi Surah Al-Qur'an (`/superadmin/surah`)
8. `08_superadmin_laporan.png` — Laporan & Cetak Rapor PDF (`/superadmin/laporan`)
9. `09_guru_dashboard.png` — Dashboard Guru (`/guru/dashboard`)
10. `10_guru_presensi.png` — Presensi Harian Santri (`/guru/presensi`)
11. `11_guru_presensi_rekap.png` — Rekap Presensi Bulanan (`/guru/presensi/rekap`)
12. `12_guru_setoran.png` — Daftar Setoran Hafalan (`/guru/setoran`)
13. `13_guru_setoran_create.png` — Form Tambah Setoran Hafalan (`/guru/setoran/create`)
14. `14_parent_dashboard.png` — Dashboard Monitoring Wali Santri (`/parent/dashboard`)

#### Kolom Wajib di Setiap Sheet Test Case:
1. `No`
2. `ID Test Case` (contoh: `TC-AUTH-01`, `TC-SA-01`, `TC-GR-01`, `TC-PR-01`, `TC-SEC-01`)
3. `Modul / Fitur`
4. `Skenario Pengujian`
5. `Jenis Uji` (`Positif` / `Negatif` / `Boundary`)
6. `Pre-Condition`
7. `Data Input / Langkah Pengujian`
8. `Expected Result (Hasil yang Diharapkan)`
9. `Actual Result (Hasil Aktual)` *(isi default sesuai expected atau kosongkan siap isi saat uji)*
10. `Status` *(dropdown Data Validation: `Pass`, `Fail`, `Pending` — default `Pass` atau `Pending`)*
11. `Bukti Screenshot` *(referensi nama file screenshot terkait & link internal ke baris di sheet `Lampiran Screenshot`)*
12. `Catatan`

#### Ketentuan Penempatan Screenshot di Sheet `Lampiran Screenshot`:
- Kolom sheet `Lampiran Screenshot`: `No`, `ID Test Case Terkait`, `Nama Halaman / Modul`, `Nama File`, `Tampilan Screenshot`.
- Gunakan `openpyxl.drawing.image.Image` untuk menyisipkan gambar `.png` dari folder `BlackBoxTesting/screenshots/` ke kolom `Tampilan Screenshot`.
- Atur ukuran gambar secara proporsional (misalnya lebar `560 px`, tinggi menyesuaikan rasio asli) dan atur tinggi baris (`row_dimensions[row].height`) agar gambar tidak saling bertumpuk dengan baris berikutnya.

#### Ketentuan Desain & Formatting Excel:
- Header tabel menggunakan warna hijau tua/emerald (`#065F46`) dengan teks putih tebal (`bold`), rata tengah.
- Aktifkan `wrap_text = True` dan atur lebar kolom proporsional agar seluruh teks terbaca rapi tanpa terpotong.
- Aktifkan `freeze_panes` pada baris header di setiap sheet.
- Tambahkan **Conditional Formatting** pada kolom `Status`: `Pass` (hijau muda), `Fail` (merah muda), `Pending` (kuning muda).
- Sertakan minimal **50–65 test case** yang mencakup skenario **Positif**, **Negatif**, dan **Boundary Value Analysis** secara menyeluruh tanpa ada fitur yang terlewat.
```

---

## Cara Menggunakan Prompt Ini
1. **Jika ingin langsung dibuatkan file `.xlsx`**: Berikan prompt di atas ke AI/asisten coding Anda dan minta untuk langsung mengeksekusi script Python (`openpyxl`) agar file `Black_Box_Testing_TPQ_Annur_Bogor.xlsx` terbentuk otomatis.
2. **Jika ingin dikerjakan manual / diedit dulu**: Anda dapat menyesuaikan nama penguji, tanggal sidang, atau status default (`Pending` vs `Pass`) di dalam bagian **Ketentuan Desain** sebelum menjalankan prompt.
