<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChartOfAccount extends Model
{
    protected $fillable = [
        'code',
        'name',
        'type',
    ];

    public function journalDetails(): HasMany
    {
        return $this->hasMany(JournalDetail::class, 'account_id');
    }

    public function getBalance(): float
    {
        $details = $this->journalDetails()
            ->whereHas('journal.transaction', fn ($q) => $q->where('status', 'posted'))
            ->get();

        $totalDebit = $details->sum('debit');
        $totalCredit = $details->sum('credit');

        // Assets have debit-normal balance, Revenue/Expense calculated differently
        return match ($this->type) {
            'asset' => $totalDebit - $totalCredit,
            'revenue' => $totalCredit - $totalDebit,
            'expense' => $totalDebit - $totalCredit,
            default => 0,
        };
    }
}
