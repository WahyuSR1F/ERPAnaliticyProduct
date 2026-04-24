<?php

namespace App\Services;

use App\Models\ChartOfAccount;
use App\Models\Journal;
use App\Models\JournalDetail;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class AccountingService
{
    /**
     * Create journal entries for a posted transaction.
     * Sales: Debit Kas, Credit Pendapatan
     * Expense: Debit Beban, Credit Kas
     */
    public function createJournal(Transaction $transaction): Journal
    {
        if ($transaction->status !== 'posted') {
            throw new \InvalidArgumentException('Jurnal hanya bisa dibuat untuk transaksi yang sudah diposting.');
        }

        // Check if journal already exists
        if ($transaction->journal) {
            throw new \InvalidArgumentException('Jurnal sudah ada untuk transaksi ini.');
        }

        return DB::transaction(function () use ($transaction) {
            $journal = Journal::create([
                'transaction_id' => $transaction->id,
                'date' => $transaction->date,
                'description' => $transaction->description ?? "Jurnal untuk {$transaction->code}",
            ]);

            if ($transaction->type === 'sale') {
                $this->createSaleJournalEntries($journal, $transaction->total);
            } elseif ($transaction->type === 'expense') {
                $this->createExpenseJournalEntries($journal, $transaction->total);
            }

            // Validate double-entry
            $journal->load('details');
            if (!$journal->isBalanced()) {
                throw new \RuntimeException('Jurnal tidak seimbang! Debit ≠ Kredit.');
            }

            return $journal;
        });
    }

    private function createSaleJournalEntries(Journal $journal, float $total): void
    {
        $kas = ChartOfAccount::where('code', '1-001')->firstOrFail();
        $pendapatan = ChartOfAccount::where('code', '4-001')->firstOrFail();

        // Debit Kas
        JournalDetail::create([
            'journal_id' => $journal->id,
            'account_id' => $kas->id,
            'debit' => $total,
            'credit' => 0,
        ]);

        // Credit Pendapatan
        JournalDetail::create([
            'journal_id' => $journal->id,
            'account_id' => $pendapatan->id,
            'debit' => 0,
            'credit' => $total,
        ]);
    }

    private function createExpenseJournalEntries(Journal $journal, float $total): void
    {
        $beban = ChartOfAccount::where('code', '5-001')->firstOrFail();
        $kas = ChartOfAccount::where('code', '1-001')->firstOrFail();

        // Debit Beban
        JournalDetail::create([
            'journal_id' => $journal->id,
            'account_id' => $beban->id,
            'debit' => $total,
            'credit' => 0,
        ]);

        // Credit Kas
        JournalDetail::create([
            'journal_id' => $journal->id,
            'account_id' => $kas->id,
            'debit' => 0,
            'credit' => $total,
        ]);
    }

    /**
     * Get Profit & Loss report for date range.
     */
    public function getProfitLossReport(?string $startDate = null, ?string $endDate = null): array
    {
        $query = JournalDetail::query()
            ->whereHas('journal.transaction', function ($q) {
                $q->where('status', 'posted');
            });

        if ($startDate) {
            $query->whereHas('journal', fn ($q) => $q->where('date', '>=', $startDate));
        }
        if ($endDate) {
            $query->whereHas('journal', fn ($q) => $q->where('date', '<=', $endDate));
        }

        $details = $query->with('account')->get();

        $revenue = $details->filter(fn ($d) => $d->account->type === 'revenue')->sum('credit')
            - $details->filter(fn ($d) => $d->account->type === 'revenue')->sum('debit');

        $expense = $details->filter(fn ($d) => $d->account->type === 'expense')->sum('debit')
            - $details->filter(fn ($d) => $d->account->type === 'expense')->sum('credit');

        return [
            'revenue' => round($revenue, 2),
            'expense' => round($expense, 2),
            'profit' => round($revenue - $expense, 2),
            'start_date' => $startDate,
            'end_date' => $endDate,
        ];
    }

    /**
     * Get financial summary for dashboard.
     */
    public function getFinancialSummary(): array
    {
        $report = $this->getProfitLossReport();

        return [
            'total_revenue' => $report['revenue'],
            'total_expense' => $report['expense'],
            'profit_loss' => $report['profit'],
        ];
    }
}
