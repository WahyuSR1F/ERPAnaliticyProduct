<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Calculator, BookOpen, BarChart3 } from 'lucide-vue-next';
import { Card, CardContent, CardHeader, CardTitle, CardDescription } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import type { ChartOfAccount, PaginatedData, Journal } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Akuntansi', href: '/accounting' },
        ],
    },
});

const props = defineProps<{
    accounts: ChartOfAccount[];
    journals: PaginatedData<Journal>;
}>();

function formatCurrency(value: number): string {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
    }).format(value);
}

function typeColor(type: string): string {
    switch (type) {
        case 'asset': return 'bg-blue-100 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400';
        case 'revenue': return 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400';
        case 'expense': return 'bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400';
        default: return '';
    }
}

function typeLabel(type: string): string {
    switch (type) {
        case 'asset': return 'Aset';
        case 'revenue': return 'Pendapatan';
        case 'expense': return 'Beban';
        default: return type;
    }
}
</script>

<template>
    <Head title="Akuntansi" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4 md:p-6">
        <!-- Header -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Akuntansi</h1>
                <p class="text-muted-foreground">Chart of Accounts dan Jurnal</p>
            </div>
            <Button as-child variant="outline" class="gap-2">
                <Link href="/accounting/profit-loss">
                    <BarChart3 class="h-4 w-4" />
                    Laporan Laba Rugi
                </Link>
            </Button>
        </div>

        <!-- Chart of Accounts -->
        <Card class="border-sidebar-border/50">
            <CardHeader>
                <CardTitle class="flex items-center gap-2">
                    <Calculator class="h-5 w-5 text-indigo-500" />
                    Chart of Accounts
                </CardTitle>
                <CardDescription>Daftar akun akuntansi dan saldo</CardDescription>
            </CardHeader>
            <CardContent>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b bg-muted/50">
                                <th class="px-4 py-3 text-left font-medium">Kode</th>
                                <th class="px-4 py-3 text-left font-medium">Nama Akun</th>
                                <th class="px-4 py-3 text-center font-medium">Tipe</th>
                                <th class="px-4 py-3 text-right font-medium">Saldo</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="account in accounts"
                                :key="account.id"
                                class="border-b transition-colors hover:bg-muted/30"
                            >
                                <td class="px-4 py-3 font-mono text-sm">{{ account.code }}</td>
                                <td class="px-4 py-3 font-medium">{{ account.name }}</td>
                                <td class="px-4 py-3 text-center">
                                    <Badge :class="typeColor(account.type)">
                                        {{ typeLabel(account.type) }}
                                    </Badge>
                                </td>
                                <td class="px-4 py-3 text-right font-semibold" :class="{
                                    'text-emerald-600 dark:text-emerald-400': (account.balance ?? 0) > 0,
                                    'text-rose-600 dark:text-rose-400': (account.balance ?? 0) < 0,
                                }">
                                    {{ formatCurrency(account.balance ?? 0) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </CardContent>
        </Card>

        <!-- Journals -->
        <Card class="border-sidebar-border/50">
            <CardHeader>
                <CardTitle class="flex items-center gap-2">
                    <BookOpen class="h-5 w-5 text-violet-500" />
                    Jurnal Umum
                </CardTitle>
                <CardDescription>Riwayat jurnal akuntansi double-entry</CardDescription>
            </CardHeader>
            <CardContent>
                <div class="space-y-4">
                    <div
                        v-for="journal in journals.data"
                        :key="journal.id"
                        class="rounded-lg border border-sidebar-border/50 p-4 transition-all hover:shadow-md"
                    >
                        <div class="mb-3 flex items-center justify-between">
                            <div>
                                <span class="font-mono text-sm font-medium">{{ journal.transaction?.code }}</span>
                                <span class="ml-2 text-sm text-muted-foreground">{{ journal.date }}</span>
                            </div>
                            <Badge variant="secondary">
                                {{ journal.transaction?.type === 'sale' ? 'Penjualan' : 'Pengeluaran' }}
                            </Badge>
                        </div>
                        <p v-if="journal.description" class="mb-3 text-sm text-muted-foreground">{{ journal.description }}</p>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="border-b text-xs text-muted-foreground">
                                        <th class="pb-2 text-left">Akun</th>
                                        <th class="pb-2 text-right">Debit</th>
                                        <th class="pb-2 text-right">Kredit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr v-for="detail in journal.details" :key="detail.id">
                                        <td class="py-1.5">
                                            <span class="text-xs text-muted-foreground">{{ detail.account?.code }}</span>
                                            {{ detail.account?.name }}
                                        </td>
                                        <td class="py-1.5 text-right" :class="detail.debit > 0 ? 'font-medium text-blue-600 dark:text-blue-400' : ''">
                                            {{ detail.debit > 0 ? formatCurrency(detail.debit) : '-' }}
                                        </td>
                                        <td class="py-1.5 text-right" :class="detail.credit > 0 ? 'font-medium text-emerald-600 dark:text-emerald-400' : ''">
                                            {{ detail.credit > 0 ? formatCurrency(detail.credit) : '-' }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div v-if="journals.data.length === 0" class="py-12 text-center text-muted-foreground">
                    <BookOpen class="mx-auto h-12 w-12 mb-3" />
                    <p class="font-medium">Belum ada jurnal</p>
                    <p class="text-sm">Posting transaksi untuk membuat jurnal otomatis.</p>
                </div>

                <!-- Pagination -->
                <div v-if="journals.last_page > 1" class="mt-4 flex items-center justify-center gap-1">
                    <template v-for="link in journals.links" :key="link.label">
                        <Button
                            v-if="link.url"
                            :variant="link.active ? 'default' : 'outline'"
                            size="sm"
                            as-child
                        >
                            <Link :href="link.url" v-html="link.label" />
                        </Button>
                        <Button v-else variant="ghost" size="sm" disabled v-html="link.label" />
                    </template>
                </div>
            </CardContent>
        </Card>
    </div>
</template>
