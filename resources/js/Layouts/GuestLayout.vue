<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div
        class="flex min-h-screen flex-col items-center justify-center bg-gradient-to-r from-slate-900 via-purple-900 to-purple-700 px-6 py-12"
    >
        <div class="w-full max-w-md">
            <!-- Logo Section -->
            <div class="text-center mb-8">
                <Link href="/" class="inline-block">
                    <ApplicationLogo class="h-16 w-16 mx-auto text-white hover:scale-105 transition-transform duration-200" />
                </Link>
                <h1 class="mt-4 text-2xl font-bold text-white">Welcome Back</h1>
                <p class="text-slate-300 text-sm">Sign in to your auction account</p>
            </div>

            <!-- Form Container -->
            <div class="bg-white/10 backdrop-blur-md rounded-xl shadow-2xl border border-white/20 p-8">
                <slot />
            </div>

            <!-- Footer -->
            <div class="text-center mt-6">
                <p class="text-slate-400 text-sm">
                    Don't have an account?
                    <Link href="/register" class="text-purple-300 hover:text-purple-200 font-medium transition-colors">
                        Create one here
                    </Link>
                </p>
            </div>
        </div>
    </div>
</template>
