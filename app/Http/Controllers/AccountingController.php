<?php

namespace App\Http\Controllers;

use App\Models\ChartOfAccount;
use App\Models\Journal;
use App\Services\AccountingService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AccountingController extends Controller
{
    public function __construct(
        private AccountingService $accountingService
    ) {}

    public function index()
    {
        $accounts = ChartOfAccount::all()->map(fn ($acc) => [
            'id' => $acc->id,
            'code' => $acc->code,
            'name' => $acc->name,
            'type' => $acc->type,
            'balance' => $acc->getBalance(),
        ]);

        $journals = Journal::with(['details.account', 'transaction'])
            ->latest()
            ->paginate(15);

        return Inertia::render('Accounting/Index', [
            'accounts' => $accounts,
            'journals' => $journals,
        ]);
    }

    public function profitLoss(Request $request)
    {
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $report = $this->accountingService->getProfitLossReport($startDate, $endDate);

        return Inertia::render('Accounting/ProfitLoss', [
            'report' => $report,
            'filters' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
        ]);
    }
}
