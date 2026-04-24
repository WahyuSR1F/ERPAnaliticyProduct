<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use App\Services\AccountingService;
use Illuminate\Database\Seeder;

class DummyTransactionSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();
        if (!$user) {
            return;
        }

        // Create some local products for demo
        $demoProducts = [
            ['name' => 'Fjallraven Backpack', 'price' => 1099000, 'category' => 'fashion', 'image' => 'https://fakestoreapi.com/img/81fPKd-2AYL._AC_SL1500_.jpg'],
            ['name' => 'Mens Casual T-Shirt', 'price' => 225000, 'category' => 'clothing', 'image' => 'https://fakestoreapi.com/img/71-3HjGNDUL._AC_SY879._SX._UX._SY._UY_.jpg'],
            ['name' => 'Mens Cotton Jacket', 'price' => 550000, 'category' => 'clothing', 'image' => 'https://fakestoreapi.com/img/71li-ujtlUL._AC_UX679_.jpg'],
            ['name' => 'Slim Fit T-Shirts', 'price' => 155000, 'category' => 'clothing', 'image' => 'https://fakestoreapi.com/img/71YXzeOuslL._AC_UY879_.jpg'],
            ['name' => 'Gold Dragon Bracelet', 'price' => 6950000, 'category' => 'jewelery', 'image' => 'https://fakestoreapi.com/img/71pWzhdJNwL._AC_UL640_QL65_ML3_.jpg'],
            ['name' => 'Samsung SSD 1TB', 'price' => 640000, 'category' => 'electronics', 'image' => 'https://fakestoreapi.com/img/61U7T1koQqL._AC_SX679_.jpg'],
            ['name' => 'WD HDD 2TB', 'price' => 580000, 'category' => 'electronics', 'image' => 'https://fakestoreapi.com/img/61IBBVJvSDL._AC_SY879_.jpg'],
            ['name' => 'Silicon Power SSD 256GB', 'price' => 109000, 'category' => 'electronics', 'image' => 'https://fakestoreapi.com/img/71kWymZ+c+L._AC_SX679_.jpg'],
            ['name' => 'Acer Monitor 21.5 inch', 'price' => 5990000, 'category' => 'electronics', 'image' => 'https://fakestoreapi.com/img/81QpkIctqPL._AC_SX679_.jpg'],
            ['name' => 'Opna Women Casual T-Shirt', 'price' => 78000, 'category' => 'women\'s clothing', 'image' => 'https://fakestoreapi.com/img/51Y5NI-I5jL._AC_UX679_.jpg'],
        ];

        foreach ($demoProducts as $p) {
            Product::firstOrCreate(['name' => $p['name']], $p);
        }

        $products = Product::all();
        if ($products->isEmpty()) {
            return;
        }

        $accountingService = app(AccountingService::class);

        // Create sample sales transactions
        $salesData = [
            ['date' => now()->subDays(28), 'desc' => 'Penjualan Produk Batch 1'],
            ['date' => now()->subDays(25), 'desc' => 'Penjualan Online Store'],
            ['date' => now()->subDays(20), 'desc' => 'Penjualan Retail Outlet'],
            ['date' => now()->subDays(15), 'desc' => 'Penjualan Grosir Partner'],
            ['date' => now()->subDays(12), 'desc' => 'Flash Sale Event'],
            ['date' => now()->subDays(8), 'desc' => 'Weekend Promo'],
            ['date' => now()->subDays(5), 'desc' => 'Penjualan Marketplace'],
            ['date' => now()->subDays(3), 'desc' => 'Customer Walk-in'],
            ['date' => now()->subDays(1), 'desc' => 'Penjualan Hari Ini'],
        ];

        foreach ($salesData as $index => $sale) {
            $code = sprintf('SLS-%s-%04d', $sale['date']->format('Ymd'), $index + 1);

            // Skip if already exists
            if (Transaction::where('code', $code)->exists()) {
                continue;
            }

            $transaction = Transaction::create([
                'code' => $code,
                'type' => 'sale',
                'date' => $sale['date'],
                'description' => $sale['desc'],
                'status' => 'draft',
                'user_id' => $user->id,
                'total' => 0,
            ]);

            // Add random items
            $total = 0;
            $numItems = rand(2, 4);
            $selectedProducts = $products->random(min($numItems, $products->count()));

            foreach ($selectedProducts as $product) {
                $qty = rand(1, 8);
                $price = $product->price;
                $subtotal = $qty * $price;

                TransactionItem::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product->id,
                    'qty' => $qty,
                    'price' => $price,
                    'subtotal' => $subtotal,
                ]);

                $total += $subtotal;
            }

            $transaction->update(['total' => $total, 'status' => 'posted']);

            try {
                $accountingService->createJournal($transaction);
            } catch (\Exception $e) {
                // Skip if journal already exists
            }
        }

        // Create sample expense transactions
        $expenseData = [
            ['date' => now()->subDays(26), 'desc' => 'Bayar Listrik Kantor', 'total' => 850000],
            ['date' => now()->subDays(22), 'desc' => 'Bayar Internet & WiFi', 'total' => 450000],
            ['date' => now()->subDays(18), 'desc' => 'Supplies & ATK Kantor', 'total' => 325000],
            ['date' => now()->subDays(13), 'desc' => 'Transportasi Pengiriman', 'total' => 275000],
            ['date' => now()->subDays(9), 'desc' => 'Makan Siang Tim', 'total' => 420000],
            ['date' => now()->subDays(4), 'desc' => 'Perawatan Komputer', 'total' => 550000],
            ['date' => now()->subDays(2), 'desc' => 'Sewa Gudang Tambahan', 'total' => 1200000],
        ];

        foreach ($expenseData as $index => $expense) {
            $code = sprintf('EXP-%s-%04d', $expense['date']->format('Ymd'), $index + 1);

            if (Transaction::where('code', $code)->exists()) {
                continue;
            }

            $transaction = Transaction::create([
                'code' => $code,
                'type' => 'expense',
                'date' => $expense['date'],
                'description' => $expense['desc'],
                'status' => 'posted',
                'user_id' => $user->id,
                'total' => $expense['total'],
            ]);

            try {
                $accountingService->createJournal($transaction);
            } catch (\Exception $e) {
                // Skip if journal already exists
            }
        }
    }
}
