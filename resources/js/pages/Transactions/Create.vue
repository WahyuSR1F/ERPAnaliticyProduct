<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import {
    ArrowLeft,
    Save,
    Plus,
    Trash2,
    ShoppingCart,
    CreditCard,
} from 'lucide-vue-next';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/ui/select';
import InputError from '@/components/InputError.vue';
import type { Product } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Transaksi', href: '/transactions' },
            { title: 'Buat Transaksi', href: '/transactions/create' },
        ],
    },
});

const props = defineProps<{
    products: Product[];
    type: string;
}>();

const transactionType = ref(props.type || 'sale');

interface ItemForm {
    product_id: number | null;
    qty: number;
    price: number;
}

const items = ref<ItemForm[]>([
    { product_id: null, qty: 1, price: 0 },
]);

const form = useForm({
    type: transactionType.value,
    date: new Date().toISOString().split('T')[0],
    description: '',
    items: items.value,
    total: 0,
});

function addItem() {
    items.value.push({ product_id: null, qty: 1, price: 0 });
}

function removeItem(index: number) {
    items.value.splice(index, 1);
}

function onProductSelect(index: number, productId: string) {
    const product = props.products.find((p) => p.id === parseInt(productId));
    if (product) {
        items.value[index].product_id = product.id;
        items.value[index].price = product.price;
    }
}

const grandTotal = computed(() => {
    if (transactionType.value === 'sale') {
        return items.value.reduce((sum, item) => sum + (item.qty * item.price), 0);
    }
    return form.total;
});

function formatCurrency(value: number): string {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
    }).format(value);
}

function submit() {
    form.type = transactionType.value;
    form.items = items.value;

    form.post('/transactions', {
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Buat Transaksi" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4 md:p-6">
        <div class="flex items-center gap-4">
            <Button variant="ghost" size="icon" @click="router.visit('/transactions')">
                <ArrowLeft class="h-4 w-4" />
            </Button>
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Buat Transaksi Baru</h1>
                <p class="text-muted-foreground">Input transaksi penjualan atau pengeluaran</p>
            </div>
        </div>

        <Card class="mx-auto w-full max-w-3xl border-sidebar-border/50">
            <CardHeader>
                <CardTitle class="flex items-center gap-2">
                    <ShoppingCart v-if="transactionType === 'sale'" class="h-5 w-5 text-emerald-500" />
                    <CreditCard v-else class="h-5 w-5 text-rose-500" />
                    {{ transactionType === 'sale' ? 'Transaksi Penjualan' : 'Transaksi Pengeluaran' }}
                </CardTitle>
            </CardHeader>
            <CardContent>
                <form @submit.prevent="submit" class="space-y-6">
                    <!-- Type Selection -->
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="space-y-2">
                            <Label>Tipe Transaksi</Label>
                            <div class="flex gap-2">
                                <Button
                                    type="button"
                                    :variant="transactionType === 'sale' ? 'default' : 'outline'"
                                    class="flex-1 gap-2"
                                    @click="transactionType = 'sale'"
                                >
                                    <ShoppingCart class="h-4 w-4" />
                                    Penjualan
                                </Button>
                                <Button
                                    type="button"
                                    :variant="transactionType === 'expense' ? 'default' : 'outline'"
                                    class="flex-1 gap-2"
                                    @click="transactionType = 'expense'"
                                >
                                    <CreditCard class="h-4 w-4" />
                                    Pengeluaran
                                </Button>
                            </div>
                        </div>
                        <div class="space-y-2">
                            <Label for="date">Tanggal *</Label>
                            <Input id="date" v-model="form.date" type="date" />
                            <InputError :message="form.errors.date" />
                        </div>
                    </div>

                    <div class="space-y-2">
                        <Label for="description">Deskripsi</Label>
                        <Input id="description" v-model="form.description" placeholder="Keterangan transaksi..." />
                        <InputError :message="form.errors.description" />
                    </div>

                    <!-- Sale Items -->
                    <div v-if="transactionType === 'sale'" class="space-y-4">
                        <div class="flex items-center justify-between">
                            <Label class="text-base font-semibold">Item Penjualan</Label>
                            <Button type="button" variant="outline" size="sm" class="gap-1" @click="addItem">
                                <Plus class="h-4 w-4" />
                                Tambah
                            </Button>
                        </div>
                        <InputError :message="form.errors.items" />

                        <div
                            v-for="(item, index) in items"
                            :key="index"
                            class="grid gap-3 rounded-lg border border-sidebar-border/50 p-4 sm:grid-cols-12"
                        >
                            <div class="sm:col-span-5">
                                <Label>Produk</Label>
                                <Select
                                    :model-value="item.product_id?.toString() || ''"
                                    @update:model-value="(v) => onProductSelect(index, v)"
                                >
                                    <SelectTrigger>
                                        <SelectValue placeholder="Pilih produk" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem
                                            v-for="p in products"
                                            :key="p.id"
                                            :value="p.id.toString()"
                                        >
                                            {{ p.name }} ({{ formatCurrency(p.price) }})
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                            </div>
                            <div class="sm:col-span-2">
                                <Label>Qty</Label>
                                <Input v-model.number="item.qty" type="number" min="1" />
                            </div>
                            <div class="sm:col-span-3">
                                <Label>Harga</Label>
                                <Input v-model.number="item.price" type="number" step="0.01" min="0" />
                            </div>
                            <div class="flex items-end sm:col-span-2">
                                <div class="flex w-full items-center justify-between">
                                    <span class="text-sm font-semibold">
                                        {{ formatCurrency(item.qty * item.price) }}
                                    </span>
                                    <Button
                                        v-if="items.length > 1"
                                        type="button"
                                        variant="ghost"
                                        size="icon"
                                        class="h-8 w-8 text-destructive"
                                        @click="removeItem(index)"
                                    >
                                        <Trash2 class="h-4 w-4" />
                                    </Button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Expense Total -->
                    <div v-else class="space-y-2">
                        <Label for="total">Total Pengeluaran *</Label>
                        <Input id="total" v-model.number="form.total" type="number" step="0.01" min="0" placeholder="0" />
                        <InputError :message="form.errors.total" />
                    </div>

                    <!-- Grand Total -->
                    <div class="rounded-lg bg-gradient-to-r from-indigo-50 to-violet-50 p-4 dark:from-indigo-950/30 dark:to-violet-950/30">
                        <div class="flex items-center justify-between">
                            <span class="text-lg font-medium">Grand Total</span>
                            <span class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">
                                {{ formatCurrency(grandTotal) }}
                            </span>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2">
                        <Button type="button" variant="outline" @click="router.visit('/transactions')">
                            Batal
                        </Button>
                        <Button type="submit" :disabled="form.processing" class="gap-2">
                            <Save class="h-4 w-4" />
                            Simpan Draft
                        </Button>
                    </div>
                </form>
            </CardContent>
        </Card>
    </div>
</template>
