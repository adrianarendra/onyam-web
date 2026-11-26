# SPEC.md: Website Pre-Order D.ONYAM (onyam-web)

Versi 1.2, 26 November 2026
Kelompok 5 Praktikum Pemrograman Web dan Aplikasi, PENS

| Nama | NRP | Peran utama |
|---|---|---|
| Fahmi Maulana Irsyad | 2424600041 | Koordinator mitra, halaman publik pembeli |
| Adrian Narendra Pasha | 2424600052 | Pengembang utama: repositori, database, panel admin |
| Nathanael Vai Sebastian | 2424600055 | Pencatat lapangan, data contoh, rekap admin |

Berkas ini adalah acuan tunggal proyek. Setiap anggota dan setiap AI coding agent wajib membaca berkas ini sampai habis sebelum menulis kode. Isi SPEC.md hanya boleh diubah lewat kesepakatan grup, dan setiap perubahan dicatat di Bagian 16.

---

## 1. Ringkasan proyek

D.ONYAM adalah usaha Food and Beverage dengan empat pilihan menu. Dua menu yang sudah disebut mitra adalah Onyam Chicken Katsu dan Onyam Kepal Bakar. Penjualan saat ini berjalan lewat empat kanal: penjualan langsung, titip di kantin kejujuran Joglo Kimia, booth Car Free Day (Jemursari dan Taman Bungkul), dan Pre-Order (PO) yang dibuka dua kali seminggu dengan batas pengantaran pukul 09.00 WIB. Pembeli membayar lewat QRIS, tunai, atau transfer bank.

Hasil wawancara 18 November 2026 (narasumber Effi dan Aishanda) menunjukkan masalah utama ada di pencatatan dan rekap keuangan. Catatan masih tersebar di buku kas pribadi dan WhatsApp, admin harus mencocokkan uang masuk dengan catatan penjualan secara manual, transaksi sering lupa dicatat, dan pembayaran untuk satu produk bisa tertukar dengan produk lain. Mitra juga membutuhkan website untuk branding, karena promosi selama ini hanya lewat Instagram, TikTok, dan WhatsApp Story.

**Scope final dari dosen:** website hanya melayani penjualan PO. Penjualan langsung, CFD, dan kantin kejujuran tidak masuk fitur web karena berlangsung offline.

**Fitur usulan yang sudah disetujui dosen:** setiap menu punya harga jual yang berbeda walaupun harga dasarnya sama (misalnya 10.000, 10.100, 10.200, 10.300), sehingga saat admin mengecek mutasi QRIS, nominal yang masuk langsung menunjukkan menu yang dibeli.

---

## 2. Tujuan dan ukuran keberhasilan

Website dianggap berhasil bila mitra dapat memeriksa sendiri hal berikut saat uji coba:

1. Calon pembeli bisa melihat profil D.ONYAM dan katalog menu beserta harganya tanpa login.
2. Pembeli bisa membuat PO sendiri dan langsung mendapat kode PO, total bayar, serta QRIS.
3. Setiap PO otomatis tercatat di panel admin tanpa perlu diketik ulang dari WhatsApp.
4. Admin bisa memasukkan nominal dari mutasi QRIS atau transfer, lalu menemukan PO yang cocok dalam satu pencarian.
5. PO yang belum dibayar terlihat dalam satu klik.
6. Rekap jumlah PO, PO lunas dan belum bayar, serta jumlah terjual per menu tampil tanpa hitung manual.

---

## 3. Pengguna

| Peran | Akses | Kebutuhan |
|---|---|---|
| Pembeli | Halaman publik, tanpa login | Melihat profil dan menu, membuat PO, melihat bukti order dan QRIS |
| Admin D.ONYAM | Panel Filament di `/admin`, wajib login | Mengelola menu, memantau PO, mencocokkan pembayaran, mengubah status, melihat rekap |

Website harus responsif dan nyaman dibuka di HP maupun laptop, sesuai permintaan mitra.

---

## 4. Alur kerja inti

Proyek ini hanya punya satu alur kerja inti, yaitu **PO dicatat, ditampilkan, dicari, dan direkap**.

1. Pembeli membuka katalog, memilih menu dan jumlah, lalu memasukkannya ke keranjang.
2. Pembeli mengisi form PO: nama, nomor WhatsApp, tanggal ambil, lokasi ambil atau antar, dan rencana metode pembayaran.
3. Sistem menyimpan PO dengan `status_pembayaran = belum_bayar` dan `status_pesanan = baru`. Harga satuan dan total dihitung di server dari data menu, bukan dari input browser.
4. Pembeli diarahkan ke halaman bukti order yang menampilkan kode PO, rincian pesanan, total bayar, dan gambar QRIS statis D.ONYAM.
5. Pembeli membayar lewat QRIS, transfer, atau tunai. Sesuai kebiasaan mitra, pembayaran boleh dilakukan setelah makanan diterima.
6. Admin melihat mutasi masuk, mengetik nominal di panel, lalu memilih PO yang cocok dan menandainya lunas.
7. Admin memperbarui status pesanan: baru, diproses, siap, selesai, atau dibatalkan.
8. Admin melihat rekap di dashboard.

**Catatan nominal kembar.** Karena PO memakai keranjang, total dua PO bisa sama walaupun isinya berbeda. Contoh: 2 x Onyam Kepal Bakar (2 x 10.100 = 20.200) sama dengan Onyam Chicken Katsu + Menu 3 (10.000 + 10.200 = 20.200). Skema yang disetujui dosen tetap dipakai. Pencarian nominal di panel admin menampilkan **semua** PO belum lunas dengan total tersebut, lalu admin memastikan lewat nama pemesan, nomor WhatsApp, dan waktu pembayaran.

---

## 5. Fitur per bagian

### 5.1 Halaman publik pembeli (Fahmi, branch `feat/katalog-po`)

| Halaman | Route name | URL | Isi |
|---|---|---|---|
| Beranda | `beranda` | `GET /` | Profil singkat D.ONYAM, keunggulan, jadwal PO, tautan Instagram dan TikTok, ajakan ke katalog |
| Katalog | `katalog` | `GET /menu` | Kartu menu yang `is_tersedia = true`: foto, nama, deskripsi, harga jual, tombol tambah ke keranjang |
| Keranjang | `keranjang.index` | `GET /keranjang` | Daftar item, ubah jumlah, hapus item, total sementara |
| Tambah item | `keranjang.tambah` | `POST /keranjang` | Menyimpan item ke session |
| Ubah item | `keranjang.ubah` | `PATCH /keranjang/{menu}` | Mengubah jumlah |
| Hapus item | `keranjang.hapus` | `DELETE /keranjang/{menu}` | Menghapus item |
| Form PO | `po.create` | `GET /po` | Form data pemesan dan ringkasan keranjang |
| Simpan PO | `po.store` | `POST /po` | Validasi lalu simpan order dan item dalam satu transaksi database |
| Bukti order | `po.bukti` | `GET /po/{order:kode_po}` | Kode PO, rincian, total, QRIS statis, petunjuk bayar, tombol hubungi admin via WhatsApp |

Aturan halaman publik:

1. Keranjang disimpan di session, bukan di database.
2. Validasi form PO memakai Form Request: `nama_pemesan` wajib, maksimal 100 karakter; `no_wa` wajib, format `08` atau `628` diikuti 8 sampai 12 digit; `tanggal_ambil` wajib, tanggal, minimal besok (usulan, menunggu konfirmasi mitra); `lokasi_ambil` wajib, maksimal 255 karakter; `metode_pembayaran` wajib, salah satu nilai enum; keranjang minimal 1 item; jumlah per item 1 sampai 50; menu harus masih tersedia.
3. Simpan order dan item di dalam `DB::transaction()`. Harga satuan diambil dari `menus.harga_jual` di database, lalu panggil `$order->hitungUlangTotal()`.
4. Halaman bukti order menampilkan nomor WhatsApp dalam bentuk tersamar lewat accessor `no_wa_tersamar` (contoh `0812****7890`).
5. Data usaha (nama, tagline, WhatsApp admin, media sosial, jadwal PO, path QRIS) dibaca dari `config('onyam.*')`, tidak ditulis langsung di Blade.
6. Tampilan memakai Blade dan Tailwind CSS lewat Vite. Warna brand ditulis sebagai variabel CSS di satu tempat agar mudah diganti setelah aset dari mitra datang.

### 5.2 Panel admin (Adrian, branch `feat/admin-panel`)

Dibangun dengan Filament v5, panel id `admin`, alamat `/admin`.

**Resource Menu**

1. CRUD menu: nama, deskripsi, foto, harga dasar, kode pembeda, status tersedia.
2. Harga jual tampil sebagai pratinjau otomatis (harga dasar + kode pembeda) dan divalidasi unik sebelum disimpan, dengan pesan yang jelas bila kembar.
3. Menu yang sudah pernah dipesan tidak bisa dihapus. Admin cukup mematikan status tersedia.

**Resource Pesanan PO**

1. Tabel PO dengan pencarian kode PO, nama pemesan, dan nomor WhatsApp.
2. Filter **Nominal mutasi (Rp)**: mencari PO dengan `total_harga` sama persis dengan nominal, menampilkan semua kandidat.
3. Filter status pembayaran, status pesanan, metode pembayaran, dan rentang tanggal ambil.
4. Tab cepat: Semua, Belum Bayar, Lunas, Ambil Hari Ini, Dibatalkan.
5. Aksi baris **Tandai Lunas** (dengan konfirmasi dan pilihan metode pembayaran aktual) dan **Ubah Status Pesanan**. Tersedia juga aksi massal Tandai Lunas.
6. Badge di menu navigasi berisi jumlah PO belum bayar.
7. Notifikasi sukses di panel setiap kali pembayaran ditandai lunas.
8. Admin bisa menambah PO manual (misalnya PO yang masuk lewat WhatsApp) dengan Repeater item.
9. PO tidak dihapus. PO yang batal diberi status `dibatalkan` agar riwayat keuangan tetap utuh.

### 5.3 Data contoh dan rekap (Sebastian, branch `feat/rekap-dan-seeder`)

1. Factory dan Seeder sesuai Bagian 9.
2. Widget statistik di dashboard: Total PO bulan ini, PO Belum Bayar (jumlah dan nominal), Pendapatan Lunas bulan ini.
3. Tabel atau grafik jumlah terjual per menu (dari `order_items` milik order yang tidak dibatalkan).
4. Opsional: halaman Rekap Bulanan dengan pilihan bulan.
5. Widget diletakkan di `app/Filament/Widgets` agar otomatis terbaca panel lewat `discoverWidgets`, sehingga tidak perlu mengubah `AdminPanelProvider`.

---

## 6. Teknologi dan lingkungan

| Komponen | Ketentuan |
|---|---|
| Framework | Laravel 13 (versi bawaan Laravel Herd yang dipakai tim) |
| PHP | 8.4 dari Herd |
| Database | SQLite, berkas `database/database.sqlite` |
| Panel admin | Filament v5 (`filament/filament:"~5.0"`) |
| Halaman publik | Blade + Tailwind CSS v4 lewat Vite |
| Testing | Pest |
| Server lokal | Laravel Herd, alamat `http://onyam-web.test` |
| Terminal | PowerShell (Windows 11). Batasan versi composer ditulis `"~x"`, bukan `"^x"` |
| Faker | `APP_FAKER_LOCALE=id_ID` |
| Zona waktu | `Asia/Jakarta` |
| Repositori | GitHub `onyam-web` |
| Pendukung AI | Laravel Boost (`laravel/boost`, hanya `require-dev`): MCP server, guideline AI, dan pencarian dokumentasi sesuai versi paket. Tidak ikut berjalan di aplikasi |

Catatan: rubrik menulis Laravel 11. Tim memakai Laravel 13 karena itu versi yang terpasang di Herd dan dipakai sepanjang praktikum. Hal ini perlu disampaikan ke dosen.

---

## 7. Skema database

Proyek memakai **3 tabel utama**: `menus`, `orders`, `order_items`. Tabel bawaan Laravel (`users`, `cache`, `jobs`, `sessions`) tidak dihitung sebagai tabel utama. Nama tabel mengikuti kesepakatan grup (bahasa Inggris jamak), sedangkan nama kolom memakai bahasa Indonesia. Setiap Model tetap menulis `protected $table` secara eksplisit.

Semua nilai uang disimpan sebagai **integer rupiah** tanpa desimal.

### 7.1 Tabel dan kolom

**menus**

| Kolom | Tipe | Aturan |
|---|---|---|
| id | bigint PK | |
| nama | string(100) | wajib, unik |
| deskripsi | text | nullable |
| foto | string | nullable, path di disk `public`, folder `menu` |
| harga_dasar | unsignedInteger | wajib |
| kode_pembeda | unsignedInteger | wajib, default 0, dianjurkan kelipatan 100 |
| harga_jual | unsignedInteger | wajib, **unik**, selalu = harga_dasar + kode_pembeda |
| is_tersedia | boolean | default true |
| created_at, updated_at | timestamp | |

**orders**

| Kolom | Tipe | Aturan |
|---|---|---|
| id | bigint PK | |
| kode_po | string(20) | wajib, unik, dibuat otomatis, format `PO-ymd-XXXX` (contoh `PO-261125-K7Q2`) |
| nama_pemesan | string(100) | wajib |
| no_wa | string(20) | wajib |
| tanggal_ambil | date | wajib |
| lokasi_ambil | string(255) | wajib |
| metode_pembayaran | string(20) | enum `MetodePembayaran` |
| status_pembayaran | string(20) | enum `StatusPembayaran`, default `belum_bayar` |
| status_pesanan | string(20) | enum `StatusPesanan`, default `baru` |
| total_harga | unsignedInteger | default 0, selalu = jumlah subtotal item |
| created_at, updated_at | timestamp | |

Index tambahan: `total_harga`, `status_pembayaran`, `tanggal_ambil`.

**order_items**

| Kolom | Tipe | Aturan |
|---|---|---|
| id | bigint PK | |
| order_id | foreignId ke orders | wajib, `cascadeOnDelete` |
| menu_id | foreignId ke menus | wajib, `restrictOnDelete` |
| jumlah | unsignedSmallInteger | wajib, 1 sampai 50 |
| harga_satuan | unsignedInteger | salinan `menus.harga_jual` saat PO dibuat |
| subtotal | unsignedInteger | = jumlah x harga_satuan |
| created_at, updated_at | timestamp | |

Unik gabungan: `order_id` + `menu_id` (satu menu hanya satu baris per PO, jumlahnya yang ditambah).

### 7.2 Model dan relasi

| Model | `$table` | Method | Jenis | Ke |
|---|---|---|---|---|
| Menu | menus | `orderItems()` | hasMany(OrderItem) | order_items |
| Order | orders | `items()` | hasMany(OrderItem) | order_items |
| Order | orders | `menus()` | belongsToMany(Menu, 'order_items') withPivot jumlah, harga_satuan, subtotal | menus |
| OrderItem | order_items | `order()` | belongsTo(Order) | orders |
| OrderItem | order_items | `menu()` | belongsTo(Menu) | menus |

Method dan scope yang disediakan fondasi:

| Model | Nama | Fungsi |
|---|---|---|
| Menu | `scopeTersedia()` | `where('is_tersedia', true)` |
| Menu | accessor `foto_url` | URL foto dari disk public, atau `asset('images/placeholder-menu.png')` bila kosong |
| Order | `static buatKodePo()` | Membuat kode PO unik |
| Order | `hitungUlangTotal()` | Mengisi `total_harga` dari jumlah `subtotal` item, disimpan tanpa memicu event |
| Order | `scopeBelumBayar()` | `status_pembayaran = belum_bayar` |
| Order | `scopeLunas()` | `status_pembayaran = lunas` |
| Order | `scopeNominal($nominal)` | `total_harga = $nominal` |
| Order | accessor `no_wa_tersamar` | Contoh `0812****7890` |

### 7.3 Enum (`app/Enums`)

Enum berbasis string, mengimplementasikan `HasLabel` dan `HasColor` dari Filament agar badge di panel otomatis berwarna.

| Enum | Nilai | Label | Warna |
|---|---|---|---|
| MetodePembayaran | `qris` | QRIS | info |
| | `transfer` | Transfer Bank | primary |
| | `tunai` | Tunai | gray |
| StatusPembayaran | `belum_bayar` | Belum Bayar | warning |
| | `lunas` | Lunas | success |
| StatusPesanan | `baru` | Baru | info |
| | `diproses` | Diproses | warning |
| | `siap` | Siap Diambil/Diantar | primary |
| | `selesai` | Selesai | success |
| | `dibatalkan` | Dibatalkan | danger |

### 7.4 Aturan bisnis

1. `harga_jual` dihitung di Model Menu pada event `saving`. Validasi unik juga dilakukan di form admin agar pesan error ramah.
2. `harga_satuan` diisi dari `menus.harga_jual` bila kosong, dan `subtotal` dihitung di Model OrderItem pada event `saving`.
3. Setiap kali item disimpan atau dihapus, Model OrderItem memanggil `$this->order->hitungUlangTotal()`.
4. `kode_po` diisi otomatis pada event `creating` Model Order bila masih kosong.
5. Harga dan total tidak pernah diambil dari input browser.
6. Order yang `dibatalkan` tidak dihitung dalam rekap penjualan dan pendapatan.
7. **Jebakan seeder:** `DatabaseSeeder` bawaan Laravel memakai trait `WithoutModelEvents`, sehingga event Model (poin 1 sampai 4) tidak berjalan saat seeding. Factory dan Seeder wajib mengisi `harga_jual`, `kode_po`, `harga_satuan`, `subtotal`, dan `total_harga` sendiri, atau memanggil method `hitungUlangTotal()` dan `buatKodePo()` secara langsung.

### 7.5 ERD

```mermaid
erDiagram
    MENUS ||--o{ ORDER_ITEMS : "hasMany / belongsTo"
    ORDERS ||--|{ ORDER_ITEMS : "hasMany / belongsTo"

    MENUS {
        int id PK
        string nama UK
        string deskripsi
        string foto
        int harga_dasar
        int kode_pembeda
        int harga_jual UK
        boolean is_tersedia
    }
    ORDERS {
        int id PK
        string kode_po UK
        string nama_pemesan
        string no_wa
        date tanggal_ambil
        string lokasi_ambil
        string metode_pembayaran
        string status_pembayaran
        string status_pesanan
        int total_harga
    }
    ORDER_ITEMS {
        int id PK
        int order_id FK
        int menu_id FK
        int jumlah
        int harga_satuan
        int subtotal
    }
```

---

## 8. Konfigurasi usaha (`config/onyam.php`)

Dibuat oleh fondasi, dibaca oleh semua bagian. Nilai bertanda placeholder menunggu konfirmasi mitra lewat Fahmi.

| Kunci | Isi awal |
|---|---|
| `nama_usaha` | `D.ONYAM` |
| `tagline` | placeholder |
| `deskripsi_singkat` | placeholder, satu sampai dua kalimat profil usaha |
| `whatsapp_admin` | `env('ONYAM_WA_ADMIN', '6281200000000')`, placeholder |
| `instagram_url` | placeholder |
| `tiktok_url` | placeholder |
| `hari_po` | `['Selasa', 'Jumat']`, placeholder (mitra menyebut dua kali seminggu) |
| `batas_jam_antar` | `09:00` |
| `titik_ambil` | daftar saran lokasi untuk isian `lokasi_ambil`, placeholder |
| `qris_path` | `images/qris-onyam.png` |

---

## 9. Data contoh

Data wajib samaran. Dilarang memakai nama dan nomor WhatsApp pelanggan asli. Data asli mitra hanya disimpan di perangkat mitra.

**Menu (4 data, `firstOrCreate` berdasarkan `nama`)**

| nama | harga_dasar | kode_pembeda | harga_jual |
|---|---|---|---|
| Onyam Chicken Katsu | 10000 | 0 | 10000 |
| Onyam Kepal Bakar | 10000 | 100 | 10100 |
| Menu 3 (nama menunggu konfirmasi mitra) | 10000 | 200 | 10200 |
| Menu 4 (nama menunggu konfirmasi mitra) | 10000 | 300 | 10300 |

Harga di atas adalah contoh. Harga asli diisi setelah konfirmasi mitra.

**PO (25 sampai 30 data, Factory)**

1. `nama_pemesan` dari Faker `id_ID`, `no_wa` fiktif berawalan `0812`.
2. `tanggal_ambil` tersebar di Oktober sampai Desember 2026, beberapa jatuh pada hari ini agar tab Ambil Hari Ini terisi.
3. Status bervariasi: sekitar 60% lunas, 30% belum bayar, 10% dibatalkan.
4. Setiap PO berisi 1 sampai 3 menu berbeda, jumlah 1 sampai 5.
5. Minimal ada dua PO belum bayar dengan total kembar (contoh 20.200) untuk demo pencarian nominal.

**Akun admin lokal:** `admin@onyam.test` dengan password `password`, hanya untuk pengembangan lokal dan demo.

---

## 10. Pembagian tugas, branch, dan kepemilikan file

| Anggota | Branch | File yang boleh dibuat atau diubah |
|---|---|---|
| Adrian (fondasi) | `main` | `composer.json`, `composer.lock`, `package.json`, `package-lock.json`, `vite.config.js`, `.env.example`, `config/app.php`, `config/onyam.php`, `database/migrations/**`, `app/Models/**`, `app/Enums/**`, `tests/Feature/SkemaDasarTest.php`, `SPEC.md`, kerangka `README.md`, serta semua berkas Laravel Boost: `boost.json`, `.mcp.json`, `.ai/guidelines/**`, dan berkas guideline agent hasil generate (misalnya `CLAUDE.md`, `AGENTS.md`, `GEMINI.md`, `.cursor/rules/**`, `.github/copilot-instructions.md`) |
| Adrian (admin) | `feat/admin-panel` | `app/Filament/Resources/**`, `app/Providers/Filament/AdminPanelProvider.php` |
| Fahmi | `feat/katalog-po` | `routes/web.php`, `app/Http/Controllers/**` (kecuali `Controller.php` bawaan), `app/Http/Requests/**`, `resources/views/**` (kecuali `resources/views/filament/**`), `resources/css/app.css`, `resources/js/app.js`, `public/images/**` |
| Sebastian | `feat/rekap-dan-seeder` | `database/factories/**`, `database/seeders/**`, `app/Filament/Widgets/**`, `app/Filament/Pages/**`, `docs/**` |

`README.md` dibagi per bagian: Adrian menulis kerangka dan cara instalasi, Fahmi menambah bagian Halaman Publik, Sebastian menambah bagian Data Contoh dan Rekap.

Bila seseorang butuh perubahan di file milik anggota lain, terutama migration, Model, Enum, config, atau dependency, usulkan dulu di grup. Perubahan fondasi dikerjakan Adrian di branch kecil `fix/fondasi-<topik>` lalu di-merge ke `main`, kemudian semua anggota menarik `main` ke branch masing-masing.

---

## 11. Aturan Git

1. Jangan push langsung ke `main` kecuali commit fondasi pertama oleh Adrian.
2. Kerja di branch masing-masing, gabungkan lewat Pull Request ke `main` dan minta minimal satu anggota lain melihat.
3. Sebelum mulai kerja setiap hari: `git switch main`, `git pull`, `git switch <branch>`, `git merge main`.
4. Commit kecil dan rutin, satu commit satu perubahan yang jelas, karena rubrik menilai riwayat commit setiap anggota.
5. Format pesan commit: `feat: ...`, `fix: ...`, `chore: ...`, `docs: ...`, `test: ...`, dalam bahasa Indonesia.
6. Jangan commit `.env`, `database/database.sqlite`, `vendor/`, `node_modules/`, dan `public/storage`.
7. Berkas Boost (`boost.json`, `.ai/guidelines/**`, dan berkas guideline agent hasil generate) ikut di-commit ke `main` supaya semua anggota memakai aturan AI yang sama. Konfigurasi MCP yang berisi path absolut milik laptop pribadi (misalnya pengaturan MCP Antigravity) tidak di-commit.
8. Bila ada konflik merge pada berkas guideline hasil generate, jangan diedit manual. Ambil versi `main`, lalu jalankan `php artisan boost:update`.

---

## 12. Aturan untuk AI coding agent

1. Baca SPEC.md sampai habis sebelum menulis kode. Bila instruksi pengguna bertentangan dengan SPEC.md, berhenti dan tanyakan.
2. Hanya ubah file milik pengguna yang sedang memberi perintah sesuai Bagian 10.
3. Jangan memasang paket composer atau npm baru tanpa izin. Paket yang disepakati hanya `filament/filament` v5, Tailwind CSS, dan `laravel/boost` (dev).
4. Jangan mengubah migration, Model, atau Enum kecuali pengguna adalah pemilik fondasi.
5. Sebelum memakai API Filament v5 atau fitur Laravel 13 yang tidak pasti, cek dokumentasi resmi atau source di `vendor/`. Jangan menebak namespace.
6. Lingkungan Windows 11 dengan Herd dan PowerShell. Pakai alamat `http://onyam-web.test`, bukan `php artisan serve`.
7. Bila perintah artisan meminta input interaktif, berhenti dan minta pengguna menjalankannya sendiri, sertakan jawaban yang disarankan.
8. Label antarmuka, pesan validasi, dan notifikasi memakai bahasa Indonesia. Uang ditampilkan dalam format `Rp 10.100`.
9. Ingatkan pengguna bahwa `migrate:fresh` menghapus semua tabel termasuk `users`.
10. Pastikan test memakai database `:memory:` (cek `phpunit.xml`) agar `database/database.sqlite` tidak terhapus.
11. Commit kecil sesuai Bagian 11, jangan menjalankan `git push` kecuali diminta.
12. Bila MCP Laravel Boost tersedia, pakai tool-nya sebelum menebak: info aplikasi untuk versi paket, skema database sebelum menulis query atau form, pencarian dokumentasi untuk API Filament v5 dan Laravel 13, error terakhir dan log saat debugging, daftar route sebelum menambah route. Bila MCP tidak tersedia, cek dokumentasi resmi atau `vendor/`.
13. Urutan acuan bila bertentangan: SPEC.md lebih dulu, lalu guideline Boost. Guideline Boost berisi praktik umum Laravel, sedangkan SPEC.md berisi keputusan tim.
14. Jangan mengedit berkas guideline hasil generate Boost dan jangan menjalankan `boost:install` atau `boost:update` kecuali pengguna adalah pemilik fondasi. Aturan khusus proyek ditulis di `.ai/guidelines/onyam.md`.

---

## 13. Di luar lingkup (pengembangan lanjutan)

1. Pencatatan penjualan langsung, CFD, dan titipan kantin kejujuran.
2. Integrasi payment gateway dan notifikasi pembayaran otomatis dari bank atau QRIS dinamis.
3. Notifikasi WhatsApp otomatis ke pembeli atau admin.
4. Integrasi pemesanan lewat ojek online.
5. Akun dan login pembeli.
6. Ekspor laporan ke Excel atau PDF dan cetak nota.

---

## 14. Pemetaan ke rubrik

| Aspek rubrik | Bukti di proyek |
|---|---|
| Analisis dan rancangan (15%) | Bagian 1 sampai 7 berkas ini, ERD Mermaid, daftar fitur, mockup di `docs/` |
| Aplikasi (25%) | 3 tabel dengan relasi hasMany, belongsTo, belongsToMany; validasi form publik dan admin; pencarian nominal dan filter; seeder dan factory; README instalasi |
| Uji coba dan umpan balik (10%) | Skenario uji: pembeli membuat PO dari HP, admin mencari nominal dan menandai lunas, admin melihat rekap |
| Kontribusi (15%) | Riwayat commit per branch sesuai Bagian 10 |

---

## 15. Hal yang menunggu konfirmasi mitra

1. Nama dua menu lain, harga asli, deskripsi, dan foto menu.
2. Logo, warna brand, tagline, dan teks profil usaha.
3. Gambar QRIS statis D.ONYAM.
4. Hari buka PO, titik ambil atau area antar, dan batas pemesanan (usulan: minimal H-1).
5. Nomor WhatsApp admin dan tautan media sosial.

---

## 16. Riwayat perubahan

| Versi | Tanggal | Perubahan | Oleh |
|---|---|---|---|
| 1 | 25 November 2026 | Versi awal dari notulen wawancara 18 November 2026, outline rubrik, dan scope final dosen | Adrian |
| 1.1 | 26 November 2026 | Tim memakai Laravel Boost: tambah di Bagian 6, kepemilikan berkas Boost di Bagian 10, aturan commit di Bagian 11, aturan MCP dan guideline di Bagian 12 | Adrian |
| 1.2 | 26 November 2026 | Nama site, folder, dan repo diganti menjadi `onyam-web` (alamat `http://onyam-web.test`) sesuai site yang sudah dibuat di Herd | Adrian |
