<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    items: {
        type: Object,
        required: true
    }
});
</script>

<template>
    <Head title="Admin - Manage Items" />

    <AdminLayout>
        <template #title>
            Manage Items
        </template>

        <div class="space-y-6">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-semibold text-gray-900">All Items</h1>
                <div class="text-sm text-gray-500">
                    Total: {{ items.total }} items
                </div>
            </div>

            <div class="bg-white shadow overflow-hidden sm:rounded-md">
                <ul class="divide-y divide-gray-200">
                    <li v-for="item in items.data" :key="item.id">
                        <Link :href="route('admin.items.show', item)" 
                              class="block hover:bg-gray-50 transition-colors">
                            <div class="px-4 py-4 sm:px-6">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <div class="flex items-center">
                                            <p class="text-sm font-medium text-indigo-600 truncate">
                                                {{ item.title }}
                                            </p>
                                            <span :class="[
                                                'ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full',
                                                item.status === 'active' ? 'bg-green-100 text-green-800' :
                                                item.status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                                                item.status === 'ended' ? 'bg-gray-100 text-gray-800' :
                                                'bg-blue-100 text-blue-800'
                                            ]">
                                                {{ item.status }}
                                            </span>
                                        </div>
                                        <div class="mt-2 flex items-center text-sm text-gray-500">
                                            <p>Current Price: ${{ item.current_price }}</p>
                                            <span class="mx-2">•</span>
                                            <p>Bids: {{ item.bids?.length || 0 }}</p>
                                            <span class="mx-2">•</span>
                                            <p>By: {{ item.user.name }}</p>
                                            <span class="mx-2">•</span>
                                            <p>{{ new Date(item.created_at).toLocaleDateString() }}</p>
                                        </div>
                                    </div>
                                    <div class="ml-4 flex-shrink-0">
                                        <svg class="h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </Link>
                    </li>
                </ul>
            </div>

            <div v-if="items.links.length > 3" class="flex justify-center">
                <div class="flex space-x-2">
                    <Link v-for="link in items.links" 
                          :key="link.label"
                          :href="link.url || '#'"
                          :class="[
                              'px-4 py-2 text-sm font-medium rounded-md',
                              link.active ? 'bg-indigo-600 text-white' :
                              link.url ? 'bg-white text-gray-700 hover:bg-gray-50 border border-gray-300' :
                              'bg-gray-100 text-gray-400 cursor-not-allowed'
                          ]"
                          v-html="link.label">
                    </Link>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
