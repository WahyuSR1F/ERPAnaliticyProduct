<script setup lang="ts">
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { ref, watch } from 'vue';
import {
    Package,
    Plus,
    Search,
    RefreshCw,
    Pencil,
    Trash2,
    Eye,
    Loader2,
    Filter,
} from 'lucide-vue-next';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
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
import type { PaginatedData, Product } from '@/types';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Produk', href: '/products' },
        ],
    },
});

const props = defineProps<{
    products: PaginatedData<Product>;
    categories: string[];
    filters: {
        search: string | null;
        category: string | null;
    };
}>();

const search = ref(props.filters.search || '');
const category = ref(props.filters.category || '');
const syncing = ref(false);
const deleteDialogOpen = ref(false);
const productToDelete = ref<Product | null>(null);

let searchTimer: ReturnType<typeof setTimeout>;
watch(search, (val) => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        router.get('/products', { search: val || undefined, category: category.value || undefined }, {
            preserveState: true,
            preserveScroll: true,
        });
    }, 400);
});

function filterByCategory(val: string) {
    category.value = val;
    router.get('/products', {
        search: search.value || undefined,
        category: val === 'all' ? undefined : val || undefined,
    }, {
        preserveState: true,
        preserveScroll: true,
    });
}

function syncProducts() {
    syncing.value = true;
    router.post('/products/sync', {}, {
        preserveScroll: true,
        onFinish() {
            syncing.value = false;
        },
    });
}

function confirmDelete(product: Product) {
    productToDelete.value = product;
    deleteDialogOpen.value = true;
}

function deleteProduct() {
    if (!productToDelete.value) return;
    router.delete(`/products/${productToDelete.value.id}`, {
        preserveScroll: true,
        onFinish() {
            deleteDialogOpen.value = false;
            productToDelete.value = null;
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
    <Head title="Produk" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4 md:p-6">
        <!-- Header -->
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Manajemen Produk</h1>
                <p class="text-muted-foreground">Kelola produk dari API dan lokal</p>
            </div>
            <div class="flex gap-2">
                <Button @click="syncProducts" variant="outline" :disabled="syncing" class="gap-2">
                    <Loader2 v-if="syncing" class="h-4 w-4 animate-spin" />
                    <RefreshCw v-else class="h-4 w-4" />
                    {{ syncing ? 'Syncing...' : 'Sync API' }}
                </Button>
                <Button as-child class="gap-2">
                    <Link href="/products/create">
                        <Plus class="h-4 w-4" />
                        Tambah Produk
                    </Link>
                </Button>
            </div>
        </div>

        <!-- Filters -->
        <Card class="border-sidebar-border/50">
            <CardContent class="flex flex-col gap-4 p-4 sm:flex-row">
                <div class="relative flex-1">
                    <Search class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground" />
                    <Input
                        v-model="search"
                        placeholder="Cari produk..."
                        class="pl-10"
                    />
                </div>
                <Select :model-value="category || 'all'" @update:model-value="filterByCategory">
                    <SelectTrigger class="w-full sm:w-[200px]">
                        <Filter class="mr-2 h-4 w-4" />
                        <SelectValue placeholder="Semua Kategori" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="all">Semua Kategori</SelectItem>
                        <SelectItem v-for="cat in categories" :key="cat" :value="cat">
                            {{ cat }}
                        </SelectItem>
                    </SelectContent>
                </Select>
            </CardContent>
        </Card>

        <!-- Product Grid -->
        <div class="grid gap-4 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
            <Card
                v-for="product in products.data"
                :key="product.id"
                class="group overflow-hidden border-sidebar-border/50 transition-all hover:shadow-xl hover:-translate-y-1"
            >
                <div class="relative aspect-square overflow-hidden bg-muted">
                    <img
                        v-if="product.image"
                        :src="product.image"
                        :alt="product.name"
                        class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110"
                        loading="lazy"
                        referrerpolicy="no-referrer"
                        @error="$event.target.src='https://placehold.co/400x400/e2e8f0/475569?text=Image+Err'"
                    />
                    <div v-else class="flex h-full items-center justify-center">
                        <Package class="h-12 w-12 text-muted-foreground" />
                    </div>
                    <!-- API badge -->
                    <Badge v-if="product.id_api" class="absolute left-2 top-2 bg-indigo-500/90 text-white">
                        API
                    </Badge>
                    <!-- Action overlay -->
                    <div class="absolute inset-0 flex items-center justify-center gap-2 bg-black/30 opacity-0 backdrop-blur-sm transition-opacity group-hover:opacity-100">
                        <Button size="icon" variant="secondary" as-child class="h-9 w-9">
                            <Link :href="`/products/${product.id}`">
                                <Eye class="h-4 w-4" />
                            </Link>
                        </Button>
                        <Button size="icon" variant="secondary" as-child class="h-9 w-9">
                            <Link :href="`/products/${product.id}/edit`">
                                <Pencil class="h-4 w-4" />
                            </Link>
                        </Button>
                        <Button size="icon" variant="destructive" class="h-9 w-9" @click="confirmDelete(product)">
                            <Trash2 class="h-4 w-4" />
                        </Button>
                    </div>
                </div>
                <CardContent class="p-4">
                    <p class="line-clamp-2 text-sm font-medium leading-tight">{{ product.name }}</p>
                    <p class="mt-2 text-lg font-bold text-indigo-600 dark:text-indigo-400">
                        {{ formatCurrency(product.price) }}
                    </p>
                    <Badge v-if="product.category" variant="secondary" class="mt-2">{{ product.category }}</Badge>
                </CardContent>
            </Card>
        </div>

        <!-- Empty State -->
        <div v-if="products.data.length === 0" class="py-20 text-center">
            <Package class="mx-auto h-16 w-16 text-muted-foreground" />
            <h3 class="mt-4 text-lg font-semibold">Belum ada produk</h3>
            <p class="mt-2 text-muted-foreground">Mulai dengan sync produk dari API atau tambah produk baru.</p>
            <div class="mt-4 flex justify-center gap-2">
                <Button @click="syncProducts" variant="outline" class="gap-2">
                    <RefreshCw class="h-4 w-4" />
                    Sync API
                </Button>
                <Button as-child class="gap-2">
                    <Link href="/products/create">
                        <Plus class="h-4 w-4" />
                        Tambah Manual
                    </Link>
                </Button>
            </div>
        </div>

        <!-- Pagination -->
        <div v-if="products.last_page > 1" class="flex items-center justify-center gap-1">
            <template v-for="link in products.links" :key="link.label">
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
                <DialogTitle>Hapus Produk</DialogTitle>
                <DialogDescription>
                    Apakah Anda yakin ingin menghapus "{{ productToDelete?.name }}"? Tindakan ini tidak bisa dibatalkan.
                </DialogDescription>
            </DialogHeader>
            <DialogFooter>
                <Button variant="outline" @click="deleteDialogOpen = false">Batal</Button>
                <Button variant="destructive" @click="deleteProduct">Hapus</Button>
            </DialogFooter>
        </DialogContent>
    </Dialog>
</template>
