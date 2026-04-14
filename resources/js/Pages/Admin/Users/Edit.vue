<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
    user: {
        type: Object,
        required: true
    }
});

const form = useForm({
    name: props.user.name,
    email: props.user.email,
    password: '',
    password_confirmation: '',
    role: props.user.role,
});

const submit = () => {
    form.put(route('admin.users.update', props.user.id));
};
</script>

<template>
    <Head :title="`Edit ${user.name} - Admin`" />
    
    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Edit User: {{ user.name }}
            </h2>
        </template>

        <div class="py-12">
            <div class="w-full sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <div class="p-6">
                        <form @submit.prevent="submit">
                            <div class="space-y-6">
                                <div>
                                    <label for="name" class="block text-sm font-medium text-gray-700">
                                        Name
                                    </label>
                                    <input
                                        type="text"
                                        id="name"
                                        v-model="form.name"
                                        class="mt-1 block w-full rounded-md border-gray-300 bg-white text-slate-900 placeholder-slate-400 shadow-sm focus:border-purple-500 focus:ring-purple-500"
                                        required
                                    />
                                    <div v-if="form.errors.name" class="mt-2 text-sm text-red-600">
                                        {{ form.errors.name }}
                                    </div>
                                </div>

                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700">
                                        Email
                                    </label>
                                    <input
                                        type="email"
                                        id="email"
                                        v-model="form.email"
                                        class="mt-1 block w-full rounded-md border-gray-300 bg-white text-slate-900 placeholder-slate-400 shadow-sm focus:border-purple-500 focus:ring-purple-500"
                                        required
                                    />
                                    <div v-if="form.errors.email" class="mt-2 text-sm text-red-600">
                                        {{ form.errors.email }}
                                    </div>
                                </div>

                                <div class="border-t border-gray-200 pt-6">
                                    <h3 class="text-lg font-medium text-gray-900 mb-4">Change Password</h3>
                                    <p class="text-sm text-gray-500 mb-4">
                                        Leave blank to keep current password
                                    </p>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                        <div>
                                            <label for="password" class="block text-sm font-medium text-gray-700">
                                                New Password
                                            </label>
                                            <input
                                                type="password"
                                                id="password"
                                                v-model="form.password"
                                                class="mt-1 block w-full rounded-md border-gray-300 bg-white text-slate-900 placeholder-slate-400 shadow-sm focus:border-purple-500 focus:ring-purple-500"
                                            />
                                            <div v-if="form.errors.password" class="mt-2 text-sm text-red-600">
                                                {{ form.errors.password }}
                                            </div>
                                        </div>

                                        <div>
                                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
                                                Confirm New Password
                                            </label>
                                            <input
                                                type="password"
                                                id="password_confirmation"
                                                v-model="form.password_confirmation"
                                                class="mt-1 block w-full rounded-md border-gray-300 bg-white text-slate-900 placeholder-slate-400 shadow-sm focus:border-purple-500 focus:ring-purple-500"
                                            />
                                            <div v-if="form.errors.password_confirmation" class="mt-2 text-sm text-red-600">
                                                {{ form.errors.password_confirmation }}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label for="role" class="block text-sm font-medium text-gray-700">
                                        Role
                                    </label>
                                    <select
                                        id="role"
                                        v-model="form.role"
                                        class="mt-1 block w-full rounded-md border-gray-300 bg-white text-slate-900 shadow-sm focus:border-purple-500 focus:ring-purple-500"
                                        required
                                    >
                                        <option value="user">User</option>
                                        <option value="admin">Admin</option>
                                    </select>
                                    <div v-if="form.errors.role" class="mt-2 text-sm text-red-600">
                                        {{ form.errors.role }}
                                    </div>
                                </div>

                                <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4">
                                    <div class="flex">
                                        <div class="flex-shrink-0">
                                            <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                        <div class="ml-3">
                                            <h3 class="text-sm font-medium text-yellow-800">
                                                Role Information
                                            </h3>
                                            <div class="mt-2 text-sm text-yellow-700">
                                                <p><strong>User:</strong> Can create items, place bids, and manage their own auctions.</p>
                                                <p><strong>Admin:</strong> Has full access to all user management and system administration features.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- User Stats -->
                                <div class="bg-gray-50 rounded-lg p-4">
                                    <h4 class="text-sm font-medium text-gray-900 mb-3">Current User Statistics</h4>
                                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                                        <div>
                                            <span class="text-gray-500">Items Listed:</span>
                                            <span class="ml-2 font-medium">{{ user.items ? user.items.length : 0 }}</span>
                                        </div>
                                        <div>
                                            <span class="text-gray-500">Total Bids:</span>
                                            <span class="ml-2 font-medium">{{ user.bids ? user.bids.length : 0 }}</span>
                                        </div>
                                        <div>
                                            <span class="text-gray-500">Items Won:</span>
                                            <span class="ml-2 font-medium">{{ user.won_items ? user.won_items.length : 0 }}</span>
                                        </div>
                                        <div>
                                            <span class="text-gray-500">Member Since:</span>
                                            <span class="ml-2 font-medium">{{ new Date(user.created_at).toLocaleDateString() }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-8 flex justify-between">
                                <div class="space-x-4">
                                    <Link
                                        :href="route('admin.users.show', user.id)"
                                        class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded transition-colors"
                                    >
                                        Back to User
                                    </Link>
                                </div>
                                <div class="space-x-4">
                                    <button
                                        type="submit"
                                        class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded transition-colors"
                                        :disabled="form.processing"
                                    >
                                        Update User
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
