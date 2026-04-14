<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

defineProps({
    bids: {
        type: Array,
        required: true
    }
});
</script>

<template>
    <Head title="My Bids" />
    
    <AuthenticatedLayout>
        <template #title>
            Bids
        </template>

        <div class="space-y-6">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900 mb-6">
                            Your Bidding History
                        </h3>
                        
                        <div v-if="bids.length > 0" class="space-y-4">
                            <div
                                v-for="bid in bids"
                                :key="bid.id"
                                class="bg-gray-50 border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow"
                            >
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <h4 class="text-lg font-semibold text-gray-900 mb-2">
                                            {{ bid.item.title }}
                                        </h4>
                                        <p class="text-gray-600 text-sm mb-4">
                                            {{ bid.item.description.substring(0, 150) }}...
                                        </p>
                                        
                                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                                            <div>
                                                <span class="text-gray-500">Your Bid:</span>
                                                <p class="font-bold text-green-600">
                                                    ${{ Number(bid.amount).toFixed(2) }}
                                                </p>
                                            </div>
                                            <div>
                                                <span class="text-gray-500">Current Price:</span>
                                                <p class="font-semibold text-red-600">
                                                    ${{ Number(bid.item.current_price).toFixed(2) }}
                                                </p>
                                            </div>
                                            <div>
                                                <span class="text-gray-500">Status:</span>
                                                <p>
                                                    <span
                                                        :class="{
                                                            'bg-green-100 text-green-800': bid.status === 'active' && Number(bid.amount) === Number(bid.item.current_price),
                                                            'bg-yellow-100 text-yellow-800': bid.status === 'active' && Number(bid.amount) < Number(bid.item.current_price),
                                                            'bg-red-100 text-red-800': bid.status === 'withdrawn',
                                                            'bg-blue-100 text-blue-800': bid.status === 'won'
                                                        }"
                                                        class="px-2 py-1 rounded-full text-xs font-medium"
                                                    >
                                                        {{ bid.status.charAt(0).toUpperCase() + bid.status.slice(1) }}
                                                        {{ bid.amount === bid.item.current_price && bid.status === 'active' ? ' (Highest)' : '' }}
                                                    </span>
                                                </p>
                                            </div>
                                            <div>
                                                <span class="text-gray-500">Placed:</span>
                                                <p>{{ new Date(bid.created_at).toLocaleDateString() }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="ml-4 flex flex-col space-y-2">
                                        <Link
                                            :href="route('items.show', bid.item.id)"
                                            class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-center text-sm transition-colors"
                                        >
                                            View Item
                                        </Link>
                                        
                                        <form
                                            v-if="bid.status === 'active'"
                                            :action="route('bids.withdraw', bid.id)"
                                            method="POST"
                                        >
                                            <!-- <button
                                                type="submit"
                                                class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded text-sm transition-colors"
                                                onclick="return confirm('Are you sure you want to withdraw this bid?')"
                                            >
                                                Withdraw
                                            </button> -->
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div v-else class="text-center py-12">
                            <div class="text-gray-500 text-lg mb-4">
                                You haven't placed any bids yet.
                            </div>
                            <Link
                                :href="route('items.index')"
                                class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded transition-colors"
                            >
                                Browse Items to Bid
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
    </AuthenticatedLayout>
</template>
