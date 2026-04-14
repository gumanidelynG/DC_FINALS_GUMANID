<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

defineProps({
    user: {
        type: Object,
        required: true
    }
});
</script>

<template>
    <Head :title="`${user.name} - User Details`" />
    
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                User Details: {{ user.name }}
            </h2>
        </template>

        <div class="py-12">
            <div class="w-full sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <!-- User Info Section -->
                    <div class="p-6 bg-white border-b border-gray-200">
                        <div class="flex items-center space-x-6">
                            <div class="flex-shrink-0">
                                <div class="h-20 w-20 rounded-full bg-purple-500 flex items-center justify-center text-white text-2xl font-bold">
                                    {{ user.name.charAt(0).toUpperCase() }}
                                </div>
                            </div>
                            <div class="flex-1">
                                <h3 class="text-2xl font-bold text-gray-900">{{ user.name }}</h3>
                                <p class="text-gray-600">{{ user.email }}</p>
                                <div class="mt-2">
                                    <span
                                        :class="{
                                            'bg-purple-100 text-purple-800': user.role === 'admin',
                                            'bg-green-100 text-green-800': user.role === 'user'
                                        }"
                                        class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full"
                                    >
                                        {{ user.role.charAt(0).toUpperCase() + user.role.slice(1) }}
                                    </span>
                                </div>
                            </div>
                            <div class="flex space-x-2">
                                <Link
                                    :href="route('admin.users.edit', user.id)"
                                    class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition-colors"
                                >
                                    Edit User
                                </Link>
                            </div>
                        </div>
                    </div>

                    <!-- Stats Section -->
                    <div class="p-6 bg-gray-50 border-b border-gray-200">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">User Statistics</h4>
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                            <div class="bg-white p-4 rounded-lg border border-gray-200">
                                <div class="text-2xl font-bold text-purple-600">
                                    {{ user.items ? user.items.length : 0 }}
                                </div>
                                <div class="text-sm text-gray-500">Items Listed</div>
                            </div>
                            <div class="bg-white p-4 rounded-lg border border-gray-200">
                                <div class="text-2xl font-bold text-blue-600">
                                    {{ user.bids ? user.bids.length : 0 }}
                                </div>
                                <div class="text-sm text-gray-500">Total Bids</div>
                            </div>
                            <div class="bg-white p-4 rounded-lg border border-gray-200">
                                <div class="text-2xl font-bold text-green-600">
                                    {{ user.won_items ? user.won_items.length : 0 }}
                                </div>
                                <div class="text-sm text-gray-500">Items Won</div>
                            </div>
                            <div class="bg-white p-4 rounded-lg border border-gray-200">
                                <div class="text-2xl font-bold text-gray-600">
                                    {{ new Date(user.created_at).toLocaleDateString() }}
                                </div>
                                <div class="text-sm text-gray-500">Member Since</div>
                            </div>
                        </div>
                    </div>

                    <!-- Items Section -->
                    <div class="p-6 bg-white border-b border-gray-200">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">
                            Listed Items ({{ user.items ? user.items.length : 0 }})
                        </h4>
                        <div v-if="user.items && user.items.length > 0" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div
                                v-for="item in user.items"
                                :key="item.id"
                                class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow"
                            >
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <h5 class="font-semibold text-gray-900">{{ item.title }}</h5>
                                        <p class="text-sm text-gray-600 mt-1">{{ item.description ? item.description.substring(0, 100) + '...' : 'No description available.' }}</p>
                                        <div class="mt-2 flex items-center space-x-4 text-sm">
                                            <span class="text-green-600 font-bold">${{ Number(item.current_price).toFixed(2) }}</span>
                                            <span
                                                :class="{
                                                    'bg-green-100 text-green-800': item.status === 'active',
                                                    'bg-yellow-100 text-yellow-800': item.status === 'pending',
                                                    'bg-red-100 text-red-800': item.status === 'ended',
                                                    'bg-blue-100 text-blue-800': item.status === 'sold'
                                                }"
                                                class="px-2 py-1 rounded-full text-xs font-medium"
                                            >
                                                {{ item.status.charAt(0).toUpperCase() + item.status.slice(1) }}
                                            </span>
                                        </div>
                                    </div>
                                    <Link
                                        :href="route('items.show', item.id)"
                                        class="ml-4 text-blue-600 hover:text-blue-900 text-sm"
                                    >
                                        View
                                    </Link>
                                </div>
                            </div>
                        </div>
                        <div v-else class="text-gray-500 text-center py-4">
                            No items listed by this user.
                        </div>
                    </div>

                    <!-- Bids Section -->
                    <div class="p-6 bg-white">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4">
                            Recent Bids ({{ user.bids ? user.bids.length : 0 }})
                        </h4>
                        <div v-if="user.bids && user.bids.length > 0" class="space-y-3">
                            <div
                                v-for="bid in user.bids.slice(0, 10)"
                                :key="bid.id"
                                class="flex justify-between items-center p-3 bg-gray-50 rounded-lg"
                            >
                                <div>
                                    <div class="font-medium text-gray-900">
                                        {{ bid.item ? bid.item.title : 'Item unavailable' }}
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        {{ new Date(bid.created_at).toLocaleDateString() }}
                                    </div>
                                </div>
                                <div class="text-right space-y-2">
                                    <div class="font-bold text-green-600">${{ Number(bid.amount).toFixed(2) }}</div>
                                    <div class="text-sm">
                                        <span
                                            :class="{
                                                'bg-green-100 text-green-800': bid.status === 'active',
                                                'bg-red-100 text-red-800': bid.status === 'withdrawn',
                                                'bg-blue-100 text-blue-800': bid.status === 'won'
                                            }"
                                            class="px-2 py-1 rounded-full text-xs font-medium"
                                        >
                                            {{ bid.status.charAt(0).toUpperCase() + bid.status.slice(1) }}
                                        </span>
                                    </div>
                                    <div v-if="bid.item">
                                        <Link
                                            :href="route('items.show', bid.item.id)"
                                            class="text-blue-600 hover:text-blue-900 text-sm"
                                        >
                                            View Item
                                        </Link>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div v-else class="text-gray-500 text-center py-4">
                            No bids placed by this user.
                        </div>
                    </div>
                </div>

                <!-- Back Button -->
                <div class="mt-6">
                    <Link
                        :href="route('admin.users.index')"
                        class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded transition-colors"
                    >
                        Back to Users
                    </Link>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
