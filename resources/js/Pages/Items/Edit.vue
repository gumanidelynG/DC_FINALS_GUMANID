<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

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
    buy_now_price: props.item.buy_now_price || '',
    start_time: props.item.start_time ? new Date(props.item.start_time).toISOString().slice(0, 16) : '',
    end_time: props.item.end_time ? new Date(props.item.end_time).toISOString().slice(0, 16) : '',
    image: props.item.image,
});

const submit = () => {
    form.put(route('items.update', props.item.id));
};
</script>

<template>
    <Head :title="`Edit ${item.title}`" />
    
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Edit {{ item.title }}
            </h2>
        </template>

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

                                <!-- Current Image Preview -->
                                <div v-if="item.image">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        Current Image
                                    </label>
                                    <img 
                                        :src="item.image" 
                                        :alt="item.title"
                                        class="w-32 h-32 object-cover rounded border border-gray-300"
                                    />
                                </div>
                            </div>

                            <div class="mt-8 flex justify-end space-x-4">
                                <Link
                                    :href="route('items.show', item.id)"
                                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded transition-colors"
                                >
                                    Cancel
                                </Link>
                                <button
                                    type="submit"
                                    class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded transition-colors"
                                    :disabled="form.processing"
                                >
                                    Update Item
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
