<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Services\AccountingService;
use App\Services\SpkService;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function __construct(
        private AccountingService $accountingService,
        private SpkService $spkService,
    ) {}

    public function index()
    {
        // Financial Summary
        $financial = $this->accountingService->getFinancialSummary();

        // Product Statistics
        $totalProducts = Product::count();

        // Sales chart data (last 30 days)
        $salesChart = Transaction::query()
            ->where('status', 'posted')
            ->where('type', 'sale')
            ->where('date', '>=', now()->subDays(30))
            ->select(
                DB::raw("strftime('%Y-%m-%d', date) as period"),
                DB::raw('SUM(total) as total')
            )
            ->groupBy('period')
            ->orderBy('period')
            ->get()
            ->map(fn ($item) => [
                'date' => $item->period,
                'total' => round((float) $item->total, 2),
            ]);

        // Revenue vs Expense chart (last 6 months)
        $revenueVsExpense = Transaction::query()
            ->where('status', 'posted')
            ->where('date', '>=', now()->subMonths(6))
            ->select(
                DB::raw("strftime('%Y-%m', date) as month"),
                'type',
                DB::raw('SUM(total) as total')
            )
            ->groupBy('month', 'type')
            ->orderBy('month')
            ->get()
            ->groupBy('month')
            ->map(fn ($group, $month) => [
                'month' => $month,
                'revenue' => round((float) ($group->firstWhere('type', 'sale')?->total ?? 0), 2),
                'expense' => round((float) ($group->firstWhere('type', 'expense')?->total ?? 0), 2),
            ])
            ->values();

        // Recent Transactions
        $recentTransactions = Transaction::with('user')
            ->latest()
            ->take(5)
            ->get()
            ->map(fn ($t) => [
                'id' => $t->id,
                'code' => $t->code,
                'type' => $t->type,
                'date' => $t->date->format('Y-m-d'),
                'total' => round((float) $t->total, 2),
                'status' => $t->status,
                'user' => $t->user->name,
            ]);

        // Recent Products
        $recentProducts = Product::latest()->take(5)->get();

        // Top 5 products (by qty sold)
        $topProducts = DB::table('transaction_items')
            ->join('products', 'transaction_items.product_id', '=', 'products.id')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->where('transactions.status', 'posted')
            ->where('transactions.type', 'sale')
            ->select(
                'products.id',
                'products.name',
                'products.image',
                DB::raw('SUM(transaction_items.qty) as total_qty'),
                DB::raw('SUM(transaction_items.subtotal) as total_revenue')
            )
            ->groupBy('products.id', 'products.name', 'products.image')
            ->orderByDesc('total_qty')
            ->take(5)
            ->get();

        // Low performance products
        $lowPerformance = DB::table('transaction_items')
            ->join('products', 'transaction_items.product_id', '=', 'products.id')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->where('transactions.status', 'posted')
            ->where('transactions.type', 'sale')
            ->select(
                'products.id',
                'products.name',
                'products.image',
                DB::raw('SUM(transaction_items.qty) as total_qty'),
                DB::raw('SUM(transaction_items.subtotal) as total_revenue')
            )
            ->groupBy('products.id', 'products.name', 'products.image')
            ->orderBy('total_qty')
            ->take(3)
            ->get();

        // SPK Insight
        $spkData = $this->spkService->calculateRankings();

        return Inertia::render('Dashboard', [
            'financial' => $financial,
            'totalProducts' => $totalProducts,
            'salesChart' => $salesChart,
            'revenueVsExpense' => $revenueVsExpense,
            'recentTransactions' => $recentTransactions,
            'recentProducts' => $recentProducts,
            'topProducts' => $topProducts,
            'lowPerformance' => $lowPerformance,
            'spkInsight' => [
                'top5' => $spkData['top5'],
                'worst' => $spkData['worst'],
                'recommendations' => $spkData['recommendations'],
            ],
        ]);
    }
}
