<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Http\Requests\UpdateTransactionRequest;
use App\Models\Product;
use App\Models\Transaction;
use App\Services\TransactionService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TransactionController extends Controller
{
    public function __construct(
        private TransactionService $transactionService
    ) {}

    public function index(Request $request)
    {
        $query = Transaction::with(['user', 'items.product']);

        if ($type = $request->get('type')) {
            $query->where('type', $type);
        }

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $transactions = $query->latest()->paginate(15)->withQueryString();

        return Inertia::render('Transactions/Index', [
            'transactions' => $transactions,
            'filters' => [
                'type' => $type,
                'status' => $status,
            ],
        ]);
    }

    public function create(Request $request)
    {
        $products = Product::orderBy('name')->get();

        return Inertia::render('Transactions/Create', [
            'products' => $products,
            'type' => $request->get('type', 'sale'),
        ]);
    }

    public function store(StoreTransactionRequest $request)
    {
        try {
            $data = $request->validated();
            $data['user_id'] = auth()->id();

            $items = $data['items'] ?? [];
            unset($data['items']);

            $this->transactionService->createTransaction($data, $items);

            return redirect()->route('transactions.index')
                ->with('toast', ['type' => 'success', 'message' => 'Transaksi berhasil dibuat.']);
        } catch (\Exception $e) {
            return back()->with('toast', ['type' => 'error', 'message' => $e->getMessage()]);
        }
    }

    public function show(Transaction $transaction)
    {
        $transaction->load(['items.product', 'journal.details.account', 'user']);

        return Inertia::render('Transactions/Show', [
            'transaction' => $transaction,
        ]);
    }

    public function edit(Transaction $transaction)
    {
        if ($transaction->isPosted()) {
            return redirect()->route('transactions.show', $transaction)
                ->with('toast', ['type' => 'error', 'message' => 'Transaksi yang sudah diposting tidak bisa diedit.']);
        }

        $transaction->load('items.product');
        $products = Product::orderBy('name')->get();

        return Inertia::render('Transactions/Edit', [
            'transaction' => $transaction,
            'products' => $products,
        ]);
    }

    public function update(UpdateTransactionRequest $request, Transaction $transaction)
    {
        try {
            $data = $request->validated();
            $items = $data['items'] ?? [];
            unset($data['items']);

            $this->transactionService->updateTransaction($transaction, $data, $items);

            return redirect()->route('transactions.index')
                ->with('toast', ['type' => 'success', 'message' => 'Transaksi berhasil diperbarui.']);
        } catch (\Exception $e) {
            return back()->with('toast', ['type' => 'error', 'message' => $e->getMessage()]);
        }
    }

    public function destroy(Transaction $transaction)
    {
        try {
            $this->transactionService->deleteTransaction($transaction);

            return redirect()->route('transactions.index')
                ->with('toast', ['type' => 'success', 'message' => 'Transaksi berhasil dihapus.']);
        } catch (\Exception $e) {
            return back()->with('toast', ['type' => 'error', 'message' => $e->getMessage()]);
        }
    }

    public function post(Transaction $transaction)
    {
        try {
            $this->transactionService->postTransaction($transaction);

            return redirect()->route('transactions.show', $transaction)
                ->with('toast', ['type' => 'success', 'message' => 'Transaksi berhasil diposting dan jurnal telah dibuat.']);
        } catch (\Exception $e) {
            return back()->with('toast', ['type' => 'error', 'message' => $e->getMessage()]);
        }
    }
}
