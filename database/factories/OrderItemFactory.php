<?php

namespace Database\Factories;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Di bawah WithoutModelEvents, panggil $order->hitungUlangTotal() setelah item dibuat.
 *
 * @extends Factory<OrderItem>
 */
class OrderItemFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'menu_id' => Menu::factory(),
            'qty' => fake()->numberBetween(1, 5),
            'harga_satuan' => fn (array $attributes): int => Menu::findOrFail($attributes['menu_id'])->harga_jual,
            'subtotal' => fn (array $attributes): int => $attributes['qty'] * $attributes['harga_satuan'],
        ];
    }
}
