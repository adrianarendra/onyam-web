<?php

namespace Database\Factories;

use App\Enums\KategoriMenu;
use App\Models\Menu;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Menu>
 */
class MenuFactory extends Factory
{
    /**
     * harga_jual diisi sendiri karena event saving tidak berjalan di bawah
     * WithoutModelEvents (SPEC.md Bagian 3.2 poin 8).
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nama_menu' => 'Menu Contoh '.fake()->unique()->numerify('#####'),
            'kategori' => fake()->randomElement(KategoriMenu::cases()),
            'harga_dasar' => fake()->unique()->numberBetween(200, 900) * 100,
            'kode_pembeda' => 0,
            'harga_jual' => fn (array $attributes): int => $attributes['harga_dasar'] + $attributes['kode_pembeda'],
            'deskripsi' => fake()->sentence(),
            'gambar' => null,
            'is_available' => true,
        ];
    }

    public function tidakTersedia(): static
    {
        return $this->state(['is_available' => false]);
    }
}
