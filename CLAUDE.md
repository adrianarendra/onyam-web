<laravel-boost-guidelines>
=== .ai/onyam rules ===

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

=== foundation rules ===

# Laravel Boost Guidelines

## Foundational Context

This application is a Laravel application running on PHP 8.4. Always use the APIs that match the installed major version of each package — do not assume a version.

Before relying on a package's API, confirm its installed version:
- PHP packages: run `composer show --direct` to list direct dependencies with versions, or `composer show <vendor/package>` for a single package.
- JS packages: check `package.json` for the installed versions.

## Skills Activation

This project has domain-specific skills available in `**/skills/**`. You MUST activate the relevant skill whenever you work in that domain—don't wait until you're stuck.

## Conventions

- You must follow all existing code conventions used in this application. When creating or editing a file, check sibling files for the correct structure, approach, and naming.
- Use descriptive names for variables and methods. For example, `isRegisteredForDiscounts`, not `discount()`.
- Check for existing components to reuse before writing a new one.

## Verification Scripts

- Do not create verification scripts or tinker when tests cover that functionality and prove they work. Unit and feature tests are more important.

## Application Structure & Architecture

- Stick to existing directory structure; don't create new base folders without approval.
- Do not change the application's dependencies without approval.

## Frontend Bundling

- If a frontend change doesn't show in the UI or you get a "Unable to locate file in Vite manifest" error, run `npm run build` or ask the user to run `npm run dev` or `composer run dev`.

## Documentation Files

- You must only create documentation files if explicitly requested by the user.

=== boost rules ===

# Laravel Boost

## Tools

- Laravel Boost is an MCP server with tools designed specifically for this application. Prefer Boost tools over manual alternatives like shell commands or file reads.
- Use `database-query` to run read-only queries against the database instead of writing raw SQL in tinker.
- Use `database-schema` to inspect table structure before writing migrations or models.
- Use `get-absolute-url` to resolve the correct scheme, domain, and port for project URLs. Always use this before sharing a URL with the user.
- Use `browser-logs` to read browser logs, errors, and exceptions. Only recent logs are useful, ignore old entries.

## Searching Documentation (IMPORTANT)

- Use `search-docs` before changes that depend on Laravel ecosystem APIs, behavior, configuration, or version-specific syntax. Skip it for copy-only edits and other changes where package documentation is irrelevant. Reuse sufficient results already in context instead of searching again.
- Pass a `packages` array to scope results when you know which packages are relevant.
- Use multiple broad, topic-based queries: `['rate limiting', 'routing rate limiting', 'routing']`. Expect the most relevant results first.
- Do not add package names to queries because package info is already shared. Use `test resource table`, not `filament 4 test resource table`.

### Search Syntax

1. Use words for auto-stemmed AND logic: `rate limit` matches both "rate" AND "limit".
2. Use `"quoted phrases"` for exact position matching: `"infinite scroll"` requires adjacent words in order.
3. Combine words and phrases for mixed queries: `middleware "rate limit"`.
4. Use multiple queries for OR logic: `queries=["authentication", "middleware"]`.

## Project Rules

- This project contains committed, area-grouped rules in `.ai/rules` when that directory exists, including path-scoped framework guidelines under `.ai/rules/boost`. Before you enter plan mode or create/edit any file, you MUST first: open @.ai/rules/index.md (it maps file globs to rule files), read every rule file whose globs cover the path(s) in scope, and run `grep -rin 'keyword' .ai/rules` to catch what a path match alone misses. Do not write code until you have read and are following every matching rule. If `.ai/rules` does not exist, continue without it.

## Artisan

- Run Artisan commands directly via the command line (e.g., `php artisan route:list`). Use `php artisan list` to discover available commands and `php artisan [command] --help` to check parameters.
- Inspect routes with `php artisan route:list`. Filter with: `--method=GET`, `--name=users`, `--path=api`, `--except-vendor`, `--only-vendor`.
- Read configuration values using dot notation: `php artisan config:show app.name`, `php artisan config:show database.default`. Or read config files directly from the `config/` directory.

## Tinker

- Execute PHP in app context for debugging and testing code. Do not create models without user approval, prefer tests with factories instead. Prefer existing Artisan commands over custom tinker code.
- Always use single quotes to prevent shell expansion: `php artisan tinker --execute 'Your::code();'`
  - Double quotes for PHP strings inside: `php artisan tinker --execute 'User::where("active", true)->count();'`

=== php rules ===

# PHP

- Always use curly braces for control structures, even for single-line bodies.
- Use PHP 8 constructor property promotion: `public function __construct(public GitHub $github) { }`. Do not leave empty zero-parameter `__construct()` methods unless the constructor is private.
- Use explicit return type declarations and type hints for all method parameters: `function isAccessible(User $user, ?string $path = null): bool`
- Use TitleCase for Enum keys: `FavoritePerson`, `BestLake`, `Monthly`.
- Prefer PHPDoc blocks over inline comments. Only add inline comments for exceptionally complex logic.
- Use array shape type definitions in PHPDoc blocks.

=== deployments rules ===

# Deployment

- Laravel can be deployed using [Laravel Cloud](https://cloud.laravel.com/), which is the fastest way to deploy and scale production Laravel applications.
- Activate the `deploying-to-cloud` skill whenever deploying to Laravel Cloud, configuring Cloud environments or resources, using the Cloud CLI, or troubleshooting Cloud deployments.

=== herd rules ===

# Laravel Herd

- The application is served by Laravel Herd at `https?://[kebab-case-project-dir].test`. Use the `get-absolute-url` tool to generate valid URLs. Never run commands to serve the site. It is always available.
- Use the `herd` CLI to manage services, PHP versions, and sites (e.g. `herd sites`, `herd services:start <service>`, `herd php:list`). Run `herd list` to discover all available commands.

=== tests rules ===

# Test Enforcement

- Add or update tests for behavior and logic changes when a test provides meaningful regression coverage.
- Pure copy, styling, and layout-only changes do not require new or updated tests.
- When test coverage applies, run the affected tests and ensure they pass.
- Test the changed behavior and its important failure modes, but do not add tests beyond them.
- Read the `testing-best-practices` skill before writing tests.

=== laravel/core rules ===

# Do Things the Laravel Way

- Use `php artisan make:` commands to create new files (i.e. migrations, controllers, models, etc.). You can list available Artisan commands using `php artisan list` and check their parameters with `php artisan [command] --help`.
- If you're creating a generic PHP class, use `php artisan make:class`.
- Pass `--no-interaction` to all Artisan commands to ensure they work without user input. You should also pass the correct `--options` to ensure correct behavior.

### Model Creation

- When creating new models, create useful factories and seeders for them too. Ask the user if they need any other things, using `php artisan make:model --help` to check the available options.

## APIs & Eloquent Resources

- For APIs, default to using Eloquent API Resources and API versioning unless existing API routes do not, then you should follow existing application convention.

## URL Generation

- When generating links to other pages, prefer named routes and the `route()` function.

## Testing

- When creating models for tests, use the factories for the models. Check if the factory has custom states that can be used before manually setting up the model.
- Faker: Use methods such as `$this->faker->word()` or `fake()->randomDigit()`. Follow existing conventions whether to use `$this->faker` or `fake()`.
- When creating tests, make use of `php artisan make:test [options] {name}` to create a feature test, and pass `--unit` to create a unit test. Most tests should be feature tests.

=== pint/core rules ===

# Laravel Pint Code Formatter

- If you have modified any PHP files, you must run `vendor/bin/pint --dirty --format agent` before finalizing changes to ensure your code matches the project's expected style.
- Do not run `vendor/bin/pint --test --format agent`, simply run `vendor/bin/pint --format agent` to fix any formatting issues.

=== pest/core rules ===

# Pest

- This project uses Pest. Create tests with `php artisan make:test --pest {name}`.
- Do not include the test suite directory in `{name}`. Use `SomeFeatureTest`, not `Feature/SomeFeatureTest`.
- Read the `testing-best-practices` skill for guidance on coverage, naming, structure, dependency isolation, and review.
- Do not delete tests or test files without approval. They are part of the application.

## Running Tests

- Run the narrowest set of tests that covers the change. Pass a file path or `--filter=testName` to `php artisan test --compact`.
- Rerun a test after each change to it.
- Run `vendor/bin/pest` to call the test runner directly. It accepts the same file path and `--filter=testName` arguments.

</laravel-boost-guidelines>
