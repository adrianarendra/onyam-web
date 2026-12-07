<?php

namespace Database\Factories;

use App\Enums\MetodePembayaran;
use App\Enums\StatusPembayaran;
use App\Enums\StatusPesanan;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * Semua data pemesan di sini samaran (SPEC.md Bagian 7).
 *
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Nomor urut terakhir yang sudah dipakai factory untuk tiap tanggal.
     *
     * @var array<string, int>
     */
    protected static array $nomorTerakhir = [];

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kode_po' => fn (): string => static::kodePoBerikutnya(),
            'nama_pemesan' => fake()->firstName().' '.fake()->lastName(),
            'no_wa' => fake()->numerify('0812########'),
            'tanggal_ambil' => now()->addDay()->toDateString(),
            'lokasi_ambil' => fake()->randomElement(config('onyam.titik_ambil')),
            'metode_pembayaran' => MetodePembayaran::Qris,
            'status_pembayaran' => StatusPembayaran::BelumBayar,
            'status_pesanan' => StatusPesanan::Menunggu,
            'total_harga' => 0,
            'catatan' => null,
        ];
    }

    public function lunas(): static
    {
        return $this->state(['status_pembayaran' => StatusPembayaran::Lunas]);
    }

    public function dibatalkan(): static
    {
        return $this->state(['status_pesanan' => StatusPesanan::Dibatalkan]);
    }

    /**
     * Factory::count() menyiapkan semua PO sebelum menyimpan, sehingga
     * Order::buatKodePo() saja akan menghasilkan kode yang sama.
     */
    protected static function kodePoBerikutnya(): string
    {
        $kodePo = Order::buatKodePo();
        $awalan = Str::beforeLast($kodePo, '-').'-';

        $nomor = max(
            (int) Str::afterLast($kodePo, '-'),
            (static::$nomorTerakhir[$awalan] ?? 0) + 1,
        );

        static::$nomorTerakhir[$awalan] = $nomor;

        return $awalan.str_pad((string) $nomor, 3, '0', STR_PAD_LEFT);
    }
}
