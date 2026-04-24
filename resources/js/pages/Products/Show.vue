<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { ArrowLeft, Pencil, Package } from 'lucide-vue-next';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import type { Product } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Produk', href: '/products' },
            { title: 'Detail', href: '#' },
        ],
    },
});

const props = defineProps<{
    product: Product;
}>();

function formatCurrency(value: number): string {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
    }).format(value);
}
</script>

<template>
    <Head :title="product.name" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4 md:p-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <Button variant="ghost" size="icon" @click="router.visit('/products')">
                    <ArrowLeft class="h-4 w-4" />
                </Button>
                <h1 class="text-2xl font-bold tracking-tight">Detail Produk</h1>
            </div>
            <Button as-child class="gap-2">
                <Link :href="`/products/${product.id}/edit`">
                    <Pencil class="h-4 w-4" />
                    Edit
                </Link>
            </Button>
        </div>

        <div class="mx-auto grid w-full max-w-4xl gap-6 md:grid-cols-2">
            <!-- Image -->
            <Card class="overflow-hidden border-sidebar-border/50">
                <div class="aspect-square bg-muted">
                    <img
                        v-if="product.image"
                        :src="product.image"
                        :alt="product.name"
                        class="h-full w-full object-cover"
                        referrerpolicy="no-referrer"
                        @error="$event.target.src='https://placehold.co/400x400/e2e8f0/475569?text=Image+Err'"
                    />
                    <div v-else class="flex h-full items-center justify-center">
                        <Package class="h-20 w-20 text-muted-foreground" />
                    </div>
                </div>
            </Card>

            <!-- Details -->
            <Card class="border-sidebar-border/50">
                <CardHeader>
                    <div class="flex items-start justify-between">
                        <CardTitle class="text-xl">{{ product.name }}</CardTitle>
                        <Badge v-if="product.id_api" class="bg-indigo-500 text-white">API</Badge>
                    </div>
                </CardHeader>
                <CardContent class="space-y-4">
                    <div>
                        <p class="text-sm text-muted-foreground">Harga</p>
                        <p class="text-3xl font-bold text-indigo-600 dark:text-indigo-400">
                            {{ formatCurrency(product.price) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-muted-foreground">Kategori</p>
                        <Badge variant="secondary" class="mt-1">{{ product.category || 'Tidak ada' }}</Badge>
                    </div>

                    <div v-if="product.description">
                        <p class="text-sm text-muted-foreground">Deskripsi</p>
                        <p class="mt-1 text-sm leading-relaxed">{{ product.description }}</p>
                    </div>

                    <div class="grid grid-cols-2 gap-4 rounded-lg bg-muted/50 p-4">
                        <div>
                            <p class="text-xs text-muted-foreground">ID API</p>
                            <p class="text-sm font-medium">{{ product.id_api || '-' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-muted-foreground">ID Lokal</p>
                            <p class="text-sm font-medium">{{ product.id }}</p>
                        </div>
                    </div>
                </CardContent>
            </Card>
        </div>
    </div>
</template>
