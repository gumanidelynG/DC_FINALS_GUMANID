<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    item: {
        type: Object,
        required: true
    }
});
</script>

<template>
    <Head :title="`Admin - Item #${item.id}`" />

    <AdminLayout>
        <template #title>
            Item Details
        </template>

        <div class="space-y-6">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-semibold text-gray-900">{{ item.title }}</h1>
                <div class="flex space-x-3">
                    <Link :href="route('admin.items.edit', item)"
                          class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors">
                        Edit Item
                    </Link>
                    <Link :href="route('admin.items.index')"
                          class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md text-sm font-medium transition-colors">
                        Back to Items
                    </Link>
                </div>
            </div>

            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Item Information</h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">Complete details about this auction item.</p>
                </div>
                <div class="border-t border-gray-200">
                    <dl>
                        <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Title</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                {{ item.title }}
                            </dd>
                        </div>
                        <div class="bg-white px-4 py-5 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Description</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                {{ item.description }}
                            </dd>
                        </div>
                        <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Starting Price</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                ${{ item.starting_price }}
                            </dd>
                        </div>
                        <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Current Price</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2 font-semibold text-green-600">
                                ${{ item.current_price }}
                            </dd>
                        </div>
                        <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Buy Now Price</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                {{ item.buy_now_price ? `$${item.buy_now_price}` : 'Not set' }}
                            </dd>
                        </div>
                        <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Status</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                <span :class="[
                                    'px-2 inline-flex text-xs leading-5 font-semibold rounded-full',
                                    item.status === 'active' ? 'bg-green-100 text-green-800' :
                                    item.status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                                    item.status === 'ended' ? 'bg-gray-100 text-gray-800' :
                                    'bg-blue-100 text-blue-800'
                                ]">
                                    {{ item.status }}
                                </span>
                            </dd>
                        </div>
                        <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Owner</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                <Link :href="route('admin.users.show', item.user)" 
                                      class="text-indigo-600 hover:text-indigo-900">
                                    {{ item.user.name }} ({{ item.user.email }})
                                </Link>
                            </dd>
                        </div>
                        <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Winner</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                <span v-if="item.winner">
                                    <Link :href="route('admin.users.show', item.winner)" 
                                          class="text-indigo-600 hover:text-indigo-900">
                                        {{ item.winner.name }} ({{ item.winner.email }})
                                    </Link>
                                </span>
                                <span v-else class="text-gray-500">Not determined</span>
                            </dd>
                        </div>
                        <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Auction Period</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                {{ new Date(item.start_time).toLocaleString() }} - 
                                {{ new Date(item.end_time).toLocaleString() }}
                            </dd>
                        </div>
                        <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Total Bids</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                {{ item.bids?.length || 0 }} bids
                            </dd>
                        </div>
                        <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Highest Bid</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                <span v-if="item.highest_bid">
                                    ${{ item.highest_bid.amount }} by {{ item.highest_bid.user.name }}
                                </span>
                                <span v-else class="text-gray-500">No bids yet</span>
                            </dd>
                        </div>
                        <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">Created</dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                {{ new Date(item.created_at).toLocaleString() }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Bids Section -->
            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Bidding History</h3>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">All bids placed on this item.</p>
                </div>
                <div class="border-t border-gray-200">
                    <div v-if="item.bids && item.bids.length > 0" class="divide-y divide-gray-200">
                        <div v-for="bid in item.bids" :key="bid.id" class="px-4 py-4 sm:px-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="flex items-center">
                                        <span class="text-sm font-medium text-gray-900">${{ bid.amount }}</span>
                                        <span :class="[
                                            'ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full',
                                            bid.status === 'active' ? 'bg-green-100 text-green-800' :
                                            bid.status === 'withdrawn' ? 'bg-yellow-100 text-yellow-800' :
                                            'bg-blue-100 text-blue-800'
                                        ]">
                                            {{ bid.status }}
                                        </span>
                                    </div>
                                    <div class="mt-1 text-sm text-gray-500">
                                        By <Link :href="route('admin.users.show', bid.user)" 
                                                class="text-indigo-600 hover:text-indigo-900">
                                            {{ bid.user.name }}
                                        </Link>
                                        on {{ new Date(bid.created_at).toLocaleString() }}
                                    </div>
                                </div>
                                <Link :href="route('admin.bids.show', bid)" 
                                      class="text-indigo-600 hover:text-indigo-900 text-sm">
                                    View Details
                                </Link>
                            </div>
                        </div>
                    </div>
                    <div v-else class="px-4 py-5 text-center text-gray-500">
                        No bids have been placed on this item yet.
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
