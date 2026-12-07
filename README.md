# D.ONYAM - Web Pre-Order

**Teman Sejati di Tiap Rasa Lapar**

D.ONYAM adalah brand kuliner yang berdiri sejak 2026 dan lahir di lingkungan kampus UNESA, menyediakan comfort food yang praktis untuk masyarakat dengan mobilitas tinggi (Instagram [@do.nyamnyam](https://instagram.com/do.nyamnyam), TikTok [@d.onyamnyam](https://tiktok.com/@d.onyamnyam)).

Website ini menangani jalur **Pre-Order (PO)**: pembeli memesan tanpa login, admin mencatat, mencari, dan merekap PO di panel admin. Setiap menu punya **harga jual unik** sehingga admin bisa mengenali pesanan dari nominal mutasi QRIS/transfer.

Tugas kelompok Praktikum Pemrograman Web dan Aplikasi PENS, Kelompok 5 (VibeOps - 3 D4 TRI B). Acuan teknis lengkap ada di [`SPEC.md`](SPEC.md).

## Anggota dan Peran

| Nama | NRP | Peran |
|---|---|---|
| Adrian Narendra Pasha | 2424600052 | Pengembang utama: fondasi repo, database, panel admin |
| Fahmi Maulana Irsyad | 2424600041 | Koordinator mitra, halaman publik pembeli |
| Nathanael Vai Sebastian | 2424600055 | Pencatat lapangan, data contoh, widget rekap |

## Teknologi

- Laravel 13, PHP 8.4 (Laravel Herd)
- Filament v5 untuk panel admin (`/admin`)
- Blade + Tailwind CSS v4 lewat Vite untuk halaman publik
- SQLite
- Pest untuk testing (database `:memory:`)
- Laravel Boost (dev) untuk AI coding agent

## Instalasi Lokal (Windows + Laravel Herd)

Jalankan di PowerShell, di dalam folder Herd (contoh `C:\Users\<nama>\Herd`):

```powershell
git clone https://github.com/adrianarendra/onyam-web.git
cd onyam-web
composer install
Copy-Item .env.example .env
php artisan key:generate
New-Item database\database.sqlite
php artisan migrate --seed
php artisan storage:link
npm install
npm run dev
```

Di terminal lain, buat akun admin (perintah ini interaktif):

```powershell
php artisan make:filament-user
```

Untuk demo, pakai `admin@onyam.test` / `password`.

Catatan:

- Jangan memakai `php artisan serve`. Herd otomatis menyajikan project di alamat di bawah.
- `php artisan migrate:fresh` menghapus **semua** tabel termasuk `users`, jadi akun admin perlu dibuat ulang.
- Menjalankan test: `php artisan test`.

## Alamat

| Halaman | URL |
|---|---|
| Halaman publik pembeli | http://onyam-web.test |
| Panel admin | http://onyam-web.test/admin |

## Struktur Branch

| Branch | Pemilik | Isi |
|---|---|---|
| `main` | Adrian | Fondasi (hanya lewat Pull Request setelah fondasi awal) |
| `feat/admin-panel` | Adrian | Filament Resource panel admin |
| `feat/katalog-po` | Fahmi | Halaman publik, form PO, bukti PO |
| `feat/rekap-dan-seeder` | Sebastian | Factory, seeder, widget rekap, dokumen |
| `fix/fondasi-<topik>` | Adrian | Perubahan fondasi atas permintaan anggota |

Sebelum mulai kerja:

```powershell
git switch main
git pull
git switch <branch-kamu>
git merge main
```

Hanya ubah berkas di wilayah kerja sendiri (SPEC.md Bagian 9) dan gabungkan lewat Pull Request yang dicek minimal satu anggota lain.

## Memakai AI Agent dengan Laravel Boost

Laravel Boost sudah terpasang dan terkonfigurasi di repo (`boost.json`, `.mcp.json`, `.ai/guidelines/onyam.md`, `CLAUDE.md`). **Tidak perlu menjalankan `php artisan boost:install`**, cukup `composer install`. Hanya Adrian yang menjalankan `boost:update` bila guideline perlu dibuat ulang.

Selalu awali percakapan dengan agent: **"Baca SPEC.md sampai habis sebelum menulis kode."** Bila ada yang bertentangan, SPEC.md yang menang.

### Mendaftarkan MCP server

MCP server Boost dijalankan dengan `php artisan boost:mcp` dari root project. Konfigurasi yang memakai path absolut laptop pribadi **jangan di-commit** (`.cursor/` dan `.vscode/` sudah ada di `.gitignore`). Ganti `<nama>` dengan nama user Windows kamu.

**Claude Code**: `.mcp.json` di repo sudah memakai path relatif, jadi cukup buka Claude Code dari root project lalu setujui server `laravel-boost`. Cek dengan perintah `/mcp`.

**Cursor**: buat `.cursor/mcp.json`:

```json
{
  "mcpServers": {
    "laravel-boost": {
      "command": "php",
      "args": ["C:/Users/<nama>/Herd/onyam-web/artisan", "boost:mcp"]
    }
  }
}
```

**GitHub Copilot (VS Code)**: buat `.vscode/mcp.json`:

```json
{
  "servers": {
    "laravel-boost": {
      "command": "php",
      "args": ["C:/Users/<nama>/Herd/onyam-web/artisan", "boost:mcp"]
    }
  }
}
```

**Antigravity**: buka panel agent, pilih *Manage MCP Servers* lalu *View raw config*, dan tambahkan:

```json
{
  "mcpServers": {
    "laravel-boost": {
      "command": "php",
      "args": ["C:/Users/<nama>/Herd/onyam-web/artisan", "boost:mcp"]
    }
  }
}
```

Saat ini `boost.json` hanya membuat berkas guideline untuk Claude Code (`CLAUDE.md`). Bila memakai agent lain, minta agent membaca `SPEC.md` dan `.ai/guidelines/onyam.md` di awal percakapan.

## Aset Mitra

Logo, foto produk, dan company profile berasal dari folder Google Drive mitra: _(tautan Drive menyusul)_.

Company profile PDF (25 MB) tidak di-commit. Status aset dan lokasi tujuannya ada di SPEC.md Bagian 8.

## Halaman Publik

Halaman publik untuk pembeli berjalan tanpa login melalui `PublicOrderController` dengan tiga route utama di `routes/web.php`:

- `GET /` (`beranda`): menampilkan Hero dan kartu Informasi Pre-Order dari `config/onyam.php`, katalog menu aktif dengan filter kategori (`Onyam Bread` dan `Onyam Rice`), ulasan pelanggan, serta form pemesanan PO dengan hitung estimasi total otomatis.
- `POST /po` (`po.store`): memvalidasi input pembeli lewat `StorePublicOrderRequest`, menghitung `harga_satuan`, `subtotal`, dan `total_harga` di server dari tabel `menus`, lalu membuat kode PO otomatis (`PO-YYYYMMDD-NNN`).
- `GET /po/{order:kode_po}` (`po.show`): menampilkan ringkasan pesanan, nomor WhatsApp tersamar, total nominal pas, QRIS statis mitra (`public/images/qris-onyam.png`), serta tombol **Konfirmasi ke Admin** yang mengarah ke WhatsApp admin D.ONYAM.

Aset gambar dikelola di `public/images/` (`logo-onyam.png`, `qris-onyam.png`, `placeholder-menu.png`, dan foto menu di `public/images/menu/`), dengan styling Tailwind CSS v4 (`resources/css/app.css`) dan pengujian di `tests/Feature/PublicOrderTest.php`.

## Data Contoh dan Rekap (diisi Sebastian)

_Belum diisi._
