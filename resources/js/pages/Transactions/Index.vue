<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';
import {
    Receipt,
    Plus,
    Eye,
    Pencil,
    Trash2,
    Send,
    Filter,
    ShoppingCart,
    CreditCard,
} from 'lucide-vue-next';
import { Card, CardContent } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/components/ui/dialog';
import type { PaginatedData, Transaction } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Transaksi', href: '/transactions' },
        ],
    },
});

const props = defineProps<{
    transactions: PaginatedData<Transaction>;
    filters: {
        type: string | null;
        status: string | null;
    };
}>();

const deleteDialogOpen = ref(false);
const postDialogOpen = ref(false);
const selectedTransaction = ref<Transaction | null>(null);

function filterType(val: string) {
    router.get('/transactions', {
        type: val === 'all' ? undefined : val,
        status: props.filters.status || undefined,
    }, { preserveState: true });
}

function filterStatus(val: string) {
    router.get('/transactions', {
        type: props.filters.type || undefined,
        status: val === 'all' ? undefined : val,
    }, { preserveState: true });
}

function confirmDelete(tx: Transaction) {
    selectedTransaction.value = tx;
    deleteDialogOpen.value = true;
}

function confirmPost(tx: Transaction) {
    selectedTransaction.value = tx;
    postDialogOpen.value = true;
}

function deleteTransaction() {
    if (!selectedTransaction.value) return;
    router.delete(`/transactions/${selectedTransaction.value.id}`, {
        onFinish() {
            deleteDialogOpen.value = false;
            selectedTransaction.value = null;
        },
    });
}

function postTransaction() {
    if (!selectedTransaction.value) return;
    router.post(`/transactions/${selectedTransaction.value.id}/post`, {}, {
        onFinish() {
            postDialogOpen.value = false;
            selectedTransaction.value = null;
        },
    });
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
    <Head title="Transaksi" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4 md:p-6">
        <!-- Header -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Manajemen Transaksi</h1>
                <p class="text-muted-foreground">Kelola penjualan dan pengeluaran</p>
            </div>
            <div class="flex gap-2">
                <Button as-child variant="outline" class="gap-2">
                    <Link href="/transactions/create?type=expense">
                        <CreditCard class="h-4 w-4" />
                        Pengeluaran
                    </Link>
                </Button>
                <Button as-child class="gap-2">
                    <Link href="/transactions/create?type=sale">
                        <ShoppingCart class="h-4 w-4" />
                        Penjualan
                    </Link>
                </Button>
            </div>
        </div>

        <!-- Filters -->
        <Card class="border-sidebar-border/50">
            <CardContent class="flex flex-col gap-4 p-4 sm:flex-row">
                <Select :model-value="filters.type || 'all'" @update:model-value="filterType">
                    <SelectTrigger class="w-full sm:w-[180px]">
                        <Filter class="mr-2 h-4 w-4" />
                        <SelectValue placeholder="Tipe" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="all">Semua Tipe</SelectItem>
                        <SelectItem value="sale">Penjualan</SelectItem>
                        <SelectItem value="expense">Pengeluaran</SelectItem>
                    </SelectContent>
                </Select>
                <Select :model-value="filters.status || 'all'" @update:model-value="filterStatus">
                    <SelectTrigger class="w-full sm:w-[180px]">
                        <Filter class="mr-2 h-4 w-4" />
                        <SelectValue placeholder="Status" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="all">Semua Status</SelectItem>
                        <SelectItem value="draft">Draft</SelectItem>
                        <SelectItem value="posted">Posted</SelectItem>
                    </SelectContent>
                </Select>
            </CardContent>
        </Card>

        <!-- Table -->
        <Card class="border-sidebar-border/50">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b bg-muted/50">
                            <th class="px-4 py-3 text-left font-medium">Kode</th>
                            <th class="px-4 py-3 text-left font-medium">Tipe</th>
                            <th class="px-4 py-3 text-left font-medium">Tanggal</th>
                            <th class="px-4 py-3 text-left font-medium">Deskripsi</th>
                            <th class="px-4 py-3 text-right font-medium">Total</th>
                            <th class="px-4 py-3 text-center font-medium">Status</th>
                            <th class="px-4 py-3 text-center font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="tx in transactions.data"
                            :key="tx.id"
                            class="border-b transition-colors hover:bg-muted/30"
                        >
                            <td class="px-4 py-3 font-mono text-sm font-medium">{{ tx.code }}</td>
                            <td class="px-4 py-3">
                                <Badge :class="tx.type === 'sale' ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400' : 'bg-rose-100 text-rose-700 dark:bg-rose-900/30 dark:text-rose-400'">
                                    {{ tx.type === 'sale' ? 'Penjualan' : 'Pengeluaran' }}
                                </Badge>
                            </td>
                            <td class="px-4 py-3 text-muted-foreground">{{ tx.date }}</td>
                            <td class="max-w-[200px] truncate px-4 py-3 text-muted-foreground">{{ tx.description || '-' }}</td>
                            <td class="px-4 py-3 text-right font-semibold" :class="tx.type === 'sale' ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400'">
                                {{ tx.type === 'sale' ? '+' : '-' }}{{ formatCurrency(tx.total) }}
                            </td>
                            <td class="px-4 py-3 text-center">
                                <Badge :variant="tx.status === 'posted' ? 'default' : 'secondary'">
                                    {{ tx.status }}
                                </Badge>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-center gap-1">
                                    <Button size="icon" variant="ghost" as-child class="h-8 w-8">
                                        <Link :href="`/transactions/${tx.id}`">
                                            <Eye class="h-4 w-4" />
                                        </Link>
                                    </Button>
                                    <template v-if="tx.status === 'draft'">
                                        <Button size="icon" variant="ghost" as-child class="h-8 w-8">
                                            <Link :href="`/transactions/${tx.id}/edit`">
                                                <Pencil class="h-4 w-4" />
                                            </Link>
                                        </Button>
                                        <Button size="icon" variant="ghost" class="h-8 w-8 text-emerald-600" @click="confirmPost(tx)">
                                            <Send class="h-4 w-4" />
                                        </Button>
                                        <Button size="icon" variant="ghost" class="h-8 w-8 text-destructive" @click="confirmDelete(tx)">
                                            <Trash2 class="h-4 w-4" />
                                        </Button>
                                    </template>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div v-if="transactions.data.length === 0" class="py-16 text-center">
                <Receipt class="mx-auto h-16 w-16 text-muted-foreground" />
                <h3 class="mt-4 text-lg font-semibold">Belum ada transaksi</h3>
                <p class="mt-2 text-muted-foreground">Buat transaksi baru untuk memulai.</p>
            </div>
        </Card>

        <!-- Pagination -->
        <div v-if="transactions.last_page > 1" class="flex items-center justify-center gap-1">
            <template v-for="link in transactions.links" :key="link.label">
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
    </div>

    <!-- Delete Dialog -->
    <Dialog v-model:open="deleteDialogOpen">
        <DialogContent>
            <DialogHeader>
                <DialogTitle>Hapus Transaksi</DialogTitle>
                <DialogDescription>
                    Apakah Anda yakin ingin menghapus transaksi "{{ selectedTransaction?.code }}"?
                </DialogDescription>
            </DialogHeader>
            <DialogFooter>
                <Button variant="outline" @click="deleteDialogOpen = false">Batal</Button>
                <Button variant="destructive" @click="deleteTransaction">Hapus</Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>

    <!-- Post Dialog -->
    <Dialog v-model:open="postDialogOpen">
        <DialogContent>
            <DialogHeader>
                <DialogTitle>Posting Transaksi</DialogTitle>
                <DialogDescription>
                    Posting transaksi "{{ selectedTransaction?.code }}"? Jurnal akan dibuat otomatis dan transaksi tidak bisa diedit lagi.
                </DialogDescription>
            </DialogHeader>
            <DialogFooter>
                <Button variant="outline" @click="postDialogOpen = false">Batal</Button>
                <Button @click="postTransaction" class="gap-2">
                    <Send class="h-4 w-4" />
                    Posting
                </Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
