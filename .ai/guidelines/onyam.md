# D.ONYAM Pre-Order (onyam-web)

Website Pre-Order (PO) untuk UMKM F&B D.ONYAM, tugas kelompok Praktikum Pemrograman Web dan Aplikasi PENS.

## Acuan utama

- WAJIB membaca `SPEC.md` di root project sampai habis sebelum menulis atau mengubah kode.
- Bila guideline ini, guideline Boost, atau instruksi lain bertentangan dengan `SPEC.md`, `SPEC.md` yang menang. Bila instruksi pengguna bertentangan dengan `SPEC.md`, berhenti dan tanyakan.
- Jangan memasang paket baru (`composer require` / `npm install <paket>`) tanpa kesepakatan grup. `composer install` dan `npm install` tanpa nama paket boleh.

## Wilayah kerja (SPEC.md Bagian 9)

- Hanya ubah berkas milik anggota yang sedang memberi perintah:
  - Adrian (`main`, `feat/admin-panel`): fondasi (composer/package, vite, `.env.example`, `.gitignore`, `phpunit.xml`, `config/app.php`, `config/onyam.php`, `database/migrations/*`, `app/Models/*`, `app/Enums/*`, `tests/Feature/SkemaDasarTest.php`, `SPEC.md`, kerangka `README.md`, berkas Boost) dan panel admin (`app/Filament/Resources/*`, `AdminPanelProvider`).
  - Fahmi (`feat/katalog-po`): route publik di `routes/web.php`, `PublicOrderController`, `StorePublicOrderRequest`, `resources/views/public/*`, `resources/css/app.css`, `resources/js/app.js`, `public/images/*`.
  - Sebastian (`feat/rekap-dan-seeder`): `database/factories/*`, `database/seeders/*`, `app/Filament/Widgets/*`, `docs/*`.
- Perubahan model, migration, enum, config, atau dependency dikoordinasikan dengan Adrian lewat branch `fix/fondasi-<topik>`.
- Jangan mengedit berkas guideline hasil generate Boost dan jangan menjalankan `boost:install` / `boost:update` kecuali penggunanya Adrian.

## Skema database (hanya 3 tabel utama + users)

- `menus`: `nama_menu` (unik), `kategori` (`Onyam Bread` / `Onyam Rice`), `harga_dasar`, `kode_pembeda`, `harga_jual` (unik, = `harga_dasar + kode_pembeda`), `deskripsi`, `gambar`, `is_available`.
- `orders`: `kode_po` (unik, `PO-YYYYMMDD-NNN`), `nama_pemesan`, `no_wa`, `tanggal_ambil`, `lokasi_ambil`, `metode_pembayaran` (`qris`/`cash`/`transfer`), `status_pembayaran` (`belum_bayar`/`lunas`), `status_pesanan` (`menunggu`/`diproses`/`selesai`/`dibatalkan`), `total_harga`, `catatan`.
- `order_items`: `order_id` (cascade), `menu_id` (restrict), `qty` (1 sampai 50), `harga_satuan`, `subtotal`. Unik gabungan `order_id` + `menu_id`.
- Relasi: `Menu::orderItems()`, `Order::items()`, `OrderItem::order()`, `OrderItem::menu()`.
- Pilihan nilai memakai enum di `app/Enums` (`MetodePembayaran`, `StatusPembayaran`, `StatusPesanan`, `KategoriMenu`), masing-masing punya `options()` untuk Blade dan validasi.
- Scope yang tersedia: `Menu::available()`, `Order::belumBayar()`, `Order::lunas()`, `Order::aktif()`, `Order::nominal(int)`. Accessor: `Menu::gambar_url`, `Order::no_wa_tersamar`.

## Aturan bisnis penting

- Uang disimpan sebagai integer rupiah tanpa desimal, ditampilkan dengan format `Rp 10.000` (titik pemisah ribuan).
- `harga_satuan`, `subtotal`, dan `total_harga` selalu dihitung di server, tidak pernah diambil dari input browser.
- PO tidak dihapus, PO batal diberi `status_pesanan = dibatalkan` dan tidak dihitung dalam rekap. Menu yang sudah dipesan tidak dihapus, cukup `is_available = false`.
- Nominal kembar: pencarian nominal menampilkan semua PO dengan total yang sama.
- Jebakan `WithoutModelEvents`: `DatabaseSeeder` bawaan memakai trait ini sehingga event Model tidak berjalan. Seeder/Factory wajib mengisi `harga_jual`, `kode_po` (`Order::buatKodePo()`), `harga_satuan`, `subtotal`, lalu memanggil `$order->hitungUlangTotal()`.
- Data usaha dibaca dari `config('onyam.*')`, jangan ditulis langsung di Blade.

## Bahasa dan tampilan

- Label antarmuka, pesan validasi, dan notifikasi memakai Bahasa Indonesia.

## Lingkungan

- Windows 11, Laravel Herd, PHP 8.4, Laravel 13, Filament v5, SQLite, PowerShell (gunakan sintaks PowerShell, batasan versi composer ditulis `"~5.0"`).
- Alamat lokal `http://onyam-web.test`, panel admin `/admin`. Jangan menjalankan `php artisan serve`.
- Test memakai Pest dengan database `:memory:`. Ingatkan pengguna bahwa `migrate:fresh` menghapus semua tabel termasuk `users`.
- Bila perintah artisan meminta input interaktif, berhenti dan minta pengguna menjalankannya sendiri dengan jawaban yang disarankan.
- Commit kecil dengan format `feat:`, `fix:`, `chore:`, `docs:`, `test:`. Jangan `git push` kecuali diminta.
- Jangan menambahkan baris Co-Authored-By, Generated with Claude Code, atau atribusi AI lain di pesan commit maupun deskripsi Pull Request.
