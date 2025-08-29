<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Buat 5 user dummy
        User::factory()->count(5)->create();

        // Tambahkan 1 user dengan data spesifik
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Jalankan seeder lainnya
        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
        ]);
    }
}
 