<?php

namespace Database\Seeders;

use App\Enums\MetodePembayaran;
use App\Enums\StatusPembayaran;
use App\Enums\StatusPesanan;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * 28 PO samaran: 17 lunas, 8 belum bayar, 3 dibatalkan (SPEC.md Bagian 7).
 */
class OrderSeeder extends Seeder
{
    public function run(): void
    {
        // PO yang sudah ada tidak boleh tercampur data contoh.
        if (Order::query()->exists()) {
            return;
        }

        // Hasil acak dibuat tetap agar data demo sama bila di-seed pada hari yang sama.
        fake()->seed(2026);

        $hariIni = today();

        try {
            foreach ($this->rencana() as $po) {
                $this->buatPo($po, $hariIni);
            }
        } finally {
            Carbon::setTestNow();
            fake()->seed();
        }
    }

    /**
     * @return list<array{ambil: Carbon, dibuat: Carbon, status: string, isi: array<string, int>|null}>
     */
    private function rencana(): array
    {
        $kelompok = [
            'oktober' => [...array_fill(0, 8, 'lunas'), 'batal'],
            'november' => [...array_fill(0, 6, 'lunas'), 'belum', 'belum', 'batal'],
            'hari_ini' => ['lunas', 'lunas', 'belum', 'belum'],
            'mendatang' => ['lunas', 'belum', 'belum', 'belum', 'belum', 'batal'],
        ];

        // Dua PO belum bayar hari ini sengaja bertotal sama, Rp 30.000, untuk demo pencarian nominal.
        $totalKembar = [
            2 => ['Chicken Katsu Sandwich' => 2],
            3 => ['Sausage Sandwich' => 3],
        ];

        $rencana = [];

        foreach ($kelompok as $nama => $daftarStatus) {
            foreach ($daftarStatus as $urutan => $status) {
                $ambil = match ($nama) {
                    'oktober' => Carbon::create(2026, 10, fake()->numberBetween(5, 31)),
                    'november' => Carbon::create(2026, 11, fake()->numberBetween(1, 30)),
                    'hari_ini' => today(),
                    'mendatang' => $this->tanggalMendatang(),
                };

                $dibuat = $ambil->copy()
                    ->subDays(fake()->numberBetween(1, 3))
                    ->setTime(fake()->numberBetween(8, 20), fake()->numberBetween(0, 59));

                // PO mendatang dibuat hari ini atau beberapa hari terakhir, tidak pernah di masa depan.
                if ($nama === 'mendatang') {
                    $dibuat = $urutan < 2 ? now() : now()->subDays($urutan - 1);
                }

                $rencana[] = [
                    'ambil' => $ambil,
                    'dibuat' => $dibuat,
                    'status' => $status,
                    'isi' => $nama === 'hari_ini' ? ($totalKembar[$urutan] ?? null) : null,
                ];
            }
        }

        // Urut waktu dibuat, supaya nomor kode PO per hari ikut berurutan.
        usort($rencana, fn (array $a, array $b): int => $a['dibuat'] <=> $b['dibuat']);

        return $rencana;
    }

    /**
     * Antara besok dan akhir Desember 2026, atau dua minggu ke depan bila sudah lewat.
     */
    private function tanggalMendatang(): Carbon
    {
        $sisaHari = (int) today()->diffInDays(Carbon::create(2026, 12, 31));

        return today()->addDays(fake()->numberBetween(1, $sisaHari >= 1 ? $sisaHari : 14));
    }

    /**
     * @param  array{ambil: Carbon, dibuat: Carbon, status: string, isi: array<string, int>|null}  $po
     */
    private function buatPo(array $po, Carbon $hariIni): void
    {
        // Order::buatKodePo() dan created_at memakai now(), jadi waktu dimundurkan ke waktu PO dibuat.
        Carbon::setTestNow($po['dibuat']);

        $order = Order::factory()->create([
            'tanggal_ambil' => $po['ambil']->toDateString(),
            // QRIS paling sering dipakai pembeli.
            'metode_pembayaran' => fake()->randomElement([
                MetodePembayaran::Qris,
                MetodePembayaran::Qris,
                MetodePembayaran::Qris,
                MetodePembayaran::Cash,
                MetodePembayaran::Transfer,
            ]),
            'status_pembayaran' => $po['status'] === 'lunas'
                ? StatusPembayaran::Lunas
                : StatusPembayaran::BelumBayar,
            'status_pesanan' => match (true) {
                $po['status'] === 'batal' => StatusPesanan::Dibatalkan,
                $po['ambil']->lt($hariIni) => StatusPesanan::Selesai,
                $po['status'] === 'lunas' => StatusPesanan::Diproses,
                default => StatusPesanan::Menunggu,
            },
            'catatan' => fake()->boolean(30)
                ? fake()->randomElement([
                    'Diambil sebelum jam 09.00',
                    'Tolong pisahkan sausnya',
                    'Kabari lewat WA kalau sudah sampai',
                ])
                : null,
        ]);

        foreach ($po['isi'] ?? $this->isiAcak() as $namaMenu => $qty) {
            OrderItem::factory()->create([
                'order_id' => $order->id,
                'menu_id' => Menu::query()->where('nama_menu', $namaMenu)->valueOrFail('id'),
                'qty' => $qty,
            ]);
        }

        // Event OrderItem tidak berjalan saat seeding.
        $order->hitungUlangTotal();
    }

    /**
     * Satu sampai tiga menu berbeda, masing-masing 1 sampai 5 porsi.
     *
     * @return array<string, int>
     */
    private function isiAcak(): array
    {
        $namaMenu = fake()->randomElements(
            Menu::query()->orderBy('id')->pluck('nama_menu')->all(),
            fake()->numberBetween(1, 3),
        );

        return collect($namaMenu)
            ->mapWithKeys(fn (string $nama): array => [$nama => fake()->numberBetween(1, 5)])
            ->all();
    }
}
