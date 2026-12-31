## Bug & Kendala Utama

| Prioritas | Lokasi | Temuan | 
| ----- | ----- | ----- | 
| **Tinggi** | `/guru/setoran` vs `/parent/dashboard` | **Ketidakkonsistenan data penilaian:** Beberapa data setoran santri (contoh: setoran yang berstatus *Mengulang*) tampil sebagai **`-`** di panel Guru, tetapi tampil **`Mengulang`** (badge kuning) di portal Wali Santri. Kemungkinan mapping enum `Mengulang` gagal dirender di view Guru, atau portal Wali Santri memperlakukan nilai kosong sebagai default `Mengulang`. | 
| **Tinggi** | `/superadmin/orang-tua` | **Tabel overflow & badge bertumpuk:** Muncul scrollbar horizontal di desktop sehingga kolom `Aksi` terpotong menjadi `A` dan tombol hapus tersembunyi. Pada kolom *Santri Terhubung*, ketika satu wali terhubung ke beberapa santri (contoh: 3 badge hijau sekaligus dengan nama panjang dan keterangan jilid), badge tersebut terpotong vertikal dan saling tumpang tindih. | 
| **Tinggi** | `/guru/dashboard` | **Sapaan duplikat & kartu terpotong:** Sapaan tertulis dobel ketika nama guru sudah mengandung awalan/gelar (contoh: *"Assalamualaikum, Ustadz/ah Ustadzah \[Nama Guru\]"*). Selain itu, kartu statistik ke-4 (`PRESENSI BULAN INI`) terlalu mepet/terpotong di tepi kanan viewport dan judulnya hampir menyentuh ikon kalender. | 
| **Sedang** | Global (header & login) | **Posisi avatar & toast:** Inisial avatar pada akun bergelar ikut mengambil titik/awalan gelar (contoh: `H.` dari nama `H. [Nama]`) dan posisinya terlalu mepet ke tepi kanan, sementara inisial `US` (dari awalan *Ustadzah*) di panel Guru terdorong ke tepi atas lingkaran karena masalah `line-height`/centering. Toast sukses logout di `/login` juga agak terpotong di tepi kanan layar. | 
| **Sedang** | Global (zona waktu & bahasa) | **Tanggal UTC & bahasa campur:** Badge tanggal di dashboard SuperAdmin menampilkan tanggal yang tertinggal 1 hari dari WIB (indikasi zona waktu server masih UTC). Nama bulan/hari (contoh: `December`, `Wednesday`) dan label kolom (`Gender`) masih bercampur dengan bahasa Indonesia. | 
| **Rendah** | `/guru/presensi` | **Status kontradiktif:** Label status menunjukkan `Belum Diisi`, namun penghitung sudah otomatis menghitung seluruh santri sebagai *Hadir* (contoh: `Hadir: 8`) karena semua baris otomatis terpilih *Hadir* saat halaman dibuka. | 

## Catatan & Masukan UI/UX

* **Halaman Utama (`/`):** Palet hijau *emerald* sudah sangat cocok untuk identitas lembaga TPQ, hierarki informasi jelas, dan navigasi *sticky* berfungsi baik. Perlu mengganti nomor WhatsApp placeholder (contoh: `0812-0000-0000`) di footer, menyeragamkan ejaan (`"muroja'ah"` vs `"Muraja'ah"`), serta menyamakan istilah role (`SuperAdmin` / `Guru / Ustadz` di landing page vs `Kepala TPQ` / `Ustadzah` di login).

* **Halaman Login (`/login`):** Kartu login bersih dan tombol isi otomatis 3 akun demo sangat membantu. Masukan perbaikannya:

  * Ubah bentuk checkbox **Ingat Saya** dari lingkaran (seperti radio button) menjadi kotak standar.

  * Perhalus fokus input *Email / Akun* yang saat ini memunculkan *double border* hitam tebal.

  * Tambahkan ikon *show/hide password* dan tautan *Lupa Kata Sandi?* (atau catatan singkat untuk menghubungi admin).

* **Konsistensi Design System & Warna:**

  * Tema utamanya hijau *emerald*, tetapi beberapa tombol primer berubah menjadi biru/indigo (misalnya `+ Tambah Guru Baru`, `Cari` di Data Guru, `Input Presensi` dan `Catat Setoran` di dashboard Guru), sementara beberapa tombol hijau dan tombol filter punya *outline* biru terang.

  * Banner informasi biru *cyan* di dashboard SuperAdmin & Guru terasa terlalu kontras dibanding nuansa hijau kalem di sekelilingnya.

  * Warna semantik kehadiran belum konsisten: persentase kehadiran sedang/rendah (contoh: `66.7%`) tampil **hijau** di portal Wali Santri, sedangkan di Rekapitulasi Presensi Guru tampil **kuning** (peringatan).

* **Konsistensi Tabel & Komponen:**

  * Format nomor urut berbeda antarhalaman (`#` di Data Guru, `No` di Data Santri & Wali Santri, `No.` di 114 Surah).

  * Istilah belum seragam: sidebar menulis *Data Wali Santri*, kartu dashboard menulis *Orang Tua*, dan URL-nya `/superadmin/orang-tua`.

  * Tombol aksi memakai ikon + teks di Data Guru, tetapi hanya ikon di Data Santri; email di Data Wali Santri memakai font *monospace* sementara di Data Guru memakai *sans-serif*.

  * Pada `/guru/presensi/rekap`, badge tingkat `Al-Qur'an` pada sebagian baris santri tampil dalam *pill* abu-abu, sementara di baris lain tampil seperti teks biasa tanpa border.

  * Pada `/guru/setoran`, catatan yang panjang terpotong (`...`) tanpa tooltip atau modal untuk membaca isi penuh.

  * Pada `/superadmin/surah`, surah panjang lintas juz (seperti Al-Baqarah, Ali 'Imran, An-Nisa') hanya menampilkan juz awalnya saja (`Juz 1`, `Juz 3`, `Juz 4`).

  * Pada `/parent/dashboard`, tombol pemilih anak menggunakan awalan mentah `L -` / `P -`; akan lebih ramah jika diganti ikon gender atau badge sederhana tanpa prefix teks mentah.


## Masukan Rombak UI & Dashboard (Anti-AI Slop)

### Kenapa Dashboard Sekarang Terasa Generik / "AI Slop"
- **Warna campur aduk khas default library:** Tema utama hijau *emerald*, tetapi tombol primer lari ke biru/indigo, *focus outline* biru terang, lalu ditambah banner informasi biru *cyan* yang mencolok.
- **Kartu KPI generik yang minim konteks:** 4 kartu angka statis di bagian atas (seperti total guru atau total santri) memakan area paling strategis padahal datanya jarang berubah tiap hari.
- **Detail kecil kurang presisi:** Avatar inisial yang ikut mengambil gelar (`H.` / `US`) dan tidak *center*, checkbox bulat, toast mepet ke tepi kanan, serta prefix database (`L -` / `P -`) yang bocor ke UI.
- **Campur bahasa & zona waktu:** Tanggal bahasa Inggris/UTC dan label kolom (`Gender`) mengurangi kesan aplikasi lokal yang digarap serius.

### Arah Isian Konten per Role (Berbasis Aksi Harian)
- **Dashboard Kepala TPQ (`/superadmin/dashboard`):**
  - Pindahkan metrik statis (total guru, total surah) ke posisi kecil/sekunder.
  - Utamakan hal yang butuh perhatian: santri yang absen berturut-turut, guru yang *belum* input presensi hari ini, serta rekap singkat setoran bulan berjalan.
  - Tambahkan grafik sederhana dan relevan (contoh: tren kehadiran 4 minggu terakhir atau distribusi jilid/level santri).
- **Dashboard Ustadzah / Guru (`/guru/dashboard`):**
  - Fokus layar pertama langsung ke 2 aksi utama saat mengajar: **Presensi Hari Ini** (dengan status jelas: *Belum disimpan* / *Sudah disimpan pukul ...*) dan **Input Setoran Cepat**.
  - Ganti kartu KPI statis dengan daftar ringkas **"Santri yang perlu perhatian"** (misalnya yang sering mengulang atau sudah lama belum setor hafalan).
  - Pisahkan *shortcut* cepat dari banner teks panjang agar area atas tidak sesak dan kartu ke-4 tidak terpotong.
- **Dashboard Wali Santri (`/parent/dashboard`):**
  - Tampilkan ringkasan progres visual yang ramah orang tua (contoh: progres jilid atau juz yang sedang dihafal, bukan hanya tabel riwayat).
  - Tonjolkan **catatan guru terbaru** di bagian atas serta tombol unduh rapor yang konsisten.
  - Gunakan *segmented tab* bersih untuk pemilih anak (nama panggilan + badge jilid/kelas, tanpa prefix `L -` / `P -`).

### Arah Visual & Design System
1. **Kunci 1 palet yang tenang dan hangat:**
   - Gunakan latar belakang *warm off-white* / krem sangat tipis (contoh: `#FAF9F6` atau `#F7F8F5`) agar lebih hangat dan nyaman di mata.
   - 1 warna primer: hijau tua/zaitun gelap yang kalem untuk tombol aksi utama dan indikator aktif.
   - 1 warna aksen hangat (*amber*/emas redup) khusus untuk peringatan/status *Mengulang* atau sorotan halus.
   - Hapus total warna indigo, biru *cyan*, dan outline biru default browser.
2. **Kurangi bayangan & *rounded* berlebihan:**
   - Hindari *drop-shadow* tebal dan `rounded-2xl`/`3xl` di mana-mana. Gunakan **border tipis `1px` warna abu hangat** dengan radius konsisten (`rounded-lg` atau `rounded-xl`).
3. **Tipografi yang tegas dan rapi:**
   - Aktifkan `tabular-nums` untuk angka statistik, kolom angka tabel, dan tanggal agar lurus sejajar.
   - Bangun hierarki melalui ukuran dan ketebalan font, bukan badge warna-warni di setiap kata.
   - Pastikan font nyaman dibaca untuk teks Indonesia maupun potongan istilah/ayat Arab.
4. **Sederhanakan header, banner, & tabel:**
   - Hapus banner penyambutan biru besar; cukup sapaan singkat 1 baris + tanggal WIB rapi + tombol aksi utama di kanan.
   - Jaga sel tabel tetap lega: untuk kolom dengan banyak badge (contoh: *Santri Terhubung*), batasi tampil 1–2 item lalu `+N lainnya`, atau tampilkan sebagai daftar vertikal rapi.
5. **Mulai dari 1 file *design tokens*:**
   - Definisikan token warna (latar, teks, border, primer, warning, danger), radius, dan font terlebih dahulu, lalu terapkan ketat ke seluruh komponen *button*, *input*, *badge*, dan *table* sebelum menyusun ulang layout halaman.