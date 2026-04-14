<script setup>
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    bid: {
        type: Object,
        required: true
    }
});

const form = useForm({
    amount: props.bid.amount,
    status: props.bid.status,
});

const submit = () => {
    form.put(route('admin.bids.update', props.bid));
};
</script>

<template>
    <Head :title="`Admin - Edit Bid #${bid.id}`" />

    <AdminLayout>
        <template #title>
            Edit Bid
        </template>

        <div class="space-y-6">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-semibold text-gray-900">Edit Bid #{{ bid.id }}</h1>
                <Link :href="route('admin.bids.show', bid)"
                      class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md text-sm font-medium transition-colors">
                    Cancel
                </Link>
            </div>

            <div class="bg-white shadow sm:rounded-lg">
                <form @submit.prevent="submit" class="space-y-6 p-6">
                    <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-2">
                        <div>
                            <label for="amount" class="block text-sm font-medium text-gray-700">
                                Bid Amount
                            </label>
                            <div class="mt-1">
                                <input type="number"
                                       id="amount"
                                       v-model="form.amount"
                                       step="0.01"
                                       min="0.01"
                                       class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
                                       :class="{ 'border-red-500': form.errors.amount }" />
                                <p v-if="form.errors.amount" class="mt-2 text-sm text-red-600">
                                    {{ form.errors.amount }}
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
                                    <option value="active">Active</option>
                                    <option value="withdrawn">Withdrawn</option>
                                    <option value="won">Won</option>
                                </select>
                                <p v-if="form.errors.status" class="mt-2 text-sm text-red-600">
                                    {{ form.errors.status }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-md">
                        <h3 class="text-sm font-medium text-gray-900 mb-2">Bid Details</h3>
                        <div class="text-sm text-gray-600 space-y-1">
                            <p><strong>Bidder:</strong> {{ bid.user.name }} ({{ bid.user.email }})</p>
                            <p><strong>Item:</strong> {{ bid.item.title }}</p>
                            <p><strong>Original Amount:</strong> ${{ bid.amount }}</p>
                            <p><strong>Placed On:</strong> {{ new Date(bid.created_at).toLocaleString() }}</p>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-3">
                        <Link :href="route('admin.bids.show', bid)"
                              class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md text-sm font-medium transition-colors">
                            Cancel
                        </Link>
                        <button type="submit"
                                :disabled="form.processing"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors disabled:opacity-50">
                            Update Bid
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>
