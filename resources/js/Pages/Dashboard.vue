<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    auth: {
        type: Object,
        required: true
    }
});

const featuredPaintings = ref([
    {
        id: 1,
        title: 'Famous Artwork',
        description: 'Johannes Vermeer: Life, Death and Other Facts.',
        image: 'https://www.abirpothi.com/wp-content/uploads/2024/06/Courtesy-Muritshuis-253x300.jpg'
    },
    {
        id: 2,
        title: 'Gallery Piece',
        description: 'Stylish gallery exhibition showcasing modern artwork.',
        image: 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?auto=format&fit=crop&w=600&q=80'
    },
    {
        id: 3,
        title: 'Classic Painting',
        description: 'The Mona Lisa[a] is a half-length portrait painting by the Italian artist Leonardo da Vinci.',
        image: 'https://th.bing.com/th/id/ODL.b3063cd3d4d8d5d138426ee98f4f8524?w=310&h=198&c=7&rs=1&bgcl=ffff14&r=0&o=6&dpr=1.3&pid=AlgoBlockDebug'
    }
]);

const handleImageError = (event) => {
    event.target.src = 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22100%25%22 height=%22100%25%22%3E%3Crect fill=%22%23ddd%22 width=%22100%25%22 height=%22100%25%22/%3E%3Ctext x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 font-family=%22Arial%22 font-size=%2216%22 fill=%22%23999%22%3EImage not available%3C/text%3E%3C/svg%3E';
};
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #title>
            Dashboard
        </template>

        <div class="space-y-6">
                <!-- Debug Section -->
                <!-- <div class="bg-white rounded-xl shadow-md p-6 mb-8">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Debug Information</h3>
                    <pre class="text-sm text-gray-600 bg-gray-50 p-4 rounded">{{ JSON.stringify(auth, null, 2) }}</pre>
                </div> -->

                <!-- Simple Stats -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div class="bg-white rounded-xl shadow-md p-6 border border-gray-100">
                        <h3 class="text-lg font-semibold text-gray-900 mb-6">Quick Statistics</h3>
                        <div class="grid grid-cols-2 gap-6">
                            <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-6 rounded-xl border border-blue-200">
                                <div class="text-3xl font-bold text-blue-700 mb-2">12</div>
                                <div class="text-sm font-medium text-blue-800">Active Auctions</div>
                            </div>
                            <div class="bg-gradient-to-br from-green-50 to-green-100 p-6 rounded-xl border border-green-200">
                                <div class="text-3xl font-bold text-green-700 mb-2">48</div>
                                <div class="text-sm font-medium text-green-800">Total Bids</div>
                            </div>
                            <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-6 rounded-xl border border-purple-200">
                                <div class="text-3xl font-bold text-purple-700 mb-2">3</div>
                                <div class="text-sm font-medium text-purple-800">Items Won</div>
                            </div>
                            <div class="bg-gradient-to-br from-amber-50 to-amber-100 p-6 rounded-xl border border-amber-200">
                                <div class="text-3xl font-bold text-amber-700 mb-2">5</div>
                                <div class="text-sm font-medium text-amber-800">My Items</div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-md p-6 border border-gray-100">
                        <h3 class="text-lg font-semibold text-gray-900 mb-6">Featured Paintings</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                            <div v-for="painting in featuredPaintings" :key="painting.id" class="overflow-hidden rounded-3xl border border-gray-200 shadow-sm hover:shadow-md transition-shadow">
                                <img 
                                    :src="painting.image" 
                                    :alt="painting.title"
                                    @error="handleImageError"
                                    class="w-full h-40 object-cover bg-gray-200"
                                />
                                <div class="p-4 bg-white">
                                    <h4 class="text-sm font-semibold text-gray-900">{{ painting.title }}</h4>
                                    <p class="text-xs text-gray-500 mt-1">{{ painting.description }}</p>
                                </div>
                            </div>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-6">Recent Activity</h3>
                        <div class="space-y-4">
                            <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                                <div class="flex items-center justify-center w-10 h-10 bg-green-100 rounded-full">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900">You placed a bid</p>
                                    <p class="text-xs text-gray-500">Vintage Watch Collection - $750.00</p>
                                </div>
                                <span class="text-xs text-gray-400">2 hours ago</span>
                            </div>
                            <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                                <div class="flex items-center justify-center w-10 h-10 bg-blue-100 rounded-full">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900">You won an auction</p>
                                    <p class="text-xs text-gray-500">Modern Art Painting - $450.00</p>
                                </div>
                                <span class="text-xs text-gray-400">1 day ago</span>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
    </AuthenticatedLayout>
</template>
