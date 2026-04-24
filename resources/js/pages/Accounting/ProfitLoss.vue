<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import {
    ArrowLeft,
    BarChart3,
    TrendingUp,
    TrendingDown,
    DollarSign,
    Search,
} from 'lucide-vue-next';
import { Card, CardContent, CardHeader, CardTitle, CardDescription } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import type { ProfitLossReport } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Akuntansi', href: '/accounting' },
            { title: 'Laba Rugi', href: '/accounting/profit-loss' },
        ],
    },
});

const props = defineProps<{
    report: ProfitLossReport;
    filters: {
        start_date: string | null;
        end_date: string | null;
    };
}>();

const startDate = ref(props.filters.start_date || '');
const endDate = ref(props.filters.end_date || '');

function applyFilter() {
    router.get('/accounting/profit-loss', {
        start_date: startDate.value || undefined,
        end_date: endDate.value || undefined,
    }, { preserveState: true });
}

function formatCurrency(value: number): string {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
    }).format(value);
}
</script>

<template>
    <Head title="Laporan Laba Rugi" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4 md:p-6">
        <div class="flex items-center gap-4">
            <Button variant="ghost" size="icon" @click="router.visit('/accounting')">
                <ArrowLeft class="h-4 w-4" />
            </Button>
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Laporan Laba Rugi</h1>
                <p class="text-muted-foreground">Income Statement</p>
            </div>
        </div>

        <!-- Filter -->
        <Card class="border-sidebar-border/50">
            <CardContent class="flex flex-col gap-4 p-4 sm:flex-row sm:items-end">
                <div class="space-y-2">
                    <Label for="start_date">Dari Tanggal</Label>
                    <Input id="start_date" v-model="startDate" type="date" />
                </div>
                <div class="space-y-2">
                    <Label for="end_date">Sampai Tanggal</Label>
                    <Input id="end_date" v-model="endDate" type="date" />
                </div>
                <Button @click="applyFilter" class="gap-2">
                    <Search class="h-4 w-4" />
                    Filter
                </Button>
            </CardContent>
        </Card>

        <!-- Report -->
        <div class="mx-auto w-full max-w-2xl">
            <Card class="overflow-hidden border-sidebar-border/50">
                <CardHeader class="bg-gradient-to-r from-indigo-50 to-violet-50 dark:from-indigo-950/30 dark:to-violet-950/30">
                    <CardTitle class="flex items-center gap-2 text-xl">
                        <BarChart3 class="h-6 w-6 text-indigo-500" />
                        Laporan Laba Rugi
                    </CardTitle>
                    <CardDescription>
                        {{ filters.start_date && filters.end_date
                            ? `Periode: ${filters.start_date} s/d ${filters.end_date}`
                            : 'Seluruh periode'
                        }}
                    </CardDescription>
                </CardHeader>
                <CardContent class="space-y-6 p-6">
                    <!-- Revenue -->
                    <div class="space-y-3">
                        <h3 class="flex items-center gap-2 text-sm font-semibold uppercase tracking-wide text-emerald-600 dark:text-emerald-400">
                            <TrendingUp class="h-4 w-4" />
                            Pendapatan
                        </h3>
                        <div class="flex items-center justify-between rounded-lg bg-emerald-50 p-4 dark:bg-emerald-950/20">
                            <span>Total Pendapatan Penjualan</span>
                            <span class="text-xl font-bold text-emerald-600 dark:text-emerald-400">
                                {{ formatCurrency(report.revenue) }}
                            </span>
                        </div>
                    </div>

                    <!-- Expense -->
                    <div class="space-y-3">
                        <h3 class="flex items-center gap-2 text-sm font-semibold uppercase tracking-wide text-rose-600 dark:text-rose-400">
                            <TrendingDown class="h-4 w-4" />
                            Beban
                        </h3>
                        <div class="flex items-center justify-between rounded-lg bg-rose-50 p-4 dark:bg-rose-950/20">
                            <span>Total Beban Operasional</span>
                            <span class="text-xl font-bold text-rose-600 dark:text-rose-400">
                                ({{ formatCurrency(report.expense) }})
                            </span>
                        </div>
                    </div>

                    <!-- Separator -->
                    <div class="border-t-2 border-dashed"></div>

                    <!-- Profit/Loss -->
                    <div class="rounded-xl p-6" :class="report.profit >= 0
                        ? 'bg-gradient-to-br from-emerald-500 to-emerald-600 text-white'
                        : 'bg-gradient-to-br from-rose-500 to-rose-600 text-white'
                    ">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium opacity-80">
                                    {{ report.profit >= 0 ? 'LABA BERSIH' : 'RUGI BERSIH' }}
                                </p>
                                <p class="mt-1 text-3xl font-bold">
                                    {{ formatCurrency(Math.abs(report.profit)) }}
                                </p>
                            </div>
                            <DollarSign class="h-12 w-12 opacity-30" />
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </div>
</template>
