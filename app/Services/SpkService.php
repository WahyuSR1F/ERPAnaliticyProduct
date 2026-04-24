<?php

namespace App\Services;

use App\Models\Product;
use App\Models\TransactionItem;
use Illuminate\Support\Facades\DB;

class SpkService
{
    /**
     * Calculate SPK scores for all products.
     *
     * Score = (0.5 × QTY_norm) + (0.3 × Revenue_norm) + (0.2 × Frequency_norm)
     */
    public function calculateRankings(): array
    {
        // Get product sales metrics from posted transactions only
        $metrics = TransactionItem::query()
            ->select(
                'product_id',
                DB::raw('SUM(qty) as total_qty'),
                DB::raw('SUM(subtotal) as total_revenue'),
                DB::raw('COUNT(DISTINCT transaction_id) as frequency')
            )
            ->whereHas('transaction', fn ($q) => $q->where('status', 'posted')->where('type', 'sale'))
            ->groupBy('product_id')
            ->get();

        if ($metrics->isEmpty()) {
            return [
                'rankings' => [],
                'top5' => [],
                'worst' => [],
                'recommendations' => [],
            ];
        }

        $maxQty = $metrics->max('total_qty') ?: 1;
        $maxRevenue = $metrics->max('total_revenue') ?: 1;
        $maxFrequency = $metrics->max('frequency') ?: 1;

        $rankings = $metrics->map(function ($m) use ($maxQty, $maxRevenue, $maxFrequency) {
            $product = Product::find($m->product_id);

            if (!$product) {
                return null;
            }

            $qtyNorm = $m->total_qty / $maxQty;
            $revenueNorm = $m->total_revenue / $maxRevenue;
            $freqNorm = $m->frequency / $maxFrequency;

            $score = round((0.5 * $qtyNorm) + (0.3 * $revenueNorm) + (0.2 * $freqNorm), 4);

            return [
                'product_id' => $product->id,
                'product_name' => $product->name,
                'category' => $product->category,
                'image' => $product->image,
                'total_qty' => (int) $m->total_qty,
                'total_revenue' => round($m->total_revenue, 2),
                'frequency' => (int) $m->frequency,
                'qty_norm' => round($qtyNorm, 4),
                'revenue_norm' => round($revenueNorm, 4),
                'freq_norm' => round($freqNorm, 4),
                'score' => $score,
            ];
        })->filter()->sortByDesc('score')->values()->all();

        // Re-index rankings with rank number
        foreach ($rankings as $index => &$ranking) {
            $ranking['rank'] = $index + 1;
        }

        $top5 = array_slice($rankings, 0, 5);
        $worst = array_slice($rankings, -3);

        $recommendations = $this->generateRecommendations($top5, $worst);

        return [
            'rankings' => $rankings,
            'top5' => $top5,
            'worst' => $worst,
            'recommendations' => $recommendations,
        ];
    }

    private function generateRecommendations(array $top5, array $worst): array
    {
        $recs = [];

        foreach ($top5 as $product) {
            $recs[] = [
                'type' => 'success',
                'product' => $product['product_name'],
                'message' => "Produk terlaris dengan score {$product['score']}. Pertahankan stok dan promosi.",
            ];
        }

        foreach ($worst as $product) {
            $recs[] = [
                'type' => 'warning',
                'product' => $product['product_name'],
                'message' => "Performa rendah (score: {$product['score']}). Pertimbangkan diskon atau evaluasi ulang.",
            ];
        }

        return $recs;
    }
}
