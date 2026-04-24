<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { ArrowLeft, Send, FileText, CheckCircle } from 'lucide-vue-next';
import { Card, CardContent, CardHeader, CardTitle, CardDescription } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import type { Transaction } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Transaksi', href: '/transactions' },
            { title: 'Detail', href: '#' },
        ],
    },
});

const props = defineProps<{
    transaction: Transaction;
}>();

function formatCurrency(value: number): string {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
    }).format(value);
}

function postTransaction() {
    router.post(`/transactions/${props.transaction.id}/post`);
}
</script>

<template>
    <Head :title="`Transaksi ${transaction.code}`" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4 md:p-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <Button variant="ghost" size="icon" @click="router.visit('/transactions')">
                    <ArrowLeft class="h-4 w-4" />
                </Button>
                <div>
                    <h1 class="text-2xl font-bold tracking-tight">{{ transaction.code }}</h1>
                    <p class="text-muted-foreground">Detail transaksi</p>
                </div>
            </div>
            <Button
                v-if="transaction.status === 'draft'"
                @click="postTransaction"
                class="gap-2"
            >
                <Send class="h-4 w-4" />
                Posting
            </Button>
        </div>

        <div class="mx-auto grid w-full max-w-4xl gap-6">
            <!-- Transaction Info -->
            <Card class="border-sidebar-border/50">
                <CardHeader>
                    <div class="flex items-center justify-between">
                        <CardTitle class="flex items-center gap-2">
                            <FileText class="h-5 w-5" />
                            Informasi Transaksi
                        </CardTitle>
                        <Badge
                            :variant="transaction.status === 'posted' ? 'default' : 'secondary'"
                            class="gap-1"
                        >
                            <CheckCircle v-if="transaction.status === 'posted'" class="h-3 w-3" />
                            {{ transaction.status }}
                        </Badge>
                    </div>
                </CardHeader>
                <CardContent>
                    <div class="grid gap-4 sm:grid-cols-2 md:grid-cols-4">
                        <div class="rounded-lg bg-muted/50 p-3">
                            <p class="text-xs text-muted-foreground">Tipe</p>
                            <p class="mt-1 font-medium capitalize">{{ transaction.type === 'sale' ? 'Penjualan' : 'Pengeluaran' }}</p>
                        </div>
                        <div class="rounded-lg bg-muted/50 p-3">
                            <p class="text-xs text-muted-foreground">Tanggal</p>
                            <p class="mt-1 font-medium">{{ transaction.date }}</p>
                        </div>
                        <div class="rounded-lg bg-muted/50 p-3">
                            <p class="text-xs text-muted-foreground">Total</p>
                            <p class="mt-1 text-lg font-bold" :class="transaction.type === 'sale' ? 'text-emerald-600' : 'text-rose-600'">
                                {{ formatCurrency(transaction.total) }}
                            </p>
                        </div>
                        <div class="rounded-lg bg-muted/50 p-3">
                            <p class="text-xs text-muted-foreground">Pembuat</p>
                            <p class="mt-1 font-medium">{{ transaction.user?.name || '-' }}</p>
                        </div>
                    </div>
                    <div v-if="transaction.description" class="mt-4">
                        <p class="text-xs text-muted-foreground">Deskripsi</p>
                        <p class="mt-1 text-sm">{{ transaction.description }}</p>
                    </div>
                </CardContent>
            </Card>

            <!-- Transaction Items -->
            <Card v-if="transaction.items && transaction.items.length > 0" class="border-sidebar-border/50">
                <CardHeader>
                    <CardTitle>Item Transaksi</CardTitle>
                </CardHeader>
                <CardContent>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b bg-muted/50">
                                    <th class="px-4 py-3 text-left font-medium">#</th>
                                    <th class="px-4 py-3 text-left font-medium">Produk</th>
                                    <th class="px-4 py-3 text-right font-medium">Harga</th>
                                    <th class="px-4 py-3 text-right font-medium">Qty</th>
                                    <th class="px-4 py-3 text-right font-medium">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, i) in transaction.items" :key="item.id" class="border-b">
                                    <td class="px-4 py-3">{{ i + 1 }}</td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2">
                                            <img
                                                v-if="item.product?.image"
                                                :src="item.product.image"
                                                class="h-8 w-8 rounded object-cover"
                                                referrerpolicy="no-referrer"
                                                @error="$event.target.src='https://placehold.co/400x400/e2e8f0/475569?text=Image+Err'"
                                            />
                                            <span>{{ item.product?.name || '-' }}</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-right">{{ formatCurrency(item.price) }}</td>
                                    <td class="px-4 py-3 text-right">{{ item.qty }}</td>
                                    <td class="px-4 py-3 text-right font-semibold">{{ formatCurrency(item.subtotal) }}</td>
                                </tr>
                            </tbody>
                            <tfoot>
                                <tr class="bg-muted/30 font-bold">
                                    <td colspan="4" class="px-4 py-3 text-right">Total</td>
                                    <td class="px-4 py-3 text-right text-lg text-indigo-600 dark:text-indigo-400">
                                        {{ formatCurrency(transaction.total) }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </CardContent>
            </Card>

            <!-- Journal -->
            <Card v-if="transaction.journal" class="border-sidebar-border/50">
                <CardHeader>
                    <CardTitle class="flex items-center gap-2">
                        📒 Jurnal Akuntansi
                    </CardTitle>
                    <CardDescription>Double-entry journal entries</CardDescription>
                </CardHeader>
                <CardContent>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b bg-muted/50">
                                    <th class="px-4 py-3 text-left font-medium">Akun</th>
                                    <th class="px-4 py-3 text-right font-medium">Debit</th>
                                    <th class="px-4 py-3 text-right font-medium">Kredit</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="detail in transaction.journal.details"
                                    :key="detail.id"
                                    class="border-b"
                                >
                                    <td class="px-4 py-3">
                                        <span class="font-mono text-xs text-muted-foreground">{{ detail.account?.code }}</span>
                                        {{ detail.account?.name }}
                                    </td>
                                    <td class="px-4 py-3 text-right" :class="detail.debit > 0 ? 'font-semibold text-blue-600' : ''">
                                        {{ detail.debit > 0 ? formatCurrency(detail.debit) : '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-right" :class="detail.credit > 0 ? 'font-semibold text-emerald-600' : ''">
                                        {{ detail.credit > 0 ? formatCurrency(detail.credit) : '-' }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </CardContent>
            </Card>
        </div>
    </div>
</template>
