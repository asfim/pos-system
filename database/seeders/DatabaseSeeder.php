<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\CategorySeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
         $this->call([
        RoleSeeder::class,
        CategorySeeder::class,
        ]);

        User::factory()->create([
             'name' => 'admin',
            'email' => 'admin@example.com',
            'password' => '12345678',
            'role_id' => 1,
        ]);

        // Cashier
        User::factory()->create([
            'name' => 'Cashier User',
            'email' => 'cashier@example.com',
            'password' => '12345678',
            'role_id' => 2,
        ]);
    }
}
