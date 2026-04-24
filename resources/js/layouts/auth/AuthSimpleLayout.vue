<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { home } from '@/routes';

defineProps<{
    title?: string;
    description?: string;
}>();
</script>

<template>
    <div class="flex min-h-svh bg-muted/30">
        <!-- Sidebar Image / Branding -->
        <div class="hidden w-1/2 flex-col justify-between bg-gradient-to-br from-indigo-900 to-violet-950 p-10 text-white lg:flex">
            <div class="flex items-center gap-2">
                <div class="flex aspect-square size-10 items-center justify-center rounded-lg bg-white/10 backdrop-blur">
                    <AppLogoIcon class="size-6 text-white" />
                </div>
                <span class="text-xl font-bold tracking-tight">Analytics Pro</span>
            </div>
            
            <div class="space-y-6">
                <h2 class="text-4xl font-bold leading-tight">Master your business operations in one place.</h2>
                <p class="text-lg text-white/70">Connect sales, expenses, and analytics with powerful tools designed to scale your business optimally.</p>
                
                <div class="flex gap-4 pt-4">
                    <div class="flex h-12 items-center justify-center rounded-lg bg-white/10 px-4 backdrop-blur">
                        <span class="font-medium text-white/90">ERP System</span>
                    </div>
                    <div class="flex h-12 items-center justify-center rounded-lg bg-white/10 px-4 backdrop-blur">
                        <span class="font-medium text-white/90">Smart Analytics</span>
                    </div>
                </div>
            </div>
            
            <p class="text-sm text-white/50">&copy; {{ new Date().getFullYear() }} Analytics Pro Inc.</p>
        </div>

        <!-- Form Area -->
        <div class="flex w-full flex-col items-center justify-center p-6 lg:w-1/2 md:p-10">
            <div class="w-full max-w-[400px]">
                <div class="flex flex-col gap-8 rounded-2xl bg-background p-8 shadow-xl shadow-black/5 ring-1 ring-border">
                    <div class="flex flex-col items-center gap-4 text-center">
                        <Link
                            :href="home()"
                            class="flex flex-col items-center gap-2 font-medium lg:hidden"
                        >
                            <div class="flex aspect-square size-10 items-center justify-center rounded-lg bg-gradient-to-br from-indigo-500 to-violet-600 text-white shadow-md">
                                <AppLogoIcon class="size-6 text-white" />
                            </div>
                        </Link>
                        <div class="space-y-2">
                            <h1 class="text-2xl font-bold tracking-tight">{{ title }}</h1>
                            <p class="text-sm text-muted-foreground">
                                {{ description }}
                            </p>
                        </div>
                    </div>
                    <slot />
                </div>
            </div>
        </div>
    </div>
</template>
