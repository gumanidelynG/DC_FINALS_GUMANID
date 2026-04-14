<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    item: {
        type: Object,
        required: true
    }
});

const form = useForm({
    title: props.item.title,
    description: props.item.description,
    starting_price: props.item.starting_price,
    current_price: props.item.current_price,
    buy_now_price: props.item.buy_now_price,
    start_time: props.item.start_time,
    end_time: props.item.end_time,
    image: props.item.image,
    status: props.item.status,
    winner_id: props.item.winner_id,
});

const submit = () => {
    form.put(route('admin.items.update', props.item));
};
</script>

<template>
    <Head :title="`Admin - Edit Item #${item.id}`" />

    <AdminLayout>
        <template #title>
            Edit Item
        </template>

        <div class="space-y-6">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-semibold text-gray-900">Edit Item: {{ item.title }}</h1>
                <Link :href="route('admin.items.show', item)"
                      class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md text-sm font-medium transition-colors">
                    Cancel
                </Link>
            </div>

            <div class="bg-white shadow sm:rounded-lg">
                <form @submit.prevent="submit" class="space-y-6 p-6">
                    <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="title" class="block text-sm font-medium text-gray-700">
                                Title
                            </label>
                            <div class="mt-1">
                                <input type="text"
                                       id="title"
                                       v-model="form.title"
                                       class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                       :class="{ 'border-red-500': form.errors.title }" />
                                <p v-if="form.errors.title" class="mt-2 text-sm text-red-600">
                                    {{ form.errors.title }}
                                </p>
                            </div>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="description" class="block text-sm font-medium text-gray-700">
                                Description
                            </label>
                            <div class="mt-1">
                                <textarea id="description"
                                          v-model="form.description"
                                          rows="4"
                                          class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                          :class="{ 'border-red-500': form.errors.description }"></textarea>
                                <p v-if="form.errors.description" class="mt-2 text-sm text-red-600">
                                    {{ form.errors.description }}
                                </p>
                            </div>
                        </div>

                        <div>
                            <label for="starting_price" class="block text-sm font-medium text-gray-700">
                                Starting Price
                            </label>
                            <div class="mt-1">
                                <input type="number"
                                       id="starting_price"
                                       v-model="form.starting_price"
                                       step="0.01"
                                       min="0.01"
                                       class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                       :class="{ 'border-red-500': form.errors.starting_price }" />
                                <p v-if="form.errors.starting_price" class="mt-2 text-sm text-red-600">
                                    {{ form.errors.starting_price }}
                                </p>
                            </div>
                        </div>

                        <div>
                            <label for="current_price" class="block text-sm font-medium text-gray-700">
                                Current Price
                            </label>
                            <div class="mt-1">
                                <input type="number"
                                       id="current_price"
                                       v-model="form.current_price"
                                       step="0.01"
                                       min="0"
                                       class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                       :class="{ 'border-red-500': form.errors.current_price }" />
                                <p v-if="form.errors.current_price" class="mt-2 text-sm text-red-600">
                                    {{ form.errors.current_price }}
                                </p>
                            </div>
                        </div>

                        <div>
                            <label for="buy_now_price" class="block text-sm font-medium text-gray-700">
                                Buy Now Price (Optional)
                            </label>
                            <div class="mt-1">
                                <input type="number"
                                       id="buy_now_price"
                                       v-model="form.buy_now_price"
                                       step="0.01"
                                       min="0"
                                       class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                       :class="{ 'border-red-500': form.errors.buy_now_price }" />
                                <p v-if="form.errors.buy_now_price" class="mt-2 text-sm text-red-600">
                                    {{ form.errors.buy_now_price }}
                                </p>
                            </div>
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700">
                                Status
                            </label>
                            <div class="mt-1">
                                <select id="status"
                                        v-model="form.status"
                                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                        :class="{ 'border-red-500': form.errors.status }">
                                    <option value="pending">Pending</option>
                                    <option value="active">Active</option>
                                    <option value="ended">Ended</option>
                                    <option value="sold">Sold</option>
                                </select>
                                <p v-if="form.errors.status" class="mt-2 text-sm text-red-600">
                                    {{ form.errors.status }}
                                </p>
                            </div>
                        </div>

                        <div>
                            <label for="start_time" class="block text-sm font-medium text-gray-700">
                                Start Time
                            </label>
                            <div class="mt-1">
                                <input type="datetime-local"
                                       id="start_time"
                                       v-model="form.start_time"
                                       class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                       :class="{ 'border-red-500': form.errors.start_time }" />
                                <p v-if="form.errors.start_time" class="mt-2 text-sm text-red-600">
                                    {{ form.errors.start_time }}
                                </p>
                            </div>
                        </div>

                        <div>
                            <label for="end_time" class="block text-sm font-medium text-gray-700">
                                End Time
                            </label>
                            <div class="mt-1">
                                <input type="datetime-local"
                                       id="end_time"
                                       v-model="form.end_time"
                                       class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                       :class="{ 'border-red-500': form.errors.end_time }" />
                                <p v-if="form.errors.end_time" class="mt-2 text-sm text-red-600">
                                    {{ form.errors.end_time }}
                                </p>
                            </div>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="image" class="block text-sm font-medium text-gray-700">
                                Image URL
                            </label>
                            <div class="mt-1">
                                <input type="url"
                                       id="image"
                                       v-model="form.image"
                                       class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                       :class="{ 'border-red-500': form.errors.image }" />
                                <p v-if="form.errors.image" class="mt-2 text-sm text-red-600">
                                    {{ form.errors.image }}
                                </p>
                            </div>
                        </div>

                        <div>
                            <label for="winner_id" class="block text-sm font-medium text-gray-700">
                                Winner (Optional)
                            </label>
                            <div class="mt-1">
                                <select id="winner_id"
                                        v-model="form.winner_id"
                                        class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                        :class="{ 'border-red-500': form.errors.winner_id }">
                                    <option value="">Select Winner</option>
                                    <option v-for="bid in item.bids" :key="bid.user.id" :value="bid.user.id">
                                        {{ bid.user.name }} - ${{ bid.amount }}
                                    </option>
                                </select>
                                <p v-if="form.errors.winner_id" class="mt-2 text-sm text-red-600">
                                    {{ form.errors.winner_id }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-md">
                        <h3 class="text-sm font-medium text-gray-900 mb-2">Item Statistics</h3>
                        <div class="text-sm text-gray-600 space-y-1">
                            <p><strong>Owner:</strong> {{ item.user.name }} ({{ item.user.email }})</p>
                            <p><strong>Total Bids:</strong> {{ item.bids?.length || 0 }}</p>
                            <p><strong>Highest Bid:</strong> {{ item.highest_bid ? `$${item.highest_bid.amount} by ${item.highest_bid.user.name}` : 'No bids yet' }}</p>
                            <p><strong>Created:</strong> {{ new Date(item.created_at).toLocaleString() }}</p>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3">
                        <Link :href="route('admin.items.show', item)"
                              class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md text-sm font-medium transition-colors">
                            Cancel
                        </Link>
                        <button type="submit"
                                :disabled="form.processing"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors disabled:opacity-50">
                            Update Item
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
