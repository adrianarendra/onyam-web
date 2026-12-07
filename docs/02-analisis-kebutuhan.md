# Dokumen Analisis Kebutuhan

Disusun dari [Catatan Lapangan](01-catatan-lapangan.md). Acuan teknis yang mengikat ada di [`SPEC.md`](../SPEC.md).

## 1. Profil mitra

| Komponen | Keterangan |
|---|---|
| Nama usaha | D.ONYAM |
| Bidang | Kuliner (comfort food praktis untuk masyarakat dengan mobilitas tinggi) |
| Berdiri | 2026, dari lingkungan kampus UNESA |
| Tagline | *Teman Sejati di Tiap Rasa Lapar* |
| Narasumber | Aishanda Tiara Maulidya (CEO), Effi Ayu Permata Dewi (Tim Produksi) |
| Menu | 4 menu dalam 2 kategori: Onyam Bread (Chicken Katsu Sandwich Rp 15.000, Sausage Sandwich Rp 10.000) dan Onyam Rice (Nasi Kepal Ayam Suwir Rp 6.000, Nasi Bakar Ayam Suwir Rp 8.500) |
| Jalur penjualan | Penjualan langsung, penitipan di kantin kejujuran Joglo Kimia, CFD tiap Minggu, dan Pre-Order (PO) |
| Promosi | Instagram `@do.nyamnyam` (utama), TikTok `@d.onyamnyam`, story WhatsApp admin |
| Pembayaran | QRIS statis, tunai, atau transfer, dibayar setelah makanan diterima |
| Kondisi pencatatan | Manual lewat buku kas dan WhatsApp |

## 2. Rumusan masalah

Admin D.ONYAM tidak bisa dengan cepat mengetahui **PO mana yang sudah dibayar** dan **berapa hasil penjualan PO**, karena:

1. Pesanan PO tercatat terpisah di chat WhatsApp dan buku kas, sehingga ada transaksi yang lupa dicatat.
2. Pembayaran QRIS dan transfer hanya terlihat sebagai nominal di mutasi. Bila dua menu berharga sama, admin tidak tahu nominal itu untuk pesanan yang mana, dan pembayaran bisa tertukar.
3. Rekap bulanan harus dihitung ulang secara manual dengan mencocokkan uang masuk dan catatan penjualan.

Selain itu, mitra belum punya halaman sendiri untuk memperkenalkan usaha dan menunya di luar media sosial.

## 3. Pengguna

| Pengguna | Kebutuhan | Akses |
|---|---|---|
| Pembeli | Melihat menu dan harga, memesan PO, mengetahui nominal yang harus dibayar | Halaman publik tanpa login, terutama dari HP |
| Admin D.ONYAM | Melihat semua PO, mencocokkan pembayaran, mengubah status, melihat rekap | Panel admin `/admin` dengan login |

## 4. Kebutuhan prioritas

| Prioritas | Kebutuhan | Asal temuan | Ukuran keberhasilan yang bisa dicek mitra |
|---|---|---|---|
| 1 | **Mencatat PO** langsung dari pembeli lewat form, lengkap dengan rincian menu, jadwal, dan lokasi ambil | Transaksi lupa dicatat, pesanan tersebar di chat (4.5 no. 1 dan 3) | Setiap PO yang masuk punya kode PO dan langsung muncul di daftar admin |
| 2 | **Mencocokkan pembayaran dari nominal**: harga jual unik per menu dan pencarian PO berdasarkan nominal | Uang masuk harus dicocokkan manual, pembayaran tertukar (4.5 no. 2 dan 3), arahan dosen | Admin mengetik nominal dari mutasi QRIS dan langsung melihat PO kandidatnya |
| 3 | **Mengelola status** pembayaran (belum bayar, lunas) dan pesanan (menunggu, diproses, selesai, dibatalkan) | Admin perlu tahu PO yang belum bayar dan yang harus diantar | PO belum bayar dan PO yang diambil hari ini terlihat dalam satu klik |
| 4 | **Rekap otomatis**: jumlah PO, omzet lunas, tagihan belum bayar, dan jumlah terjual per menu | Rekap bulanan terhambat (4.5 no. 1) | Angka rekap tampil di dashboard tanpa menghitung manual |
| 5 | **Halaman profil dan katalog** untuk branding: profil usaha, menu, harga, ulasan, tautan media sosial dan WhatsApp | Perlu branding (4.3, 4.5 no. 4) | Pembeli bisa melihat menu dan memesan tanpa harus chat admin lebih dulu |

## 5. Batas lingkup

Sesuai rubrik (maksimal 3 tabel utama dan 1 alur kerja inti) dan arahan dosen, aplikasi hanya menangani jalur **Pre-Order**.

**Alur kerja inti:** PO dicatat (pembeli mengisi form), ditampilkan (daftar PO di admin), dicari (kode PO, nama, nomor WA, atau nominal bayar), dan direkap (widget dashboard).

**Di luar lingkup (pengembangan lanjutan):**

| Kebutuhan | Alasan ditunda |
|---|---|
| Pencatatan penjualan langsung, kantin kejujuran, dan CFD | Berjalan offline, di luar 1 alur kerja inti |
| Notifikasi pembayaran masuk otomatis, payment gateway, QRIS dinamis | Butuh integrasi pihak ketiga dan biaya; diganti harga jual unik dan pencarian nominal |
| Notifikasi WhatsApp otomatis ke pembeli atau admin | Butuh layanan WhatsApp API berbayar; diganti tombol "Konfirmasi ke Admin" |
| Pemesanan lewat ojek online | Di luar jalur PO |
| Akun dan login pembeli | Mitra menyatakan pembeli tidak perlu login |
| Ekspor laporan Excel atau PDF dan cetak nota | Rekap cukup ditampilkan di dashboard untuk tahap ini |

## 6. Data dan privasi

- Data usaha yang sudah publik (nama menu, harga, kontak usaha, media sosial) boleh dipakai.
- Data pembeli untuk demo dan pengujian memakai data samaran dari seeder, bukan data asli.
- Halaman bukti PO menampilkan nomor WhatsApp pembeli dalam bentuk tersamar (contoh `0812****7890`).
