<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { dashboard, login, register } from '@/routes';
import AppLogoIcon from '@/components/AppLogoIcon.vue';
import { Button } from '@/components/ui/button';
import { 
    BarChart3, 
    Calculator, 
    TrendingUp, 
    Zap,
    Shield,
    Smartphone
} from 'lucide-vue-next';

withDefaults(
    defineProps<{
        canRegister: boolean;
    }>(),
    {
        canRegister: true,
    },
);
</script>

<template>
    <Head title="Welcome to Analytics Pro" />
    
    <div class="flex min-h-screen flex-col bg-background text-foreground selection:bg-indigo-500/30">
        <!-- Navigation -->
        <header class="sticky top-0 z-50 w-full border-b backdrop-blur supports-[backdrop-filter]:bg-background/60">
            <div class="container mx-auto flex h-16 items-center justify-between px-4 md:px-8">
                <div class="flex items-center gap-2">
                    <div class="flex aspect-square size-8 items-center justify-center rounded-md bg-gradient-to-br from-indigo-500 to-violet-600 text-white">
                        <AppLogoIcon class="size-5" />
                    </div>
                    <span class="text-lg font-bold tracking-tight">Analytics Pro</span>
                </div>
                
                <nav class="flex items-center gap-4">
                    <Link
                        v-if="$page.props.auth.user"
                        :href="dashboard()"
                    >
                        <Button variant="default">Dashboard</Button>
                    </Link>
                    <template v-else>
                        <Link :href="login()">
                            <Button variant="ghost">Log in</Button>
                        </Link>
                        <Link v-if="canRegister" :href="register()">
                            <Button variant="default" class="bg-indigo-600 hover:bg-indigo-700">Get Started</Button>
                        </Link>
                    </template>
                </nav>
            </div>
        </header>

        <main class="flex-1">
            <!-- Hero Section -->
            <section class="relative overflow-hidden pt-24 pb-32 md:pt-32 md:pb-40">
                <div class="absolute inset-0 bg-[linear-gradient(to_right,#80808012_1px,transparent_1px),linear-gradient(to_bottom,#80808012_1px,transparent_1px)] bg-[size:24px_24px]"></div>
                <div class="absolute left-0 right-0 top-0 -z-10 m-auto h-[310px] w-[310px] rounded-full bg-indigo-500 opacity-20 blur-[100px]"></div>
                
                <div class="container relative mx-auto px-4 md:px-8 text-center">
                    <Badge variant="secondary" class="mb-6 mx-auto inline-flex px-3 border-indigo-200 bg-indigo-50 text-indigo-700 dark:border-indigo-900/50 dark:bg-indigo-900/20 dark:text-indigo-300">
                        ERP & Analytics Software
                    </Badge>
                    <h1 class="mx-auto max-w-4xl text-5xl font-extrabold tracking-tight sm:text-6xl md:text-7xl">
                        Smart Decisions for <br class="hidden sm:block" />
                        <span class="bg-gradient-to-r from-indigo-500 to-violet-600 bg-clip-text text-transparent">Growing Businesses</span>
                    </h1>
                    <p class="mx-auto mt-6 max-w-2xl text-lg text-muted-foreground sm:text-xl">
                        Take control of your business with our all-in-one platform featuring product management, double-entry accounting, and intelligent decision support systems (SPK).
                    </p>
                    <div class="mt-10 flex flex-col justify-center gap-4 sm:flex-row">
                        <Link :href="register()">
                            <Button size="lg" class="h-12 w-full gap-2 bg-indigo-600 px-8 text-base hover:bg-indigo-700 sm:w-auto">
                                Start Free Trial <Zap class="h-4 w-4" />
                            </Button>
                        </Link>
                        <Link :href="login()">
                            <Button size="lg" variant="outline" class="h-12 w-full px-8 text-base sm:w-auto">
                                View Demo
                            </Button>
                        </Link>
                    </div>
                </div>
            </section>

            <!-- Features Section -->
            <section class="border-t bg-muted/50 py-24">
                <div class="container mx-auto px-4 md:px-8">
                    <div class="mb-16 text-center">
                        <h2 class="text-3xl font-bold tracking-tight sm:text-4xl">Everything you need to scale</h2>
                        <p class="mt-4 text-muted-foreground">Powerful features designed to simplify operations and maximize profits.</p>
                    </div>
                    
                    <div class="grid gap-8 md:grid-cols-3">
                        <Card class="border-sidebar-border bg-background transition-colors hover:border-indigo-500/50">
                            <CardHeader>
                                <div class="mb-4 inline-flex h-12 w-12 items-center justify-center rounded-lg bg-emerald-100 text-emerald-600 dark:bg-emerald-900/30 dark:text-emerald-400">
                                    <BarChart3 class="h-6 w-6" />
                                </div>
                                <CardTitle>Decision Support (SPK)</CardTitle>
                            </CardHeader>
                            <CardContent>
                                <p class="text-muted-foreground">Identify top-performing products using our built-in scoring system based on sales volume, revenue, and transaction frequency.</p>
                            </CardContent>
                        </Card>
                        
                        <Card class="border-sidebar-border bg-background transition-colors hover:border-indigo-500/50">
                            <CardHeader>
                                <div class="mb-4 inline-flex h-12 w-12 items-center justify-center rounded-lg bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400">
                                    <Calculator class="h-6 w-6" />
                                </div>
                                <CardTitle>Automated Accounting</CardTitle>
                            </CardHeader>
                            <CardContent>
                                <p class="text-muted-foreground">Double-entry accounting made simple. Transactions automatically generate journals, keeping your finances accurate and balanced.</p>
                            </CardContent>
                        </Card>
                        
                        <Card class="border-sidebar-border bg-background transition-colors hover:border-indigo-500/50">
                            <CardHeader>
                                <div class="mb-4 inline-flex h-12 w-12 items-center justify-center rounded-lg bg-violet-100 text-violet-600 dark:bg-violet-900/30 dark:text-violet-400">
                                    <TrendingUp class="h-6 w-6" />
                                </div>
                                <CardTitle>Interactive Dashboards</CardTitle>
                            </CardHeader>
                            <CardContent>
                                <p class="text-muted-foreground">Visualize your data with stunning charts and real-time KPIs to monitor revenue, expenses, and profitability instantly.</p>
                            </CardContent>
                        </Card>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="border-t py-12 md:py-16">
            <div class="container mx-auto px-4 text-center md:px-8">
                <div class="flex items-center justify-center gap-2 mb-4">
                    <div class="flex aspect-square size-6 items-center justify-center rounded-md bg-gradient-to-br from-indigo-500 to-violet-600 text-white">
                        <AppLogoIcon class="size-4" />
                    </div>
                    <span class="font-semibold">Analytics Pro</span>
                </div>
                <p class="text-sm text-muted-foreground">
                    &copy; {{ new Date().getFullYear() }} Analytics Pro ERP System. Built with Laravel & Vue.js. All rights reserved.
                </p>
            </div>
        </footer>
    </div>
</template>

<script lang="ts">
import { Badge } from '@/components/ui/badge';
import { Card, CardHeader, CardTitle, CardContent } from '@/components/ui/card';
export default {
    components: {
        Badge,
        Card,
        CardHeader, 
        CardTitle,
        CardContent
    }
}
</script>
