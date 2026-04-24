<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Services\FakeStoreService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductController extends Controller
{
    public function __construct(
        private FakeStoreService $fakeStoreService
    ) {}

    public function index(Request $request)
    {
        $query = Product::query();

        // Search
        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        // Filter category
        if ($category = $request->get('category')) {
            $query->where('category', $category);
        }

        $products = $query->latest()->paginate(12)->withQueryString();
        $categories = Product::distinct()->pluck('category')->filter()->values();

        return Inertia::render('Products/Index', [
            'products' => $products,
            'categories' => $categories,
            'filters' => [
                'search' => $search,
                'category' => $category,
            ],
        ]);
    }

    public function create()
    {
        return Inertia::render('Products/Create');
    }

    public function store(StoreProductRequest $request)
    {
        try {
            Product::create($request->validated());

            return redirect()->route('products.index')
                ->with('toast', ['type' => 'success', 'message' => 'Produk berhasil ditambahkan.']);
        } catch (\Exception $e) {
            return back()->with('toast', ['type' => 'error', 'message' => 'Gagal menambahkan produk.']);
        }
    }

    public function show(Product $product)
    {
        return Inertia::render('Products/Show', [
            'product' => $product,
        ]);
    }

    public function edit(Product $product)
    {
        return Inertia::render('Products/Edit', [
            'product' => $product,
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        try {
            $product->update($request->validated());

            return redirect()->route('products.index')
                ->with('toast', ['type' => 'success', 'message' => 'Produk berhasil diperbarui.']);
        } catch (\Exception $e) {
            return back()->with('toast', ['type' => 'error', 'message' => 'Gagal memperbarui produk.']);
        }
    }

    public function destroy(Product $product)
    {
        try {
            $product->delete();

            return redirect()->route('products.index')
                ->with('toast', ['type' => 'success', 'message' => 'Produk berhasil dihapus.']);
        } catch (\Exception $e) {
            return back()->with('toast', ['type' => 'error', 'message' => 'Gagal menghapus produk.']);
        }
    }

    public function sync()
    {
        try {
            $result = $this->fakeStoreService->syncProducts();

            $message = "Sync selesai! {$result['synced']} produk disinkronkan, {$result['skipped']} sudah terbaru.";

            return back()->with('toast', ['type' => 'success', 'message' => $message]);
        } catch (\Exception $e) {
            return back()->with('toast', ['type' => 'error', 'message' => $e->getMessage()]);
        }
    }
}
