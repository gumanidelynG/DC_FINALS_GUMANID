<template>
    <div class="flex h-screen bg-gradient-to-r from-purple-900 via-purple-800 to-indigo-900 text-slate-100">
        <!-- Sidebar -->
        <div class="w-64 bg-slate-950 shadow-2xl border-r border-purple-700 flex flex-col">
            <!-- Logo Section -->
            <div class="flex items-center justify-center h-16 px-4 border-b border-purple-700">
                <Link :href="route('dashboard')" class="flex items-center space-x-2">
                    <ApplicationLogo class="h-8 w-8 text-magenta-400" />
                    <span class="text-xl font-bold text-white">AuctionPro</span>
                </Link>
            </div>

            <!-- Navigation Links -->
            <nav class="flex-1 px-4 py-6 space-y-2">
                <!-- Dashboard -->
                <Link
                    :href="route('dashboard')"
                    :class="[
                        'flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 group',
                        route().current('dashboard')
                            ? 'bg-purple-600 text-white border-r-4 border-magenta-400 shadow-inner'
                            : 'text-slate-300 hover:bg-slate-800 hover:text-white'
                    ]"
                >
                    <svg class="w-5 h-5 mr-3" :class="route().current('dashboard') ? 'text-magenta-300' : 'text-gray-400 group-hover:text-gray-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v2H8V5z"></path>
                    </svg>
                    Dashboard
                </Link>

                <!-- Browse Items -->
                <Link
                    :href="route('items.index')"
                    :class="[
                        'flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 group',
                        route().current('items.index')
                            ? 'bg-purple-600 text-white border-r-4 border-magenta-400 shadow-inner'
                            : 'text-slate-300 hover:bg-slate-800 hover:text-white'
                    ]"
                >
                    <svg class="w-5 h-5 mr-3" :class="route().current('items.index') ? 'text-magenta-300' : 'text-gray-400 group-hover:text-gray-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    Browse Auctions
                </Link>

                <!-- Create Item -->
                <Link
                    :href="route('items.create')"
                    :class="[
                        'flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 group',
                        route().current('items.create')
                            ? 'bg-purple-600 text-white border-r-4 border-magenta-400 shadow-inner'
                            : 'text-slate-300 hover:bg-slate-800 hover:text-white'
                    ]"
                >
                    <svg class="w-5 h-5 mr-3" :class="route().current('items.create') ? 'text-magenta-300' : 'text-gray-400 group-hover:text-gray-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Create Auction
                </Link>

                <!-- My Bids -->
                <Link
                    :href="route('bids.index')"
                    :class="[
                        'flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 group',
                        route().current('bids.index')
                            ? 'bg-purple-600 text-white border-r-4 border-magenta-400 shadow-inner'
                            : 'text-slate-300 hover:bg-slate-800 hover:text-white'
                    ]"
                >
                    <svg class="w-5 h-5 mr-3" :class="route().current('bids.index') ? 'text-magenta-300' : 'text-gray-400 group-hover:text-gray-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                    </svg>
                    My Bids
                </Link>

                <!-- My Items (if user has items) -->
                <Link
                    :href="route('items.index') + '?filter=my-items'"
                    :class="[
                        'flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 group',
                        route().current('items.index') && $page.url.includes('filter=my-items')
                            ? 'bg-purple-600 text-white border-r-4 border-magenta-400 shadow-inner'
                            : 'text-slate-300 hover:bg-slate-800 hover:text-white'
                    ]"
                >
                    <svg class="w-5 h-5 mr-3" :class="(route().current('items.index') && $page.url.includes('filter=my-items')) ? 'text-magenta-300' : 'text-gray-400 group-hover:text-gray-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                    My Auctions
                </Link>

                <!-- Admin Section (only for admins) -->
                <div v-if="$page.props.auth?.user?.role === 'admin'" class="pt-4">
                    <div class="px-4 py-2">
                        <h3 class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Administration</h3>
                    </div>
                    <Link
                        :href="route('admin.users.index')"
                        :class="[
                            'flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 group',
                            route().current('admin.users.*')
                                ? 'bg-indigo-600 text-white border-r-4 border-indigo-400 shadow-inner'
                                : 'text-slate-300 hover:bg-slate-800 hover:text-white'
                        ]"
                    >
                        <svg class="w-5 h-5 mr-3" :class="route().current('admin.users.*') ? 'text-red-600' : 'text-gray-400 group-hover:text-gray-600'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                        User Management
                    </Link>
                </div>
            </nav>

            <!-- User Profile Section -->
            <div class="border-t border-purple-700 p-4">
                <div class="flex items-center space-x-3">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-magenta-400 rounded-full flex items-center justify-center">
                            <span class="text-sm font-medium text-slate-900">
                                {{ $page.props.auth.user.name.charAt(0).toUpperCase() }}
                            </span>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-slate-100 truncate">
                            {{ $page.props.auth.user.name }}
                        </p>
                        <p class="text-xs text-slate-400 truncate">
                            {{ $page.props.auth.user.email }}
                        </p>
                    </div>
                    <Dropdown align="right" width="48">
                        <template #trigger>
                            <button class="text-slate-400 hover:text-slate-300 transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                                </svg>
                            </button>
                        </template>
                        <template #content>
                            <DropdownLink :href="route('profile.edit')">
                                Profile Settings
                            </DropdownLink>
                            <DropdownLink :href="route('logout')" method="post" as="button">
                                Sign Out
                            </DropdownLink>
                        </template>
                    </Dropdown>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Bar -->
            <header class="bg-slate-950 shadow-sm border-b border-purple-700 px-6 py-4">
                <div class="flex items-center justify-between">
                    <h1 class="text-2xl font-semibold text-white">
                        <slot name="title">{{ $page.props.title || 'Dashboard' }}</slot>
                    </h1>
                    <div class="flex items-center space-x-4">
                        <!-- Breadcrumb or additional actions can go here -->
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto bg-gradient-to-br from-purple-950 via-purple-900 to-indigo-950">
                <div class="p-6">
                    <slot />
                </div>
            </main>
        </div>
    </div>
</template>

<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import { Link } from '@inertiajs/vue3';
</script>