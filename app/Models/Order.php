<?php

namespace App\Models;

use App\Enums\MetodePembayaran;
use App\Enums\StatusPembayaran;
use App\Enums\StatusPesanan;
use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/**
 * Header transaksi Pre-Order (SPEC.md Bagian 3, tabel orders).
 *
 * Jebakan seeding (SPEC.md Bagian 3.2 poin 8): DatabaseSeeder bawaan memakai trait
 * WithoutModelEvents, sehingga event creating di bawah tidak berjalan dan kode_po
 * tidak terisi otomatis. Seeder/Factory wajib mengisi kode_po lewat
 * Order::buatKodePo() dan memanggil $order->hitungUlangTotal() sendiri.
 */
class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    protected $table = 'orders';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'kode_po',
        'nama_pemesan',
        'no_wa',
        'tanggal_ambil',
        'lokasi_ambil',
        'metode_pembayaran',
        'status_pembayaran',
        'status_pesanan',
        'total_harga',
        'catatan',
    ];

    /**
     * Nilai bawaan yang sama dengan default kolom di migration.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'metode_pembayaran' => 'qris',
        'status_pembayaran' => 'belum_bayar',
        'status_pesanan' => 'menunggu',
        'total_harga' => 0,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggal_ambil' => 'date',
            'metode_pembayaran' => MetodePembayaran::class,
            'status_pembayaran' => StatusPembayaran::class,
            'status_pesanan' => StatusPesanan::class,
            'total_harga' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Order $order): void {
            if (blank($order->kode_po)) {
                $order->kode_po = static::buatKodePo();
            }
        });
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Membuat kode PO-YYYYMMDD-NNN berikutnya untuk hari ini, berdasarkan nomor
     * terbesar yang sudah ada (bukan jumlah baris) agar tetap aman bila urutan bolong.
     */
    public static function buatKodePo(): string
    {
        $awalan = 'PO-'.now()->format('Ymd').'-';

        $nomorTerbesar = static::query()
            ->where('kode_po', 'like', $awalan.'%')
            ->pluck('kode_po')
            ->map(fn (string $kodePo): int => (int) Str::afterLast($kodePo, '-'))
            ->max() ?? 0;

        return $awalan.str_pad((string) ($nomorTerbesar + 1), 3, '0', STR_PAD_LEFT);
    }

    /**
     * Mengisi total_harga dari jumlah subtotal item tanpa memicu event Model.
     *
     * Instance Order bisa basi, misalnya relasi $item->order yang dimuat sebelum item
     * lain berubah. Bila total baru kebetulan sama dengan nilai lama di instance itu,
     * Eloquent melewati UPDATE. Nilai original dikosongkan agar total selalu ditulis.
     */
    public function hitungUlangTotal(): void
    {
        $this->total_harga = (int) $this->items()->sum('subtotal');
        $this->original['total_harga'] = null;

        $this->saveQuietly();
    }

    /**
     * @param  Builder<Order>  $query
     */
    public function scopeBelumBayar(Builder $query): void
    {
        $query->where('status_pembayaran', StatusPembayaran::BelumBayar);
    }

    /**
     * @param  Builder<Order>  $query
     */
    public function scopeLunas(Builder $query): void
    {
        $query->where('status_pembayaran', StatusPembayaran::Lunas);
    }

    /**
     * PO yang tidak dibatalkan, dipakai untuk rekap.
     *
     * @param  Builder<Order>  $query
     */
    public function scopeAktif(Builder $query): void
    {
        $query->where('status_pesanan', '!=', StatusPesanan::Dibatalkan);
    }

    /**
     * Mencari PO berdasarkan nominal bayar. Bisa mengembalikan lebih dari satu PO
     * (nominal kembar, SPEC.md Bagian 3.2 poin 7).
     *
     * @param  Builder<Order>  $query
     */
    public function scopeNominal(Builder $query, int $nominal): void
    {
        $query->where('total_harga', $nominal);
    }

    /**
     * Nomor WA yang disamarkan untuk halaman publik, contoh 0812****7890.
     *
     * @return Attribute<string, never>
     */
    protected function noWaTersamar(): Attribute
    {
        return Attribute::make(
            get: fn (): string => Str::mask((string) $this->no_wa, '*', 4, -4),
        );
    }
}
