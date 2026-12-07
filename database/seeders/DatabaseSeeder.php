<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(MenuSeeder::class);

        // Akun demo dan PO samaran tidak boleh masuk ke server yang dipakai mitra.
        if (app()->isProduction()) {
            return;
        }

        User::firstOrCreate(
            ['email' => 'admin@onyam.test'],
            ['name' => 'Admin D.ONYAM', 'password' => 'password'],
        );

        $this->call(OrderSeeder::class);
    }
}
