<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import {
    Trophy,
    Award,
    AlertTriangle,
    TrendingUp,
    BarChart3,
    Star,
    Target,
} from 'lucide-vue-next';
import { Card, CardContent, CardHeader, CardTitle, CardDescription } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import type { SpkRanking, SpkRecommendation } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'SPK', href: '/spk' },
        ],
    },
});

const props = defineProps<{
    rankings: SpkRanking[];
    top5: SpkRanking[];
    worst: SpkRanking[];
    recommendations: SpkRecommendation[];
}>();

function formatCurrency(value: number): string {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
    }).format(value);
}

function getScoreColor(score: number): string {
    if (score >= 0.7) return 'text-emerald-600 dark:text-emerald-400';
    if (score >= 0.4) return 'text-amber-600 dark:text-amber-400';
    return 'text-rose-600 dark:text-rose-400';
}

function getScoreBg(score: number): string {
    if (score >= 0.7) return 'bg-emerald-500';
    if (score >= 0.4) return 'bg-amber-500';
    return 'bg-rose-500';
}
</script>

<template>
    <Head title="Sistem Pendukung Keputusan" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4 md:p-6">
        <div>
            <h1 class="text-2xl font-bold tracking-tight">Sistem Pendukung Keputusan (SPK)</h1>
            <p class="text-muted-foreground">Analisis performa produk menggunakan metode Simple Scoring & Ranking</p>
        </div>

        <!-- Method Info -->
        <Card class="border-sidebar-border/50 bg-gradient-to-r from-indigo-50 to-violet-50 dark:from-indigo-950/20 dark:to-violet-950/20">
            <CardContent class="p-4">
                <div class="flex items-start gap-3">
                    <Target class="mt-0.5 h-5 w-5 shrink-0 text-indigo-500" />
                    <div>
                        <p class="font-medium">Rumus SPK</p>
                        <p class="mt-1 font-mono text-sm text-muted-foreground">
                            Score = (0.5 × QTY_norm) + (0.3 × Revenue_norm) + (0.2 × Frequency_norm)
                        </p>
                        <p class="mt-1 text-xs text-muted-foreground">Normalisasi: nilai / nilai_maksimum</p>
                    </div>
                </div>
            </CardContent>
        </Card>

        <!-- Top & Worst -->
        <div class="grid gap-4 lg:grid-cols-2">
            <!-- Top 5 -->
            <Card class="border-sidebar-border/50">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <Trophy class="h-5 w-5 text-amber-500" />
                        Top 5 Produk Terbaik
                    </CardTitle>
                </CardHeader>
                <CardContent class="space-y-3">
                    <div
                        v-for="(product, index) in top5"
                        :key="product.product_id"
                        class="flex items-center gap-3 rounded-xl border border-emerald-200 bg-gradient-to-r from-emerald-50 to-transparent p-4 dark:border-emerald-900/30 dark:from-emerald-950/20"
                    >
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-lg font-bold text-white" :class="[
                            index === 0 ? 'bg-amber-500 shadow-lg shadow-amber-500/30' : index === 1 ? 'bg-gray-400' : index === 2 ? 'bg-amber-700' : 'bg-indigo-500'
                        ]">
                            {{ index + 1 }}
                        </div>
                        <img
                            v-if="product.image"
                            :src="product.image"
                            :alt="product.product_name"
                            class="h-12 w-12 shrink-0 rounded-lg object-cover"
                            referrerpolicy="no-referrer"
                            @error="$event.target.src='https://placehold.co/400x400/e2e8f0/475569?text=Image+Err'"
                        />
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold">{{ product.product_name }}</p>
                            <p class="text-xs text-muted-foreground">
                                {{ product.total_qty }} terjual · {{ product.frequency }}× transaksi
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-lg font-bold text-emerald-600 dark:text-emerald-400">
                                {{ product.score }}
                            </p>
                            <p class="text-xs text-muted-foreground">Score</p>
                        </div>
                    </div>
                    <div v-if="top5.length === 0" class="py-8 text-center text-muted-foreground">
                        Belum ada data SPK
                    </div>
                </CardContent>
            </Card>

            <!-- Worst -->
            <Card class="border-sidebar-border/50">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <AlertTriangle class="h-5 w-5 text-rose-500" />
                        Produk Perlu Evaluasi
                    </CardTitle>
                </CardHeader>
                <CardContent class="space-y-3">
                    <div
                        v-for="product in worst"
                        :key="product.product_id"
                        class="flex items-center gap-3 rounded-xl border border-rose-200 bg-gradient-to-r from-rose-50 to-transparent p-4 dark:border-rose-900/30 dark:from-rose-950/20"
                    >
                        <img
                            v-if="product.image"
                            :src="product.image"
                            :alt="product.product_name"
                            class="h-12 w-12 shrink-0 rounded-lg object-cover"
                            referrerpolicy="no-referrer"
                            @error="$event.target.src='https://placehold.co/400x400/e2e8f0/475569?text=Image+Err'"
                        />
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold">{{ product.product_name }}</p>
                            <p class="text-xs text-muted-foreground">
                                {{ product.total_qty }} terjual · {{ formatCurrency(product.total_revenue) }}
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-lg font-bold text-rose-600 dark:text-rose-400">
                                {{ product.score }}
                            </p>
                            <Badge variant="destructive" class="mt-1">Evaluasi</Badge>
                        </div>
                    </div>
                    <div v-if="worst.length === 0" class="py-8 text-center text-muted-foreground">
                        Belum ada data
                    </div>
                </CardContent>
            </Card>
        </div>

        <!-- Recommendations -->
        <Card class="border-sidebar-border/50">
            <CardHeader>
                <CardTitle class="flex items-center gap-2">
                    <Star class="h-5 w-5 text-amber-500" />
                    Rekomendasi Bisnis
                </CardTitle>
                <CardDescription>Insight dan saran berdasarkan analisis SPK</CardDescription>
            </CardHeader>
            <CardContent>
                <div class="grid gap-4 md:grid-cols-2">
                    <div
                        v-for="(rec, index) in recommendations"
                        :key="index"
                        class="rounded-lg border p-4"
                        :class="rec.type === 'success'
                            ? 'border-emerald-200 bg-emerald-50/50 dark:border-emerald-900/30 dark:bg-emerald-950/10'
                            : 'border-amber-200 bg-amber-50/50 dark:border-amber-900/30 dark:bg-amber-950/10'
                        "
                    >
                        <div class="flex items-start gap-3">
                            <Award v-if="rec.type === 'success'" class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" />
                            <AlertTriangle v-else class="mt-0.5 h-5 w-5 shrink-0 text-amber-600" />
                            <div>
                                <p class="font-medium">{{ rec.product }}</p>
                                <p class="mt-1 text-sm text-muted-foreground">{{ rec.message }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div v-if="recommendations.length === 0" class="py-8 text-center text-muted-foreground">
                    Belum ada rekomendasi. Buat transaksi penjualan untuk mendapatkan insight.
                </div>
            </CardContent>
        </Card>

        <!-- Full Ranking Table -->
        <Card class="border-sidebar-border/50">
            <CardHeader>
                <CardTitle class="flex items-center gap-2">
                    <BarChart3 class="h-5 w-5 text-indigo-500" />
                    Tabel Ranking Lengkap
                </CardTitle>
                <CardDescription>Ranking seluruh produk berdasarkan metode SPK</CardDescription>
            </CardHeader>
            <CardContent>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b bg-muted/50">
                                <th class="px-4 py-3 text-center font-medium">Rank</th>
                                <th class="px-4 py-3 text-left font-medium">Produk</th>
                                <th class="px-4 py-3 text-center font-medium">Kategori</th>
                                <th class="px-4 py-3 text-right font-medium">Qty</th>
                                <th class="px-4 py-3 text-right font-medium">Revenue</th>
                                <th class="px-4 py-3 text-center font-medium">Freq</th>
                                <th class="px-4 py-3 text-right font-medium">QTY Norm</th>
                                <th class="px-4 py-3 text-right font-medium">Rev Norm</th>
                                <th class="px-4 py-3 text-right font-medium">Freq Norm</th>
                                <th class="px-4 py-3 text-right font-medium">Score</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="product in rankings"
                                :key="product.product_id"
                                class="border-b transition-colors hover:bg-muted/30"
                                :class="{
                                    'bg-emerald-50/50 dark:bg-emerald-950/10': product.rank <= 3,
                                    'bg-rose-50/50 dark:bg-rose-950/10': worst.some(w => w.product_id === product.product_id),
                                }"
                            >
                                <td class="px-4 py-3 text-center">
                                    <span class="inline-flex h-7 w-7 items-center justify-center rounded-full text-xs font-bold text-white" :class="[
                                        product.rank === 1 ? 'bg-amber-500' :
                                        product.rank === 2 ? 'bg-gray-400' :
                                        product.rank === 3 ? 'bg-amber-700' :
                                        'bg-muted text-muted-foreground'
                                    ]">
                                        {{ product.rank }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <img
                                            v-if="product.image"
                                            :src="product.image"
                                            class="h-8 w-8 rounded object-cover"
                                            referrerpolicy="no-referrer"
                                            @error="$event.target.src='https://placehold.co/400x400/e2e8f0/475569?text=Image+Err'"
                                        />
                                        <span class="max-w-[200px] truncate font-medium">{{ product.product_name }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <Badge variant="secondary">{{ product.category || '-' }}</Badge>
                                </td>
                                <td class="px-4 py-3 text-right">{{ product.total_qty }}</td>
                                <td class="px-4 py-3 text-right">{{ formatCurrency(product.total_revenue) }}</td>
                                <td class="px-4 py-3 text-center">{{ product.frequency }}</td>
                                <td class="px-4 py-3 text-right font-mono text-xs">{{ product.qty_norm }}</td>
                                <td class="px-4 py-3 text-right font-mono text-xs">{{ product.revenue_norm }}</td>
                                <td class="px-4 py-3 text-right font-mono text-xs">{{ product.freq_norm }}</td>
                                <td class="px-4 py-3 text-right">
                                    <span class="text-sm font-bold" :class="getScoreColor(product.score)">
                                        {{ product.score }}
                                    </span>
                                    <div class="mt-1 h-1.5 w-16 overflow-hidden rounded-full bg-muted">
                                        <div class="h-full rounded-full transition-all" :class="getScoreBg(product.score)" :style="{ width: `${product.score * 100}%` }"></div>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div v-if="rankings.length === 0" class="py-12 text-center text-muted-foreground">
                    <BarChart3 class="mx-auto mb-3 h-12 w-12" />
                    <p class="font-medium">Belum ada data untuk analisis</p>
                    <p class="text-sm">Buat transaksi penjualan yang sudah diposting untuk melihat ranking SPK.</p>
                </div>
            </CardContent>
        </Card>
    </div>
</template>
