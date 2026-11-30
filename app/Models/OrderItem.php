<?php

namespace App\Models;

use Database\Factories\OrderItemFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Rincian menu pada satu PO (SPEC.md Bagian 3, tabel order_items).
 *
 * harga_satuan disalin dari menu->harga_jual bila kosong, subtotal = qty x harga_satuan,
 * dan total PO dihitung ulang setiap item disimpan atau dihapus.
 *
 * Jebakan seeding (SPEC.md Bagian 3.2 poin 8): di bawah trait WithoutModelEvents
 * semua event di bawah tidak berjalan. Seeder/Factory wajib mengisi harga_satuan
 * dan subtotal sendiri, lalu memanggil $order->hitungUlangTotal().
 */
class OrderItem extends Model
{
    /** @use HasFactory<OrderItemFactory> */
    use HasFactory;

    protected $table = 'order_items';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'order_id',
        'menu_id',
        'qty',
        'harga_satuan',
        'subtotal',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'qty' => 'integer',
            'harga_satuan' => 'integer',
            'subtotal' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (OrderItem $item): void {
            if (blank($item->harga_satuan)) {
                $item->harga_satuan = $item->menu->harga_jual;
            }

            $item->subtotal = (int) $item->qty * (int) $item->harga_satuan;
        });

        static::saved(function (OrderItem $item): void {
            $item->order->hitungUlangTotal();
        });

        static::deleted(function (OrderItem $item): void {
            $item->order->hitungUlangTotal();
        });
    }

    /**
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * @return BelongsTo<Menu, $this>
     */
    public function menu(): BelongsTo
    {
        return $this->belongsTo(Menu::class);
    }
}
