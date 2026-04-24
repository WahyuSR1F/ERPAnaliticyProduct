<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FakeStoreService
{
    private string $baseUrl = 'https://fakestoreapi.com';

    /**
     * Fetch all products from Fake Store API.
     */
    public function fetchProducts(): array
    {
        try {
            $response = Http::timeout(15)
                ->retry(3, 1000)
                ->get("{$this->baseUrl}/products");

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Fake Store API error', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return [];
        } catch (\Exception $e) {
            Log::error('Fake Store API exception', [
                'message' => $e->getMessage(),
            ]);

            throw new \RuntimeException('Gagal menghubungi Fake Store API. Silakan coba lagi.');
        }
    }

    /**
     * Fetch a single product from Fake Store API.
     */
    public function fetchProduct(int $id): ?array
    {
        try {
            $response = Http::timeout(15)
                ->retry(3, 1000)
                ->get("{$this->baseUrl}/products/{$id}");

            if ($response->successful()) {
                return $response->json();
            }

            return null;
        } catch (\Exception $e) {
            Log::error('Fake Store API exception', [
                'message' => $e->getMessage(),
            ]);

            throw new \RuntimeException('Gagal mengambil detail produk dari API.');
        }
    }

    /**
     * Sync products from API to local database.
     * Returns count of synced (new + updated) products.
     */
    public function syncProducts(): array
    {
        $apiProducts = $this->fetchProducts();

        if (empty($apiProducts)) {
            return ['synced' => 0, 'skipped' => 0, 'total' => 0];
        }

        $synced = 0;
        $skipped = 0;

        foreach ($apiProducts as $apiProduct) {
            $existing = Product::where('id_api', $apiProduct['id'])->first();

            if ($existing) {
                // Update only if data changed
                $hasChanges = $existing->name !== $apiProduct['title']
                    || (float) $existing->price !== (float) $apiProduct['price']
                    || $existing->category !== $apiProduct['category']
                    || $existing->image !== $apiProduct['image'];

                if ($hasChanges) {
                    $existing->update([
                        'name' => $apiProduct['title'],
                        'price' => $apiProduct['price'],
                        'category' => $apiProduct['category'],
                        'description' => $apiProduct['description'] ?? null,
                        'image' => $apiProduct['image'],
                    ]);
                    $synced++;
                } else {
                    $skipped++;
                }
            } else {
                Product::create([
                    'id_api' => $apiProduct['id'],
                    'name' => $apiProduct['title'],
                    'price' => $apiProduct['price'],
                    'category' => $apiProduct['category'],
                    'description' => $apiProduct['description'] ?? null,
                    'image' => $apiProduct['image'],
                ]);
                $synced++;
            }
        }

        return [
            'synced' => $synced,
            'skipped' => $skipped,
            'total' => count($apiProducts),
        ];
    }
}
