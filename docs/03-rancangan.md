# Rancangan Sistem

Turunan dari [Analisis Kebutuhan](02-analisis-kebutuhan.md). Detail kolom dan aturan bisnis lengkap ada di [`SPEC.md`](../SPEC.md) Bagian 3 sampai 6.

## 1. Rancangan basis data (3 tabel utama)

Tabel `users` bawaan Laravel hanya dipakai untuk login admin dan tidak dihitung sebagai tabel utama.

```mermaid
erDiagram
    MENUS ||--o{ ORDER_ITEMS : "dipesan di"
    ORDERS ||--|{ ORDER_ITEMS : "berisi"

    MENUS {
        bigint id PK
        string nama_menu UK
        string kategori "Onyam Bread / Onyam Rice"
        int harga_dasar "harga dari mitra"
        int kode_pembeda "default 0"
        int harga_jual UK "harga_dasar + kode_pembeda"
        text deskripsi
        string gambar
        boolean is_available
    }
    ORDERS {
        bigint id PK
        string kode_po UK "PO-YYYYMMDD-NNN"
        string nama_pemesan
        string no_wa
        date tanggal_ambil
        string lokasi_ambil
        string metode_pembayaran "qris / cash / transfer"
        string status_pembayaran "belum_bayar / lunas"
        string status_pesanan "menunggu / diproses / selesai / dibatalkan"
        int total_harga "jumlah subtotal item"
        text catatan
    }
    ORDER_ITEMS {
        bigint id PK
        bigint order_id FK
        bigint menu_id FK
        int qty "1 sampai 50"
        int harga_satuan "salinan harga_jual saat pesan"
        int subtotal "qty x harga_satuan"
    }
```

### Relasi

| Relasi | Jenis | Method Eloquent | Aturan hapus |
|---|---|---|---|
| Menu ke OrderItem | one to many | `Menu::orderItems()`, `OrderItem::menu()` | `restrictOnDelete`: menu yang pernah dipesan tidak bisa dihapus, cukup dinonaktifkan |
| Order ke OrderItem | one to many | `Order::items()`, `OrderItem::order()` | `cascadeOnDelete` (PO tetap tidak dihapus, PO batal diberi status `dibatalkan`) |

Satu PO bisa berisi beberapa menu, dan satu menu bisa muncul di banyak PO. `order_items` menjadi tabel penghubung yang juga menyimpan qty dan harga saat dipesan. Gabungan `order_id` dan `menu_id` dibuat unik, jadi satu menu hanya satu baris per PO.

### Keputusan rancangan dari temuan lapangan

| Temuan | Keputusan di basis data |
|---|---|
| Pembayaran tertukar karena nominal sama | `harga_jual` unik, dibentuk dari `harga_dasar + kode_pembeda`. Saat ini keempat menu sudah berbeda harga, jadi `kode_pembeda` = 0. Menu baru dengan harga yang sudah dipakai diberi pembeda kelipatan 100 |
| Admin mencocokkan mutasi QRIS | Index pada `total_harga` untuk pencarian nominal. Satu nominal bisa cocok dengan beberapa PO (misal 2 × Rp 15.000 = 3 × Rp 10.000), sehingga pencarian menampilkan semua kandidat |
| Harga menu bisa berubah | `harga_satuan` menyimpan salinan harga saat PO dibuat agar total PO lama tidak ikut berubah |
| Riwayat keuangan harus utuh | PO tidak dihapus, cukup `status_pesanan = dibatalkan`, dan tidak dihitung di rekap |
| Pembeli tanpa akun | Data pembeli (nama dan nomor WA) disimpan langsung di `orders`, tidak ada tabel pelanggan |

## 2. Daftar fitur

| No | Fitur | Pengguna | Kebutuhan (prioritas) | Bagian aplikasi | Penanggung jawab |
|---|---|---|---|---|---|
| 1 | Profil usaha, katalog menu per kategori, ulasan, tautan IG, TikTok, WhatsApp | Pembeli | 5 | Halaman publik `GET /` | Fahmi |
| 2 | Form PO dengan estimasi total, validasi, perhitungan harga di server, kode PO otomatis | Pembeli | 1 | `POST /po` | Fahmi |
| 3 | Bukti PO: rincian, total nominal pas, QRIS statis, tombol Konfirmasi ke Admin | Pembeli | 1, 2 | `GET /po/{kode_po}` | Fahmi |
| 4 | Login admin | Admin | semua | Filament `/admin` | Adrian |
| 5 | Kelola menu dengan harga jual unik (tolak harga yang bentrok) | Admin | 2 | `MenuResource` | Adrian |
| 6 | Daftar PO, cari kode PO, nama, nomor WA, dan **nominal bayar**, filter status dan tanggal ambil, tab cepat | Admin | 1, 2, 3 | `OrderResource` | Adrian |
| 7 | Aksi Tandai Lunas dan ubah status pesanan, ubah item PO dari WhatsApp | Admin | 3 | `OrderResource` | Adrian |
| 8 | Kartu rekap: PO hari ini dan bulan ini, omzet lunas, tagihan belum bayar | Admin | 4 | Widget `RekapPoOverview` | Sebastian |
| 9 | Rekap jumlah terjual per menu | Admin | 4 | Widget `RekapTerjualPerMenu` | Sebastian |
| 10 | Data contoh 4 menu dan 28 PO samaran | Tim (demo dan uji) | semua | `MenuSeeder`, `OrderSeeder`, factory | Sebastian |

## 3. Alur pemakaian

```mermaid
flowchart LR
    A[Pembeli buka web] --> B[Pilih menu dan isi form PO]
    B --> C[Bukti PO: kode PO dan total nominal pas]
    C --> D[Bayar QRIS / transfer / tunai]
    C --> E[Konfirmasi ke Admin lewat WhatsApp]
    D --> F[Admin cek mutasi]
    F --> G[Cari PO dari nominal di panel admin]
    G --> H[Tandai Lunas]
    H --> I[Ubah status: diproses, selesai]
    I --> J[Rekap di dashboard]
```

## 4. Mockup

Pada 30 November 2026 Fahmi membuat tiga opsi mockup halaman publik dalam bentuk HTML:

| Berkas | Keterangan |
|---|---|
| `opsi-1-editorial-bento.html` | Punya bagian ulasan, tetapi dinilai mitra terlalu polos |
| `opsi-2-street-editorial.html` | **Dipilih mitra** pada 1 Desember 2026, dengan tambahan bagian ulasan dari opsi 1 |
| `opsi-3-dark-kitchen.html` | Opsi ketiga (tidak dipilih) |

Berkas mockup dan tangkapan layarnya akan disimpan di `docs/mockup/` setelah dikirim Fahmi. Tanggapan lengkap mitra ada di [Catatan Lapangan](01-catatan-lapangan.md) bagian 5.2.
