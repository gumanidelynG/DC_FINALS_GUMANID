<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const showingNavigationDropdown = ref(false);

defineProps({
    auth: {
        type: Object,
        required: true
    }
});
</script>

<template>
    <div class="min-h-screen bg-gray-100">
        <nav class="bg-white shadow-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <div class="flex-shrink-0 flex items-center">
                            <Link :href="route('dashboard')" class="text-xl font-bold text-indigo-600">
                                Auction Admin
                            </Link>
                        </div>
                        <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
                            <Link :href="route('admin.users.index')"
                                  class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
                                  :class="$page.url.startsWith('/admin/users') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700'">
                                Users
                            </Link>
                            <Link :href="route('admin.items.index')"
                                  class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
                                  :class="$page.url.startsWith('/admin/items') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700'">
                                Items
                            </Link>
                            <Link :href="route('admin.bids.index')"
                                  class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium"
                                  :class="$page.url.startsWith('/admin/bids') ? 'border-indigo-500 text-gray-900' : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700'">
                                Bids
                            </Link>
                        </div>
                    </div>
                    <div class="flex items-center">
                        <div class="hidden sm:ml-6 sm:flex sm:items-center">
                            <div class="ml-3 relative">
                                <div class="flex items-center text-sm">
                                    <span class="text-gray-700">{{ auth.user.name }}</span>
                                    <span class="ml-2 px-2 py-1 text-xs font-semibold rounded-full bg-indigo-100 text-indigo-800">
                                        Admin
                                    </span>
                                </div>
                            </div>
                            <div class="ml-3 relative">
                                <Link :href="route('dashboard')" 
                                      class="text-gray-500 hover:text-gray-700 px-3 py-2 rounded-md text-sm font-medium">
                                    Back to App
                                </Link>
                            </div>
                            <div class="ml-3 relative">
                                <Link :href="route('logout')" method="post" as="button"
                                      class="text-gray-500 hover:text-gray-700 px-3 py-2 rounded-md text-sm font-medium">
                                    Logout
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <main class="py-6">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="px-4 py-6 sm:px-0">
                    <div class="border-4 border-dashed border-gray-200 rounded-lg p-6">
                        <div class="mb-6">
                            <h1 class="text-2xl font-semibold text-gray-900">
                                <slot name="title" />
                            </h1>
                        </div>
                        <slot />
                    </div>
                </div>
            </div>
        </main>
    </div>
</template>
