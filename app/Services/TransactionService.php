<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Support\Facades\DB;

class TransactionService
{
    public function __construct(
        private AccountingService $accountingService
    ) {}

    /**
     * Create a new transaction with items.
     */
    public function createTransaction(array $data, array $items): Transaction
    {
        return DB::transaction(function () use ($data, $items) {
            $code = Transaction::generateCode($data['type']);

            $transaction = Transaction::create([
                'code' => $code,
                'type' => $data['type'],
                'date' => $data['date'],
                'description' => $data['description'] ?? null,
                'status' => 'draft',
                'user_id' => $data['user_id'],
                'total' => 0,
            ]);

            $total = 0;

            if ($data['type'] === 'sale') {
                foreach ($items as $item) {
                    $subtotal = $item['qty'] * $item['price'];
                    TransactionItem::create([
                        'transaction_id' => $transaction->id,
                        'product_id' => $item['product_id'],
                        'qty' => $item['qty'],
                        'price' => $item['price'],
                        'subtotal' => $subtotal,
                    ]);
                    $total += $subtotal;
                }
            } else {
                // For expenses, total is provided directly
                $total = $data['total'] ?? 0;
            }

            $transaction->update(['total' => $total]);

            return $transaction->fresh(['items.product']);
        });
    }

    /**
     * Update a draft transaction.
     */
    public function updateTransaction(Transaction $transaction, array $data, array $items = []): Transaction
    {
        if ($transaction->isPosted()) {
            throw new \InvalidArgumentException('Transaksi yang sudah di-posting tidak bisa diedit.');
        }

        return DB::transaction(function () use ($transaction, $data, $items) {
            $transaction->update([
                'date' => $data['date'] ?? $transaction->date,
                'description' => $data['description'] ?? $transaction->description,
            ]);

            if ($transaction->type === 'sale' && !empty($items)) {
                // Remove old items and recreate
                $transaction->items()->delete();

                $total = 0;
                foreach ($items as $item) {
                    $subtotal = $item['qty'] * $item['price'];
                    TransactionItem::create([
                        'transaction_id' => $transaction->id,
                        'product_id' => $item['product_id'],
                        'qty' => $item['qty'],
                        'price' => $item['price'],
                        'subtotal' => $subtotal,
                    ]);
                    $total += $subtotal;
                }

                $transaction->update(['total' => $total]);
            } elseif ($transaction->type === 'expense') {
                $transaction->update(['total' => $data['total'] ?? $transaction->total]);
            }

            return $transaction->fresh(['items.product']);
        });
    }

    /**
     * Post a draft transaction — generates journal entries.
     */
    public function postTransaction(Transaction $transaction): Transaction
    {
        if ($transaction->isPosted()) {
            throw new \InvalidArgumentException('Transaksi sudah di-posting.');
        }

        if ($transaction->type === 'sale' && $transaction->items()->count() === 0) {
            throw new \InvalidArgumentException('Transaksi penjualan harus memiliki minimal 1 item.');
        }

        if ($transaction->total <= 0) {
            throw new \InvalidArgumentException('Total transaksi harus lebih dari 0.');
        }

        return DB::transaction(function () use ($transaction) {
            $transaction->update(['status' => 'posted']);

            // Generate journal entries
            $this->accountingService->createJournal($transaction);

            return $transaction->fresh(['items.product', 'journal.details.account']);
        });
    }

    /**
     * Delete a draft transaction.
     */
    public function deleteTransaction(Transaction $transaction): void
    {
        if ($transaction->isPosted()) {
            throw new \InvalidArgumentException('Transaksi yang sudah di-posting tidak bisa dihapus.');
        }

        $transaction->delete();
    }
}
