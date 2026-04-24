<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin user
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
        ]);

        // Create Owner user
        User::factory()->create([
            'name' => 'Owner',
            'email' => 'owner@example.com',
            'role' => 'owner',
        ]);

        // Seed Chart of Accounts
        $this->call(ChartOfAccountSeeder::class);

        // Seed Dummy Transactions (after products sync)
        $this->call(DummyTransactionSeeder::class);
    }
}
