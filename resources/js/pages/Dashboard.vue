<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';
import {
    Chart as ChartJS,
    CategoryScale,
    LinearScale,
    PointElement,
    LineElement,
    BarElement,
    Title,
    Tooltip,
    Legend,
    Filler,
    ArcElement,
} from 'chart.js';
import { Line, Bar } from 'vue-chartjs';
import {
    ArrowDownRight,
    ArrowUpRight,
    DollarSign,
    Package,
    TrendingDown,
    TrendingUp,
    Activity,
    Award,
    AlertTriangle,
    ShoppingCart,
} from 'lucide-vue-next';
import { Card, CardContent, CardHeader, CardTitle, CardDescription } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { dashboard } from '@/routes';
import type {
    FinancialSummary,
    SalesChartData,
    RevenueExpenseChart,
    TopProduct,
    SpkRanking,
    SpkRecommendation,
} from '@/types';

ChartJS.register(
    CategoryScale,
    LinearScale,
    PointElement,
    LineElement,
    BarElement,
    Title,
    Tooltip,
    Legend,
    Filler,
    ArcElement,
);

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: '/dashboard',
            },
        ],
    },
});

const props = defineProps<{
    financial: FinancialSummary;
    totalProducts: number;
    salesChart: SalesChartData[];
    revenueVsExpense: RevenueExpenseChart[];
    recentTransactions: Array<{
        id: number;
        code: string;
        type: string;
        date: string;
        total: number;
        status: string;
        user: string;
    }>;
    recentProducts: Array<{
        id: number;
        name: string;
        price: number;
        category: string;
        image: string;
    }>;
    topProducts: TopProduct[];
    lowPerformance: TopProduct[];
    spkInsight: {
        top5: SpkRanking[];
        worst: SpkRanking[];
        recommendations: SpkRecommendation[];
    };
}>();

function formatCurrency(value: number): string {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(value);
}

const salesChartData = computed(() => ({
    labels: props.salesChart.map((d) => d.date),
    datasets: [
        {
            label: 'Penjualan',
            data: props.salesChart.map((d) => d.total),
            borderColor: 'rgb(99, 102, 241)',
            backgroundColor: 'rgba(99, 102, 241, 0.1)',
            tension: 0.4,
            fill: true,
            pointBackgroundColor: 'rgb(99, 102, 241)',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 4,
        },
    ],
}));

const salesChartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { display: false },
        tooltip: {
            callbacks: {
                label: (ctx: any) => formatCurrency(ctx.raw),
            },
        },
    },
    scales: {
        y: {
            beginAtZero: true,
            grid: { color: 'rgba(0,0,0,0.05)' },
            ticks: {
                callback: (v: any) => formatCurrency(v),
            },
        },
        x: {
            grid: { display: false },
        },
    },
};

const revenueExpenseData = computed(() => ({
    labels: props.revenueVsExpense.map((d) => d.month),
    datasets: [
        {
            label: 'Pemasukan',
            data: props.revenueVsExpense.map((d) => d.revenue),
            backgroundColor: 'rgba(34, 197, 94, 0.8)',
            borderColor: 'rgb(34, 197, 94)',
            borderWidth: 2,
            borderRadius: 8,
        },
        {
            label: 'Pengeluaran',
            data: props.revenueVsExpense.map((d) => d.expense),
            backgroundColor: 'rgba(239, 68, 68, 0.8)',
            borderColor: 'rgb(239, 68, 68)',
            borderWidth: 2,
            borderRadius: 8,
        },
    ],
}));

const revenueExpenseOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { position: 'top' as const },
        tooltip: {
            callbacks: {
                label: (ctx: any) => `${ctx.dataset.label}: ${formatCurrency(ctx.raw)}`,
            },
        },
    },
    scales: {
        y: {
            beginAtZero: true,
            grid: { color: 'rgba(0,0,0,0.05)' },
            ticks: {
                callback: (v: any) => formatCurrency(v),
            },
        },
        x: {
            grid: { display: false },
        },
    },
};

const profitStatus = computed(() => {
    if (props.financial.profit_loss > 0) return 'profit';
    if (props.financial.profit_loss < 0) return 'loss';
    return 'neutral';
});
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4 md:p-6">
        <!-- Financial Summary Cards -->
        <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
            <!-- Total Revenue -->
            <Card class="relative overflow-hidden border-0 bg-gradient-to-br from-emerald-500 to-emerald-600 text-white shadow-lg shadow-emerald-500/20">
                <CardHeader class="flex flex-row items-center justify-between pb-2">
                    <CardTitle class="text-sm font-medium text-emerald-100">Total Pemasukan</CardTitle>
                    <div class="rounded-full bg-white/20 p-2">
                        <TrendingUp class="h-4 w-4" />
                    </div>
                </CardHeader>
                <CardContent>
                    <div class="text-2xl font-bold">{{ formatCurrency(financial.total_revenue) }}</div>
                    <p class="mt-1 text-xs text-emerald-100">
                        <ArrowUpRight class="mr-1 inline h-3 w-3" />
                        Dari transaksi penjualan
                    </p>
                </CardContent>
                <div class="absolute -bottom-4 -right-4 h-24 w-24 rounded-full bg-white/10"></div>
            </Card>

            <!-- Total Expense -->
            <Card class="relative overflow-hidden border-0 bg-gradient-to-br from-rose-500 to-rose-600 text-white shadow-lg shadow-rose-500/20">
                <CardHeader class="flex flex-row items-center justify-between pb-2">
                    <CardTitle class="text-sm font-medium text-rose-100">Total Pengeluaran</CardTitle>
                    <div class="rounded-full bg-white/20 p-2">
                        <TrendingDown class="h-4 w-4" />
                    </div>
                </CardHeader>
                <CardContent>
                    <div class="text-2xl font-bold">{{ formatCurrency(financial.total_expense) }}</div>
                    <p class="mt-1 text-xs text-rose-100">
                        <ArrowDownRight class="mr-1 inline h-3 w-3" />
                        Dari transaksi pengeluaran
                    </p>
                </CardContent>
                <div class="absolute -bottom-4 -right-4 h-24 w-24 rounded-full bg-white/10"></div>
            </Card>

            <!-- Profit/Loss -->
            <Card class="relative overflow-hidden border-0 shadow-lg" :class="{
                'bg-gradient-to-br from-indigo-500 to-indigo-600 text-white shadow-indigo-500/20': profitStatus === 'profit',
                'bg-gradient-to-br from-amber-500 to-amber-600 text-white shadow-amber-500/20': profitStatus === 'loss',
                'bg-gradient-to-br from-gray-500 to-gray-600 text-white shadow-gray-500/20': profitStatus === 'neutral',
            }">
                <CardHeader class="flex flex-row items-center justify-between pb-2">
                    <CardTitle class="text-sm font-medium opacity-80">Laba / Rugi</CardTitle>
                    <div class="rounded-full bg-white/20 p-2">
                        <DollarSign class="h-4 w-4" />
                    </div>
                </CardHeader>
                <CardContent>
                    <div class="text-2xl font-bold">{{ formatCurrency(financial.profit_loss) }}</div>
                    <p class="mt-1 text-xs opacity-80">
                        {{ profitStatus === 'profit' ? '📈 Bisnis menguntungkan' : profitStatus === 'loss' ? '📉 Perlu evaluasi' : '⚖️ Impas' }}
                    </p>
                </CardContent>
                <div class="absolute -bottom-4 -right-4 h-24 w-24 rounded-full bg-white/10"></div>
            </Card>

            <!-- Total Products -->
            <Card class="relative overflow-hidden border-0 bg-gradient-to-br from-violet-500 to-violet-600 text-white shadow-lg shadow-violet-500/20">
                <CardHeader class="flex flex-row items-center justify-between pb-2">
                    <CardTitle class="text-sm font-medium text-violet-100">Total Produk</CardTitle>
                    <div class="rounded-full bg-white/20 p-2">
                        <Package class="h-4 w-4" />
                    </div>
                </CardHeader>
                <CardContent>
                    <div class="text-2xl font-bold">{{ totalProducts }}</div>
                    <p class="mt-1 text-xs text-violet-100">
                        Produk terdaftar
                    </p>
                </CardContent>
                <div class="absolute -bottom-4 -right-4 h-24 w-24 rounded-full bg-white/10"></div>
            </Card>
        </div>

        <!-- Charts Row -->
        <div class="grid gap-4 lg:grid-cols-2">
            <!-- Sales Chart -->
            <Card class="border-sidebar-border/50">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <Activity class="h-5 w-5 text-indigo-500" />
                        Grafik Penjualan (30 Hari)
                    </CardTitle>
                    <CardDescription>Trend penjualan harian</CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="h-[300px]">
                        <Line
                            v-if="salesChart.length > 0"
                            :data="salesChartData"
                            :options="salesChartOptions"
                        />
                        <div v-else class="flex h-full items-center justify-center text-muted-foreground">
                            <p>Belum ada data penjualan</p>
                        </div>
                    </div>
                </CardContent>
            </Card>

            <!-- Revenue vs Expense Chart -->
            <Card class="border-sidebar-border/50">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <Activity class="h-5 w-5 text-emerald-500" />
                        Pemasukan vs Pengeluaran
                    </CardTitle>
                    <CardDescription>Perbandingan 6 bulan terakhir</CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="h-[300px]">
                        <Bar
                            v-if="revenueVsExpense.length > 0"
                            :data="revenueExpenseData"
                            :options="revenueExpenseOptions"
                        />
                        <div v-else class="flex h-full items-center justify-center text-muted-foreground">
                            <p>Belum ada data</p>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>

        <!-- Top Products & Low Performance -->
        <div class="grid gap-4 lg:grid-cols-2">
            <!-- Top 5 Products -->
            <Card class="border-sidebar-border/50">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <Award class="h-5 w-5 text-amber-500" />
                        Top 5 Produk Terlaris
                    </CardTitle>
                </CardHeader>
                <CardContent class="space-y-3">
                    <div
                        v-for="(product, index) in topProducts"
                        :key="product.id"
                        class="flex items-center gap-3 rounded-lg border border-sidebar-border/50 p-3 transition-all hover:bg-accent/50"
                    >
                        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full font-bold text-white" :class="[
                            index === 0 ? 'bg-amber-500' : index === 1 ? 'bg-gray-400' : index === 2 ? 'bg-amber-700' : 'bg-muted text-muted-foreground'
                        ]">
                            {{ index + 1 }}
                        </div>
                        <img
                            v-if="product.image"
                            :src="product.image"
                            :alt="product.name"
                            class="h-10 w-10 shrink-0 rounded-lg object-cover"
                            referrerpolicy="no-referrer"
                            @error="$event.target.src='https://placehold.co/400x400/e2e8f0/475569?text=Image+Err'"
                        />
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium">{{ product.name }}</p>
                            <p class="text-xs text-muted-foreground">{{ product.total_qty }} terjual</p>
                        </div>
                        <p class="text-sm font-semibold text-emerald-600 dark:text-emerald-400">
                            {{ formatCurrency(product.total_revenue) }}
                        </p>
                    </div>
                    <div v-if="topProducts.length === 0" class="py-8 text-center text-muted-foreground">
                        Belum ada data penjualan
                    </div>
                </CardContent>
            </Card>

            <!-- Low Performance Products -->
            <Card class="border-sidebar-border/50">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <AlertTriangle class="h-5 w-5 text-rose-500" />
                        Produk Performa Rendah
                    </CardTitle>
                </CardHeader>
                <CardContent class="space-y-3">
                    <div
                        v-for="product in lowPerformance"
                        :key="product.id"
                        class="flex items-center gap-3 rounded-lg border border-rose-200 bg-rose-50 p-3 dark:border-rose-900/30 dark:bg-rose-950/20"
                    >
                        <img
                            v-if="product.image"
                            :src="product.image"
                            :alt="product.name"
                            class="h-10 w-10 shrink-0 rounded-lg object-cover"
                            referrerpolicy="no-referrer"
                            @error="$event.target.src='https://placehold.co/400x400/e2e8f0/475569?text=Image+Err'"
                        />
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium">{{ product.name }}</p>
                            <p class="text-xs text-muted-foreground">{{ product.total_qty }} terjual</p>
                        </div>
                        <Badge variant="destructive" class="shrink-0">Rendah</Badge>
                    </div>
                    <div v-if="lowPerformance.length === 0" class="py-8 text-center text-muted-foreground">
                        Belum ada data
                    </div>
                </CardContent>
            </Card>
        </div>

        <!-- Activity & SPK Insights Row -->
        <div class="grid gap-4 lg:grid-cols-2">
            <!-- Recent Transactions -->
            <Card class="border-sidebar-border/50">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <ShoppingCart class="h-5 w-5 text-blue-500" />
                        Transaksi Terbaru
                    </CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="space-y-3">
                        <div
                            v-for="tx in recentTransactions"
                            :key="tx.id"
                            class="flex items-center justify-between rounded-lg border border-sidebar-border/50 p-3"
                        >
                            <div>
                                <p class="text-sm font-medium">{{ tx.code }}</p>
                                <p class="text-xs text-muted-foreground">{{ tx.date }} · {{ tx.user }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-semibold" :class="tx.type === 'sale' ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400'">
                                    {{ tx.type === 'sale' ? '+' : '-' }}{{ formatCurrency(tx.total) }}
                                </p>
                                <Badge :variant="tx.status === 'posted' ? 'default' : 'secondary'" class="mt-1">
                                    {{ tx.status }}
                                </Badge>
                            </div>
                        </div>
                    </div>
                    <div v-if="recentTransactions.length === 0" class="py-8 text-center text-muted-foreground">
                        Belum ada transaksi
                    </div>
                </CardContent>
            </Card>

            <!-- SPK Insights -->
            <Card class="border-sidebar-border/50">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        <Award class="h-5 w-5 text-indigo-500" />
                        Insight SPK
                    </CardTitle>
                    <CardDescription>Rekomendasi berdasarkan analisis performa</CardDescription>
                </CardHeader>
                <CardContent class="space-y-3">
                    <div
                        v-for="(rec, index) in spkInsight.recommendations"
                        :key="index"
                        class="rounded-lg border p-3"
                        :class="rec.type === 'success' ? 'border-emerald-200 bg-emerald-50 dark:border-emerald-900/30 dark:bg-emerald-950/20' : 'border-amber-200 bg-amber-50 dark:border-amber-900/30 dark:bg-amber-950/20'"
                    >
                        <div class="flex items-start gap-2">
                            <Award v-if="rec.type === 'success'" class="mt-0.5 h-4 w-4 shrink-0 text-emerald-600" />
                            <AlertTriangle v-else class="mt-0.5 h-4 w-4 shrink-0 text-amber-600" />
                            <div>
                                <p class="text-sm font-medium">{{ rec.product }}</p>
                                <p class="mt-1 text-xs text-muted-foreground">{{ rec.message }}</p>
                            </div>
                        </div>
                    </div>
                    <div v-if="spkInsight.recommendations.length === 0" class="py-8 text-center text-muted-foreground">
                        Belum ada data untuk analisis SPK
                    </div>
                </CardContent>
            </Card>
        </div>

        <!-- Recent Products -->
        <Card class="border-sidebar-border/50">
            <CardHeader>
                <CardTitle class="flex items-center gap-2">
                    <Package class="h-5 w-5 text-violet-500" />
                    Produk Terbaru
                </CardTitle>
            </CardHeader>
            <CardContent>
                <div class="grid gap-4 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5">
                    <div
                        v-for="product in recentProducts"
                        :key="product.id"
                        class="group overflow-hidden rounded-xl border border-sidebar-border/50 transition-all hover:shadow-lg"
                    >
                        <div class="aspect-square overflow-hidden bg-muted">
                            <img
                                v-if="product.image"
                                :src="product.image"
                                :alt="product.name"
                                class="h-full w-full object-cover transition-transform group-hover:scale-110"
                                referrerpolicy="no-referrer"
                                @error="$event.target.src='https://placehold.co/400x400/e2e8f0/475569?text=Image+Err'"
                            />
                            <div v-else class="flex h-full items-center justify-center">
                                <Package class="h-8 w-8 text-muted-foreground" />
                            </div>
                        </div>
                        <div class="p-3">
                            <p class="truncate text-sm font-medium">{{ product.name }}</p>
                            <p class="mt-1 text-sm font-semibold text-indigo-600 dark:text-indigo-400">
                                {{ formatCurrency(product.price) }}
                            </p>
                            <Badge variant="secondary" class="mt-2">{{ product.category }}</Badge>
                        </div>
                    </div>
                </div>
                <div v-if="recentProducts.length === 0" class="py-8 text-center text-muted-foreground">
                    Belum ada produk. Sync dari API untuk memulai.
                </div>
            </CardContent>
        </Card>
    </div>
</template>
