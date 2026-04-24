<script setup lang="ts">
import { Head, router, useForm } from '@inertiajs/vue3';
import { ArrowLeft, Save } from 'lucide-vue-next';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import InputError from '@/components/InputError.vue';

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Dashboard', href: '/dashboard' },
            { title: 'Produk', href: '/products' },
            { title: 'Tambah Produk', href: '/products/create' },
        ],
    },
});

const form = useForm({
    name: '',
    price: 0,
    category: '',
    description: '',
    image: '',
});

function submit() {
    form.post('/products', {
        preserveScroll: true,
    });
}
</script>

<template>
    <Head title="Tambah Produk" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-4 md:p-6">
        <div class="flex items-center gap-4">
            <Button variant="ghost" size="icon" @click="router.visit('/products')">
                <ArrowLeft class="h-4 w-4" />
            </Button>
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Tambah Produk Baru</h1>
                <p class="text-muted-foreground">Isi data produk untuk ditambahkan ke database</p>
            </div>
        </div>

        <Card class="mx-auto w-full max-w-2xl border-sidebar-border/50">
            <CardHeader>
                <CardTitle>Form Produk</CardTitle>
            </CardHeader>
            <CardContent>
                <form @submit.prevent="submit" class="space-y-6">
                    <div class="space-y-2">
                        <Label for="name">Nama Produk *</Label>
                        <Input id="name" v-model="form.name" placeholder="Masukkan nama produk" />
                        <InputError :message="form.errors.name" />
                    </div>

                    <div class="space-y-2">
                        <Label for="price">Harga *</Label>
                        <Input id="price" v-model.number="form.price" type="number" step="0.01" min="0" placeholder="0" />
                        <InputError :message="form.errors.price" />
                    </div>

                    <div class="space-y-2">
                        <Label for="category">Kategori</Label>
                        <Input id="category" v-model="form.category" placeholder="Contoh: electronics" />
                        <InputError :message="form.errors.category" />
                    </div>

                    <div class="space-y-2">
                        <Label for="description">Deskripsi</Label>
                        <textarea
                            id="description"
                            v-model="form.description"
                            rows="4"
                            class="flex w-full rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring"
                            placeholder="Deskripsi produk..."
                        ></textarea>
                        <InputError :message="form.errors.description" />
                    </div>

                    <div class="space-y-2">
                        <Label for="image">URL Gambar</Label>
                        <Input id="image" v-model="form.image" placeholder="https://example.com/image.jpg" />
                        <InputError :message="form.errors.image" />
                    </div>

                    <div class="flex justify-end gap-2">
                        <Button type="button" variant="outline" @click="router.visit('/products')">
                            Batal
                        </Button>
                        <Button type="submit" :disabled="form.processing" class="gap-2">
                            <Save class="h-4 w-4" />
                            Simpan
                        </Button>
                    </div>
                </form>
            </CardContent>
        </Card>
    </div>
</template>
