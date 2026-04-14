<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const form = useForm({
    title: '',
    description: '',
    starting_price: '',
    buy_now_price: '',
    start_time: '',
    end_time: '',
    image: '',
});

const previewImage = computed(() => {
    return form.image || 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=600&h=400&fit=crop';
});

const handleImageError = (event) => {
    event.target.src = 'https://images.unsplash.com/photo-1552664730-d307ca884978?w=600&h=400&fit=crop';
};

const submit = () => {
    form.post(route('items.store'));
};
</script>

<template>
    <Head title="Create New Auction Item" />
    
    <AuthenticatedLayout>
        <template #title>
            Create New Auction
        </template>

        <div class="space-y-6">
            <div class="py-12">
            <div class="w-full sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="p-6">
                        <form @submit.prevent="submit">
                            <div class="space-y-6">
                                <div>
                                    <label for="title" class="block text-sm font-medium text-gray-700">
                                        Item Title
                                    </label>
                                    <input
                                        type="text"
                                        id="title"
                                        v-model="form.title"
                                        class="mt-1 block w-full rounded-md border-gray-300 bg-white text-slate-900 placeholder-slate-400 shadow-sm focus:border-purple-500 focus:ring-purple-500"
                                        placeholder="Enter the item title"
                                        required
                                    />
                                    <div v-if="form.errors.title" class="mt-2 text-sm text-red-600">
                                        {{ form.errors.title }}
                                    </div>
                                </div>

                                <div>
                                    <label for="description" class="block text-sm font-medium text-gray-700">
                                        Description
                                    </label>
                                    <textarea
                                        id="description"
                                        v-model="form.description"
                                        rows="4"
                                        class="mt-1 block w-full rounded-md border-gray-300 bg-white text-slate-900 placeholder-slate-400 shadow-sm focus:border-purple-500 focus:ring-purple-500"
                                        placeholder="Describe the item for auction"
                                        required
                                    ></textarea>
                                    <div v-if="form.errors.description" class="mt-2 text-sm text-red-600">
                                        {{ form.errors.description }}
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label for="starting_price" class="block text-sm font-medium text-gray-700">
                                            Starting Price ($)
                                        </label>
                                        <input
                                            type="number"
                                            id="starting_price"
                                            v-model="form.starting_price"
                                            step="0.01"
                                            min="0.01"
                                            class="mt-1 block w-full rounded-md border-gray-300 bg-white text-slate-900 placeholder-slate-400 shadow-sm focus:border-purple-500 focus:ring-purple-500"
                                            placeholder="0.00"
                                            required
                                        />
                                        <div v-if="form.errors.starting_price" class="mt-2 text-sm text-red-600">
                                            {{ form.errors.starting_price }}
                                        </div>
                                    </div>

                                    <div>
                                        <label for="buy_now_price" class="block text-sm font-medium text-gray-700">
                                            Buy Now Price ($) - Optional
                                        </label>
                                        <input
                                            type="number"
                                            id="buy_now_price"
                                            v-model="form.buy_now_price"
                                            step="0.01"
                                            min="0.01"
                                            class="mt-1 block w-full rounded-md border-gray-300 bg-white text-slate-900 placeholder-slate-400 shadow-sm focus:border-purple-500 focus:ring-purple-500"
                                            placeholder="Optional"
                                        />
                                        <div v-if="form.errors.buy_now_price" class="mt-2 text-sm text-red-600">
                                            {{ form.errors.buy_now_price }}
                                        </div>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label for="start_time" class="block text-sm font-medium text-gray-700">
                                            Start Time
                                        </label>
                                        <input
                                            type="datetime-local"
                                            id="start_time"
                                            v-model="form.start_time"
                                            class="mt-1 block w-full rounded-md border-gray-300 bg-white text-slate-900 placeholder-slate-400 shadow-sm focus:border-purple-500 focus:ring-purple-500"
                                            required
                                        />
                                        <div v-if="form.errors.start_time" class="mt-2 text-sm text-red-600">
                                            {{ form.errors.start_time }}
                                        </div>
                                    </div>

                                    <div>
                                        <label for="end_time" class="block text-sm font-medium text-gray-700">
                                            End Time
                                        </label>
                                        <input
                                            type="datetime-local"
                                            id="end_time"
                                            v-model="form.end_time"
                                            class="mt-1 block w-full rounded-md border-gray-300 bg-white text-slate-900 placeholder-slate-400 shadow-sm focus:border-purple-500 focus:ring-purple-500"
                                            required
                                        />
                                        <div v-if="form.errors.end_time" class="mt-2 text-sm text-red-600">
                                            {{ form.errors.end_time }}
                                        </div>
                                    </div>
                                </div>

                                <div class="space-y-4">
                                    <div>
                                        <label for="image" class="block text-sm font-medium text-gray-700">
                                            Image URL
                                        </label>
                                        <input
                                            type="url"
                                            id="image"
                                            v-model="form.image"
                                            placeholder="https://example.com/image.jpg"
                                            class="mt-1 block w-full rounded-md border-gray-300 bg-white text-slate-900 placeholder-slate-400 shadow-sm focus:border-purple-500 focus:ring-purple-500"
                                        />
                                        <div v-if="form.errors.image" class="mt-2 text-sm text-red-600">
                                            {{ form.errors.image }}
                                        </div>
                                        <p class="mt-2 text-sm text-gray-500">
                                            Leave blank to use default placeholder image
                                        </p>
                                    </div>

                                    <div>
                                        <p class="block text-sm font-medium text-gray-700 mb-2">
                                            Image Preview
                                        </p>
                                        <div class="w-full h-64 bg-gray-100 rounded-lg border border-gray-200 flex items-center justify-center overflow-hidden">
                                            <img
                                                :src="previewImage"
                                                alt="Auction item preview"
                                                class="max-w-full max-h-full object-contain rounded-lg"
                                                @error="handleImageError"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-8 flex justify-end space-x-4">
                                <Link
                                    :href="route('items.index')"
                                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded transition-colors"
                                >
                                    Cancel
                                </Link>
                                <button
                                    type="submit"
                                    class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded transition-colors"
                                    :disabled="form.processing"
                                >
                                    Create Item
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </AuthenticatedLayout>
</template>
