<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const handleImageError = (event) => {
    event.target.src = 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=400&h=300&fit=crop';
};

defineProps({
    items: {
        type: Array,
        required: true
    }
});
</script>

<template>
    <Head title="Active Auctions" />
    
    <AuthenticatedLayout>
        <template #title>
            Active Auctions
        </template>

        <div class="space-y-6">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="p-6 bg-white border-b border-gray-200">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-medium text-gray-900">
                                Browse Active Items
                            </h3>
                            <Link 
                                :href="route('items.create')"
                                class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition-colors"
                            >
                                Create New Item
                            </Link>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <div 
                                v-for="item in items" 
                                :key="item.id"
                                class="bg-white border border-gray-200 rounded-lg shadow-md hover:shadow-lg transition-shadow"
                            >
                                <div class="w-full h-48 bg-gray-100 rounded-t-lg flex items-center justify-center overflow-hidden">
                                    <img 
                                        :src="item.image || `https://picsum.photos/seed/${item.title.replace(/\s+/g, '')}/400/300.jpg`" 
                                        :alt="item.title"
                                        class="max-w-full max-h-full object-contain"
                                        @error="handleImageError"
                                    />
                                </div>
                                <div class="p-4">
                                    <h4 class="text-lg font-semibold text-gray-900 mb-2">
                                        {{ item.title }}
                                    </h4>
                                    <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                                        {{ item.description }}
                                    </p>
                                    
                                    <div class="space-y-2">
                                        <div class="flex justify-between items-center">
                                            <span class="text-sm text-gray-500">Current Bid:</span>
                                            <span class="text-lg font-bold text-green-600">
                                                ${{ Number(item.current_price).toFixed(2) }}
                                            </span>
                                        </div>
                                        
                                        <div class="flex justify-between items-center">
                                            <span class="text-sm text-gray-500">Starting Price:</span>
                                            <span class="text-sm text-gray-700">
                                                ${{ Number(item.starting_price).toFixed(2) }}
                                            </span>
                                        </div>
                                        
                                        <div v-if="item.buy_now_price" class="flex justify-between items-center">
                                            <span class="text-sm text-gray-500">Buy Now:</span>
                                            <span class="text-sm text-purple-600 font-semibold">
                                                ${{ Number(item.buy_now_price).toFixed(2) }}
                                            </span>
                                        </div>
                                        
                                        <div class="flex justify-between items-center">
                                            <span class="text-sm text-gray-500">Ends:</span>
                                            <span class="text-sm text-gray-700">
                                                {{ new Date(item.end_time).toLocaleDateString() }}
                                            </span>
                                        </div>
                                        
                                        <div class="flex justify-between items-center">
                                            <span class="text-sm text-gray-500">Seller:</span>
                                            <span class="text-sm text-gray-700">
                                                {{ item.user?.name }}
                                            </span>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-4 pt-4 border-t border-gray-200">
                                        <Link 
                                            :href="route('items.show', item.id)"
                                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-center block transition-colors"
                                        >
                                            View Details & Bid
                                        </Link>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div v-if="items.length === 0" class="text-center py-12">
                            <p class="text-gray-500 text-lg">
                                No active auctions at the moment.
                            </p>
                            <Link 
                                :href="route('items.create')"
                                class="mt-4 inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition-colors"
                            >
                                Create the first auction
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
    </AuthenticatedLayout>
</template>
