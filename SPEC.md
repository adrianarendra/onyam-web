# SPEC.md - Kontrak Teknis Web Pre-Order D.ONYAM

Versi 2.2, 2 Desember 2026

Dokumen ini adalah acuan bersama Kelompok 5 (VibeOps - 3 D4 TRI B) agar pengembangan dari laptop yang berbeda tetap sinkron dan tidak terjadi bentrok kode.
Setiap AI atau anggota kelompok WAJIB membaca file ini sampai habis sebelum menulis atau mengubah kode. Isi SPEC.md hanya diubah lewat kesepakatan grup, dan setiap perubahan dicatat di Bagian 13.

| Nama | GitHub | Peran |
|---|---|---|
| Adrian Narendra Pasha (2424600052) | `@adrianarendra` | Pengembang utama: fondasi repo, database, panel admin |
| Fahmi Maulana Irsyad (2424600041) | `@fahmimaulanairsyad` | Koordinator mitra, halaman publik pembeli |
| Nathanael Vai Sebastian (2424600055) | `@mozart002` | Pencatat lapangan, data contoh, widget rekap |

---

## 1. Gambaran & Batasan Proyek (Sesuai Rubrik + Arahan Dosen)

- **Mitra:** D.ONYAM (Instagram `@do.nyamnyam`, TikTok `@d.onyamnyam`), brand kuliner yang berdiri tahun 2026 dari lingkungan kampus UNESA. Tagline: *Teman Sejati di Tiap Rasa Lapar*. Narasumber wawancara 18 November 2026: Aishanda Tiara Maulidya (CEO) dan Effi Ayu Permata Dewi (Tim Produksi).
- **Masalah utama mitra:** pencatatan dan rekap keuangan masih manual lewat buku kas dan WhatsApp. Admin harus mencocokkan uang masuk dengan catatan penjualan, transaksi sering lupa dicatat, dan pembayaran untuk satu produk bisa tertukar dengan produk lain. Mitra juga membutuhkan sarana branding di luar Instagram dan TikTok.
- **Fokus Aplikasi:** Khusus pencatatan dan pemesanan jalur **Pre-Order (PO)**. Jalur konsinyasi di Joglo Kimia, CFD, dan penjualan langsung tidak dibuatkan fitur transaksi karena berjalan offline.
- **Fitur Utama Arahan Dosen (Pembeda Harga Menu):**
  - Karena belum memakai payment gateway otomatis, setiap menu wajib memiliki **harga jual yang unik** (contoh: sama-sama Rp 10.000 dibedakan menjadi Rp 10.000, Rp 10.100, Rp 10.200).
  - Tujuannya agar saat ada pembayaran masuk lewat mutasi QRIS/transfer, admin langsung tahu menu apa yang dipesan dari nominalnya.
- **Alur kerja inti (satu alur):** PO dicatat (pembeli mengisi form), ditampilkan (daftar PO di admin), dicari (berdasarkan kode PO, nama, atau nominal bayar), dan direkap (widget dashboard).
- **Batasan Rubrik:**
  - Maksimal **3 tabel utama** (`menus`, `orders`, `order_items`) + tabel `users` bawaan Laravel untuk login admin.
  - Gunakan **data contoh atau data samaran** untuk pembeli (dilarang memakai data pribadi/keuangan sensitif asli milik mitra atau pembeli). Data usaha yang sudah publik di company profile (nama menu, harga, kontak usaha, media sosial) boleh dipakai.

---

## 2. Tech Stack & Lingkungan

| Komponen | Ketentuan |
|---|---|
| Framework | Laravel 13 (bawaan Laravel Herd yang dipakai tim). Rubrik menulis Laravel 11, perlu dikonfirmasi ke dosen |
| PHP | 8.4 dari Herd |
| Admin Panel | Filament v5 (`filament/filament:"~5.0"`), URL `/admin` |
| Halaman Publik | Blade + Tailwind CSS v4 lewat Vite, tanpa login untuk pembeli |
| Database | SQLite (`database/database.sqlite`) |
| Testing | Pest, database `:memory:` |
| Pendukung AI | Laravel Boost (`laravel/boost`, `require-dev`): MCP server, guideline AI, pencarian dokumentasi. Tidak ikut berjalan di aplikasi |
| Lingkungan | Windows 11, Laravel Herd, PowerShell. Alamat lokal `http://onyam-web.test`, bukan `php artisan serve` |
| Repositori | GitHub `adrianarendra/onyam-web` |
| Locale | `APP_LOCALE=id`, `APP_FAKER_LOCALE=id_ID`, zona waktu `Asia/Jakarta` |

- **Aturan Package:** Dilarang menjalankan `composer require` atau `npm install <paket-baru>` tanpa sepakat di grup WA (mencegah conflict di `composer.lock` / `package-lock.json`). Paket yang sudah disepakati: `filament/filament` v5, Tailwind CSS, `laravel/boost` (dev). Menjalankan `composer install` dan `npm install` tanpa nama paket (untuk memasang dependensi yang sudah ada) tetap boleh.
- Semua nilai uang disimpan sebagai **integer rupiah** tanpa desimal dan ditampilkan dengan format `Rp 10.000`.

---

## 3. Skema Database (3 Tabel Utama)

Nama tabel bahasa Inggris jamak, nama kolom mengikuti tabel di bawah. Setiap Model tetap menulis `protected $table` secara eksplisit.

### Tabel 1: `menus`
Menyimpan daftar menu D.ONYAM beserta pembeda nominal harga.

| Kolom | Tipe Data | Aturan / Keterangan |
|---|---|---|
| `id` | bigIncrements | Primary Key |
| `nama_menu` | string(100) | Wajib, **UNIQUE**, contoh: `Chicken Katsu Sandwich` |
| `kategori` | string(50) | Pilihan: `Onyam Bread`, `Onyam Rice` |
| `harga_dasar` | unsignedInteger | Harga jual asli dari mitra, contoh: `15000` |
| `kode_pembeda` | unsignedSmallInteger | Tambahan nominal unik, default `0`, contoh: `0`, `100`, `200` |
| `harga_jual` | unsignedInteger | **UNIQUE**, nilai = `harga_dasar + kode_pembeda` |
| `deskripsi` | text | Nullable |
| `gambar` | string(255) | Nullable, lihat aturan gambar di Bagian 3.4 |
| `is_available` | boolean | Default `true` |
| `created_at`, `updated_at` | timestamps | Standar Laravel |

### Tabel 2: `orders`
Menyimpan header transaksi Pre-Order (PO).

| Kolom | Tipe Data | Aturan / Keterangan |
|---|---|---|
| `id` | bigIncrements | Primary Key |
| `kode_po` | string(30) | **UNIQUE**, dibuat otomatis, format `PO-YYYYMMDD-NNN`, contoh: `PO-20261127-001` (nomor urut per hari) |
| `nama_pemesan` | string(100) | Wajib (pakai nama samaran untuk seeder/demo) |
| `no_wa` | string(20) | Wajib (pakai nomor contoh untuk seeder/demo) |
| `tanggal_ambil` | date | Wajib, jadwal pengantaran/pengambilan PO |
| `lokasi_ambil` | string(100) | Wajib, contoh: `Gedung Kimia UNESA` |
| `metode_pembayaran` | string(20) | Pilihan: `qris`, `cash`, `transfer` (default: `qris`) |
| `status_pembayaran` | string(20) | Pilihan: `belum_bayar`, `lunas` (default: `belum_bayar`) |
| `status_pesanan` | string(20) | Pilihan: `menunggu`, `diproses`, `selesai`, `dibatalkan` (default: `menunggu`) |
| `total_harga` | unsignedInteger | Default `0`, total dari semua `order_items.subtotal` (dihitung di server) |
| `catatan` | text | Nullable, contoh: catatan jam ambil sebelum 10.00 |
| `created_at`, `updated_at` | timestamps | Standar Laravel |

Index tambahan: `total_harga`, `status_pembayaran`, `tanggal_ambil`.

### Tabel 3: `order_items`
Menyimpan rincian menu yang dipesan pada tiap PO.

| Kolom | Tipe Data | Aturan / Keterangan |
|---|---|---|
| `id` | bigIncrements | Primary Key |
| `order_id` | foreignId | FK ke `orders.id`, `cascadeOnDelete()` |
| `menu_id` | foreignId | FK ke `menus.id`, `restrictOnDelete()` |
| `qty` | unsignedInteger | Minimal `1`, maksimal `50` per menu |
| `harga_satuan` | unsignedInteger | Snapshot dari `menus.harga_jual` saat order dibuat |
| `subtotal` | unsignedInteger | `qty * harga_satuan` |
| `created_at`, `updated_at` | timestamps | Standar Laravel |

Unik gabungan `order_id` + `menu_id`: satu menu hanya satu baris per PO, jumlahnya yang ditambah.

### 3.1 Enum (`app/Enums`)

Nilai pilihan di atas dibuat sebagai backed enum string yang mengimplementasikan `HasLabel` dan `HasColor` dari Filament, agar badge di panel berwarna otomatis dan validasi memakai sumber yang sama.

| Enum | Nilai | Label | Warna |
|---|---|---|---|
| `MetodePembayaran` | `qris` / `cash` / `transfer` | QRIS / Tunai / Transfer Bank | info / gray / primary |
| `StatusPembayaran` | `belum_bayar` / `lunas` | Belum Bayar / Lunas | warning / success |
| `StatusPesanan` | `menunggu` / `diproses` / `selesai` / `dibatalkan` | Menunggu / Diproses / Selesai / Dibatalkan | gray / warning / success / danger |
| `KategoriMenu` | `Onyam Bread` / `Onyam Rice` | Onyam Bread / Onyam Rice | warning / success |

### 3.2 Aturan bisnis

1. `harga_jual` selalu dihitung ulang dari `harga_dasar + kode_pembeda` di Model `Menu` (event `saving`) dan divalidasi `unique:menus,harga_jual` di form admin.
2. `harga_satuan`, `subtotal`, dan `total_harga` **selalu dihitung di server**, tidak pernah diambil dari input browser.
3. `kode_po` diisi otomatis di Model `Order` (event `creating`) bila masih kosong.
4. Setiap item disimpan atau dihapus, Model `OrderItem` memanggil `$order->hitungUlangTotal()`.
5. PO tidak dihapus. PO yang batal diberi `status_pesanan = dibatalkan` agar riwayat keuangan tetap utuh. PO dibatalkan tidak dihitung dalam rekap.
6. Menu yang sudah pernah dipesan tidak bisa dihapus (FK `restrictOnDelete`). Admin cukup mematikan `is_available`.
7. **Nominal kembar.** Karena satu PO bisa berisi beberapa menu, total dua PO bisa sama walaupun isinya berbeda (contoh: 2 Chicken Katsu Sandwich = 30.000, sama dengan 3 Sausage Sandwich = 30.000, dan sama dengan 5 Nasi Kepal Ayam Suwir = 30.000). Pencarian nominal di admin menampilkan **semua** PO belum lunas dengan total tersebut, lalu admin memastikan lewat nama, nomor WA, dan waktu bayar.
8. **Jebakan seeder:** `DatabaseSeeder` bawaan Laravel memakai trait `WithoutModelEvents`, sehingga event Model (poin 1, 3, 4) tidak berjalan saat seeding. Factory dan Seeder wajib mengisi `harga_jual`, `kode_po`, `harga_satuan`, `subtotal`, dan `total_harga` sendiri, atau memanggil `Order::buatKodePo()` dan `$order->hitungUlangTotal()` secara langsung.

### 3.3 Data menu dari mitra (seeder `MenuSeeder`, `firstOrCreate` berdasarkan `nama_menu`)

Sumber: company profile D.ONYAM di Google Drive mitra.

| nama_menu | kategori | harga_dasar | kode_pembeda | harga_jual | Deskripsi singkat |
|---|---|---|---|---|---|
| Chicken Katsu Sandwich | Onyam Bread | 15000 | 0 | 15000 | Roti tawar lembut, fillet dada ayam katsu renyah, selada dan sayur segar, saus rahasia khas D.Onyam |
| Sausage Sandwich | Onyam Bread | 10000 | 0 | 10000 | Roti tawar lembut, sosis premium tebal dan juicy, selada dan sayur segar, saus rahasia khas D.Onyam |
| Nasi Kepal Ayam Suwir | Onyam Rice | 6000 | 0 | 6000 | Nasi gurih pulen dibentuk bulat, isian ayam suwir melimpah dengan bumbu rempah |
| Nasi Bakar Ayam Suwir | Onyam Rice | 8500 | 0 | 8500 | Nasi bakar daun jeruk yang aromatik, isian ayam suwir pedas |

Menu D.ONYAM hanya 4. `Onyam Bread` dan `Onyam Rice` adalah **nama kategori**, bukan menu (dikonfirmasi Fahmi, 2 Desember 2026). Karena harga dasar keempat menu sudah berbeda, semua `kode_pembeda` bernilai 0 dan harga jual sama dengan harga dari mitra. Bila nanti ada menu baru dengan harga dasar yang sudah dipakai, barulah `kode_pembeda` diisi kelipatan 100.

### 3.4 Aturan gambar menu

- Foto bawaan dari mitra disimpan di `public/images/menu/` (dikelola Fahmi), dan kolom `gambar` diisi `images/menu/<nama-berkas>`.
- Foto yang diunggah admin lewat Filament disimpan di disk `public`, folder `menu`, dan kolom `gambar` diisi `menu/<nama-berkas>`.
- Accessor `gambar_url` di Model `Menu`: bila `gambar` diawali `images/`, pakai `asset($gambar)`; bila tidak kosong, pakai `Storage::disk('public')->url($gambar)`; bila kosong, pakai `asset('images/placeholder-menu.png')`.

### 3.5 ERD

```mermaid
erDiagram
    MENUS ||--o{ ORDER_ITEMS : "hasMany / belongsTo"
    ORDERS ||--|{ ORDER_ITEMS : "hasMany / belongsTo"

    MENUS {
        int id PK
        string nama_menu UK
        string kategori
        int harga_dasar
        int kode_pembeda
        int harga_jual UK
        string deskripsi
        string gambar
        boolean is_available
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
        string catatan
    }
    ORDER_ITEMS {
        int id PK
        int order_id FK
        int menu_id FK
        int qty
        int harga_satuan
        int subtotal
    }
```

---

## 4. Relasi Model Eloquent

| Model | Method | Jenis |
|---|---|---|
| `App\Models\Menu` | `orderItems()` | `hasMany(OrderItem::class)` |
| `App\Models\Order` | `items()` | `hasMany(OrderItem::class)` |
| `App\Models\OrderItem` | `order()` | `belongsTo(Order::class)` |
| `App\Models\OrderItem` | `menu()` | `belongsTo(Menu::class)` |

Method dan scope yang disediakan fondasi:

| Model | Nama | Fungsi |
|---|---|---|
| Menu | `scopeAvailable()` | `where('is_available', true)` |
| Menu | accessor `gambar_url` | Lihat Bagian 3.4 |
| Order | `static buatKodePo()` | Membuat kode `PO-YYYYMMDD-NNN` berikutnya untuk hari ini |
| Order | `hitungUlangTotal()` | Mengisi `total_harga` dari jumlah `subtotal` item, disimpan dengan `saveQuietly()` |
| Order | `scopeBelumBayar()`, `scopeLunas()`, `scopeAktif()` | Filter status pembayaran, dan `status_pesanan != dibatalkan` |
| Order | `scopeNominal(int $nominal)` | `where('total_harga', $nominal)` |
| Order | accessor `no_wa_tersamar` | Contoh `0812****7890`, dipakai di halaman publik |

Catatan:
- Semua model wajib mendefinisikan `$fillable` sesuai kolom di atas dan `casts` untuk enum, `tanggal_ambil` (date), dan `is_available` (boolean).
- Saat membuat/mengedit menu, `harga_jual` selalu dihitung ulang dari `harga_dasar + kode_pembeda` dan divalidasi `unique:menus,harga_jual`.

---

## 5. Konfigurasi Usaha (`config/onyam.php`)

Dibuat oleh fondasi, dibaca halaman publik. Data usaha tidak ditulis langsung di Blade.

| Kunci | Isi |
|---|---|
| `nama_usaha` | `D.ONYAM` |
| `tagline` | `Teman Sejati di Tiap Rasa Lapar` |
| `deskripsi` | Profil singkat dari company profile: brand kuliner sejak 2026 yang lahir di lingkungan kampus, menyediakan comfort food praktis untuk masyarakat dengan mobilitas tinggi |
| `whatsapp_admin` | `env('ONYAM_WA_ADMIN', '6287714013351')` (nomor admin dari Effi, dikonfirmasi Fahmi. Nomor `08771413351` di company profile kurang satu digit) |
| `instagram` | `https://instagram.com/do.nyamnyam` |
| `tiktok` | `https://tiktok.com/@d.onyamnyam` |
| `hari_po` | `['Fleksibel']` (dikonfirmasi mitra) |
| `batas_jam_antar` | `10:00` (dikonfirmasi mitra) |
| `titik_ambil` | `['Gedung Kimia UNESA']` (dikonfirmasi mitra) |
| `qris_path` | `images/qris-onyam.png` |
| `logo_path` | `images/logo-onyam.png` |

---

## 6. Daftar Route & Fitur Inti

### A. Halaman Publik Pembeli (Tanpa Login)
1. `GET /` -> `PublicOrderController@index` (name `beranda`)
   - Menampilkan logo, tagline, dan profil singkat D.ONYAM dari `config('onyam')`, serta tautan Instagram, TikTok, dan WhatsApp.
   - Menampilkan katalog menu yang `is_available = true`, dikelompokkan per kategori, lengkap dengan gambar dan harga jual uniknya.
   - Menyediakan form pemesanan PO di halaman yang sama (input `qty` per menu dengan nama `items[<menu_id>]`, nama, no WA, tanggal ambil, lokasi ambil, metode pembayaran, catatan), dengan total sementara yang dihitung JavaScript ringan hanya untuk tampilan.
2. `POST /po` -> `PublicOrderController@store` (name `po.store`)
   - Validasi lewat Form Request `StorePublicOrderRequest`: `nama_pemesan` wajib maks 100; `no_wa` wajib, format `08` atau `628` diikuti 8 sampai 12 digit; `tanggal_ambil` wajib, minimal besok (usulan, menunggu konfirmasi mitra); `lokasi_ambil` wajib maks 100; `metode_pembayaran` salah satu nilai enum; `catatan` nullable maks 500; `items.*` integer 0 sampai 50; minimal 1 menu `qty >= 1`; menu harus ada dan `is_available`.
   - Hitung `harga_satuan`, `subtotal`, dan `total_harga` di server di dalam `DB::transaction()` agar tidak bisa dimanipulasi dari form.
   - Simpan `orders` dan `order_items` (`kode_po` terisi otomatis), lalu redirect ke halaman bukti PO.
3. `GET /po/{order:kode_po}` -> `PublicOrderController@show` (name `po.show`)
   - Menampilkan ringkasan PO: `kode_po`, rincian item, jadwal & lokasi ambil, `no_wa_tersamar`, serta **total nominal pas** yang harus dibayar dengan tulisan jelas "bayar tepat sesuai nominal".
   - Jika metode pembayaran `qris`, tampilkan gambar QRIS statis mitra dengan keterangan bahwa ini alat bantu bayar, bukan gateway otomatis. Tampilkan tombol "Konfirmasi ke Admin" yang membuka WhatsApp admin dengan pesan berisi kode PO dan total.

### B. Panel Admin Filament (`/admin`, Wajib Login)
1. **`MenuResource`:**
   - CRUD menu (`nama_menu`, `kategori`, `harga_dasar`, `kode_pembeda`, `harga_jual`, `deskripsi`, `gambar`, `is_available`).
   - Form otomatis menghitung `harga_jual = harga_dasar + kode_pembeda` secara live, dan menolak simpan jika `harga_jual` sudah dipakai menu lain, dengan pesan yang menyebut nama menu yang bentrok.
   - Aksi hapus disembunyikan untuk menu yang sudah pernah dipesan.
2. **`OrderResource`:**
   - Daftar seluruh PO masuk, dengan badge navigasi berisi jumlah PO belum bayar.
   - **Pencarian:** bisa cari berdasarkan `kode_po`, `nama_pemesan`, `no_wa`, dan **`total_harga` (nominal bayar)** untuk mencocokkan mutasi QRIS. Pencarian nominal menampilkan semua kandidat (Bagian 3.2 poin 7).
   - **Filter:** `status_pembayaran`, `status_pesanan`, `metode_pembayaran`, dan rentang `tanggal_ambil`.
   - **Tab cepat:** Semua, Belum Bayar, Lunas, Ambil Hari Ini, Dibatalkan.
   - **Aksi cepat di baris tabel:** tombol `Tandai Lunas` (dengan konfirmasi dan pilihan metode pembayaran aktual) dan ubah `status_pesanan` (`menunggu` -> `diproses` -> `selesai`, atau `dibatalkan`). Setiap aksi menampilkan notifikasi sukses.
   - **Detail / Relation Manager:** halaman View menampilkan data PO, dan Relation Manager `items` menampilkan daftar `order_items` (menu, qty, harga satuan, subtotal). Admin boleh menambah atau mengubah item untuk PO yang masuk lewat WhatsApp, dan total ikut terhitung ulang.
   - Tidak ada aksi hapus PO.
3. **Dashboard Widget Rekap:**
   - Kartu statistik: Total PO Hari Ini / Bulan Ini, Total Omzet Lunas, Total Tagihan Belum Bayar (jumlah PO dan nominal).
   - Rekap ringkas jumlah terjual per menu (dari `order_items` milik PO yang tidak dibatalkan).
   - Widget diletakkan di `app/Filament/Widgets` agar otomatis terbaca lewat `discoverWidgets`, tanpa mengubah `AdminPanelProvider`.
4. **Tampilan Panel (satu brand dengan halaman publik):**
   - Tema Filament kustom di `resources/css/filament/admin/theme.css` yang memakai token warna halaman publik (`cocoa` #8C5230, `cocoa-hover` #703F23, `cocoa-soft` #FAF3EE, `cocoa-border` #E2CBB9, `espresso` #2B1B12), font DM Sans untuk teks dan Space Grotesk untuk judul, garis tegas 2px espresso pada kartu, section, dan tabel, serta tombol dan badge `rounded-full`.
   - Mode terang saja (dark mode dimatikan). Logo bulat D.ONYAM di sidebar, halaman login, dan favicon.
   - Halaman login bawaan Filament yang diberi tema, ditambah tagline lewat render hook. Sidebar diberi tautan "Lihat halaman publik".
   - Foto menu tampil di tabel dan form Menu serta di item Pesanan PO. Gambar QRIS tampil di halaman detail Pesanan PO.
   - Widget milik Sebastian otomatis mengikuti tema karena tema berlaku untuk seluruh panel.

---

## 7. Data Contoh (Seeder & Factory)

1. `MenuSeeder`: 4 menu di Bagian 3.3, dengan 2 kategori (`Onyam Bread` dan `Onyam Rice`).
2. `OrderSeeder` dengan `OrderFactory`: 25 sampai 30 PO samaran. `nama_pemesan` dari Faker `id_ID`, `no_wa` fiktif berawalan `0812`, `tanggal_ambil` tersebar Oktober sampai Desember 2026 dan beberapa jatuh pada hari ini, status kira-kira 60% lunas, 30% belum bayar, 10% dibatalkan. Setiap PO berisi 1 sampai 3 menu berbeda, `qty` 1 sampai 5.
3. Minimal dua PO belum bayar dengan total kembar untuk demo pencarian nominal. Contoh: PO A berisi 2 Chicken Katsu Sandwich (30.000) dan PO B berisi 3 Sausage Sandwich (30.000). Periksa ulang lewat Tinker: `Order::belumBayar()->nominal(30000)->count()` minimal 2.
4. Akun admin lokal untuk demo: `admin@onyam.test` / `password`.
5. Ingat jebakan `WithoutModelEvents` di Bagian 3.2 poin 8.

---

## 8. Aset Mitra

Sumber: folder Google Drive mitra (company profile, logo, foto produk).

| Aset | Status | Tujuan di repo |
|---|---|---|
| Logo.png | Tersedia | `public/images/logo-onyam.png` (dikompres dulu, aslinya 1,1 MB) |
| Foto Nasi Kepal Ayam Suwir | Tersedia | `public/images/menu/nasi-kepal-ayam-suwir.jpeg` |
| Foto 3 menu lain | Belum ada di folder foto, kemungkinan bisa diambil dari halaman produk di company profile PDF | `public/images/menu/<slug>.jpg` |
| QRIS statis | Belum ada, minta ke mitra | `public/images/qris-onyam.png` |
| Company profile PDF (25 MB) | Tersedia | **Tidak di-commit**, cukup tautan Drive di README |

---

## 9. Pembagian Wilayah Kerja & Branch Git

Setiap anggota hanya mengerjakan folder dan branch miliknya sendiri:

| Anggota | Branch | Wilayah File yang Dikerjakan |
|---|---|---|
| **Adrian** (`@adrianarendra`) | `main` (init) lalu `feat/admin-panel` | Fondasi: `composer.json`, `composer.lock`, `package.json`, `package-lock.json`, `vite.config.js`, `.env.example`, `.gitignore`, `phpunit.xml`, `config/app.php`, `config/onyam.php`, `database/migrations/*`, `app/Models/*`, `app/Enums/*`, `tests/Feature/SkemaDasarTest.php`, `SPEC.md`, `README.md` (kerangka), berkas Laravel Boost (`boost.json`, `.mcp.json`, `.ai/guidelines/*`, berkas guideline agent hasil generate). Admin: `app/Filament/Resources/*`, `app/Providers/Filament/AdminPanelProvider.php`, `resources/css/filament/*` (tema panel), `resources/views/filament/*` (view render hook dan komponen panel) |
| **Fahmi** (`@fahmimaulanairsyad`) | `feat/katalog-po` | `routes/web.php` (route publik saja), `app/Http/Controllers/PublicOrderController.php`, `app/Http/Requests/StorePublicOrderRequest.php`, `resources/views/public/*`, `resources/css/app.css`, `resources/js/app.js`, `public/images/*` |
| **Sebastian** (`@mozart002`) | `feat/rekap-dan-seeder` | `database/factories/*`, `database/seeders/*`, `app/Filament/Widgets/*`, `docs/*` (catatan lapangan, analisis kebutuhan, ERD, mockup) |

`README.md` dibagi per bagian: Adrian menulis kerangka dan cara instalasi, Fahmi menambah bagian Halaman Publik, Sebastian menambah bagian Data Contoh dan Rekap.

### Aturan Kerja Git & Vibecode
1. **Jangan push langsung ke `main`** setelah pondasi awal selesai. Gabungkan lewat Pull Request dan minta minimal satu anggota lain mengecek.
2. **Jangan mengubah file di luar wilayah kerja sendiri.** Kalau butuh perubahan di model, migration, enum, config, atau dependency, koordinasikan dulu dengan Adrian. Perubahan fondasi dikerjakan Adrian di branch `fix/fondasi-<topik>`, di-merge ke `main`, lalu semua anggota menjalankan `git merge main` di branch masing-masing.
3. **Commit kecil-kecil setelah 1 fitur/file selesai**, agar riwayat commit tiap anggota tercatat merata untuk penilaian rubrik. Format pesan: `feat: ...`, `fix: ...`, `chore: ...`, `docs: ...`, `test: ...`.
4. Pastikan `git config user.email` sama dengan email akun GitHub masing-masing, agar commit tercatat atas nama yang benar.
5. Sebelum mulai kerja: `git switch main`, `git pull`, `git switch <branch>`, `git merge main`.
6. Jangan commit `.env`, `database/database.sqlite`, `vendor/`, `node_modules/`, `public/storage`. Gunakan `.env.example` dengan default `DB_CONNECTION=sqlite`.
7. Berkas Boost (`boost.json`, `.ai/guidelines/*`, berkas guideline agent hasil generate) ikut di-commit. Konfigurasi MCP berisi path absolut milik laptop pribadi (misalnya Antigravity) tidak di-commit. Bila ada konflik di berkas guideline hasil generate, ambil versi `main` lalu Adrian menjalankan `php artisan boost:update`.

---

## 10. Aturan untuk AI Coding Agent

1. Baca SPEC.md sampai habis sebelum menulis kode. Bila instruksi pengguna bertentangan dengan SPEC.md, berhenti dan tanyakan.
2. Hanya ubah file milik pengguna yang sedang memberi perintah sesuai Bagian 9.
3. Jangan memasang paket baru (Bagian 2).
4. Bila MCP Laravel Boost tersedia, pakai tool-nya sebelum menebak: info aplikasi untuk versi paket, skema database sebelum menulis query atau form, pencarian dokumentasi untuk API Filament v5 dan Laravel 13, error terakhir dan log saat debugging, daftar route sebelum menambah route. Bila tidak tersedia, cek dokumentasi resmi atau `vendor/`. Jangan menebak namespace.
5. Urutan acuan bila bertentangan: SPEC.md, lalu guideline Boost.
6. Jangan mengedit berkas guideline hasil generate Boost dan jangan menjalankan `boost:install` atau `boost:update` kecuali pengguna adalah Adrian.
7. Bila perintah artisan meminta input interaktif, berhenti dan minta pengguna menjalankannya sendiri, sertakan jawaban yang disarankan.
8. Label antarmuka, pesan validasi, dan notifikasi memakai Bahasa Indonesia.
9. Ingatkan pengguna bahwa `migrate:fresh` menghapus semua tabel termasuk `users`. Test wajib memakai database `:memory:`.
10. Commit kecil sesuai Bagian 9, jangan menjalankan `git push` kecuali diminta.

---

## 11. Di Luar Lingkup (Pengembangan Lanjutan)

1. Pencatatan penjualan konsinyasi Joglo Kimia, CFD, dan penjualan langsung.
2. Payment gateway, QRIS dinamis, dan notifikasi pembayaran otomatis dari bank.
3. Notifikasi WhatsApp otomatis ke pembeli atau admin.
4. Pemesanan lewat ojek online.
5. Akun dan login pembeli.
6. Ekspor laporan ke Excel atau PDF dan cetak nota.

---

## 12. Hal yang Menunggu Konfirmasi Mitra (urusan Fahmi)

1. Foto tiga menu selain Nasi Kepal Ayam Suwir.
2. Gambar QRIS statis.
3. Warna brand (bila tidak, warna diambil dari logo).
4. Batas pemesanan PO (usulan minimal H-1 sebelum tanggal ambil).

---

## 13. Riwayat Perubahan

| Versi | Tanggal | Perubahan |
|---|---|---|
| 1 | November 2026 | Versi awal dari tim: skema 3 tabel, route publik, panel admin, pembagian wilayah kerja |
| 2 | 30 November 2026 | Data mitra dari company profile (5 menu, harga, kategori Onyam Bread dan Onyam Rice, kontak, tagline); versi Laravel 13, Filament v5, Laravel Boost; enum, config usaha, aturan gambar; aturan bisnis (nominal kembar, PO tidak dihapus, jebakan seeder); kepemilikan file fondasi, Form Request, docs; aturan AI agent; aset mitra; daftar di luar lingkup dan hal yang menunggu konfirmasi |
| 2.1 | 2 Desember 2026 | Temuan Fahmi: menu hanya 4 (Onyam Bread dan Onyam Rice adalah kategori), nomor WhatsApp admin `6287714013351`, `hari_po` Fleksibel, `batas_jam_antar` 10:00, `titik_ambil` Gedung Kimia UNESA |
| 2.2 | 2 Desember 2026 | Tampilan panel admin satu brand dengan halaman publik (Bagian 6.B poin 4), kepemilikan `resources/css/filament/*` dan `resources/views/filament/*` untuk Adrian |
