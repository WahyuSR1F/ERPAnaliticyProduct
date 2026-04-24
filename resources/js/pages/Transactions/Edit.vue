<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { ArrowLeft, Save, Plus, Trash2 } from 'lucide-vue-next';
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
import type { Product, Transaction } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Transaksi', href: '/transactions' },
            { title: 'Edit', href: '#' },
        ],
    },
});

const props = defineProps<{
    transaction: Transaction;
    products: Product[];
}>();

interface ItemForm {
    product_id: number | null;
    qty: number;
    price: number;
}

const items = ref<ItemForm[]>(
    props.transaction.items?.map((i) => ({
        product_id: i.product_id,
        qty: i.qty,
        price: Number(i.price),
    })) || [{ product_id: null, qty: 1, price: 0 }]
);

const form = useForm({
    date: props.transaction.date,
    description: props.transaction.description || '',
    items: items.value,
    total: Number(props.transaction.total),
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
    if (props.transaction.type === 'sale') {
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
    form.items = items.value;
    form.put(`/transactions/${props.transaction.id}`, {
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Edit Transaksi" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4 md:p-6">
        <div class="flex items-center gap-4">
            <Button variant="ghost" size="icon" @click="router.visit('/transactions')">
                <ArrowLeft class="h-4 w-4" />
            </Button>
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Edit Transaksi</h1>
                <p class="text-muted-foreground">{{ transaction.code }}</p>
            </div>
        </div>

        <Card class="mx-auto w-full max-w-3xl border-sidebar-border/50">
            <CardHeader>
                <CardTitle>{{ transaction.type === 'sale' ? 'Penjualan' : 'Pengeluaran' }}</CardTitle>
            </CardHeader>
            <CardContent>
                <form @submit.prevent="submit" class="space-y-6">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="space-y-2">
                            <Label for="date">Tanggal</Label>
                            <Input id="date" v-model="form.date" type="date" />
                            <InputError :message="form.errors.date" />
                        </div>
                        <div class="space-y-2">
                            <Label for="description">Deskripsi</Label>
                            <Input id="description" v-model="form.description" />
                        </div>
                    </div>

                    <!-- Sale Items -->
                    <div v-if="transaction.type === 'sale'" class="space-y-4">
                        <div class="flex items-center justify-between">
                            <Label class="text-base font-semibold">Item</Label>
                            <Button type="button" variant="outline" size="sm" class="gap-1" @click="addItem">
                                <Plus class="h-4 w-4" />
                                Tambah
                            </Button>
                        </div>

                        <div
                            v-for="(item, index) in items"
                            :key="index"
                            class="grid gap-3 rounded-lg border p-4 sm:grid-cols-12"
                        >
                            <div class="sm:col-span-5">
                                <Select
                                    :model-value="item.product_id?.toString() || ''"
                                    @update:model-value="(v) => onProductSelect(index, v)"
                                >
                                    <SelectTrigger>
                                        <SelectValue placeholder="Pilih produk" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem v-for="p in products" :key="p.id" :value="p.id.toString()">
                                            {{ p.name }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                            </div>
                            <div class="sm:col-span-2">
                                <Input v-model.number="item.qty" type="number" min="1" />
                            </div>
                            <div class="sm:col-span-3">
                                <Input v-model.number="item.price" type="number" step="0.01" />
                            </div>
                            <div class="flex items-center justify-between sm:col-span-2">
                                <span class="text-sm font-semibold">{{ formatCurrency(item.qty * item.price) }}</span>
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

                    <!-- Expense Total -->
                    <div v-else class="space-y-2">
                        <Label for="total">Total</Label>
                        <Input id="total" v-model.number="form.total" type="number" step="0.01" />
                    </div>

                    <div class="rounded-lg bg-muted/50 p-4">
                        <div class="flex items-center justify-between">
                            <span class="text-lg font-medium">Total</span>
                            <span class="text-2xl font-bold text-indigo-600 dark:text-indigo-400">
                                {{ formatCurrency(grandTotal) }}
                            </span>
                        </div>
                    </div>

                    <div class="flex justify-end gap-2">
                        <Button type="button" variant="outline" @click="router.visit('/transactions')">Batal</Button>
                        <Button type="submit" :disabled="form.processing" class="gap-2">
                            <Save class="h-4 w-4" />
                            Perbarui
                        </Button>
                    </div>
                </form>
            </CardContent>
        </Card>
    </div>
</template>
