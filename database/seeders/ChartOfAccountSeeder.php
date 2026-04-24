<?php

namespace Database\Seeders;

use App\Models\ChartOfAccount;
use Illuminate\Database\Seeder;

class ChartOfAccountSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ['code' => '1-001', 'name' => 'Kas', 'type' => 'asset'],
            ['code' => '1-002', 'name' => 'Bank', 'type' => 'asset'],
            ['code' => '4-001', 'name' => 'Pendapatan Penjualan', 'type' => 'revenue'],
            ['code' => '4-002', 'name' => 'Pendapatan Lain-lain', 'type' => 'revenue'],
            ['code' => '5-001', 'name' => 'Beban Operasional', 'type' => 'expense'],
            ['code' => '5-002', 'name' => 'Beban Gaji', 'type' => 'expense'],
            ['code' => '5-003', 'name' => 'Beban Sewa', 'type' => 'expense'],
        ];

        foreach ($accounts as $account) {
            ChartOfAccount::firstOrCreate(
                ['code' => $account['code']],
                $account
            );
        }
    }
}
