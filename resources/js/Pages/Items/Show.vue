<script setup>
import { computed } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    item: {
        type: Object,
        required: true
    },
    userBid: {
        type: Object,
        default: null
    }
});

const bidForm = useForm({
    amount: '',
    item_id: props.item.id
});

const currentPrice = computed(() => Number(props.item.current_price || 0));
const startingPrice = computed(() => Number(props.item.starting_price || 0));
const buyNowPrice = computed(() => props.item.buy_now_price ? Number(props.item.buy_now_price) : null);
const auctionEndsAt = computed(() => new Date(props.item.end_time));
const auctionIsActive = computed(() => {
    return props.item.status === 'active' && auctionEndsAt.value > new Date();
});
const auctionIsEnded = computed(() => auctionEndsAt.value <= new Date());

const placeBid = () => {
    bidForm.post(route('bids.store'), {
        onSuccess: () => {
            bidForm.reset('amount');
        }
    });
};

const buyNow = () => {
    const price = buyNowPrice.value;
    if (!price) return;

    if (confirm(`Are you sure you want to buy this item for $${price.toFixed(2)}?`)) {
        alert('Buy now functionality would be implemented here');
    }
};

const timeRemaining = () => {
    const now = new Date();
    const end = auctionEndsAt.value;
    const diff = end - now;
    
    if (diff <= 0) return 'Auction Ended';
    
    const days = Math.floor(diff / (1000 * 60 * 60 * 24));
    const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
    
    if (days > 0) return `${days}d ${hours}h ${minutes}m`;
    if (hours > 0) return `${hours}h ${minutes}m`;
    return `${minutes}m`;
};
</script>

<template>
    <Head :title="item.title" />
    
    <AuthenticatedLayout>
        <template #title>
            {{ item.title }}
        </template>

        <div class="space-y-6">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="md:flex">
                    <!-- Image Section -->
                    <div class="md:w-1/2">
                        <div class="w-full h-96 md:h-full bg-gray-100 flex items-center justify-center overflow-hidden">
                            <img 
                                :src="item.image" 
                                :alt="item.title"
                                class="max-w-full max-h-full object-contain"
                            />
                        </div>
                    </div>
                    
                    <!-- Details Section -->
                    <div class="md:w-1/2 p-6">
                            <div class="mb-6">
                                <h1 class="text-2xl font-bold text-gray-900 mb-4">
                                    {{ item.title }}
                                </h1>
                                <p class="text-gray-600 mb-4">
                                    {{ item.description }}
                                </p>
                                
                                <div class="flex items-center space-x-4 text-sm text-gray-500 mb-6">
                                    <span>
                                        <strong>Seller:</strong> {{ item.user.name }}
                                    </span>
                                    <span>
                                        <strong>Listed:</strong> {{ new Date(item.created_at).toLocaleDateString() }}
                                    </span>
                                </div>
                            </div>

                            <!-- Bidding Section -->
                            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                                <div class="grid grid-cols-2 gap-4 mb-6">
                                    <div>
                                        <p class="text-sm font-medium text-gray-700">Current Bid</p>
                                        <p class="text-2xl font-bold text-green-600">
                                            ${{ currentPrice.toFixed(2) }}
                                        </p>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-700">Starting Price</p>
                                        <p class="text-lg font-semibold text-gray-900">
                                            ${{ startingPrice.toFixed(2) }}
                                        </p>
                                    </div>
                                </div>

                                <div v-if="buyNowPrice" class="mb-6">
                                    <p class="text-sm font-medium text-gray-700 mb-2">Buy Now Price</p>
                                    <button
                                        @click="buyNow"
                                        class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 px-4 rounded transition-colors"
                                    >
                                        Buy Now for ${{ buyNowPrice.toFixed(2) }}
                                    </button>
                                </div>

                                <div class="mb-6">
                                    <p class="text-sm font-medium text-gray-700 mb-2">Time Remaining</p>
                                    <p class="text-lg font-semibold" :class="auctionIsEnded ? 'text-red-600' : 'text-blue-600'">
                                        {{ timeRemaining() }}
                                    </p>
                                </div>

                                <!-- Place Bid Form -->
                                <div v-if="auctionIsActive && $page.props.auth.user && $page.props.auth.user.id !== item.user_id">
                                    <form @submit.prevent="placeBid" class="space-y-4">
                                        <div>
                                            <label for="bid_amount" class="block text-sm font-medium text-gray-900">
                                                Your Bid Amount
                                            </label>
                                            <div class="mt-1 relative rounded-md shadow-sm">
                                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                                    <span class="text-gray-500 sm:text-sm">$</span>
                                                </div>
                                                <input
                                                    type="number"
                                                    id="bid_amount"
                                                    v-model="bidForm.amount"
                                                    :min="(currentPrice + 0.01).toFixed(2)"
                                                    step="0.01"
                                                    class="pl-7 mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 text-black"
                                                    required
                                                />
                                            </div>
                                            <p class="mt-2 text-sm font-medium text-gray-700">
                                                Minimum bid: ${{ (currentPrice + 0.01).toFixed(2) }}
                                            </p>
                                            <div v-if="bidForm.errors.amount" class="mt-2 text-sm text-red-600">
                                                {{ bidForm.errors.amount }}
                                            </div>
                                        </div>
                                        <button
                                            type="submit"
                                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded transition-colors"
                                            :disabled="bidForm.processing"
                                        >
                                            Place Bid
                                        </button>
                                    </form>
                                </div>

                                <div v-else-if="!$page.props.auth.user" class="text-center">
                                    <Link
                                        :href="route('login')"
                                        class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition-colors"
                                    >
                                        Sign In to Bid
                                    </Link>
                                </div>

                                <div v-else-if="$page.props.auth.user.id === item.user_id" class="text-center text-gray-500">
                                    You cannot bid on your own item
                                </div>

                                <div v-else class="text-center text-red-600">
                                    This auction has ended
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex space-x-4">
                                <Link
                                    :href="route('items.index')"
                                    class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded text-center transition-colors"
                                >
                                    Back to Items
                                </Link>
                                <Link
                                    v-if="$page.props.auth.user && ($page.props.auth.user.id === item.user_id || $page.props.auth.user.role === 'admin')"
                                    :href="route('items.edit', item.id)"
                                    class="flex-1 bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded text-center transition-colors"
                                >
                                    Edit Item
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
    </AuthenticatedLayout>
</template>
